<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StorePostRequest;
use App\Models\Comment;
use App\Models\Community;
use App\Models\Like;
use App\Models\Membership;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommunityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (blank($user->localisation)) {
            return response()->json([
                'requiresLocalisation' => true,
                'message' => 'Please add your localisation in your profile to discover communities near you.',
            ], 422);
        }

        $joinedCommunityIds = $user->memberships()
            ->whereNull('left_at')
            ->pluck('community_id')
            ->all();

        $joinedCommunities = Community::query()
            ->whereIn('id', $joinedCommunityIds)
            ->withCount(['memberships as active_members_count' => fn ($query) => $query->whereNull('left_at')])
            ->latest()
            ->get();

        $searchQuery = $request->query('search');
        $communitiesQuery = Community::query()
            ->whereRaw('LOWER(localisation) LIKE ?', [mb_strtolower((string) $user->localisation)])
            ->withCount(['memberships as active_members_count' => fn ($query) => $query->whereNull('left_at')])
            ->when($searchQuery, function ($query) use ($searchQuery) {
                $searchTerm = '%' . mb_strtolower($searchQuery) . '%';
                return $query->where(function ($subQuery) use ($searchTerm) {
                    $subQuery->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$searchTerm]);
                });
            })
            ->latest();

        return response()->json([
            'communities' => $communitiesQuery->paginate(10),
            'joinedCommunities' => $joinedCommunities,
            'joinedCommunityIds' => $joinedCommunityIds,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function show(Request $request, Community $community): JsonResponse
    {
        $community->load('users:id,name,avatar');

        $posts = Post::query()
            ->where('community_id', $community->id)
            ->with([
                'user:id,name,avatar',
                'images:id,post_id,content',
                'comments.user:id,name,avatar',
                'likes:id,post_id,user_id',
            ])
            ->latest()
            ->paginate(10);

        $currentUserId = (int) $request->user()->id;
        $posts->getCollection()->transform(function (Post $post) use ($currentUserId) {
            $data = $post->toArray();
            $data['can_update'] = (int) $post->user_id === $currentUserId;
            $data['can_delete'] = (int) $post->user_id === $currentUserId;
            return $data;
        });

        $isMember = $request->user()->memberships()
            ->where('community_id', $community->id)
            ->whereNull('left_at')
            ->exists();

        return response()->json([
            'community' => $community,
            'posts' => $posts,
            'isMember' => $isMember,
        ]);
    }

    public function join(Request $request, Community $community): JsonResponse
    {
        $membership = Membership::query()
            ->where('user_id', $request->user()->id)
            ->where('community_id', $community->id)
            ->latest()
            ->first();

        if ($membership && $membership->left_at === null) {
            return response()->json([
                'message' => 'You are already a member of this community.',
                'isMember' => true,
            ]);
        }

        if ($membership) {
            $membership->update([
                'left_at' => null,
                'role' => $membership->role ?? 'member',
            ]);
        } else {
            Membership::create([
                'user_id' => $request->user()->id,
                'community_id' => $community->id,
                'role' => 'member',
            ]);
        }

        return response()->json([
            'message' => 'Joined community successfully.',
            'isMember' => true,
        ]);
    }

    public function leave(Request $request, Community $community): JsonResponse
    {
        $membership = Membership::query()
            ->where('user_id', $request->user()->id)
            ->where('community_id', $community->id)
            ->whereNull('left_at')
            ->latest()
            ->first();

        if (!$membership) {
            return response()->json([
                'message' => 'You are not currently a member of this community.',
            ], 422);
        }

        $membership->update([
            'left_at' => now(),
        ]);

        return response()->json([
            'message' => 'Left community successfully.',
            'isMember' => false,
        ]);
    }

    public function createPostContext(Request $request): JsonResponse
    {
        $communityId = (int) $request->query('community');
        $community = Community::query()->findOrFail($communityId);

        $isActiveMember = $request->user()->memberships()
            ->where('community_id', $community->id)
            ->whereNull('left_at')
            ->exists();

        if (!$isActiveMember) {
            return response()->json([
                'message' => 'You must be an active member of this community to post.',
            ], 403);
        }

        return response()->json([
            'community' => $community,
        ]);
    }

    public function storePost(StorePostRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $community = Community::query()->findOrFail((int) $validated['community_id']);

        $isActiveMember = $request->user()->memberships()
            ->where('community_id', $community->id)
            ->whereNull('left_at')
            ->exists();

        if (!$isActiveMember) {
            return response()->json([
                'message' => 'You must be an active member of this community to post.',
            ], 403);
        }

        $post = Post::query()->create([
            'content' => $validated['content'],
            'user_id' => $request->user()->id,
            'community_id' => $community->id,
        ]);

        foreach ($request->file('images', []) as $imageFile) {
            $post->images()->create([
                'content' => $imageFile->store('communities/posts', 'public'),
            ]);
        }

        $post->load(['user:id,name,avatar', 'images:id,post_id,content', 'comments.user:id,name,avatar', 'likes:id,post_id,user_id']);

        return response()->json([
            'message' => 'Post created successfully.',
            'post' => $post,
        ], 201);
    }

    public function showPost(Request $request, Post $post): JsonResponse
    {
        $community = $request->query('community')
            ? Community::query()->findOrFail((int) $request->query('community'))
            : $post->community()->firstOrFail();

        $post->load([
            'user:id,name,avatar',
            'community:id,title',
            'images:id,post_id,content',
            'comments.user:id,name,avatar',
            'likes:id,post_id,user_id',
        ]);

        $authorRole = null;
        if ($post->user) {
            $authorRole = $post->user->memberships()
                ->where('community_id', $community->id)
                ->latest()
                ->value('role') ?? 'member';
        }

        $postData = $post->toArray();
        $postData['author_community_role'] = $authorRole;

        return response()->json([
            'post' => $postData,
            'community' => $community,
        ]);
    }

    public function updatePost(Request $request, Post $post): JsonResponse
    {
        if ((int) $post->user_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
            'images' => ['nullable', 'array', 'max:3'],
            'images.*' => ['image', 'max:6144'],
        ]);

        $post->update([
            'content' => $validated['content'],
        ]);

        foreach ($request->file('images', []) as $imageFile) {
            $post->images()->create([
                'content' => $imageFile->store('communities/posts', 'public'),
            ]);
        }

        $post->load(['user:id,name,avatar', 'community:id,title', 'images:id,post_id,content']);

        return response()->json([
            'message' => 'Post updated successfully.',
            'post' => $post,
        ]);
    }

    public function destroyPost(Request $request, Post $post): JsonResponse
    {
        if ((int) $post->user_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $imagePaths = $post->images()
            ->pluck('content')
            ->filter()
            ->map(fn ($path) => ltrim((string) $path, '/'))
            ->values()
            ->all();

        if (!empty($imagePaths)) {
            Storage::disk('public')->delete($imagePaths);
        }

        $post->images()->delete();
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully.',
        ]);
    }

    public function toggleLike(Request $request, Post $post): JsonResponse
    {
        $existingLike = Like::query()
            ->where('user_id', $request->user()->id)
            ->where('post_id', $post->id)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
            $message = 'Like removed.';
        } else {
            Like::query()->create([
                'user_id' => $request->user()->id,
                'post_id' => $post->id,
            ]);
            $liked = true;
            $message = 'Post liked.';
        }

        $likes = $post->likes()->get(['id', 'post_id', 'user_id']);

        return response()->json([
            'message' => $message,
            'liked' => $liked,
            'likes' => $likes,
        ]);
    }

    public function storeComment(Request $request, Post $post): JsonResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $isActiveMember = $request->user()->memberships()
            ->where('community_id', $post->community_id)
            ->whereNull('left_at')
            ->exists();

        if (!$isActiveMember) {
            return response()->json([
                'message' => 'You must be an active member of this community to comment.',
            ], 403);
        }

        $comment = $post->comments()->create([
            'content' => $validated['content'],
            'user_id' => $request->user()->id,
        ]);

        $comment->load('user:id,name,avatar');

        return response()->json([
            'message' => 'Comment posted successfully.',
            'comment' => $comment,
        ], 201);
    }

    public function updateComment(Request $request, Post $post, Comment $comment): JsonResponse
    {
        if ((int) $comment->post_id !== (int) $post->id || (int) $request->user()->id !== (int) $comment->user_id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $comment->update([
            'content' => $validated['content'],
        ]);

        $comment->load('user:id,name,avatar');

        return response()->json([
            'message' => 'Comment updated successfully.',
            'comment' => $comment,
        ]);
    }

    public function destroyComment(Request $request, Post $post, Comment $comment): JsonResponse
    {
        if ((int) $comment->post_id !== (int) $post->id || (int) $request->user()->id !== (int) $comment->user_id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
        ]);
    }
}
