<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PermissionRequestController extends Controller
{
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

    private function getLoginStudent()
    {
        $loginUser = session('user');

        return DB::selectOne("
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
    }

    public function index()
    {
        $redirect = $this->ensureMahasiswa();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');
        $student = $this->getLoginStudent();

        if (!$student) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $schedules = DB::select("
            SELECT
                schedules.id,
                subjects.name AS subject_name,
                subjects.code AS subject_code,
                lecturer_user.name AS lecturer_name,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                schedules.room
            FROM schedules
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users AS lecturer_user ON lecturer_user.id = lecturers.user_id
            WHERE schedules.class_id = ?
            AND schedules.is_active = 1
            ORDER BY
                FIELD(schedules.day, 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'),
                schedules.start_time ASC,
                subjects.name ASC
        ", [$student->class_id]);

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
                subjects.name AS subject_name,
                subjects.code AS subject_code,
                lecturer_user.name AS lecturer_name,
                schedules.day,
                schedules.start_time,
                schedules.end_time,
                reviewer_user.name AS reviewer_name
            FROM permission_requests
            JOIN schedules ON schedules.id = permission_requests.schedule_id
            JOIN lecturer_subjects ON lecturer_subjects.id = schedules.lecturer_subject_id
            JOIN subjects ON subjects.id = lecturer_subjects.subject_id
            JOIN lecturers ON lecturers.id = lecturer_subjects.lecturer_id
            JOIN users AS lecturer_user ON lecturer_user.id = lecturers.user_id
            LEFT JOIN lecturers AS reviewer_lecturers ON reviewer_lecturers.id = permission_requests.reviewed_by
            LEFT JOIN users AS reviewer_user ON reviewer_user.id = reviewer_lecturers.user_id
            WHERE permission_requests.student_id = ?
            ORDER BY permission_requests.created_at DESC
        ", [$student->id]);

        return view('mahasiswa.permissions.index', [
            'loginUser' => $loginUser,
            'student' => $student,
            'schedules' => $schedules,
            'permissionRequests' => $permissionRequests,
        ]);
    }

    public function store(Request $request)
    {
        $redirect = $this->ensureMahasiswa();

        if ($redirect) {
            return $redirect;
        }

        $student = $this->getLoginStudent();

        if (!$student) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $request->validate([
            'schedule_id' => ['required', 'integer'],
            'type' => ['required', 'in:izin,sakit'],
            'request_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:1000'],
            'photo_data' => ['required', 'string'],
        ]);

        $schedule = DB::selectOne("
            SELECT
                schedules.id,
                schedules.class_id
            FROM schedules
            WHERE schedules.id = ?
            AND schedules.class_id = ?
            AND schedules.is_active = 1
            LIMIT 1
        ", [
            $request->schedule_id,
            $student->class_id,
        ]);

        if (!$schedule) {
            return back()
                ->withErrors(['schedule_id' => 'Jadwal tidak ditemukan atau bukan jadwal kelas Anda.'])
                ->withInput();
        }

        $existingRequest = DB::selectOne("
            SELECT id
            FROM permission_requests
            WHERE student_id = ?
            AND schedule_id = ?
            AND request_date = ?
            AND status IN ('pending', 'approved')
            LIMIT 1
        ", [
            $student->id,
            $request->schedule_id,
            $request->request_date,
        ]);

        if ($existingRequest) {
            return back()
                ->withErrors(['request_date' => 'Anda sudah mengajukan izin/sakit untuk jadwal dan tanggal tersebut.'])
                ->withInput();
        }

        $photoData = $request->photo_data;

        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $photoData, $matches)) {
            return back()
                ->withErrors(['photo_data' => 'Foto surat tidak valid. Silakan ambil foto ulang.'])
                ->withInput();
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
        $base64Image = preg_replace('/^data:image\/(jpeg|jpg|png|webp);base64,/', '', $photoData);
        $imageBinary = base64_decode($base64Image, true);

        if (!$imageBinary) {
            return back()
                ->withErrors(['photo_data' => 'Foto surat gagal diproses. Silakan ambil foto ulang.'])
                ->withInput();
        }

        $fileName = 'permission_letters/surat_' . $student->id . '_' . time() . '.' . $extension;

        Storage::disk('public')->put($fileName, $imageBinary);

        DB::insert("
            INSERT INTO permission_requests
            (
                student_id,
                schedule_id,
                type,
                request_date,
                reason,
                file_path,
                status,
                created_at,
                updated_at
            )
            VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW(), NOW())
        ", [
            $student->id,
            $request->schedule_id,
            $request->type,
            $request->request_date,
            $request->reason,
            $fileName,
        ]);

        return redirect()
            ->route('mahasiswa.permissions.index')
            ->with('success', 'Surat izin/sakit berhasil dikirim dan menunggu validasi dosen.');
    }
}