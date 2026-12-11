<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coach;
use App\Models\CoachVerification;
use App\Models\Opinion;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoachController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userLocal = $request->user()?->localisation;

        if (blank($userLocal)) {
            return response()->json([
                'requiresLocalisation' => true,
                'coaches' => [],
            ]);
        }

        $coaches = User::query()
            ->whereNotNull('localisation')
            ->whereRaw('LOWER(localisation) LIKE ?', ['%' . mb_strtolower((string) $userLocal) . '%'])
            ->whereHas('coach')
            ->with([
                'coach' => function ($query) {
                    $query->withCount(['opinions as reviews_count' => function ($q) {
                        $q->where('isApproved', true);
                    }]);
                },
                'coach.specialities',
                'role',
            ])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'requiresLocalisation' => false,
            'coaches' => $coaches,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $coach = Coach::query()
            ->with([
                'user.role',
                'specialities',
                'opinions' => function ($query) {
                    $query->where('isApproved', true)
                        ->with('author')
                        ->latest();
                },
            ])
            ->withCount([
                'opinions as reviews_count' => function ($query) {
                    $query->where('isApproved', true);
                },
            ])
            ->findOrFail($id);

        $rating = (float) ($coach->opinions->avg('rate') ?? 0);

        return response()->json([
            'coach' => $coach,
            'coachUser' => $coach->user,
            'reviews' => $coach->opinions,
            'rating' => $rating,
        ]);
    }

    public function storeOpinion(Request $request, Coach $coach): JsonResponse
    {
        $validated = $request->validate([
            'rate' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['nullable', 'string', 'max:1000'],
        ]);

        $opinion = Opinion::create([
            'coach_id' => $coach->id,
            'author_id' => (int) $request->user()->id,
            'rate' => (int) $validated['rate'],
            'content' => $validated['content'] ?? null,
            'isApproved' => true,
        ]);

        $opinion->load('author');

        return response()->json([
            'message' => 'Your review was posted successfully.',
            'opinion' => $opinion,
        ], 201);
    }

    public function updateOpinion(Request $request, Opinion $opinion): JsonResponse
    {
        if ((int) $opinion->author_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'rate' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['nullable', 'string', 'max:1000'],
        ]);

        $opinion->update([
            'rate' => (int) $validated['rate'],
            'content' => $validated['content'] ?? null,
        ]);

        $opinion->load('author');

        return response()->json([
            'message' => 'Your review was updated.',
            'opinion' => $opinion,
        ]);
    }

    public function destroyOpinion(Request $request, Opinion $opinion): JsonResponse
    {
        if ((int) $opinion->author_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $opinion->delete();

        return response()->json([
            'message' => 'Your review was deleted.',
        ]);
    }

    public function storeVerification(Request $request): JsonResponse
    {
        $coach = $request->user()?->coach;

        if (!$coach) {
            return response()->json([
                'message' => 'Only coaches can request a verification badge.',
            ], 403);
        }

        $latestVerification = $coach->latestVerification;

        if ($latestVerification && $latestVerification->status === 'pending') {
            return response()->json([
                'message' => 'You already have a pending verification request.',
            ], 422);
        }

        if (!$request->filled('description') || !$request->hasFile('proof_document')) {
            return response()->json([
                'message' => 'Verification request rejected. Please complete all required fields and attach a proof document.',
            ], 422);
        }

        if (!$request->file('proof_document')->isValid()) {
            return response()->json([
                'message' => 'Verification request rejected due to an invalid proof upload. Please try again.',
            ], 422);
        }

        $validated = $request->validate([
            'proof_document' => ['required', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $storedPath = $request->file('proof_document')->store('coach-verifications', 'public');

        $verification = CoachVerification::create([
            'coach_id' => $coach->id,
            'status' => 'pending',
            'proof_document' => Storage::url($storedPath),
            'document_description' => $validated['description'],
            'requested_at' => now(),
        ]);

        return response()->json([
            'message' => 'Verification request submitted successfully.',
            'verification' => $verification,
        ], 201);
    }
}
