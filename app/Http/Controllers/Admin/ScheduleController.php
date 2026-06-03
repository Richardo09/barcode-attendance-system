<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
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

        $schedules = DB::select("
            SELECT 
                schedules.id,
                classes.name AS class_name,
                subjects.name AS subject_name,
                subjects.code AS subject_code,
                users.name AS lecturer_name,
                lecturers.nidn,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                schedules.room,
                schedules.is_active,
                (
                    SELECT COUNT(*)
                    FROM attendance_sessions
                    WHERE attendance_sessions.schedule_id = schedules.id
                ) AS attendance_session_count
            FROM schedules
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users ON users.id = lecturers.user_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            ORDER BY 
                FIELD(schedules.day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'),
                schedules.start_time ASC,
                classes.name ASC
        ");

        return view('admin.schedules.index', [
            'loginUser' => session('user'),
            'schedules' => $schedules,
        ]);
    }

    public function create()
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $classes = DB::select("
            SELECT id, name
            FROM classes
            ORDER BY name ASC
        ");

        $lecturerSubjects = DB::select("
            SELECT 
                lecturer_subjects.id,
                users.name AS lecturer_name,
                lecturers.nidn,
                subjects.name AS subject_name,
                subjects.code AS subject_code
            FROM lecturer_subjects
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users ON users.id = lecturers.user_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            ORDER BY users.name ASC, subjects.name ASC
        ");

        return view('admin.schedules.create', [
            'loginUser' => session('user'),
            'classes' => $classes,
            'lecturerSubjects' => $lecturerSubjects,
        ]);
    }

    public function store(Request $request)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'class_id' => ['required', 'integer'],
            'lecturer_subject_id' => ['required', 'integer'],
            'day' => ['required', 'in:senin,selasa,rabu,kamis,jumat,sabtu'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'room' => ['nullable', 'string', 'max:50'],
        ]);

        $room = $request->room ? trim($request->room) : null;

        if ($request->start_time >= $request->end_time) {
            return back()
                ->withErrors(['end_time' => 'Jam selesai harus lebih besar dari jam mulai.'])
                ->withInput();
        }

        $class = DB::selectOne("
            SELECT id
            FROM classes
            WHERE id = ?
            LIMIT 1
        ", [$request->class_id]);

        if (!$class) {
            return back()
                ->withErrors(['class_id' => 'Kelas tidak ditemukan.'])
                ->withInput();
        }

        $lecturerSubject = DB::selectOne("
            SELECT id, lecturer_id
            FROM lecturer_subjects
            WHERE id = ?
            LIMIT 1
        ", [$request->lecturer_subject_id]);

        if (!$lecturerSubject) {
            return back()
                ->withErrors(['lecturer_subject_id' => 'Relasi dosen dan mata kuliah tidak ditemukan.'])
                ->withInput();
        }

        $classScheduleConflict = DB::selectOne("
            SELECT id
            FROM schedules
            WHERE class_id = ?
            AND day = ?
            AND (? < end_time AND ? > start_time)
            LIMIT 1
        ", [
            $request->class_id,
            $request->day,
            $request->start_time,
            $request->end_time,
        ]);

        if ($classScheduleConflict) {
            return back()
                ->withErrors(['start_time' => 'Jadwal bentrok dengan jadwal kelas yang sudah ada.'])
                ->withInput();
        }

        $lecturerScheduleConflict = DB::selectOne("
            SELECT schedules.id
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            WHERE lecturer_subjects.lecturer_id = ?
            AND schedules.day = ?
            AND (? < schedules.end_time AND ? > schedules.start_time)
            LIMIT 1
        ", [
            $lecturerSubject->lecturer_id,
            $request->day,
            $request->start_time,
            $request->end_time,
        ]);

        if ($lecturerScheduleConflict) {
            return back()
                ->withErrors(['lecturer_subject_id' => 'Jadwal bentrok dengan jadwal dosen yang sudah ada.'])
                ->withInput();
        }

        if ($room) {
            $roomScheduleConflict = DB::selectOne("
                SELECT id
                FROM schedules
                WHERE room = ?
                AND day = ?
                AND (? < end_time AND ? > start_time)
                LIMIT 1
            ", [
                $room,
                $request->day,
                $request->start_time,
                $request->end_time,
            ]);

            if ($roomScheduleConflict) {
                return back()
                    ->withErrors(['room' => 'Ruangan sudah dipakai pada hari dan jam tersebut.'])
                    ->withInput();
            }
        }

        DB::insert("
            INSERT INTO schedules 
            (class_id, lecturer_subject_id, day, start_time, end_time, room, is_active, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, TRUE, NOW(), NOW())
        ", [
            $request->class_id,
            $request->lecturer_subject_id,
            $request->day,
            $request->start_time,
            $request->end_time,
            $room,
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $schedule = DB::selectOne("
            SELECT 
                id,
                class_id,
                lecturer_subject_id,
                day,
                start_time,
                end_time,
                room,
                is_active
            FROM schedules
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        if (!$schedule) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $classes = DB::select("
            SELECT id, name
            FROM classes
            ORDER BY name ASC
        ");

        $lecturerSubjects = DB::select("
            SELECT 
                lecturer_subjects.id,
                users.name AS lecturer_name,
                lecturers.nidn,
                subjects.name AS subject_name,
                subjects.code AS subject_code
            FROM lecturer_subjects
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users ON users.id = lecturers.user_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            ORDER BY users.name ASC, subjects.name ASC
        ");

        return view('admin.schedules.edit', [
            'loginUser' => session('user'),
            'schedule' => $schedule,
            'classes' => $classes,
            'lecturerSubjects' => $lecturerSubjects,
        ]);
    }

    public function update(Request $request, $id)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'class_id' => ['required', 'integer'],
            'lecturer_subject_id' => ['required', 'integer'],
            'day' => ['required', 'in:senin,selasa,rabu,kamis,jumat,sabtu'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'room' => ['nullable', 'string', 'max:50'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        $room = $request->room ? trim($request->room) : null;

        if ($request->start_time >= $request->end_time) {
            return back()
                ->withErrors(['end_time' => 'Jam selesai harus lebih besar dari jam mulai.'])
                ->withInput();
        }

        $schedule = DB::selectOne("
            SELECT id
            FROM schedules
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        if (!$schedule) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $class = DB::selectOne("
            SELECT id
            FROM classes
            WHERE id = ?
            LIMIT 1
        ", [$request->class_id]);

        if (!$class) {
            return back()
                ->withErrors(['class_id' => 'Kelas tidak ditemukan.'])
                ->withInput();
        }

        $lecturerSubject = DB::selectOne("
            SELECT id, lecturer_id
            FROM lecturer_subjects
            WHERE id = ?
            LIMIT 1
        ", [$request->lecturer_subject_id]);

        if (!$lecturerSubject) {
            return back()
                ->withErrors(['lecturer_subject_id' => 'Relasi dosen dan mata kuliah tidak ditemukan.'])
                ->withInput();
        }

        $classScheduleConflict = DB::selectOne("
            SELECT id
            FROM schedules
            WHERE id != ?
            AND class_id = ?
            AND day = ?
            AND (? < end_time AND ? > start_time)
            LIMIT 1
        ", [
            $id,
            $request->class_id,
            $request->day,
            $request->start_time,
            $request->end_time,
        ]);

        if ($classScheduleConflict) {
            return back()
                ->withErrors(['start_time' => 'Jadwal bentrok dengan jadwal kelas yang sudah ada.'])
                ->withInput();
        }

        $lecturerScheduleConflict = DB::selectOne("
            SELECT schedules.id
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            WHERE schedules.id != ?
            AND lecturer_subjects.lecturer_id = ?
            AND schedules.day = ?
            AND (? < schedules.end_time AND ? > schedules.start_time)
            LIMIT 1
        ", [
            $id,
            $lecturerSubject->lecturer_id,
            $request->day,
            $request->start_time,
            $request->end_time,
        ]);

        if ($lecturerScheduleConflict) {
            return back()
                ->withErrors(['lecturer_subject_id' => 'Jadwal bentrok dengan jadwal dosen yang sudah ada.'])
                ->withInput();
        }

        if ($room) {
            $roomScheduleConflict = DB::selectOne("
                SELECT id
                FROM schedules
                WHERE id != ?
                AND room = ?
                AND day = ?
                AND (? < end_time AND ? > start_time)
                LIMIT 1
            ", [
                $id,
                $room,
                $request->day,
                $request->start_time,
                $request->end_time,
            ]);

            if ($roomScheduleConflict) {
                return back()
                    ->withErrors(['room' => 'Ruangan sudah dipakai pada hari dan jam tersebut.'])
                    ->withInput();
            }
        }

        DB::update("
            UPDATE schedules
            SET 
                class_id = ?,
                lecturer_subject_id = ?,
                day = ?,
                start_time = ?,
                end_time = ?,
                room = ?,
                is_active = ?,
                updated_at = NOW()
            WHERE id = ?
        ", [
            $request->class_id,
            $request->lecturer_subject_id,
            $request->day,
            $request->start_time,
            $request->end_time,
            $room,
            $request->is_active,
            $id,
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $schedule = DB::selectOne("
            SELECT id
            FROM schedules
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        if (!$schedule) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $usedAttendanceSession = DB::selectOne("
            SELECT id
            FROM attendance_sessions
            WHERE schedule_id = ?
            LIMIT 1
        ", [$id]);

        if ($usedAttendanceSession) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak bisa dihapus karena sudah pernah digunakan untuk absensi.');
        }

        DB::delete("
            DELETE FROM schedules
            WHERE id = ?
        ", [$id]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}