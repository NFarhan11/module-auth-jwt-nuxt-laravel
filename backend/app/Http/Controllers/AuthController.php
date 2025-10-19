<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = $this->authService->register($request->only('name', 'email', 'password'));
        $token = $this->authService->generateToken($user);

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'user' => $user,
        ])->cookie('token', $token, 60, '/', null, false, true, false, 'Strict');
    }

    /**
     * Authenticate a user and return a token
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $token = $this->authService->login($request->only('email', 'password'));

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged in successfully',
        ])->cookie('token', $token, 60, '/', null, false, true, false, 'Strict');
    }

    /**
     * Get the authenticated user
     */
    public function me(): JsonResponse
    {
        $user = $this->authService->getAuthenticatedUser();

        return response()->json([
            'success' => true,
            'user' => $user,
        ]);
    }

    /**
     * Refresh the JWT token
     */
    public function refresh(): JsonResponse
    {
        $token = $this->authService->refreshToken();

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed successfully',
        ])->cookie('token', $token, 60, '/', null, false, true, false, 'Strict');
    }

    /**
     * Logout the user
     */
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ])->cookie('token', '', -1);
    }
}

