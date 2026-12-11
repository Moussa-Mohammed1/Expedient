<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Trainee;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $traineeRoleId = Role::where('title', 'trainee')->value('id');

        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role_id' => $traineeRoleId,
                'localisation' => 'Casablanca',
                'password' => 'password',
            ]
        );

        Trainee::firstOrCreate(['user_id' => $user->id]);
    }
}
