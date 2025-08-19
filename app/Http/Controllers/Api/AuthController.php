<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
public function login(Request $request)
{
    try {

         $validator = Validator::make($request->all(), [
            'type' => 'required|string|in:form_login,google_login,facebook_login,apple_login',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }
       $type = $request->input('type');

        switch ($type) {
            case 'form_login':
                $validator = Validator::make($request->all(), [
                    'email' => 'required|email',
                    'password' => 'required',
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $validator->errors()
                    ], 422);
                }
                return $this->formLogin($request);

            case 'google_login':
            case 'facebook_login':
            case 'apple_login':
                $validator = Validator::make($request->all(), [
                    'token' => 'required'
                ]);
                if ($validator->fails()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $validator->errors()
                    ], 422);
                }

                $provider = str_replace('_login', '', $type);
                return $this->socialLogin($request, $provider);

            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid login type.'
                ], 400);
        }

    } catch (\Exception $e) {
        Log::error('Login failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong during login',
            'error' => $e->getMessage()
        ], 500);
    }
}

protected function formLogin(Request $request)
{
    try {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'token' => $token,
                    'user' => $user
                ]
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password'
        ], 401);

    } catch (\Exception $e) {
        Log::error('Form login failed', [
            'error' => $e->getMessage(),
            'request' => $request->all()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong during login',
            'error' => $e->getMessage()
        ], 500);
    }
}


protected function socialLogin(Request $request, $provider)
{

      if ($validator->fails()) {
            $errorMessages = $validator->errors()->all();
            return response()->json([
                'authenticated' => true,
                'valid' => false,
                'mssg' => $errorMessages
            ]);
        }
    try {
        $socialUser = Socialite::driver($provider)->stateless()->userFromToken($request->token);

        $user = User::updateOrCreate(
            ['provider' => $provider, 'provider_id' => $socialUser->getId()],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'email' => $socialUser->getEmail(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
            ]
        );

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['token' => $token, 'user' => $user]);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Authentication failed', 'message' => $e->getMessage()], 401);
    }
}

public function register(Request $request)
{
    try {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 201);

    } catch (\Exception $e) {
        Log::error('User registration failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);


        return response()->json([
            'success' => false,
            'message' => 'Something went wrong during registration',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Logged out successfully',
    ]);
}
}
