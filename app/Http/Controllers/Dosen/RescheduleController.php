<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RescheduleController extends Controller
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

        $schedules = DB::select("
            SELECT
                schedules.id,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                schedules.room,
                schedules.is_active,

                classes.name AS class_name,

                subjects.name AS subject_name,
                subjects.code AS subject_code,

                (
                    SELECT COUNT(*)
                    FROM attendance_sessions
                    WHERE attendance_sessions.schedule_id = schedules.id
                ) AS attendance_session_count
            FROM schedules
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            WHERE lecturer_subjects.lecturer_id = ?
            ORDER BY
                FIELD(schedules.day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'),
                schedules.start_time ASC,
                classes.name ASC
        ", [$lecturer->id]);

        return view('dosen.reschedules.index', [
            'loginUser' => $loginUser,
            'lecturer' => $lecturer,
            'schedules' => $schedules,
        ]);
    }

    public function edit($id)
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

        $schedule = DB::selectOne("
            SELECT
                schedules.id,
                schedules.class_id,
                schedules.lecturer_subject_id,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                schedules.room,
                schedules.is_active,

                classes.name AS class_name,

                subjects.name AS subject_name,
                subjects.code AS subject_code,

                users.name AS lecturer_name
            FROM schedules
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users ON users.id = lecturers.user_id
            WHERE schedules.id = ?
            AND lecturer_subjects.lecturer_id = ?
            LIMIT 1
        ", [
            $id,
            $lecturer->id,
        ]);

        if (!$schedule) {
            return redirect()
                ->route('dosen.reschedules.index')
                ->with('error', 'Jadwal tidak ditemukan atau bukan jadwal Anda.');
        }

        return view('dosen.reschedules.edit', [
            'loginUser' => $loginUser,
            'lecturer' => $lecturer,
            'schedule' => $schedule,
        ]);
    }

    public function update(Request $request, $id)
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

        $request->validate([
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

        $schedule = DB::selectOne("
            SELECT
                schedules.id,
                schedules.class_id,
                schedules.lecturer_subject_id,
                lecturer_subjects.lecturer_id
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            WHERE schedules.id = ?
            AND lecturer_subjects.lecturer_id = ?
            LIMIT 1
        ", [
            $id,
            $lecturer->id,
        ]);

        if (!$schedule) {
            return redirect()
                ->route('dosen.reschedules.index')
                ->with('error', 'Jadwal tidak ditemukan atau bukan jadwal Anda.');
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
            $schedule->class_id,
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
            $lecturer->id,
            $request->day,
            $request->start_time,
            $request->end_time,
        ]);

        if ($lecturerScheduleConflict) {
            return back()
                ->withErrors(['start_time' => 'Jadwal bentrok dengan jadwal mengajar Anda yang lain.'])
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
                day = ?,
                start_time = ?,
                end_time = ?,
                room = ?,
                updated_at = NOW()
            WHERE id = ?
        ", [
            $request->day,
            $request->start_time,
            $request->end_time,
            $room,
            $id,
        ]);

        return redirect()
            ->route('dosen.reschedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }
}