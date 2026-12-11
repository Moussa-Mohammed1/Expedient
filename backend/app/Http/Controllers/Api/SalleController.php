<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userLocation = $request->user()?->localisation;

        if (blank($userLocation)) {
            return response()->json([
                'requiresLocalisation' => true,
                'salles' => [],
                'userLocation' => $userLocation,
            ]);
        }

        $salles = Salle::with(['coach.user', 'sport', 'galleries'])
            ->when($userLocation, function ($query) use ($userLocation) {
                $userLocal = strtolower(trim($userLocation));
                $words = array_filter(explode(' ', $userLocal));

                $query->when($words, function ($query) use ($words) {
                    $query->where(function ($q) use ($words) {
                        foreach ($words as $word) {
                            $q->orWhereRaw('LOWER(city) LIKE ?', ["%$word%"]);
                        }
                    });
                });
            })
            ->latest()
            ->get();

        return response()->json([
            'requiresLocalisation' => false,
            'salles' => $salles,
            'userLocation' => $userLocation,
        ]);
    }

    public function show(Request $request, Salle $salle): JsonResponse
    {
        $salle->load([
            'coach.user',
            'sport',
            'galleries',
            'horaires',
            'services',
            'equipments',
        ]);

        $reviews = $salle->reviews()
            ->where('isApproved', true)
            ->with(['user:id,name,avatar,role_id', 'user.role:id,title'])
            ->latest()
            ->paginate(5);

        $user = $request->user();
        $isFavoris = $user
            ? $user->favoriteSalles()->where('salles.id', $salle->id)->exists()
            : false;
        $canUpdate = (int) ($user?->coach?->id ?? 0) === (int) $salle->coach_id;

        $salleData = $salle->toArray();
        $salleData['is_favoris'] = $isFavoris;
        $salleData['can_update'] = $canUpdate;

        return response()->json([
            'salle' => $salleData,
            'reviews' => $reviews,
        ]);
    }

    public function storeReview(Request $request, Salle $salle): JsonResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:255'],
        ]);

        $review = $salle->reviews()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        $review->load(['user:id,name,avatar,role_id', 'user.role:id,title']);

        return response()->json([
            'message' => 'Your review was posted successfully.',
            'review' => $review,
        ], 201);
    }

    public function favorites(Request $request): JsonResponse
    {
        $favoriteSalles = $request->user()
            ->favoriteSalles()
            ->with([
                'sport:id,title',
                'coach.user:id,name',
                'galleries:id,salle_id,content',
            ])
            ->latest('favorites.created_at')
            ->get();

        return response()->json([
            'favoriteSalles' => $favoriteSalles,
            'favoriteCount' => $favoriteSalles->count(),
        ]);
    }

    public function addFavorite(Request $request, Salle $salle): JsonResponse
    {
        $request->user()->favoriteSalles()->syncWithoutDetaching([$salle->id]);

        return response()->json([
            'message' => 'Salle added to favorites.',
            'is_favoris' => true,
        ]);
    }

    public function removeFavorite(Request $request, Salle $salle): JsonResponse
    {
        $request->user()->favoriteSalles()->detach($salle->id);

        return response()->json([
            'message' => 'Salle removed from favorites.',
            'is_favoris' => false,
        ]);
    }
}
