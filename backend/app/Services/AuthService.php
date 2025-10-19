<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    /**
     * Register a new user
     */
    public function register(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Attempt to authenticate a user and return a token
     */
    public function login(array $credentials): ?string
    {
        if (!$token = auth()->attempt($credentials)) {
            return null;
        }

        return $token;
    }

    /**
     * Generate a new JWT token for a user
     */
    public function generateToken(User $user): string
    {
        return JWTAuth::fromUser($user);
    }

    /**
     * Refresh the JWT token
     */
    public function refreshToken(): string
    {
        return auth()->refresh();
    }

    /**
     * Invalidate the JWT token
     */
    public function logout(): void
    {
        auth()->logout();
    }

    /**
     * Get the authenticated user
     */
    public function getAuthenticatedUser(): ?User
    {
        return auth()->user();
    }
}

