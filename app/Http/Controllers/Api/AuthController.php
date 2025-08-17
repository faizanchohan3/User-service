<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class AuthController extends Controller
{
    public function register(RegisterUserRequest $request)
    {
        // 1. Data ko validate karna
        $validatedData = $request->validated();


        // 2. Naya user banana
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'socket_token' => Str::uuid(),  // 3. Password hash karna
        ]);
        // 4. User ke liye token banana
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. User aur token wapis bhejna
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ], 201); // 201 status code ka matlab hai "Created"
    }
    public function login(LoginRequest $request)
    {
        // 1. Data ko validate karna
       $validateData=$request->validated();
        // 2. Login attempt karna
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login details'
            ], 401); // 401 status code ka matlab hai "Unauthorized"
        }
\Log::info('kkkk');
        // 3. User get karna
        $user = User::where('email', $request['email'])->firstOrFail();

        // 4. Naya token banana
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Token wapis bhejna
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }


    public function logout(Request $request)
{
    // User ke current token ko database se delete kar dein
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Successfully logged out'
    ]);
}
}
