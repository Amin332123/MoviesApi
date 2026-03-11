<?php

namespace App\Http\Controllers\API;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'

        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        
        
        return response()->json(['message' => 'User registered successfully'], 201);
    }

        public function login(Request $request)
        {
            $validated = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);
          
            $user = User::where('email', $validated['email'])->first();
    
            if (!$user || !Hash::check($validated['password'] , $user->password)) {
                return response()->json(['message' => 'Email or password is wrong '], 401);
            }

            $token = $user->createToken('API Token')->plainTextToken;

            return response()->json(['message' => 'User Log in successfully', 'token' => $token]);

        }


    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);

    }

    public function userinfo() {
        $user = Auth::user();
        return response()->json(['user' => $user], 200);
    }
}
