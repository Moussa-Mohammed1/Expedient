<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show(string $profile): JsonResponse
    {
        $user = User::with(['role', 'coach.specialities'])->findOrFail($profile);

        return response()->json([
            'profileUser' => $user,
        ]);
    }

    public function edit(Request $request, string $profile): JsonResponse
    {
        $user = User::with(['role', 'coach.specialities'])->findOrFail($profile);

        if ((int) $request->user()->id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $allSpecialities = Speciality::query()->orderBy('title')->get(['id', 'title']);

        return response()->json([
            'profileUser' => $user,
            'allSpecialities' => $allSpecialities,
        ]);
    }

    public function update(UpdateProfileRequest $request, string $profile): JsonResponse
    {
        $user = User::with('coach.specialities')->findOrFail($profile);

        if ((int) $request->user()->id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validated();

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists('users/profiles/' . $user->avatar)) {
                Storage::disk('public')->delete('users/profiles/' . $user->avatar);
            }

            $avatarFile = $request->file('avatar');
            $avatarName = Str::uuid() . '.' . $avatarFile->getClientOriginalExtension();
            $avatarFile->storeAs('users/profiles', $avatarName, 'public');
            $validated['avatar'] = $avatarName;
        }

        if (!empty($validated['password']) && !Hash::check((string) $request->input('current_password'), $user->password)) {
            return response()->json([
                'message' => 'The current password is incorrect.',
                'errors' => [
                    'current_password' => ['The current password is incorrect.'],
                ],
            ], 422);
        }

        $specialityIds = array_values(array_unique(array_map('intval', $validated['speciality_ids'] ?? [])));
        unset($validated['speciality_ids'], $validated['current_password']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        $this->syncCoachSpecialities($user, $specialityIds);

        $user->load(['role', 'coach.latestVerification', 'coach.specialities']);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'profileUser' => $user,
        ]);
    }

    public function destroy(Request $request, string $profile): JsonResponse
    {
        $user = User::findOrFail($profile);

        if ((int) $request->user()->id !== (int) $user->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($user->avatar && Storage::disk('public')->exists('users/profiles/' . $user->avatar)) {
            Storage::disk('public')->delete('users/profiles/' . $user->avatar);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'message' => 'Your account has been permanently deleted.',
        ]);
    }

    private function syncCoachSpecialities(User $user, array $specialityIds): void
    {
        if (! $user->coach) {
            return;
        }

        $existingPivot = $user->coach->specialities
            ->mapWithKeys(function ($speciality) {
                return [
                    $speciality->id => [
                        'level' => $speciality->pivot->level,
                        'experienceYears' => $speciality->pivot->experienceYears,
                    ],
                ];
            })
            ->all();

        $syncPayload = [];
        foreach ($specialityIds as $specialityId) {
            $syncPayload[$specialityId] = $existingPivot[$specialityId] ?? [
                'level' => 'beginner',
                'experienceYears' => 1,
            ];
        }

        $user->coach->specialities()->sync($syncPayload);
    }
}
