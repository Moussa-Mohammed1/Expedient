<?php

namespace Tests\Feature;

use App\Models\Coach;
use App\Models\CoachVerification;
use App\Models\Community;
use App\Models\Equipment;
use App\Models\Role;
use App\Models\Salle;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\Sport;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiEndpointsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        Storage::fake('public');
    }

    public function test_welcome_and_auth_lifecycle(): void
    {
        $this->getJson('/api/welcome')
            ->assertOk()
            ->assertJsonStructure([
                'sports',
                'coaches',
                'activeAthletes',
                'verifiedCoaches',
                'gymsCount',
                'citiesCount',
                'averageRating',
                'featuredCoaches',
            ]);

        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Amine Trainee',
            'email' => 'amine@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'isCoach' => false,
        ]);

        $registerResponse->assertCreated()
            ->assertJsonStructure(['token', 'user', 'isSuspended']);

        $token = $registerResponse->json('token');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'amine@example.com');

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();

        $this->postJson('/api/auth/login', [
            'email' => 'amine@example.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['token', 'user']);
    }

    public function test_trainee_home_explore_coaches_salles_communities_and_reports(): void
    {
        $traineeRoleId = Role::where('title', 'trainee')->value('id');
        $coachRoleId = Role::where('title', 'coach')->value('id');

        $trainee = User::create([
            'name' => 'Trainee User',
            'email' => 'trainee@example.com',
            'role_id' => $traineeRoleId,
            'localisation' => 'Safi',
            'password' => 'password',
        ]);

        $coachUser = User::create([
            'name' => 'Coach Karim',
            'email' => 'coach@example.com',
            'role_id' => $coachRoleId,
            'localisation' => 'Safi',
            'password' => 'password',
        ]);
        $coach = Coach::create(['user_id' => $coachUser->id, 'hasBadge' => true]);

        $sport = Sport::create(['title' => 'Boxing', 'icon' => 'fa-hand-fist']);
        $salle = Salle::create([
            'name' => 'Iron Safi',
            'city' => 'Safi',
            'coach_id' => $coach->id,
            'sport_id' => $sport->id,
        ]);

        $community = Community::create([
            'title' => 'Safi Runners',
            'description' => 'Running club in Safi',
            'localisation' => 'Safi',
        ]);

        $token = $trainee->createToken('test')->plainTextToken;

        $this->withToken($token)->getJson('/api/home')
            ->assertOk()
            ->assertJsonCount(1, 'sports')
            ->assertJsonCount(1, 'recentSalles');

        $this->withToken($token)->getJson('/api/explore?q=Iron')
            ->assertOk()
            ->assertJsonCount(1, 'salles');

        $this->withToken($token)->getJson('/api/coaches')
            ->assertOk()
            ->assertJsonCount(1, 'coaches');

        $opinionRes = $this->withToken($token)->postJson("/api/coaches/{$coach->id}/opinions", [
            'rate' => 5,
            'content' => 'Great coach!',
        ])->assertCreated();

        $opinionId = $opinionRes->json('opinion.id');

        $this->withToken($token)->putJson("/api/opinions/{$opinionId}", [
            'rate' => 4,
            'content' => 'Updated review!',
        ])->assertOk();

        $this->withToken($token)->deleteJson("/api/opinions/{$opinionId}")
            ->assertOk();

        $this->withToken($token)->getJson("/api/salles/{$salle->id}")
            ->assertOk()
            ->assertJsonPath('salle.name', 'Iron Safi');

        $this->withToken($token)->postJson("/api/favorites/{$salle->id}")
            ->assertOk()
            ->assertJsonPath('is_favoris', true);

        $this->withToken($token)->getJson('/api/favorites')
            ->assertOk()
            ->assertJsonPath('favoriteCount', 1);

        $this->withToken($token)->postJson("/api/salles/{$salle->id}/reviews", [
            'content' => 'Awesome gym!',
        ])->assertCreated();

        $this->withToken($token)->getJson('/api/communities')
            ->assertOk()
            ->assertJsonCount(1, 'communities.data');

        $this->withToken($token)->postJson("/api/communities/{$community->id}/join")
            ->assertOk();

        $postRes = $this->withToken($token)->postJson('/api/posts', [
            'community_id' => $community->id,
            'content' => 'Hello Safi runners!',
        ])->assertCreated();

        $postId = $postRes->json('post.id');

        $this->withToken($token)->postJson("/api/posts/{$postId}/like")
            ->assertOk()
            ->assertJsonPath('liked', true);

        $commentRes = $this->withToken($token)->postJson("/api/posts/{$postId}/comments", [
            'content' => 'Nice post!',
        ])->assertCreated();

        $commentId = $commentRes->json('comment.id');

        $this->withToken($token)->putJson("/api/posts/{$postId}/comments/{$commentId}", [
            'content' => 'Edited comment!',
        ])->assertOk();

        $this->withToken($token)->deleteJson("/api/posts/{$postId}/comments/{$commentId}")
            ->assertOk();

        $reportRes = $this->withToken($token)->post('/api/reports', [
            'reason' => 'Spam / Promotional',
            'note' => 'Test report note',
            'proof' => UploadedFile::fake()->image('proof.png'),
        ], ['Accept' => 'application/json'])->assertCreated();

        $reportId = $reportRes->json('report.id');

        $this->withToken($token)->patchJson("/api/reports/{$reportId}/cancel")
            ->assertOk()
            ->assertJsonPath('report.isCancelled', true);
    }

    public function test_coach_workspace_and_admin_endpoints(): void
    {
        $coachRoleId = Role::where('title', 'coach')->value('id');
        $adminRoleId = Role::where('title', 'admin')->value('id');

        $coachUser = User::create([
            'name' => 'Coach Nadia',
            'email' => 'nadia@example.com',
            'role_id' => $coachRoleId,
            'localisation' => 'Casablanca',
            'password' => 'password',
        ]);
        $coach = Coach::create(['user_id' => $coachUser->id]);

        $adminUser = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'role_id' => $adminRoleId,
            'localisation' => 'Casablanca',
            'password' => 'password',
        ]);
        $adminUser->is_super_admin = true;
        $adminUser->save();

        $adminToken = $adminUser->createToken('admin')->plainTextToken;
        $coachToken = $coachUser->createToken('coach')->plainTextToken;

        $sportRes = $this->withToken($adminToken)->postJson('/api/admin/management/sports', [
            'title' => 'CrossFit',
            'icon' => 'fa-dumbbell',
        ])->assertCreated();
        $sportId = $sportRes->json('sport.id');

        $serviceRes = $this->withToken($adminToken)->postJson('/api/admin/management/services', [
            'title' => 'Showers',
        ])->assertCreated();
        $serviceId = $serviceRes->json('service.id');

        $specialityRes = $this->withToken($adminToken)->postJson('/api/admin/management/specialities', [
            'title' => 'Strength Training',
        ])->assertCreated();
        $specialityId = $specialityRes->json('speciality.id');

        $equipRes = $this->withToken($adminToken)->post('/api/admin/management/equipments', [
            'name' => 'Kettlebell',
            'category' => 'free_weights',
            'image' => UploadedFile::fake()->image('kb.png'),
        ], ['Accept' => 'application/json'])->assertCreated();
        $equipId = $equipRes->json('equipment.id');

        $this->app['auth']->forgetGuards();

        // Coach creates & updates salle + specialities + verification
        $salleRes = $this->withToken($coachToken)->postJson('/api/coach/salles', [
            'name' => 'Casa Box',
            'city' => 'Casablanca',
            'coach_id' => $coach->id,
            'sport_id' => $sportId,
        ])->assertCreated();
        $salleId = $salleRes->json('salle.id');

        $this->withToken($coachToken)->post("/api/coach/salles/{$salleId}", [
            '_method' => 'PUT',
            'name' => 'Casa Box Updated',
            'city' => 'Casablanca',
            'sport_id' => $sportId,
            'services' => [$serviceId],
            'equipment' => [
                ['equipment_id' => $equipId, 'condition' => 'excellent'],
            ],
            'horaires' => [
                'monday' => ['open' => '08:00', 'close' => '20:00'],
            ],
        ], ['Accept' => 'application/json'])->assertOk();

        $this->withToken($coachToken)->postJson('/api/coach/specialities', [
            'speciality_id' => $specialityId,
            'level' => 'advanced',
            'experienceYears' => 5,
        ])->assertCreated();

        $verifRes = $this->withToken($coachToken)->post('/api/coach-verifications', [
            'description' => 'Master cert',
            'proof_document' => UploadedFile::fake()->create('cert.pdf', 100),
        ], ['Accept' => 'application/json'])->assertCreated();
        $verifId = $verifRes->json('verification.id');

        $this->app['auth']->forgetGuards();

        // Admin dashboard, verifications, communities, and user suspension
        $this->withToken($adminToken)->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure(['stats', 'recentUsers', 'recentReports', 'pendingReportsCount', 'recentPosts']);

        $this->withToken($adminToken)->patchJson("/api/admin/verifications/{$verifId}/status", [
            'status' => 'approved',
        ])->assertOk();

        $this->assertTrue($coach->fresh()->hasBadge);

        $this->withToken($adminToken)->postJson("/api/admin/users/{$coachUser->id}/suspend", [
            'reason' => 'Test suspension',
            'expires_at' => now()->addDay()->toDateTimeString(),
        ])->assertOk();

        $this->app['auth']->forgetGuards();

        $this->withToken($coachToken)->getJson('/api/home')
            ->assertStatus(403)
            ->assertJsonPath('suspended', true);
    }
}
