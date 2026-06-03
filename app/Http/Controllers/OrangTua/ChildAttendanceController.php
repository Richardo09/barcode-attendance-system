<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ChildAttendanceController extends Controller
{
    private const TOTAL_MEETINGS = 16;

    private function ensureOrangTua()
    {
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        if (session('user.role') !== 'orang_tua') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman orang tua.');
        }

        return null;
    }

    private function getParentWithStudent()
    {
        $loginUser = session('user');

        return DB::selectOne("
            SELECT
                parents.id AS parent_id,
                parents.user_id AS parent_user_id,
                parents.student_id,

                parent_user.name AS parent_name,
                parent_user.email AS parent_email,

                students.nim,
                students.class_id,

                student_user.name AS student_name,
                student_user.email AS student_email,

                classes.name AS class_name
            FROM parents
            JOIN users AS parent_user ON parent_user.id = parents.user_id
            JOIN students ON students.id = parents.student_id
            JOIN users AS student_user ON student_user.id = students.user_id
            JOIN classes ON classes.id = students.class_id
            WHERE parents.user_id = ?
            LIMIT 1
        ", [$loginUser['id']]);
    }

    public function index()
    {
        $redirect = $this->ensureOrangTua();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');
        $parentData = $this->getParentWithStudent();

        if (!$parentData) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data orang tua belum terhubung dengan mahasiswa.');
        }

        $reports = DB::select("
            SELECT
                subjects.id AS subject_id,
                subjects.name AS subject_name,
                subjects.code AS subject_code,

                COUNT(DISTINCT CASE 
                    WHEN attendances.status = 'hadir' THEN attendances.id
                END) AS total_hadir,

                COUNT(DISTINCT CASE 
                    WHEN attendances.status = 'izin' THEN attendances.id
                END) AS total_izin,

                COUNT(DISTINCT CASE 
                    WHEN attendances.status = 'sakit' THEN attendances.id
                END) AS total_sakit
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            LEFT JOIN attendance_sessions ON attendance_sessions.schedule_id = schedules.id
            LEFT JOIN attendances
                ON attendances.attendance_session_id = attendance_sessions.id
                AND attendances.student_id = ?
            WHERE schedules.class_id = ?
            GROUP BY subjects.id, subjects.name, subjects.code
            ORDER BY subjects.name ASC
        ", [
            $parentData->student_id,
            $parentData->class_id,
        ]);

        foreach ($reports as $report) {
            $report->total_meetings = self::TOTAL_MEETINGS;

            $report->total_hadir = (int) $report->total_hadir;
            $report->total_izin = (int) $report->total_izin;
            $report->total_sakit = (int) $report->total_sakit;

            $report->total_counted = $report->total_hadir + $report->total_izin + $report->total_sakit;
            $report->total_alfa = max(self::TOTAL_MEETINGS - $report->total_counted, 0);

            $report->percentage = round(($report->total_counted / self::TOTAL_MEETINGS) * 100, 2);
        }

        return view('orang-tua.attendance.index', [
            'loginUser' => $loginUser,
            'parentData' => $parentData,
            'reports' => $reports,
            'totalMeetings' => self::TOTAL_MEETINGS,
        ]);
    }

    public function showSubject($subjectId)
    {
        $redirect = $this->ensureOrangTua();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');
        $parentData = $this->getParentWithStudent();

        if (!$parentData) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data orang tua belum terhubung dengan mahasiswa.');
        }

        $subject = DB::selectOne("
            SELECT
                subjects.id,
                subjects.name,
                subjects.code
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            WHERE schedules.class_id = ?
            AND subjects.id = ?
            LIMIT 1
        ", [
            $parentData->class_id,
            $subjectId,
        ]);

        if (!$subject) {
            return redirect()
                ->route('orang-tua.attendance.index')
                ->with('error', 'Mata kuliah tidak ditemukan untuk kelas anak Anda.');
        }

        $sessions = DB::select("
            SELECT
                attendance_sessions.id AS attendance_session_id,
                attendance_sessions.meeting_date,
                attendance_sessions.start_time AS session_start_time,
                attendance_sessions.end_time AS session_end_time,
                attendance_sessions.status AS session_status,

                schedules.day,
                schedules.room,

                lecturer_user.name AS lecturer_name,

                attendances.status AS attendance_status,
                attendances.scan_time,
                attendances.ip_address,
                attendances.user_agent
            FROM attendance_sessions
            JOIN schedules ON schedules.id = attendance_sessions.schedule_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            JOIN lecturers ON lecturers.id = attendance_sessions.lecturer_id
            JOIN users AS lecturer_user ON lecturer_user.id = lecturers.user_id
            LEFT JOIN attendances
                ON attendances.attendance_session_id = attendance_sessions.id
                AND attendances.student_id = ?
            WHERE schedules.class_id = ?
            AND subjects.id = ?
            ORDER BY attendance_sessions.meeting_date DESC, attendance_sessions.start_time DESC
        ", [
            $parentData->student_id,
            $parentData->class_id,
            $subjectId,
        ]);

        $totalHadir = 0;
        $totalIzin = 0;
        $totalSakit = 0;

        foreach ($sessions as $session) {
            if ($session->attendance_status === 'hadir') {
                $totalHadir++;
            }

            if ($session->attendance_status === 'izin') {
                $totalIzin++;
            }

            if ($session->attendance_status === 'sakit') {
                $totalSakit++;
            }
        }

        $totalCounted = $totalHadir + $totalIzin + $totalSakit;
        $totalAlfa = max(self::TOTAL_MEETINGS - $totalCounted, 0);
        $percentage = round(($totalCounted / self::TOTAL_MEETINGS) * 100, 2);

        return view('orang-tua.attendance.show', [
            'loginUser' => $loginUser,
            'parentData' => $parentData,
            'subject' => $subject,
            'sessions' => $sessions,
            'totalMeetings' => self::TOTAL_MEETINGS,
            'totalHadir' => $totalHadir,
            'totalIzin' => $totalIzin,
            'totalSakit' => $totalSakit,
            'totalCounted' => $totalCounted,
            'totalAlfa' => $totalAlfa,
            'percentage' => $percentage,
        ]);
    }
}