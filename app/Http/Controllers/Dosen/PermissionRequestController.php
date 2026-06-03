<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionRequestController extends Controller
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

        $permissionRequests = DB::select("
            SELECT
                permission_requests.id,
                permission_requests.type,
                permission_requests.request_date,
                permission_requests.reason,
                permission_requests.file_path,
                permission_requests.status,
                permission_requests.review_note,
                permission_requests.reviewed_at,
                permission_requests.created_at,

                students.nim,
                student_user.name AS student_name,
                student_user.email AS student_email,
                classes.name AS class_name,

                subjects.name AS subject_name,
                subjects.code AS subject_code,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                schedules.room,

                reviewer_user.name AS reviewer_name
            FROM permission_requests
            JOIN students ON students.id = permission_requests.student_id
            JOIN users AS student_user ON student_user.id = students.user_id
            JOIN schedules ON schedules.id = permission_requests.schedule_id
            JOIN classes ON classes.id = schedules.class_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id

            LEFT JOIN lecturers AS reviewer_lecturers ON reviewer_lecturers.id = permission_requests.reviewed_by
            LEFT JOIN users AS reviewer_user ON reviewer_user.id = reviewer_lecturers.user_id

            WHERE lecturer_subjects.lecturer_id = ?
            ORDER BY
                FIELD(permission_requests.status, 'pending', 'approved', 'rejected'),
                permission_requests.created_at DESC
        ", [$lecturer->id]);

        return view('dosen.permissions.index', [
            'loginUser' => $loginUser,
            'lecturer' => $lecturer,
            'permissionRequests' => $permissionRequests,
        ]);
    }

    public function approve(Request $request, $id)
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
            'review_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $permissionRequest = DB::selectOne("
            SELECT 
                permission_requests.id,
                permission_requests.student_id,
                permission_requests.schedule_id,
                permission_requests.type,
                permission_requests.request_date
            FROM permission_requests
            JOIN schedules ON schedules.id = permission_requests.schedule_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            WHERE permission_requests.id = ?
            AND lecturer_subjects.lecturer_id = ?
            LIMIT 1
        ", [
            $id,
            $lecturer->id,
        ]);

        if (!$permissionRequest) {
            return redirect()
                ->route('dosen.permissions.index')
                ->with('error', 'Pengajuan tidak ditemukan atau bukan jadwal Anda.');
        }

        DB::update("
            UPDATE permission_requests
            SET
                status = 'approved',
                reviewed_by = ?,
                review_note = ?,
                reviewed_at = NOW(),
                updated_at = NOW()
            WHERE id = ?
        ", [
            $lecturer->id,
            $request->review_note,
            $id,
        ]);

        $attendanceSession = DB::selectOne("
            SELECT id
            FROM attendance_sessions
            WHERE schedule_id = ?
            AND meeting_date = ?
            ORDER BY id DESC
            LIMIT 1
        ", [
            $permissionRequest->schedule_id,
            $permissionRequest->request_date,
        ]);

        if ($attendanceSession) {
            $existingAttendance = DB::selectOne("
                SELECT id, status
                FROM attendances
                WHERE attendance_session_id = ?
                AND student_id = ?
                LIMIT 1
            ", [
                $attendanceSession->id,
                $permissionRequest->student_id,
            ]);

            if ($existingAttendance) {
                if ($existingAttendance->status !== 'hadir') {
                    DB::update("
                        UPDATE attendances
                        SET 
                            status = ?,
                            updated_at = NOW()
                        WHERE id = ?
                    ", [
                        $permissionRequest->type,
                        $existingAttendance->id,
                    ]);
                }
            } else {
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
                    VALUES (?, ?, ?, NOW(), NULL, 'Surat izin/sakit disetujui dosen', NOW(), NOW())
                ", [
                    $attendanceSession->id,
                    $permissionRequest->student_id,
                    $permissionRequest->type,
                ]);
            }

            return redirect()
                ->route('dosen.permissions.index')
                ->with('success', 'Pengajuan diterima dan status absensi mahasiswa berhasil dicatat sebagai ' . $permissionRequest->type . '.');
        }

        return redirect()
            ->route('dosen.permissions.index')
            ->with('success', 'Pengajuan diterima. Namun belum ada sesi absensi pada tanggal tersebut, jadi belum masuk ke tabel absensi.');
    }

    public function reject(Request $request, $id)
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
            'review_note' => ['required', 'string', 'max:1000'],
        ]);

        $permissionRequest = DB::selectOne("
            SELECT permission_requests.id
            FROM permission_requests
            JOIN schedules ON schedules.id = permission_requests.schedule_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            WHERE permission_requests.id = ?
            AND lecturer_subjects.lecturer_id = ?
            LIMIT 1
        ", [
            $id,
            $lecturer->id,
        ]);

        if (!$permissionRequest) {
            return redirect()
                ->route('dosen.permissions.index')
                ->with('error', 'Pengajuan tidak ditemukan atau bukan jadwal Anda.');
        }

        DB::update("
            UPDATE permission_requests
            SET
                status = 'rejected',
                reviewed_by = ?,
                review_note = ?,
                reviewed_at = NOW(),
                updated_at = NOW()
            WHERE id = ?
        ", [
            $lecturer->id,
            $request->review_note,
            $id,
        ]);

        return redirect()
            ->route('dosen.permissions.index')
            ->with('success', 'Pengajuan izin/sakit berhasil ditolak.');
    }
}