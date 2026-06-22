<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password) || $user->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }

        $token = JWTAuth::fromUser($user);
        $user->update(['last_login_at' => now()]);

        return response()->json([
            'success' => true,
            'data' => [
                'access_token' => $token,
                'token_type'   => 'bearer',
                'expires_in'   => config('jwt.ttl') * 60,
                'user'         => $user->load('gym', 'branch'),
                'roles'        => $user->getRoleNames(),
                'permissions'  => $user->getAllPermissions()->pluck('name'),
            ],
        ]);
    }

    public function me(Request $r)
    {
        $user = $r->user();
        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user->load('gym', 'branch'),
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name'),
            ],
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'success' => true,
            'data' => ['access_token' => JWTAuth::refresh(), 'token_type' => 'bearer'],
        ]);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());
        return response()->json(['success' => true, 'message' => 'Logged out']);
    }
}
