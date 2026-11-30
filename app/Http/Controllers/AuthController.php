<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login tunggal berbasis NISN/NIP dengan pengalihan otomatis berdasarkan role di database.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'nisn_nip' => 'required|string|max:30',
            'password' => 'required|string',
        ], [
            'nisn_nip.required' => 'NISN atau NIP wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('nisn_nip', trim($validated['nisn_nip']))->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'NISN/NIP atau password salah.',
            ], 401);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'nisn_nip' => $user->nisn_nip,
                'role' => $user->role,
                'kelas' => $user->kelas,
                'email' => $user->email,
            ],
            'redirect_dashboard' => $user->role,
            'csrf_token' => csrf_token(),
        ]);
    }

    /**
     * Ambil data pengguna yang sedang login.
     */
    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Belum terautentikasi.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'nisn_nip' => $user->nisn_nip,
                'role' => $user->role,
                'kelas' => $user->kelas,
                'email' => $user->email,
            ],
        ]);
    }

    /**
     * Logout pengguna dan reset sesi.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil.',
            'csrf_token' => csrf_token(),
        ]);
    }

    /**
     * Daftar pengguna untuk panel Admin.
     */
    public function users(Request $request)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang dapat mengakses daftar pengguna.',
            ], 403);
        }

        $query = User::select(['id', 'name', 'nisn_nip', 'role', 'kelas', 'email']);

        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }

        return response()->json([
            'success' => true,
            'data' => $query->orderBy('role')->orderBy('name')->get(),
        ]);
    }
}
