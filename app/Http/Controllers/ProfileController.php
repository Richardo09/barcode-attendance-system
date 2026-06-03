<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    private function ensureLogin()
    {
        if (!session()->has('user')) {
            return redirect()->route('login');
        }

        return null;
    }

    public function edit()
    {
        $redirect = $this->ensureLogin();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');

        $user = DB::selectOne("
            SELECT 
                id,
                name,
                email,
                role,
                profile_photo,
                password
            FROM users
            WHERE id = ?
            LIMIT 1
        ", [$loginUser['id']]);

        if (!$user) {
            session()->forget('user');

            return redirect()
                ->route('login')
                ->with('error', 'User tidak ditemukan. Silakan login ulang.');
        }

        return view('profile.edit', [
            'loginUser' => $loginUser,
            'user' => $user,
        ]);
    }

    public function updatePassword(Request $request)
    {
        $redirect = $this->ensureLogin();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');

        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6'],
            'new_password_confirmation' => ['required', 'same:new_password'],
        ]);

        $user = DB::selectOne("
            SELECT 
                id,
                name,
                email,
                role,
                profile_photo,
                password
            FROM users
            WHERE id = ?
            LIMIT 1
        ", [$loginUser['id']]);

        if (!$user) {
            session()->forget('user');

            return redirect()
                ->route('login')
                ->with('error', 'User tidak ditemukan. Silakan login ulang.');
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->withInput();
        }

        $newPasswordHash = Hash::make($request->new_password);

        DB::update("
            UPDATE users
            SET 
                password = ?,
                updated_at = NOW()
            WHERE id = ?
        ", [
            $newPasswordHash,
            $user->id,
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }

    public function updatePhoto(Request $request)
    {
        $redirect = $this->ensureLogin();

        if ($redirect) {
            return $redirect;
        }

        $loginUser = session('user');

        $request->validate([
            'photo_data' => ['required', 'string'],
        ]);

        $user = DB::selectOne("
            SELECT 
                id,
                name,
                email,
                role,
                profile_photo
            FROM users
            WHERE id = ?
            LIMIT 1
        ", [$loginUser['id']]);

        if (!$user) {
            session()->forget('user');

            return redirect()
                ->route('login')
                ->with('error', 'User tidak ditemukan. Silakan login ulang.');
        }

        $photoData = $request->photo_data;

        if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/', $photoData, $matches)) {
            return back()
                ->withErrors(['photo_data' => 'Foto profil tidak valid. Silakan ambil foto ulang.']);
        }

        $extension = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];

        $base64Image = preg_replace('/^data:image\/(jpeg|jpg|png|webp);base64,/', '', $photoData);
        $imageBinary = base64_decode($base64Image, true);

        if (!$imageBinary) {
            return back()
                ->withErrors(['photo_data' => 'Foto profil gagal diproses. Silakan ambil foto ulang.']);
        }

        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        $fileName = 'profile_photos/user_' . $user->id . '_' . time() . '.' . $extension;

        Storage::disk('public')->put($fileName, $imageBinary);

        DB::update("
            UPDATE users
            SET 
                profile_photo = ?,
                updated_at = NOW()
            WHERE id = ?
        ", [
            $fileName,
            $user->id,
        ]);

        session([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'profile_photo' => $fileName,
            ]
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }
}