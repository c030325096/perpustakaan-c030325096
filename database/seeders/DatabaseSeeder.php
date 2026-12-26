<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = (string) config('seed.seed_password');

        User::query()->updateOrCreate(
            ['email' => 'admin@example.test'],
            ['name' => 'Administrator Perpustakaan', 'password' => Hash::make($password), 'role' => 'admin']
        );

        User::query()->updateOrCreate(
            ['email' => 'editor@example.test'],
            ['name' => 'Editor Perpustakaan', 'password' => Hash::make($password), 'role' => 'editor']
        );

        $this->call([
            LibraryProfileSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            BookSeeder::class,
        ]);
    }
}
