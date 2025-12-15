<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * REGISTER
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // ⛔ JANGAN Hash::make (sudah otomatis hashed)
            'role'     => 'user',
        ]);

        return response()->json([
            'message' => 'Registrasi berhasil',
            'user'    => $user,
        ], 200);
    }

    /**
     * LOGIN
     */
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        return response()->json([
            'message' => 'Login berhasil',
            'user'    => $user,
        ], 200);
    }

    /**
     * UPDATE PROFILE (NAMA + EMAIL)
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $request->user_id,
        ]);

        $user = User::find($request->user_id);
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user'    => $user,
        ], 200);
    }

    /**
     * UPDATE PASSWORD
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'current_password' => 'required',
            'new_password'     => 'required|min:6',
        ]);

        $user = User::find($request->user_id);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Password lama salah'], 400);
        }

        // ⛔ TANPA Hash::make — hashing otomatis dari model User
        $user->password = $request->new_password;
        $user->save();

        return response()->json(['message' => 'Password berhasil diperbarui'], 200);
    }

    /**
     * UPLOAD AVATAR (FOTO PROFIL)
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'avatar'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('avatar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/avatars', $filename);

        $user = User::find($request->user_id);
        $user->avatar = 'avatars/' . $filename;
        $user->save();

        return response()->json([
            'message' => 'Foto profil berhasil diperbarui',
            'user'    => $user,
        ], 200);
    }
}
