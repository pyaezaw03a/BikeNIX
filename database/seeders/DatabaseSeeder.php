<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Platform starts empty — riders post bikes, admins publish or reject.
        // One admin account is created so moderation is available immediately.
        User::create([
            'name' => 'BikeNix Admin',
            'username' => 'admin',
            'email' => 'admin@bikenix.local',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
