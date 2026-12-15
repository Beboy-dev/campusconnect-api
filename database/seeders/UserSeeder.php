<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@university.edu'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin@2025'),
                'role' => 'admin',
                'student_id' => null,
            ]
        );

        // Faculty
        User::firstOrCreate(
            ['email' => 'msantos@university.edu'],
            [
                'name' => 'Prof. Maria Santos',
                'password' => Hash::make('faculty@2025'),
                'role' => 'faculty',
                'student_id' => null,
            ]
        );

        // Students
        $students = [
            ['name' => 'Juan dela Cruz', 'email' => 'student@university.edu', 'student_id' => '2021-00123'],
            ['name' => 'Maria Reyes', 'email' => 'maria@university.edu', 'student_id' => '2021-00456'],
            ['name' => 'Pedro Fernandez', 'email' => 'pedro@university.edu', 'student_id' => '2021-00789'],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'student',
                    'student_id' => $student['student_id'],
                ]
            );
        }
    }
}