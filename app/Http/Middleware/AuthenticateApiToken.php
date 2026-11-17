<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    /**
     * Handle an incoming request for Customer REST API.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token otentikasi tidak ditemukan. Sertakan header Authorization: Bearer <token>.',
            ], 401);
        }

        $user = User::where('api_token', $token)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token otentikasi tidak valid atau telah kedaluwarsa. Silakan login ulang.',
            ], 401);
        }

        // Set objek user pada attributes request
        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
