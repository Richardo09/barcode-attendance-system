<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    private function ensureMahasiswa()
    {
        if (!session()->has('user')) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login sebagai mahasiswa terlebih dahulu sebelum scan absensi.');
        }

        if (session('user.role') !== 'mahasiswa') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Hanya mahasiswa yang bisa melakukan scan absensi.');
        }

        return null;
    }

    public function scanPage()
    {
        $redirect = $this->ensureMahasiswa();

        if ($redirect) {
            return $redirect;
        }

        return view('mahasiswa.attendance.scan', [
            'loginUser' => session('user'),
        ]);
    }

    public function processScanInput(Request $request)
    {
        $redirect = $this->ensureMahasiswa();

        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'qr_input' => ['required', 'string'],
        ]);

        $qrInput = trim($request->qr_input);

        if (str_contains($qrInput, '/attendance/scan/')) {
            $parts = explode('/attendance/scan/', $qrInput);
            $qrCode = end($parts);
        } else {
            $qrCode = $qrInput;
        }

        $qrCode = trim($qrCode);

        if (!$qrCode) {
            return back()
                ->withErrors(['qr_input' => 'Kode QR tidak valid.'])
                ->withInput();
        }

        return redirect()->route('mahasiswa.attendance.scan', $qrCode);
    }

    public function scan(Request $request, $qrCode)
    {
        $redirect = $this->ensureMahasiswa();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');

        $student = DB::selectOne("
            SELECT 
                students.id,
                students.user_id,
                students.class_id,
                students.nim,
                users.name AS student_name,
                users.email AS student_email,
                classes.name AS class_name
            FROM students
            JOIN users ON users.id = students.user_id
            JOIN classes ON classes.id = students.class_id
            WHERE students.user_id = ?
            LIMIT 1
        ", [$loginUser['id']]);

        if (!$student) {
            return view('mahasiswa.attendance.result', [
                'status' => 'error',
                'title' => 'Data Mahasiswa Tidak Ditemukan',
                'message' => 'Akun ini belum terhubung dengan data mahasiswa.',
                'student' => null,
                'attendanceSession' => null,
                'attendance' => null,
            ]);
        }

        DB::update("
            UPDATE attendance_sessions
            SET status = 'closed', updated_at = NOW()
            WHERE qr_code = ?
            AND status = 'open'
            AND end_time < NOW()
        ", [$qrCode]);

        $attendanceSession = DB::selectOne("
            SELECT
                attendance_sessions.id,
                attendance_sessions.qr_code,
                attendance_sessions.meeting_date,
                attendance_sessions.start_time,
                attendance_sessions.end_time,
                attendance_sessions.status,
                schedules.id AS schedule_id,
                schedules.class_id,
                classes.name AS class_name,
                subjects.name AS subject_name,
                subjects.code AS subject_code,
                lecturer_user.name AS lecturer_name,
                schedules.day,
                schedules.room
            FROM attendance_sessions
            JOIN schedules ON schedules.id = attendance_sessions.schedule_id
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            JOIN lecturers ON lecturers.id = attendance_sessions.lecturer_id
            JOIN users AS lecturer_user ON lecturer_user.id = lecturers.user_id
            WHERE attendance_sessions.qr_code = ?
            AND attendance_sessions.status = 'open'
            AND attendance_sessions.end_time >= NOW()
            LIMIT 1
        ", [$qrCode]);

        if (!$attendanceSession) {
            return view('mahasiswa.attendance.result', [
                'status' => 'error',
                'title' => 'QR Code Tidak Valid atau Sudah Expired',
                'message' => 'QR Code absensi tidak ditemukan, sudah ditutup, atau sudah melewati batas waktu 1 menit.',
                'student' => $student,
                'attendanceSession' => null,
                'attendance' => null,
            ]);
        }

        if ((int) $student->class_id !== (int) $attendanceSession->class_id) {
            return view('mahasiswa.attendance.result', [
                'status' => 'error',
                'title' => 'Kelas Tidak Sesuai',
                'message' => 'Anda tidak terdaftar pada kelas untuk jadwal absensi ini.',
                'student' => $student,
                'attendanceSession' => $attendanceSession,
                'attendance' => null,
            ]);
        }

        $existingAttendance = DB::selectOne("
            SELECT 
                id,
                status,
                scan_time,
                ip_address,
                user_agent
            FROM attendances
            WHERE attendance_session_id = ?
            AND student_id = ?
            LIMIT 1
        ", [
            $attendanceSession->id,
            $student->id,
        ]);

        if ($existingAttendance) {
            return view('mahasiswa.attendance.result', [
                'status' => 'already',
                'title' => 'Anda Sudah Absen',
                'message' => 'Absensi untuk sesi ini sudah pernah tercatat.',
                'student' => $student,
                'attendanceSession' => $attendanceSession,
                'attendance' => $existingAttendance,
            ]);
        }

        DB::insert("
            INSERT INTO attendances
            (
                attendance_session_id,
                student_id,
                status,
                scan_time,
                ip_address,
                user_agent,
                created_at,
                updated_at
            )
            VALUES (?, ?, 'hadir', NOW(), ?, ?, NOW(), NOW())
        ", [
            $attendanceSession->id,
            $student->id,
            $request->ip(),
            $request->userAgent(),
        ]);

        $attendance = DB::selectOne("
            SELECT 
                id,
                status,
                scan_time,
                ip_address,
                user_agent
            FROM attendances
            WHERE attendance_session_id = ?
            AND student_id = ?
            LIMIT 1
        ", [
            $attendanceSession->id,
            $student->id,
        ]);

        return view('mahasiswa.attendance.result', [
            'status' => 'success',
            'title' => 'Absensi Berhasil',
            'message' => 'Kehadiran Anda berhasil dicatat.',
            'student' => $student,
            'attendanceSession' => $attendanceSession,
            'attendance' => $attendance,
        ]);
    }
}