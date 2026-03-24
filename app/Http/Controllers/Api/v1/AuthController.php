<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use League\Config\Exception\ValidationException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // post /api/v1/auth/register
    public function register(Request $request): JsonResponse{
        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email',
            'password'=> 'required|string|min:8|confirmed',
        ]);

        $user = User::create($data);
        $token = $user->createToken('library_token')->planTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Registered successfully',
            'token'  => $token,
            'user'   => $user,
        ],201);
    }

    // post /api/v1/auth/login
    public function login(Request $request): JsonResponse{
        $request->validate([
            'email'  => 'required|email',
            'password'=> 'required',
        ]);

        $user = User::where('email',$request->email)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            throw ValidationException::withMessages([
                'email' => ['Invalid Credentials.'],
            ]);
        }
        // هذا التوكن يستخدمه المستخدم للوصول الي الي بي اي بشكل امن بعد تسجيل الدخول
        $token = $user->createToken('library_token')->plainTextToken;// اذا كانت البيانات صحيحة يتم انشاء اي بي اي توكن باستخدام laravel sanctum
        return response()->json([
            'status' => true,
            'message'=> 'Login successful',
            'token' => $token,
            'user' => $user,
        ]);
    }

    //post api/v1/auth/logout
    public function logout(Request $request): JsonResponse{
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => true,
            'message'=> 'Logged out'
        ]);
    }

    // get api/v1/auth/me
    public function me(Request $request): JsonResponse{
        return response()->json([
            'status' => true,
            'user'=> $request->user()
        ]);
    }
}
