<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class InstructorReviewerSeeder extends Seeder
{
    public function run(): void
    {
        // Instructor users
        User::updateOrCreate(
            ['email' => 'instructor@edugaeni.com'],
            [
                'name' => 'Instructor Demo',
                'password' => 'password123',
                'role' => 'instructor',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'instructor2@edugaeni.com'],
            [
                'name' => 'Instructor 2',
                'password' => 'password123',
                'role' => 'instructor',
                'email_verified_at' => now(),
            ]
        );

        // Reviewer users
        User::updateOrCreate(
            ['email' => 'reviewer@edugaeni.com'],
            [
                'name' => 'Reviewer Demo',
                'password' => 'password123',
                'role' => 'reviewer',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Instructor & Reviewer users seeded:');
        $this->command->table(
            ['Email', 'Role', 'Password'],
            [
                ['instructor@edugaeni.com', 'instructor', 'password123'],
                ['instructor2@edugaeni.com', 'instructor', 'password123'],
                ['reviewer@edugaeni.com', 'reviewer', 'password123'],
            ]
        );
    }
}
