<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\Salle;
use App\Models\Sport;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home(Request $request): JsonResponse
    {
        $user = $request->user();

        $userCommunity = $user->memberships()
            ->whereNull('left_at')
            ->latest()
            ->with('community:id,title,description,backgroundImage,localisation')
            ->first()?->community;

        $sports = Sport::query()
            ->select(['id', 'title', 'icon'])
            ->withCount('salles')
            ->orderBy('title')
            ->get();

        $recentSalles = Salle::query()
            ->when($user?->localisation, function ($query) use ($user) {
                $userLocal = strtolower(trim($user->localisation));
                $words = array_filter(explode(' ', $userLocal));

                $query->when($words, function ($query) use ($words) {
                    $query->where(function ($q) use ($words) {
                        foreach ($words as $word) {
                            $q->orWhereRaw('LOWER(city) LIKE ?', ["%$word%"]);
                        }
                    });
                });
            }, fn ($query) => $query->whereRaw('1 = 0'))
            ->latest()
            ->take(3)
            ->get(['id', 'name', 'city', 'background', 'created_at']);

        return response()->json([
            'sports' => $sports,
            'recentSalles' => $recentSalles,
            'userCommunity' => $userCommunity,
        ]);
    }

    public function explore(Request $request): JsonResponse
    {
        $query = strtolower(trim((string) $request->query('q', '')));
        $words = array_values(array_filter(explode(' ', $query), fn ($word) => $word !== ''));

        $coaches = $words === []
            ? collect()
            : User::query()
                ->whereHas('coach')
                ->with('coach.salles')
                ->searchWords($words)
                ->latest()
                ->get();

        $salles = $words === []
            ? collect()
            : Salle::query()
                ->searchWords($words)
                ->latest()
                ->get();

        $topCoaches = Coach::query()
            ->whereHas('user')
            ->with([
                'user:id,name,avatar,localisation',
                'specialities:id,title',
            ])
            ->withCount([
                'opinions as reviews_count' => fn ($q) => $q->where('isApproved', true),
            ])
            ->orderByDesc('hasBadge')
            ->orderByDesc('reputation_rate')
            ->take(8)
            ->get();

        $userLocal = $request->user()?->localisation ?? '';

        $localSalles = Salle::query()
            ->when($userLocal !== '', function ($q) use ($userLocal) {
                $q->whereRaw('LOWER(city) LIKE ?', ['%' . mb_strtolower(trim($userLocal)) . '%']);
            })
            ->latest()
            ->get();

        return response()->json([
            'query' => $query,
            'coaches' => $coaches,
            'salles' => $salles,
            'topCoaches' => $topCoaches,
            'localSalles' => $localSalles,
        ]);
    }
}
