<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'name' => 'Juan dela Cruz',
                'email' => 'juan@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 2,
                'student_number' => '2024-0001',
            ],
            [
                'name' => 'Maria Santos',
                'email' => 'maria@nemsu.edu.ph',
                'course' => 'BSIT',
                'year_level' => 3,
                'student_number' => '2023-0042',
            ],
            [
                'name' => 'John Doe',
                'email' => 'john@nemsu.edu.ph',
                'course' => 'BSCS',
                'year_level' => 1,
                'student_number' => '2025-0101',
            ],
            [
                'name' => 'Ana Reyes',
                'email' => 'ana@nemsu.edu.ph',
                'course' => 'BSIS',
                'year_level' => 4,
                'student_number' => '2022-0089',
            ],
        ];

        foreach ($students as $student) {
            Student::firstOrCreate(['email' => $student['email']], $student);
        }
    }
}

