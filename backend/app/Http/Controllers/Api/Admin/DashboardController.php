<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoachVerification;
use App\Models\Community;
use App\Models\Equipment;
use App\Models\Post;
use App\Models\Report;
use App\Models\Role;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\Sport;
use App\Models\SuspendedUser;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function dashboard(): JsonResponse
    {
        $recentPosts = Post::query()
            ->with(['user:id,name,avatar', 'community:id,title'])
            ->latest()
            ->take(3)
            ->get();

        $recentReports = Report::query()
            ->with('reporter:id,name')
            ->latest()
            ->take(2)
            ->get();

        $pendingReportsCount = Report::query()
            ->where('isCancelled', false)
            ->count();

        $recentUsers = User::query()
            ->with('role:id,title')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'totalUsers' => User::query()->count(),
            'totalPosts' => Post::query()->count(),
            'activeCommunities' => Community::query()->count(),
            'coveredCities' => User::query()
                ->whereNotNull('localisation')
                ->where('localisation', '!=', '')
                ->distinct()
                ->count('localisation'),
        ];

        return response()->json(compact('stats', 'recentUsers', 'recentReports', 'pendingReportsCount', 'recentPosts'));
    }

    public function usersIndex(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', 'all');
        $status = (string) $request->query('status', 'all');

        $roles = Role::query()
            ->orderBy('title')
            ->get(['id', 'title']);

        $usersQuery = User::query()
            ->with('role:id,title')
            ->latest();

        if ($search !== '') {
            $searchTerm = '%' . mb_strtolower($search) . '%';
            $usersQuery->where(function ($query) use ($search, $searchTerm) {
                if (is_numeric($search)) {
                    $query->orWhere('id', (int) $search);
                }

                $query->orWhereRaw('LOWER(name) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(localisation) LIKE ?', [$searchTerm]);
            });
        }

        if ($role !== 'all') {
            $usersQuery->whereHas('role', function ($query) use ($role) {
                $query->whereRaw('LOWER(title) LIKE ?', [mb_strtolower($role)]);
            });
        }

        $activeSuspendedUserIds = SuspendedUser::query()
            ->active()
            ->select('user_id');

        if ($status === 'suspended') {
            $usersQuery->whereIn('id', $activeSuspendedUserIds);
        } elseif ($status === 'active') {
            $usersQuery->whereNotIn('id', $activeSuspendedUserIds);
        }

        $users = $usersQuery->paginate(10);

        $pageUserIds = $users->getCollection()->pluck('id');
        $suspendedUserIds = SuspendedUser::query()
            ->active()
            ->whereIn('user_id', $pageUserIds)
            ->pluck('user_id')
            ->all();

        return response()->json([
            'users' => $users,
            'roles' => $roles,
            'suspendedUserIds' => $suspendedUserIds,
            'filters' => [
                'q' => $search,
                'role' => $role,
                'status' => $status,
            ],
        ]);
    }

    public function assignRole(User $user): JsonResponse
    {
        $adminId = Role::where('title', 'admin')->value('id');

        if (!$adminId) {
            return response()->json(['message' => 'Admin role not found.'], 404);
        }

        $user->update(['role_id' => $adminId]);

        return response()->json([
            'message' => "Admin role assigned to {$user->name} successfully.",
        ]);
    }

    public function unassignRole(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'new_role' => 'required|string|in:trainee,coach',
        ]);

        if ($user->is_super_admin) {
            return response()->json([
                'message' => 'Admin role not revokable from super admins.',
            ], 422);
        }

        $roleTitle = $validated['new_role'] === 'coach' ? 'coach' : 'trainee';
        $newRoleId = Role::where('title', $roleTitle)->value('id');

        if (!$newRoleId) {
            return response()->json(['message' => 'Selected role not found.'], 404);
        }

        $user->update(['role_id' => $newRoleId]);

        return response()->json([
            'message' => "Admin role revoked from {$user->name} successfully.",
        ]);
    }

    public function suspendUser(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
            'expires_at' => 'required|date|after:now',
        ]);

        if ($user->is_super_admin) {
            return response()->json([
                'message' => 'You can not suspend a super admin',
            ], 422);
        }

        SuspendedUser::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'expired']);

        SuspendedUser::create([
            'user_id' => $user->id,
            'suspended_by' => auth()->id(),
            'reason' => $validated['reason'],
            'status' => 'active',
            'expires_at' => $validated['expires_at'],
        ]);

        return response()->json([
            'message' => "{$user->name} has been suspended successfully.",
        ]);
    }

    public function managementIndex(): JsonResponse
    {
        $categoryLabels = [
            'cardio' => 'Cardio Machines',
            'free_weights' => 'Free Weights',
            'machines' => 'Resistance Machines',
            'accessories' => 'Accessories & Mats',
        ];

        return response()->json([
            'sportsCount' => Sport::query()->count(),
            'servicesCount' => Service::query()->count(),
            'specialitiesCount' => Speciality::query()->count(),
            'equipmentsCount' => Equipment::query()->count(),
            'recentSports' => Sport::query()->latest()->limit(4)->get(['id', 'title', 'icon']),
            'recentServices' => Service::query()->latest()->limit(4)->get(['id', 'title']),
            'recentSpecialities' => Speciality::query()->latest()->limit(3)->get(['id', 'title']),
            'recentEquipments' => Equipment::query()->latest()->limit(3)->get(['id', 'name', 'image', 'category']),
            'categoryLabels' => $categoryLabels,
        ]);
    }

    public function reportsIndex(Request $request): JsonResponse
    {
        $filters = [
            'q' => trim((string) $request->string('q')),
            'cause' => (string) $request->string('cause', 'all'),
            'status' => (string) $request->string('status', 'pending'),
        ];

        $reportsQuery = Report::query()->with('reporter:id,name,avatar')->latest();

        if ($filters['q'] !== '') {
            $numericQuery = preg_replace('/\D+/', '', $filters['q']);
            $searchTerm = '%' . mb_strtolower($filters['q']) . '%';

            $reportsQuery->where(function ($query) use ($searchTerm, $numericQuery) {
                $query
                    ->whereRaw('LOWER(cause) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$searchTerm])
                    ->orWhereHas('reporter', function ($reporterQuery) use ($searchTerm) {
                        $reporterQuery->whereRaw('LOWER(name) LIKE ?', [$searchTerm]);
                    });

                if ($numericQuery !== '') {
                    $query->orWhere('id', (int) $numericQuery);
                }
            });
        }

        if ($filters['cause'] !== 'all') {
            $reportsQuery->where('cause', $filters['cause']);
        }

        if ($filters['status'] === 'cancelled') {
            $reportsQuery->where('isCancelled', true);
        } elseif (in_array($filters['status'], ['pending', 'resolved'], true)) {
            $reportsQuery
                ->where('isCancelled', false)
                ->where('status', $filters['status']);
        }

        $reports = $reportsQuery->paginate(10);

        $causes = Report::query()
            ->select('cause')
            ->distinct()
            ->orderBy('cause')
            ->pluck('cause');

        $counts = [
            'total' => Report::query()->count(),
            'pending' => Report::query()->where('isCancelled', false)->where('status', 'pending')->count(),
            'resolved' => Report::query()->where('isCancelled', false)->where('status', 'resolved')->count(),
            'cancelled' => Report::query()->where('isCancelled', true)->count(),
        ];

        return response()->json(compact('reports', 'filters', 'causes', 'counts'));
    }

    public function updateReportStatus(Request $request, Report $report): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,resolved'],
        ]);

        if ($report->isCancelled) {
            return response()->json([
                'message' => 'Cancelled reports cannot be updated.',
            ], 422);
        }

        if ($report->status === $validated['status']) {
            return response()->json([
                'message' => 'Report status is already up to date.',
                'report' => $report,
            ]);
        }

        $report->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Report #' . $report->id . ' status updated successfully.',
            'report' => $report->fresh(),
        ]);
    }

    public function verificationsIndex(Request $request): JsonResponse
    {
        $filters = [
            'q' => trim((string) $request->string('q')),
            'status' => (string) $request->string('status', 'pending'),
        ];

        $verificationsQuery = CoachVerification::query()
            ->with(['coach.user:id,name,avatar'])
            ->latest('requested_at');

        if ($filters['q'] !== '') {
            $numericQuery = preg_replace('/\D+/', '', $filters['q']);
            $searchTerm = '%' . mb_strtolower($filters['q']) . '%';

            $verificationsQuery->where(function ($query) use ($searchTerm, $numericQuery) {
                $query->whereRaw('LOWER(document_description) LIKE ?', [$searchTerm])
                    ->orWhereHas('coach.user', function ($userQuery) use ($searchTerm) {
                        $userQuery->whereRaw('LOWER(name) LIKE ?', [$searchTerm]);
                    })
                    ->orWhereRaw('LOWER(rejection_cause) LIKE ?', [$searchTerm]);

                if ($numericQuery !== '') {
                    $query
                        ->orWhere('id', (int) $numericQuery)
                        ->orWhere('coach_id', (int) $numericQuery);
                }
            });
        }

        if ($filters['status'] !== 'all') {
            $verificationsQuery->where('status', $filters['status']);
        }

        $verifications = $verificationsQuery->paginate(10);

        $counts = [
            'total' => CoachVerification::query()->count(),
            'pending' => CoachVerification::query()->where('status', 'pending')->count(),
            'approved' => CoachVerification::query()->where('status', 'approved')->count(),
            'rejected' => CoachVerification::query()->where('status', 'rejected')->count(),
        ];

        return response()->json(compact('verifications', 'filters', 'counts'));
    }

    public function updateVerificationStatus(Request $request, CoachVerification $coachVerification): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'rejection_cause' => ['nullable', 'string', 'max:1000'],
        ]);

        $status = $validated['status'];
        $rejectionCause = trim((string) ($validated['rejection_cause'] ?? ''));

        if ($status === 'rejected' && $rejectionCause === '') {
            return response()->json([
                'message' => 'Please provide a rejection cause before rejecting this request.',
            ], 422);
        }

        $updates = [
            'status' => $status,
        ];

        if ($status === 'approved') {
            $updates['reviewed_at'] = now();
            $updates['rejection_cause'] = null;
            $coachVerification->coach?->update(['hasBadge' => true]);
        } elseif ($status === 'rejected') {
            $updates['reviewed_at'] = now();
            $updates['rejection_cause'] = $rejectionCause;
            $coachVerification->coach?->update(['hasBadge' => false]);
        } else {
            $updates['reviewed_at'] = null;
            $updates['rejection_cause'] = null;
            $coachVerification->coach?->update(['hasBadge' => false]);
        }

        $coachVerification->update($updates);

        return response()->json([
            'message' => 'Verification #' . $coachVerification->id . ' updated successfully.',
            'verification' => $coachVerification->fresh('coach.user:id,name,avatar'),
        ]);
    }

    public function communitiesIndex(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $localisation = trim((string) $request->query('localisation', 'all'));

        $communitiesQuery = Community::query()
            ->withCount([
                'memberships as active_members_count' => fn ($query) => $query->whereNull('left_at'),
                'posts',
            ])
            ->latest();

        if ($search !== '') {
            $searchTerm = '%' . mb_strtolower($search) . '%';
            $communitiesQuery->where(function ($query) use ($searchTerm): void {
                $query->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$searchTerm]);
            });
        }

        if ($localisation !== '' && strtolower($localisation) !== 'all') {
            $communitiesQuery->whereRaw('LOWER(localisation) LIKE ?', [mb_strtolower($localisation)]);
        }

        $communities = $communitiesQuery->paginate(10);

        $localisationOptions = Community::query()
            ->whereNotNull('localisation')
            ->where('localisation', '<>', '')
            ->selectRaw('MIN(localisation) as localisation')
            ->groupByRaw('LOWER(localisation)')
            ->orderBy('localisation')
            ->pluck('localisation');

        return response()->json([
            'communities' => $communities,
            'search' => $search,
            'localisation' => $localisation,
            'localisationOptions' => $localisationOptions,
        ]);
    }

    public function storeCommunity(Request $request): JsonResponse
    {
        $validated = $this->validateCommunity($request);

        if ($request->hasFile('backgroundImage')) {
            $validated['backgroundImage'] = $request->file('backgroundImage')->store('communities', 'public');
        }

        $community = Community::create($validated);

        return response()->json([
            'message' => 'Community created successfully.',
            'community' => $community,
        ], 201);
    }

    public function updateCommunity(Request $request, Community $community): JsonResponse
    {
        $validated = $this->validateCommunity($request, $community->id);

        if ($request->hasFile('backgroundImage')) {
            if ($community->backgroundImage) {
                Storage::disk('public')->delete($community->backgroundImage);
            }

            $validated['backgroundImage'] = $request->file('backgroundImage')->store('communities', 'public');
        } elseif ($request->boolean('remove_background')) {
            if ($community->backgroundImage) {
                Storage::disk('public')->delete($community->backgroundImage);
            }

            $validated['backgroundImage'] = null;
        }

        $community->update($validated);

        return response()->json([
            'message' => 'Community updated successfully.',
            'community' => $community->fresh(),
        ]);
    }

    public function destroyCommunity(Community $community): JsonResponse
    {
        if ($community->memberships()->whereNull('left_at')->exists()) {
            return response()->json([
                'message' => 'This community still has active members and cannot be deleted.',
            ], 422);
        }

        if ($community->posts()->exists()) {
            return response()->json([
                'message' => 'This community still contains posts and cannot be deleted.',
            ], 422);
        }

        if ($community->backgroundImage) {
            Storage::disk('public')->delete($community->backgroundImage);
        }

        $community->delete();

        return response()->json([
            'message' => 'Community deleted successfully.',
        ]);
    }

    private function validateCommunity(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
                Rule::unique('communities', 'title')->ignore($ignoreId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'localisation' => ['nullable', 'string', 'max:255'],
            'backgroundImage' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
