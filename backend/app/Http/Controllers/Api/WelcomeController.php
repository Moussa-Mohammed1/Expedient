<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Opinion;
use App\Models\Salle;
use App\Models\Sport;
use App\Models\SuspendedUser;
use App\Models\Trainee;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class WelcomeController extends Controller
{
    public function index(): JsonResponse
    {
        $activeAthletes = Trainee::where('isBanned', false)->count();
        $verifiedCoaches = Coach::where('hasBadge', true)->count();
        $gymsCount = Salle::count();
        $citiesCount = Salle::distinct('city')->count('city');
        $avgRatingDb = Opinion::avg('rate');
        $averageRating = $avgRatingDb ? number_format((float) $avgRatingDb, 1) : '0.0';
        $sports = Sport::count();
        $coaches = Coach::where('hasBadge', true)->count();

        $featuredCoaches = Coach::query()
            ->whereHas('user')
            ->with([
                'user:id,name,avatar',
                'specialities:id,title',
            ])
            ->withAvg(['opinions as approved_rating_avg' => function ($query) {
                $query->where('isApproved', true);
            }], 'rate')
            ->orderByDesc('hasBadge')
            ->orderByDesc('reputation_rate')
            ->orderByDesc('approved_rating_avg')
            ->take(3)
            ->get()
            ->map(function ($coach) {
                $computedRating = (float) ($coach->approved_rating_avg ?? $coach->reputation_rate ?? 0);
                $speciality = $coach->specialities->pluck('title')->filter()->take(2)->implode(' & ');

                return [
                    'id' => $coach->id,
                    'name' => $coach->user?->name ?? 'Coach',
                    'avatar' => $coach->user?->avatar,
                    'speciality' => $speciality !== '' ? $speciality : 'General Coaching',
                    'rating' => max(0, min(5, round($computedRating, 1))),
                    'hasBadge' => (bool) $coach->hasBadge,
                ];
            })
            ->values();

        return response()->json([
            'sports' => $sports,
            'coaches' => $coaches,
            'activeAthletes' => $activeAthletes,
            'verifiedCoaches' => $verifiedCoaches,
            'gymsCount' => $gymsCount,
            'citiesCount' => $citiesCount,
            'averageRating' => $averageRating,
            'featuredCoaches' => $featuredCoaches,
        ]);
    }

    public function suspended(User $user): JsonResponse
    {
        $suspension = SuspendedUser::query()
            ->active()
            ->where('user_id', $user->id)
            ->latest('expires_at')
            ->first();

        return response()->json([
            'user' => $user->only(['id', 'name', 'email', 'avatar']),
            'suspension' => $suspension,
        ]);
    }
}
