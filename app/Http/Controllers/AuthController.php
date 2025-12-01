<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\AuthResource;
use App\Models\User;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }
    public function register(RegisterRequest $request)
    {
        $credentials = $request->validated();
        $user = User::create(["email" => $credentials["email"], "password" => Hash::make($credentials["password"])]);
        $token = auth()->login($user);
        return AuthResource::make($user)->additional(["token" => $token]);
    }
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $token = auth()->attempt($credentials);
        if (!$token) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $user = auth()->user();
        return AuthResource::make($user)->additional(["token" => $token]);
    }
    public function me()
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return AuthResource::make($user);
    }
    public function refresh()
    {
        $user = auth()->user();
        $token = auth()->refresh();
        return AuthResource::make($user)->additional(["token" => $token]);
    }
    public function logout()
    {
        $user = auth()->user();
        auth()->logout();
        return response()->json(["message" => "Successfully logged out"]);
    }
}
