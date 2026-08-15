<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\User\UpdateEmailRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\MessageResource;
use App\Http\Resources\UserResource;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = $user->createToken('api')->plainTextToken;

        return (new AuthResource([
            'user'  => $user,
            'token' => $token,
        ]))
            ->additional(['message' => __('messages.registered')])
            ->response()
            ->setStatusCode(201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        if (! Auth::attempt($credentials)) {
            return (new MessageResource(__('messages.invalid_credentials')))
                ->response()
                ->setStatusCode(401);
        }

        $user  = Auth::user();
        $token = $user->createToken('api')->plainTextToken;

        return (new AuthResource([
            'user'  => $user,
            'token' => $token,
        ]))
            ->additional(['message' => __('messages.logged_in')])
            ->response();
    }

    public function updateEmail(UpdateEmailRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return (new MessageResource(__('messages.email_locked')))
                ->response()
                ->setStatusCode(403);
        }

        $user->update([
            'email'             => $request->validated('email'),
            'email_verified_at' => null,
        ]);

        EmailVerificationCode::where('user_id', $user->id)
            ->whereNull('verified_at')
            ->delete();

        return (new UserResource($user->fresh()))
            ->additional(['message' => __('messages.email_updated')])
            ->response();
    }

    public function logout(Request $request): MessageResource
    {
        $request->user()->currentAccessToken()->delete();

        return new MessageResource(__('messages.logged_out'));
    }

    public function profile(Request $request): UserResource
    {
        return new UserResource($request->user());
    }
}