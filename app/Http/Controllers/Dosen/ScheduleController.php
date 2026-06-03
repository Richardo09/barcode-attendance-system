<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use chillerlan\QRCode\QRCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ScheduleController extends Controller
{
    private function ensureDosen()
    {
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        if (session('user.role') !== 'dosen') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman dosen.');
        }

        return null;
    }

    private function getLoginLecturer()
    {
        $loginUser = session('user');

        return DB::selectOne("
            SELECT id, user_id, nidn
            FROM lecturers
            WHERE user_id = ?
            LIMIT 1
        ", [$loginUser['id']]);
    }

    public function index()
    {
        $redirect = $this->ensureDosen();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');
        $lecturer = $this->getLoginLecturer();

        if (!$lecturer) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data dosen tidak ditemukan.');
        }

        DB::update("
            UPDATE attendance_sessions
            SET status = 'closed', updated_at = NOW()
            WHERE lecturer_id = ?
            AND status = 'open'
            AND end_time < NOW()
        ", [$lecturer->id]);

        $schedules = DB::select("
            SELECT
                schedules.id,
                classes.name AS class_name,
                subjects.name AS subject_name,
                subjects.code AS subject_code,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                schedules.room,
                schedules.is_active,
                (
                    SELECT COUNT(*)
                    FROM attendance_sessions
                    WHERE attendance_sessions.schedule_id = schedules.id
                ) AS attendance_session_count,
                (
                    SELECT attendance_sessions.id
                    FROM attendance_sessions
                    WHERE attendance_sessions.schedule_id = schedules.id
                    AND attendance_sessions.lecturer_id = ?
                    AND attendance_sessions.status = 'open'
                    AND attendance_sessions.end_time >= NOW()
                    ORDER BY attendance_sessions.id DESC
                    LIMIT 1
                ) AS active_attendance_session_id
            FROM schedules
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            WHERE lecturer_subjects.lecturer_id = ?
            ORDER BY
                FIELD(schedules.day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'),
                schedules.start_time ASC,
                classes.name ASC
        ", [
            $lecturer->id,
            $lecturer->id,
        ]);

        return view('dosen.schedules.index', [
            'loginUser' => $loginUser,
            'lecturer' => $lecturer,
            'schedules' => $schedules,
        ]);
    }

    public function storeAttendanceSession($scheduleId)
    {
        $redirect = $this->ensureDosen();

        if ($redirect) {
            return $redirect;
        }

        $lecturer = $this->getLoginLecturer();

        if (!$lecturer) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data dosen tidak ditemukan.');
        }

        $schedule = DB::selectOne("
            SELECT
                schedules.id,
                schedules.is_active,
                schedules.class_id,
                schedules.lecturer_subject_id
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            WHERE schedules.id = ?
            AND lecturer_subjects.lecturer_id = ?
            LIMIT 1
        ", [
            $scheduleId,
            $lecturer->id,
        ]);

        if (!$schedule) {
            return redirect()
                ->route('dosen.schedules.index')
                ->with('error', 'Jadwal tidak ditemukan atau bukan jadwal Anda.');
        }

        if (!$schedule->is_active) {
            return redirect()
                ->route('dosen.schedules.index')
                ->with('error', 'Jadwal tidak aktif, barcode tidak bisa dibuat.');
        }

        DB::update("
            UPDATE attendance_sessions
            SET status = 'closed', updated_at = NOW()
            WHERE schedule_id = ?
            AND lecturer_id = ?
            AND status = 'open'
            AND end_time < NOW()
        ", [
            $scheduleId,
            $lecturer->id,
        ]);

        $activeSession = DB::selectOne("
            SELECT id
            FROM attendance_sessions
            WHERE schedule_id = ?
            AND lecturer_id = ?
            AND status = 'open'
            AND end_time >= NOW()
            ORDER BY id DESC
            LIMIT 1
        ", [
            $scheduleId,
            $lecturer->id,
        ]);

        if ($activeSession) {
            return redirect()
                ->route('dosen.attendance-sessions.show', $activeSession->id)
                ->with('success', 'Masih ada barcode aktif untuk jadwal ini.');
        }

        $qrCode = 'ABS-' . strtoupper(Str::random(40));

        DB::insert("
            INSERT INTO attendance_sessions
            (schedule_id, lecturer_id, qr_code, meeting_date, start_time, end_time, status, created_at, updated_at)
            VALUES (?, ?, ?, CURDATE(), NOW(), DATE_ADD(NOW(), INTERVAL 1 MINUTE), 'open', NOW(), NOW())
        ", [
            $scheduleId,
            $lecturer->id,
            $qrCode,
        ]);

        $attendanceSessionId = DB::getPdo()->lastInsertId();

        return redirect()
            ->route('dosen.attendance-sessions.show', $attendanceSessionId)
            ->with('success', 'Barcode absensi berhasil dibuat. Barcode aktif selama 1 menit.');
    }

    public function showAttendanceSession($attendanceSessionId)
    {
        $redirect = $this->ensureDosen();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');
        $lecturer = $this->getLoginLecturer();

        if (!$lecturer) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data dosen tidak ditemukan.');
        }

        DB::update("
            UPDATE attendance_sessions
            SET status = 'closed', updated_at = NOW()
            WHERE id = ?
            AND lecturer_id = ?
            AND status = 'open'
            AND end_time < NOW()
        ", [
            $attendanceSessionId,
            $lecturer->id,
        ]);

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
                schedules.day,
                schedules.room
            FROM attendance_sessions
            JOIN schedules ON schedules.id = attendance_sessions.schedule_id
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            WHERE attendance_sessions.id = ?
            AND attendance_sessions.lecturer_id = ?
            LIMIT 1
        ", [
            $attendanceSessionId,
            $lecturer->id,
        ]);

        if (!$attendanceSession) {
            return redirect()
                ->route('dosen.schedules.index')
                ->with('error', 'Sesi absensi tidak ditemukan.');
        }

        $attendances = DB::select("
            SELECT
                attendances.id,
                attendances.status,
                attendances.scan_time,
                attendances.ip_address,
                attendances.user_agent,
                students.nim,
                users.name AS student_name,
                users.email AS student_email,
                classes.name AS class_name
            FROM attendances
            JOIN students ON students.id = attendances.student_id
            JOIN users ON users.id = students.user_id
            JOIN classes ON classes.id = students.class_id
            WHERE attendances.attendance_session_id = ?
            ORDER BY attendances.scan_time DESC
        ", [$attendanceSession->id]);

        $totalStudents = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM students
            WHERE class_id = ?
        ", [$attendanceSession->class_id]);

        $totalPresent = DB::selectOne("
            SELECT COUNT(*) AS total
            FROM attendances
            WHERE attendance_session_id = ?
            AND status = 'hadir'
        ", [$attendanceSession->id]);

        $qrUrl = url('/attendance/scan/' . $attendanceSession->qr_code);
        $qrCodeImage = (new QRCode())->render($qrUrl);

        return view('dosen.attendance-sessions.show', [
            'loginUser' => $loginUser,
            'lecturer' => $lecturer,
            'attendanceSession' => $attendanceSession,
            'attendances' => $attendances,
            'totalStudents' => $totalStudents->total ?? 0,
            'totalPresent' => $totalPresent->total ?? 0,
            'qrUrl' => $qrUrl,
            'qrCodeImage' => $qrCodeImage,
        ]);
    }
}