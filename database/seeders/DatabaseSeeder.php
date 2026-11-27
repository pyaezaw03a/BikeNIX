<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Platform starts empty — riders post bikes, admins publish or reject.
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'BikeNix Admin',
                'email' => 'admin@bikenix.local',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        $this->call(RealBikePostsSeeder::class);
    }
}
