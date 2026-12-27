<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $customer = Customer::where('email', $request->email)->first();

        if (! $customer || ! Hash::check($request->password, $customer->password)) {
            return response()->json([
                'success' => false,
                'message' => 'ایمیل یا رمز عبور اشتباه است',
                'errors' => (object) [],
            ], 401);
        }

        $token = $customer->createToken('api-tokenn')->plainTextToken;

        return response()->json([
            'success' => 'true',
            'message' => 'ورود موفق',
            'data' => ['token' => $token],
        ]);

    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'success' => 'true',
            'data' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ],
        ]);
    }

    public function register(RegisterRequest $request)
{
    $customer = Customer::create([
        'name' => $request->validated('name'),
        'email' => $request->validated('email'),
        'password' => $request->validated('password'),
        'phone' => $request->validated('phone'),
        'address' => $request->validated('address'),
        'role' => 'user',
    ]);

    $token = $customer->createToken('api-token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'ثبت نام موفق',
        'data' => [
            'customer' => $customer,
            'token' => $token,
        ],
    ], 201);
}
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'خروج موفق',
        ]);
    }
}
