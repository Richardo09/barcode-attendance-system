<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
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

        $users = DB::select("
            SELECT 
                id,
                name,
                email,
                role,
                photo,
                created_at
            FROM users
            ORDER BY 
                FIELD(role, 'admin', 'dosen', 'mahasiswa', 'orang_tua'),
                name ASC
        ");

        return view('admin.users.index', [
            'loginUser' => session('user'),
            'users' => $users,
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

        return view('admin.users.create', [
            'loginUser' => session('user'),
            'classes' => $classes,
        ]);
    }

    public function store(Request $request)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,dosen,mahasiswa'],

            'nim' => ['nullable', 'string', 'max:30'],
            'class_id' => ['nullable', 'integer'],

            'parent_name' => ['nullable', 'string', 'max:100'],
            'parent_email' => ['nullable', 'email', 'max:100'],
            'parent_password' => ['nullable', 'string', 'min:6'],

            'nidn' => ['nullable', 'string', 'max:30'],
        ]);

        $existingUser = DB::selectOne("
            SELECT id
            FROM users
            WHERE email = ?
            LIMIT 1
        ", [$request->email]);

        if ($existingUser) {
            return back()
                ->withErrors(['email' => 'Email mahasiswa/dosen/admin sudah digunakan.'])
                ->withInput();
        }

        if ($request->role === 'mahasiswa') {
            if (!$request->nim || !$request->class_id) {
                return back()
                    ->withErrors(['nim' => 'NIM dan kelas wajib diisi untuk mahasiswa.'])
                    ->withInput();
            }

            if (!$request->parent_name || !$request->parent_email || !$request->parent_password) {
                return back()
                    ->withErrors(['parent_name' => 'Nama, email, dan password orang tua wajib diisi untuk mahasiswa.'])
                    ->withInput();
            }

            $existingNim = DB::selectOne("
                SELECT id
                FROM students
                WHERE nim = ?
                LIMIT 1
            ", [$request->nim]);

            if ($existingNim) {
                return back()
                    ->withErrors(['nim' => 'NIM sudah digunakan.'])
                    ->withInput();
            }

            $existingParentEmail = DB::selectOne("
                SELECT id
                FROM users
                WHERE email = ?
                LIMIT 1
            ", [$request->parent_email]);

            if ($existingParentEmail) {
                return back()
                    ->withErrors(['parent_email' => 'Email orang tua sudah digunakan.'])
                    ->withInput();
            }

            if ($request->email === $request->parent_email) {
                return back()
                    ->withErrors(['parent_email' => 'Email mahasiswa dan email orang tua tidak boleh sama.'])
                    ->withInput();
            }
        }

        if ($request->role === 'dosen') {
            if (!$request->nidn) {
                return back()
                    ->withErrors(['nidn' => 'NIDN wajib diisi untuk dosen.'])
                    ->withInput();
            }

            $existingNidn = DB::selectOne("
                SELECT id
                FROM lecturers
                WHERE nidn = ?
                LIMIT 1
            ", [$request->nidn]);

            if ($existingNidn) {
                return back()
                    ->withErrors(['nidn' => 'NIDN sudah digunakan.'])
                    ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            if ($request->role === 'mahasiswa') {
                DB::insert("
                    INSERT INTO users (name, email, password, role, photo, created_at, updated_at)
                    VALUES (?, ?, ?, 'orang_tua', NULL, NOW(), NOW())
                ", [
                    $request->parent_name,
                    $request->parent_email,
                    Hash::make($request->parent_password),
                ]);

                $parentUserId = DB::getPdo()->lastInsertId();

                DB::insert("
                    INSERT INTO users (name, email, password, role, photo, created_at, updated_at)
                    VALUES (?, ?, ?, 'mahasiswa', NULL, NOW(), NOW())
                ", [
                    $request->name,
                    $request->email,
                    Hash::make($request->password),
                ]);

                $studentUserId = DB::getPdo()->lastInsertId();

                DB::insert("
                    INSERT INTO students (user_id, class_id, nim, parent_user_id, created_at, updated_at)
                    VALUES (?, ?, ?, ?, NOW(), NOW())
                ", [
                    $studentUserId,
                    $request->class_id,
                    $request->nim,
                    $parentUserId,
                ]);

                DB::commit();

                return redirect()
                    ->route('admin.users.index')
                    ->with('success', 'Mahasiswa dan orang tuanya berhasil ditambahkan.');
            }

            DB::insert("
                INSERT INTO users (name, email, password, role, photo, created_at, updated_at)
                VALUES (?, ?, ?, ?, NULL, NOW(), NOW())
            ", [
                $request->name,
                $request->email,
                Hash::make($request->password),
                $request->role,
            ]);

            $userId = DB::getPdo()->lastInsertId();

            if ($request->role === 'dosen') {
                DB::insert("
                    INSERT INTO lecturers (user_id, nidn, created_at, updated_at)
                    VALUES (?, ?, NOW(), NOW())
                ", [
                    $userId,
                    $request->nidn,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil ditambahkan.');
        } catch (\Exception $exception) {
            DB::rollBack();

            return back()
                ->withErrors(['error' => 'Gagal menambahkan user.'])
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $redirect = $this->ensureAdmin();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');

        if ((int) $id === (int) $loginUser['id']) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user = DB::selectOne("
            SELECT id, name, role
            FROM users
            WHERE id = ?
            LIMIT 1
        ", [$id]);

        if (!$user) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'User tidak ditemukan.');
        }

        DB::beginTransaction();

        try {
            if ($user->role === 'mahasiswa') {
                $student = DB::selectOne("
                    SELECT id, user_id, parent_user_id
                    FROM students
                    WHERE user_id = ?
                    LIMIT 1
                ", [$user->id]);

                if ($student) {
                    $parentUserId = $student->parent_user_id;

                    DB::delete("
                        DELETE FROM users
                        WHERE id = ?
                    ", [$student->user_id]);

                    if ($parentUserId) {
                        DB::delete("
                            DELETE FROM users
                            WHERE id = ?
                        ", [$parentUserId]);
                    }
                } else {
                    DB::delete("
                        DELETE FROM users
                        WHERE id = ?
                    ", [$user->id]);
                }

                DB::commit();

                return redirect()
                    ->route('admin.users.index')
                    ->with('success', 'Mahasiswa dan orang tuanya berhasil dihapus.');
            }

            if ($user->role === 'orang_tua') {
                $student = DB::selectOne("
                    SELECT id, user_id, parent_user_id
                    FROM students
                    WHERE parent_user_id = ?
                    LIMIT 1
                ", [$user->id]);

                if ($student) {
                    DB::delete("
                        DELETE FROM users
                        WHERE id = ?
                    ", [$student->user_id]);

                    DB::delete("
                        DELETE FROM users
                        WHERE id = ?
                    ", [$user->id]);
                } else {
                    DB::delete("
                        DELETE FROM users
                        WHERE id = ?
                    ", [$user->id]);
                }

                DB::commit();

                return redirect()
                    ->route('admin.users.index')
                    ->with('success', 'Orang tua dan mahasiswanya berhasil dihapus.');
            }

            DB::delete("
                DELETE FROM users
                WHERE id = ?
            ", [$user->id]);

            DB::commit();

            return redirect()
                ->route('admin.users.index')
                ->with('success', 'User berhasil dihapus.');
        } catch (\Exception $exception) {
            DB::rollBack();

            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Gagal menghapus user.');
        }
    }
}