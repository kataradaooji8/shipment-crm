<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'user'
        ]);

        $user->sendEmailVerificationNotification();

        return response()->json(['message' => 'Registered. Verify email.']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('api-token');
        $plain = $token->plainTextToken;

        // set expiry (2 hours)
        $tokenModel = $user->tokens()->latest()->first();
        $tokenModel->expires_at = now()->addHours(2);
        $tokenModel->refresh_token = Str::random(60);
        $tokenModel->save();

        return response()->json([
            'token' => $plain,
            'refresh_token' => $tokenModel->refresh_token,
            'expires_at' => $tokenModel->expires_at
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function refresh(Request $request)
    {
        $request->validate(['refresh_token' => 'required']);

        $token = PersonalAccessToken::where('refresh_token', $request->refresh_token)->first();

        if (!$token) {
            return response()->json(['error' => 'Invalid refresh token'], 401);
        }

        $user = $token->tokenable;

        $token->delete();

        $new = $user->createToken('api-token')->plainTextToken;

        return response()->json(['token' => $new]);
    }
}
