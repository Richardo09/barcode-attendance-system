<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LecturerSubjectController extends Controller
{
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

    public function index()
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $lecturerSubjects = DB::select("
            SELECT 
                lecturer_subjects.id,
                lecturer_subjects.lecturer_id,
                lecturer_subjects.subject_id,
                lecturer_users.name AS lecturer_name,
                lecturers.nidn,
                subjects.name AS subject_name,
                subjects.code AS subject_code,
                (
                    SELECT COUNT(*)
                    FROM schedules
                    WHERE schedules.lecturer_subject_id = lecturer_subjects.id
                ) AS schedule_count
            FROM lecturer_subjects
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users AS lecturer_users ON lecturer_users.id = lecturers.user_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            ORDER BY lecturer_users.name ASC, subjects.name ASC
        ");

        $lecturers = DB::select("
            SELECT 
                lecturers.id,
                users.name,
                lecturers.nidn
            FROM lecturers
            JOIN users ON users.id = lecturers.user_id
            ORDER BY users.name ASC
        ");

        $subjects = DB::select("
            SELECT id, name, code
            FROM subjects
            ORDER BY name ASC
        ");

        return view('admin.lecturer-subjects.index', [
            'loginUser' => session('user'),
            'lecturerSubjects' => $lecturerSubjects,
            'lecturers' => $lecturers,
            'subjects' => $subjects,
        ]);
    }

    public function store(Request $request)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'lecturer_id' => ['required', 'integer'],
            'subject_id' => ['required', 'integer'],
        ]);

        $lecturer = DB::selectOne("
            SELECT id
            FROM lecturers
            WHERE id = ?
            LIMIT 1
        ", [$request->lecturer_id]);

        if (!$lecturer) {
            return back()
                ->withErrors(['lecturer_id' => 'Dosen tidak ditemukan.'])
                ->withInput();
        }

        $subject = DB::selectOne("
            SELECT id
            FROM subjects
            WHERE id = ?
            LIMIT 1
        ", [$request->subject_id]);

        if (!$subject) {
            return back()
                ->withErrors(['subject_id' => 'Mata kuliah tidak ditemukan.'])
                ->withInput();
        }

        $existingRelation = DB::selectOne("
            SELECT id
            FROM lecturer_subjects
            WHERE lecturer_id = ?
            AND subject_id = ?
            LIMIT 1
        ", [
            $request->lecturer_id,
            $request->subject_id,
        ]);

        if ($existingRelation) {
            return back()
                ->withErrors(['subject_id' => 'Dosen ini sudah terhubung dengan mata kuliah tersebut.'])
                ->withInput();
        }

        DB::insert("
            INSERT INTO lecturer_subjects (lecturer_id, subject_id, created_at, updated_at)
            VALUES (?, ?, NOW(), NOW())
        ", [
            $request->lecturer_id,
            $request->subject_id,
        ]);

        return redirect()
            ->route('admin.lecturer-subjects.index')
            ->with('success', 'Mata kuliah berhasil dihubungkan dengan dosen.');
    }

    public function destroy($id)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $lecturerSubject = DB::selectOne("
            SELECT id
            FROM lecturer_subjects
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        if (!$lecturerSubject) {
            return redirect()
                ->route('admin.lecturer-subjects.index')
                ->with('error', 'Data hubungan dosen dan mata kuliah tidak ditemukan.');
        }

        $usedInSchedule = DB::selectOne("
            SELECT id
            FROM schedules
            WHERE lecturer_subject_id = ?
            LIMIT 1
        ", [$id]);

        if ($usedInSchedule) {
            return redirect()
                ->route('admin.lecturer-subjects.index')
                ->with('error', 'Data tidak bisa dihapus karena sudah digunakan pada jadwal perkuliahan.');
        }

        DB::delete("
            DELETE FROM lecturer_subjects
            WHERE id = ?
        ", [$id]);

        return redirect()
            ->route('admin.lecturer-subjects.index')
            ->with('success', 'Hubungan dosen dan mata kuliah berhasil dihapus.');
    }
}