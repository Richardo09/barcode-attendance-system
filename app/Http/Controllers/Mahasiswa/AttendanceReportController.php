<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AttendanceReportController extends Controller
{
    private const TOTAL_MEETINGS = 16;

    private function ensureMahasiswa()
    {
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        if (session('user.role') !== 'mahasiswa') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman mahasiswa.');
        }

        return null;
    }

    public function index()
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
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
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
            $student->id,
            $student->class_id,
        ]);

        foreach ($reports as $report) {
            $report->total_meetings = self::TOTAL_MEETINGS;

            $report->total_hadir = (int) $report->total_hadir;
            $report->total_izin = (int) $report->total_izin;
            $report->total_sakit = (int) $report->total_sakit;

            $report->total_counted = $report->total_hadir + $report->total_izin + $report->total_sakit;
            $report->total_absent = max(self::TOTAL_MEETINGS - $report->total_counted, 0);

            $report->percentage = round(($report->total_counted / self::TOTAL_MEETINGS) * 100, 2);
        }

        return view('mahasiswa.attendance.percentages', [
            'loginUser' => $loginUser,
            'student' => $student,
            'reports' => $reports,
            'totalMeetings' => self::TOTAL_MEETINGS,
        ]);
    }
}