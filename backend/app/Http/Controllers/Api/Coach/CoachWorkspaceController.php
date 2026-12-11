<?php

namespace App\Http\Controllers\Api\Coach;

use App\Http\Controllers\Controller;
use App\Http\Requests\Salle\StoreSalleRequest;
use App\Http\Requests\Salle\UpdateSalleRequest;
use App\Models\Equipment;
use App\Models\Gallery;
use App\Models\Horaire;
use App\Models\Opinion;
use App\Models\Salle;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\Sport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CoachWorkspaceController extends Controller
{
    public function sallesIndex(Request $request): JsonResponse
    {
        $coach = $request->user()?->coach()->with([
            'salles' => function ($query) {
                $query->with(['sport', 'galleries'])->latest();
            },
        ])->first();

        $salles = $coach?->salles ?? collect();

        return response()->json([
            'coach' => $coach,
            'salles' => $salles,
            'salleCount' => $salles->count(),
        ]);
    }

    public function sallesCreate(Request $request): JsonResponse
    {
        return response()->json([
            'coach' => $request->user()?->coach,
            'sports' => Sport::query()->orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function sallesStore(StoreSalleRequest $request): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach) {
            return response()->json(['message' => 'Coach profile not found.'], 403);
        }

        $validated = $request->validated();
        $validated['coach_id'] = $coach->id;

        $salle = Salle::create($validated);

        return response()->json([
            'message' => 'Salle created successfully.',
            'salle' => $salle,
        ], 201);
    }

    public function sallesEdit(Request $request, Salle $salle): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach || (int) $salle->coach_id !== (int) $coach->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $salle->load(['coach', 'sport', 'services', 'horaires', 'equipments', 'galleries']);

        return response()->json([
            'salle' => $salle,
            'sports' => Sport::query()->orderBy('title')->get(['id', 'title']),
            'services' => Service::query()->orderBy('title')->get(['id', 'title']),
            'equipments' => Equipment::query()->orderBy('name')->get(['id', 'name', 'image']),
        ]);
    }

    public function sallesUpdate(UpdateSalleRequest $request, Salle $salle): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach || (int) $salle->coach_id !== (int) $coach->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($request, $salle, $validated) {
            $salleData = [
                'name' => $validated['name'],
                'city' => $validated['city'],
                'tagline' => $validated['tagline'] ?? null,
                'description' => $validated['description'] ?? null,
                'sessionType' => $validated['sessionType'] ?? null,
                'sport_id' => $validated['sport_id'],
                'existenceYears' => $validated['existenceYears'] ?? null,
            ];

            if ($request->hasFile('logo')) {
                $salleData['logo'] = $request->file('logo')->store('salles/logos', 'public');
            }

            if ($request->hasFile('background')) {
                $salleData['background'] = $request->file('background')->store('salles/backgrounds', 'public');
            }

            $salle->update($salleData);

            $serviceIds = collect($validated['services'] ?? [])->map(fn ($id) => (int) $id)->all();
            $salle->services()->sync($serviceIds);

            $equipmentPayload = collect($validated['equipment'] ?? [])
                ->mapWithKeys(fn ($item) => [
                    (int) $item['equipment_id'] => [
                        'condition' => $item['condition'],
                    ],
                ])
                ->all();
            $salle->equipments()->sync($equipmentPayload);

            $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            $schedule = $validated['horaires'] ?? [];

            foreach ($days as $day) {
                $open = trim((string) ($schedule[$day]['open'] ?? ''));
                $close = trim((string) ($schedule[$day]['close'] ?? ''));

                Horaire::query()->updateOrCreate(
                    ['salle_id' => $salle->id, 'day' => $day],
                    [
                        'openHour' => $open !== '' ? $open . ':00' : null,
                        'closeHour' => $close !== '' ? $close . ':00' : null,
                    ]
                );
            }

            $removeGalleryIds = collect($request->input('remove_gallery_ids', []))
                ->map(fn ($id) => (int) $id)
                ->filter()
                ->all();

            if ($removeGalleryIds !== []) {
                $galleriesToRemove = $salle->galleries()->whereIn('id', $removeGalleryIds)->get();
                foreach ($galleriesToRemove as $gallery) {
                    if ($gallery->content) {
                        Storage::disk('public')->delete($gallery->content);
                    }
                    $gallery->delete();
                }
            }

            if ($request->hasFile('galleries')) {
                $existingCount = $salle->galleries()->count();
                $remainingSlots = max(0, 5 - $existingCount);

                collect($request->file('galleries'))
                    ->take($remainingSlots)
                    ->each(function ($file) use ($salle) {
                        $salle->galleries()->create([
                            'content' => $file->store('salles/galleries', 'public'),
                        ]);
                    });
            }
        });

        $salle->load(['coach', 'sport', 'services', 'horaires', 'equipments', 'galleries']);

        return response()->json([
            'message' => 'Salle updated successfully.',
            'salle' => $salle,
        ]);
    }

    public function sallesDestroy(Request $request, Salle $salle): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach || (int) $salle->coach_id !== (int) $coach->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        DB::transaction(function () use ($salle) {
            $galleryPaths = $salle->galleries()->pluck('content')->filter()->all();

            if ($salle->logo) {
                Storage::disk('public')->delete($salle->logo);
            }

            if ($salle->background) {
                Storage::disk('public')->delete($salle->background);
            }

            if ($galleryPaths !== []) {
                Storage::disk('public')->delete($galleryPaths);
            }

            $salle->galleries()->delete();
            $salle->horaires()->delete();
            $salle->services()->detach();
            $salle->equipments()->detach();
            $salle->delete();
        });

        return response()->json([
            'message' => 'Salle deleted successfully.',
        ]);
    }

    public function salleGalleryDestroy(Request $request, Salle $salle, Gallery $gallery): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach || (int) $salle->coach_id !== (int) $coach->id || (int) $gallery->salle_id !== (int) $salle->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($gallery->content) {
            Storage::disk('public')->delete($gallery->content);
        }
        $gallery->delete();

        return response()->json([
            'message' => 'Gallery image removed.',
        ]);
    }

    public function opinionsIndex(Request $request): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $opinions = Opinion::query()
            ->where('coach_id', $coach->id)
            ->with('author:id,name,avatar')
            ->latest()
            ->paginate(12);

        $totalReviews = Opinion::query()->where('coach_id', $coach->id)->count();
        $approvedReviews = Opinion::query()->where('coach_id', $coach->id)->where('isApproved', true)->count();
        $unapprovedReviews = Opinion::query()->where('coach_id', $coach->id)->where('isApproved', false)->count();
        $averageRating = (float) (Opinion::query()->where('coach_id', $coach->id)->avg('rate') ?? 0);

        return response()->json([
            'coach' => $coach,
            'opinions' => $opinions,
            'totalReviews' => $totalReviews,
            'approvedReviews' => $approvedReviews,
            'unapprovedReviews' => $unapprovedReviews,
            'averageRating' => round($averageRating, 1),
        ]);
    }

    public function specialitiesIndex(Request $request): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $coach->load([
            'specialities' => fn ($query) => $query->orderBy('title'),
        ]);

        $assignedIds = $coach->specialities->pluck('id');
        $allSpecialities = Speciality::query()
            ->whereNotIn('id', $assignedIds)
            ->orderBy('title')
            ->get();

        return response()->json([
            'coach' => $coach,
            'allSpecialities' => $allSpecialities,
        ]);
    }

    public function specialitiesStore(Request $request): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'speciality_id' => 'required|exists:specialities,id',
            'level' => 'required|string|in:beginner,intermediate,advanced',
            'experienceYears' => 'integer|required|min:0|max:80',
        ]);

        $speciality = Speciality::query()->findOrFail((int) $validated['speciality_id']);

        if ($coach->specialities()->where('speciality_id', $speciality->id)->exists()) {
            return response()->json([
                'message' => 'This speciality is already assigned to your profile.',
            ], 422);
        }

        $coach->specialities()->attach($speciality->id, [
            'level' => $validated['level'],
            'experienceYears' => $validated['experienceYears'],
        ]);

        return response()->json([
            'message' => 'Speciality added successfully.',
        ], 201);
    }

    public function specialitiesUpdate(Request $request, Speciality $speciality): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'experienceYears' => ['required', 'integer', 'min:0', 'max:80'],
        ]);

        if (!$coach->specialities()->where('speciality_id', $speciality->id)->exists()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $coach->specialities()->updateExistingPivot($speciality->id, [
            'level' => $validated['level'],
            'experienceYears' => (int) $validated['experienceYears'],
        ]);

        return response()->json([
            'message' => 'Speciality updated successfully.',
        ]);
    }

    public function specialitiesDestroy(Request $request, Speciality $speciality): JsonResponse
    {
        $coach = $request->user()?->coach;
        if (!$coach) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $coach->specialities()->detach($speciality->id);

        return response()->json([
            'message' => 'Speciality removed successfully.',
        ]);
    }
}
