<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerAuthController extends Controller
{
    /**
     * Registrasi Pelanggan Baru (Butir Wajib 12)
     * Validasi nomor telepon wajib unik, numerik, dan minimal 10 digit.
     */
    public function register(Request $request): JsonResponse
    {
        $phoneField = $request->has('phone_number') ? 'phone_number' : 'phone';

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            $phoneField => [
                'required',
                'regex:/^[0-9]+$/',
                'min:10',
                'max:15',
                'unique:users,phone'
            ],
            'password' => 'required|string|min:6',
        ], [
            "{$phoneField}.required" => "Nomor telepon wajib diisi.",
            "{$phoneField}.regex" => "Nomor telepon hanya boleh berisi angka (numerik).",
            "{$phoneField}.min" => "Nomor telepon harus memiliki panjang minimal 10 digit (Butir Wajib 12).",
            "{$phoneField}.unique" => "Nomor telepon ini sudah terdaftar.",
            'password.min' => "Password minimal 6 karakter.",
        ]);

        $phoneNumber = $request->input($phoneField);
        $apiToken = 'senja_' . Str::random(54);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $phoneNumber . '@pelanggan.senja.test',
            'phone' => $phoneNumber,
            'role' => 'pelanggan',
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
            'api_token' => $apiToken,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Registrasi akun pelanggan berhasil!',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'must_change_password' => $user->must_change_password,
                ],
                'token' => $apiToken,
            ],
        ], 201);
    }

    /**
     * Login Pelanggan (Butir Wajib 13)
     */
    public function login(Request $request): JsonResponse
    {
        $phoneField = $request->has('phone_number') ? 'phone_number' : 'phone';

        $request->validate([
            $phoneField => 'required|string',
            'password' => 'required|string',
        ]);

        $phoneNumber = $request->input($phoneField);

        $user = User::where('phone', $phoneNumber)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nomor telepon atau password salah.',
            ], 401);
        }

        if (!$user->isPelanggan()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akun ini bukan akun pelanggan. Silakan gunakan portal web kasir/manajer.',
            ], 403);
        }

        // Regenerasi api_token baru saat login
        $apiToken = 'senja_' . Str::random(54);
        $user->update(['api_token' => $apiToken]);

        $responsePayload = [
            'status' => 'success',
            'message' => 'Login berhasil!',
            'must_change_password' => (bool) $user->must_change_password,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'role' => $user->role,
                    'must_change_password' => (bool) $user->must_change_password,
                ],
                'token' => $apiToken,
            ],
        ];

        // Jika akun direset kasir (Butir Wajib 13)
        if ($user->must_change_password) {
            $responsePayload['status'] = 'warning';
            $responsePayload['message'] = 'Password akun Anda telah di-reset sementara oleh Kasir. Anda WAJIB mengubah password sebelum dapat membuat pesanan.';
        }

        return response()->json($responsePayload, 200);
    }

    /**
     * Ubah Password Wajib / Mandiri (Butir Wajib 13)
     */
    public function changePassword(Request $request): JsonResponse
    {
        $user = $request->attributes->get('auth_user');

        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6|different:old_password',
        ], [
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.different' => 'Password baru tidak boleh sama dengan password lama.',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Password lama tidak sesuai.',
            ], 422);
        }

        $newApiToken = 'senja_' . Str::random(54);

        $user->update([
            'password' => Hash::make($request->new_password),
            'must_change_password' => false,
            'api_token' => $newApiToken,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Password berhasil diperbarui! Status must_change_password telah dinonaktifkan. Anda sekarang dapat melakukan pemesanan.',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'must_change_password' => false,
                ],
                'token' => $newApiToken,
            ],
        ], 200);
    }

    /**
     * Data Profil Pengguna Saat Ini
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->attributes->get('auth_user');

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => $user->role,
                'must_change_password' => (bool) $user->must_change_password,
            ],
        ]);
    }
}
