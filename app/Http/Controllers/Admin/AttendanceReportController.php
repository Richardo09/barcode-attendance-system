<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceReportController extends Controller
{
    private const TOTAL_MEETINGS = 16;

    private function ensureAdmin()
    {
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        if (session('user.role') !== 'admin') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return null;
    }

    private function getReports($classId, $subjectId)
    {
        $reports = DB::select("
            SELECT
                students.id AS student_id,
                students.nim,
                student_user.name AS student_name,
                student_user.email AS student_email,

                COUNT(DISTINCT CASE 
                    WHEN attendances.status = 'hadir' THEN attendances.id
                END) AS total_hadir,

                COUNT(DISTINCT CASE 
                    WHEN attendances.status = 'izin' THEN attendances.id
                END) AS total_izin,

                COUNT(DISTINCT CASE 
                    WHEN attendances.status = 'sakit' THEN attendances.id
                END) AS total_sakit
            FROM students
            JOIN users AS student_user ON student_user.id = students.user_id

            LEFT JOIN schedules
                ON schedules.class_id = students.class_id

            LEFT JOIN lecturer_subjects
                ON lecturer_subjects.id = schedules.lecturer_subject_id

            LEFT JOIN subjects
                ON subjects.id = lecturer_subjects.subject_id

            LEFT JOIN attendance_sessions
                ON attendance_sessions.schedule_id = schedules.id

            LEFT JOIN attendances
                ON attendances.attendance_session_id = attendance_sessions.id
                AND attendances.student_id = students.id

            WHERE students.class_id = ?
            AND subjects.id = ?

            GROUP BY
                students.id,
                students.nim,
                student_user.name,
                student_user.email

            ORDER BY student_user.name ASC
        ", [
            $classId,
            $subjectId,
        ]);

        foreach ($reports as $report) {
            $report->total_meetings = self::TOTAL_MEETINGS;

            $report->total_hadir = (int) $report->total_hadir;
            $report->total_izin = (int) $report->total_izin;
            $report->total_sakit = (int) $report->total_sakit;

            $report->total_counted = $report->total_hadir + $report->total_izin + $report->total_sakit;
            $report->total_alfa = max(self::TOTAL_MEETINGS - $report->total_counted, 0);
            $report->percentage = round(($report->total_counted / self::TOTAL_MEETINGS) * 100, 2);

            if ($report->percentage >= 75) {
                $report->status_text = 'Aman';
            } elseif ($report->percentage >= 50) {
                $report->status_text = 'Cukup';
            } else {
                $report->status_text = 'Kurang';
            }
        }

        return $reports;
    }

    private function getSummary($reports)
    {
        $totalStudents = count($reports);
        $totalHadir = 0;
        $totalIzin = 0;
        $totalSakit = 0;
        $totalCounted = 0;

        foreach ($reports as $report) {
            $totalHadir += $report->total_hadir;
            $totalIzin += $report->total_izin;
            $totalSakit += $report->total_sakit;
            $totalCounted += $report->total_counted;
        }

        $maxAttendance = $totalStudents * self::TOTAL_MEETINGS;

        $averagePercentage = $maxAttendance > 0
            ? round(($totalCounted / $maxAttendance) * 100, 2)
            : 0;

        return [
            'total_students' => $totalStudents,
            'total_hadir' => $totalHadir,
            'total_izin' => $totalIzin,
            'total_sakit' => $totalSakit,
            'total_counted' => $totalCounted,
            'average_percentage' => $averagePercentage,
        ];
    }

    public function index(Request $request)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');

        $classes = DB::select("
            SELECT id, name
            FROM classes
            ORDER BY name ASC
        ");

        $subjects = DB::select("
            SELECT id, name, code
            FROM subjects
            ORDER BY name ASC
        ");

        $selectedClass = null;
        $selectedSubject = null;
        $reports = [];
        $summary = null;

        $classId = $request->class_id;
        $subjectId = $request->subject_id;

        if ($classId && $subjectId) {
            $selectedClass = DB::selectOne("
                SELECT id, name
                FROM classes
                WHERE id = ?
                LIMIT 1
            ", [$classId]);

            $selectedSubject = DB::selectOne("
                SELECT id, name, code
                FROM subjects
                WHERE id = ?
                LIMIT 1
            ", [$subjectId]);

            if ($selectedClass && $selectedSubject) {
                $reports = $this->getReports($classId, $subjectId);
                $summary = $this->getSummary($reports);
            }
        }

        return view('admin.attendance-reports.index', [
            'loginUser' => $loginUser,
            'classes' => $classes,
            'subjects' => $subjects,
            'selectedClass' => $selectedClass,
            'selectedSubject' => $selectedSubject,
            'reports' => $reports,
            'summary' => $summary,
            'totalMeetings' => self::TOTAL_MEETINGS,
            'classId' => $classId,
            'subjectId' => $subjectId,
        ]);
    }

    public function exportCsv(Request $request)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'class_id' => ['required', 'integer'],
            'subject_id' => ['required', 'integer'],
        ]);

        $selectedClass = DB::selectOne("
            SELECT id, name
            FROM classes
            WHERE id = ?
            LIMIT 1
        ", [$request->class_id]);

        $selectedSubject = DB::selectOne("
            SELECT id, name, code
            FROM subjects
            WHERE id = ?
            LIMIT 1
        ", [$request->subject_id]);

        if (!$selectedClass || !$selectedSubject) {
            return redirect()
                ->route('admin.attendance-reports.index')
                ->with('error', 'Kelas atau mata kuliah tidak ditemukan.');
        }

        $reports = $this->getReports($request->class_id, $request->subject_id);

        $fileName = 'laporan_absensi_' .
            str_replace(' ', '_', strtolower($selectedClass->name)) . '_' .
            str_replace(' ', '_', strtolower($selectedSubject->code)) . '_' .
            date('Ymd_His') .
            '.csv';

        $handle = fopen('php://temp', 'r+');

        fputs($handle, "\xEF\xBB\xBF");

        fputcsv($handle, ['LAPORAN ABSENSI MAHASISWA']);
        fputcsv($handle, ['Kelas', $selectedClass->name]);
        fputcsv($handle, ['Mata Kuliah', $selectedSubject->name]);
        fputcsv($handle, ['Kode Mata Kuliah', $selectedSubject->code]);
        fputcsv($handle, ['Total Pertemuan', self::TOTAL_MEETINGS]);
        fputcsv($handle, ['Tanggal Export', date('d-m-Y H:i:s')]);
        fputcsv($handle, []);

        fputcsv($handle, [
            'No',
            'Nama Mahasiswa',
            'NIM',
            'Email',
            'Total Pertemuan',
            'Hadir',
            'Izin',
            'Sakit',
            'Alfa / Belum Terpenuhi',
            'Total Dihitung',
            'Persentase',
            'Status',
        ]);

        foreach ($reports as $index => $report) {
            fputcsv($handle, [
                $index + 1,
                $report->student_name,
                $report->nim,
                $report->student_email,
                $report->total_meetings,
                $report->total_hadir,
                $report->total_izin,
                $report->total_sakit,
                $report->total_alfa,
                $report->total_counted,
                $report->percentage . '%',
                $report->status_text,
            ]);
        }

        rewind($handle);

        $csvContent = stream_get_contents($handle);

        fclose($handle);

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}