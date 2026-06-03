<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        $user = session('user');
        $summary = [];

        if ($user['role'] === 'admin') {
            $summary = [
                'total_mahasiswa' => DB::selectOne("SELECT COUNT(*) AS total FROM users WHERE role = 'mahasiswa'")->total ?? 0,
                'total_dosen' => DB::selectOne("SELECT COUNT(*) AS total FROM users WHERE role = 'dosen'")->total ?? 0,
                'total_orang_tua' => DB::selectOne("SELECT COUNT(*) AS total FROM users WHERE role = 'orang_tua'")->total ?? 0,
                'total_jadwal' => DB::selectOne("SELECT COUNT(*) AS total FROM schedules")->total ?? 0,
            ];
        }

        if ($user['role'] === 'dosen') {
            $lecturer = DB::selectOne("
                SELECT id
                FROM lecturers
                WHERE user_id = ?
                LIMIT 1
            ", [$user['id']]);

            if ($lecturer) {
                $summary = [
                    'total_jadwal' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM schedules
                        JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
                        WHERE lecturer_subjects.lecturer_id = ?
                    ", [$lecturer->id])->total ?? 0,

                    'surat_pending' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM permission_requests
                        JOIN schedules ON schedules.id = permission_requests.schedule_id
                        JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
                        WHERE lecturer_subjects.lecturer_id = ?
                        AND permission_requests.status = 'pending'
                    ", [$lecturer->id])->total ?? 0,

                    'total_sesi' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendance_sessions
                        WHERE lecturer_id = ?
                    ", [$lecturer->id])->total ?? 0,
                ];
            }
        }

        if ($user['role'] === 'mahasiswa') {
            $student = DB::selectOne("
                SELECT id
                FROM students
                WHERE user_id = ?
                LIMIT 1
            ", [$user['id']]);

            if ($student) {
                $summary = [
                    'total_hadir' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendances
                        WHERE student_id = ?
                        AND status = 'hadir'
                    ", [$student->id])->total ?? 0,

                    'total_izin' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendances
                        WHERE student_id = ?
                        AND status = 'izin'
                    ", [$student->id])->total ?? 0,

                    'total_sakit' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendances
                        WHERE student_id = ?
                        AND status = 'sakit'
                    ", [$student->id])->total ?? 0,
                ];
            }
        }

        if ($user['role'] === 'orang_tua') {
            $parent = DB::selectOne("
                SELECT student_id
                FROM parents
                WHERE user_id = ?
                LIMIT 1
            ", [$user['id']]);

            if ($parent) {
                $summary = [
                    'total_hadir' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendances
                        WHERE student_id = ?
                        AND status = 'hadir'
                    ", [$parent->student_id])->total ?? 0,

                    'total_izin' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendances
                        WHERE student_id = ?
                        AND status = 'izin'
                    ", [$parent->student_id])->total ?? 0,

                    'total_sakit' => DB::selectOne("
                        SELECT COUNT(*) AS total
                        FROM attendances
                        WHERE student_id = ?
                        AND status = 'sakit'
                    ", [$parent->student_id])->total ?? 0,
                ];
            }
        }

        return view('dashboard', [
            'user' => $user,
            'summary' => $summary,
        ]);
    }
}