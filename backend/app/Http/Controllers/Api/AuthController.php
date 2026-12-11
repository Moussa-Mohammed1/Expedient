<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\Coach;
use App\Models\Role;
use App\Models\SuspendedUser;
use App\Models\Trainee;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $email = trim(strtolower($validated['email']));

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'The provided credentials do not match our records.',
                'errors' => [
                    'email' => ['The provided credentials do not match our records.'],
                ],
            ], 422);
        }

        if ($user->isAdmin()) {
            Coach::firstOrCreate(['user_id' => $user->id]);
        }

        $token = $user->createToken('spa')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $this->serializeUser($user),
            ...$this->suspensionPayload($user),
        ]);
    }

    public function register(RegisterUserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ($request->boolean('isCoach')) {
            $roleId = Role::where('title', 'coach')->value('id');
        } else {
            $roleId = $validated['role_id'] ?? Role::where('title', 'trainee')->value('id');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'role_id' => $roleId,
            'localisation' => $validated['localisation'] ?? null,
            'avatar' => $validated['avatar'] ?? null,
            'password' => $validated['password'],
        ]);

        match ($user->role?->title) {
            'trainee' => Trainee::create(['user_id' => $user->id]),
            'coach' => Coach::create(['user_id' => $user->id]),
            default => null,
        };

        $token = $user->createToken('spa')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $this->serializeUser($user),
            ...$this->suspensionPayload($user),
        ], 201);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'You have been logged out.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'user' => $this->serializeUser($user),
            ...$this->suspensionPayload($user),
        ]);
    }

    private function serializeUser(User $user): array
    {
        $user->loadMissing([
            'role:id,title',
            'coach.latestVerification',
            'coach.specialities',
        ]);

        return $user->toArray();
    }

    private function suspensionPayload(User $user): array
    {
        $suspension = SuspendedUser::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest('expires_at')
            ->first();

        return [
            'isSuspended' => $suspension !== null,
            'suspension' => $suspension,
        ];
    }
}
