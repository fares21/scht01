<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = DB::table('users')->where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password_hash)) {
            throw ValidationException::withMessages(['email' => ['Invalid credentials']]);
        }

        $ttl = (int)env('JWT_TTL_MIN', 60);
        $token = JWT::encode([
            'sub' => $user->id,
            'role' => $user->role,
            'iat' => time(),
            'exp' => time() + $ttl * 60
        ], env('JWT_SECRET'), 'HS256');

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role
            ]
        ]);
    }

    public function botToken(Request $request)
    {
        // اختياري: التحقق من مفتاح مشترك X-BOT-KEY
        $exp = time() + 30 * 60;
        $token = JWT::encode([
            'sub' => 'telegram-bot',
            'iat' => time(),
            'exp' => $exp
        ], env('JWT_SECRET'), 'HS256');

        return response()->json(['token' => $token, 'exp' => $exp]);
    }
}
