<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\User;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('email', 'student@university.edu')->first();

        if (!$student) {
            return;
        }

        $schedules = [
            ['user_id' => $student->id, 'subject_code' => 'IT321', 'subject_name' => 'Mobile Computing', 'instructor' => 'Prof. Maria Santos', 'room' => 'IT Lab 3', 'day' => 'Monday', 'time_start' => '07:30:00', 'time_end' => '09:00:00', 'units' => 3, 'section' => 'BSIT-3A', 'type' => 'Lecture/Laboratory', 'semester' => '1st', 'school_year' => '2025-2026'],
            ['user_id' => $student->id, 'subject_code' => 'IT322', 'subject_name' => 'Web Systems', 'instructor' => 'Prof. Jose Reyes', 'room' => 'IT Lab 1', 'day' => 'Monday', 'time_start' => '09:00:00', 'time_end' => '10:30:00', 'units' => 3, 'section' => 'BSIT-3A', 'type' => 'Lecture/Laboratory', 'semester' => '1st', 'school_year' => '2025-2026'],
            ['user_id' => $student->id, 'subject_code' => 'IT323', 'subject_name' => 'Information Assurance', 'instructor' => 'Prof. Carlos Mendoza', 'room' => 'Room 305', 'day' => 'Tuesday', 'time_start' => '10:30:00', 'time_end' => '12:00:00', 'units' => 3, 'section' => 'BSIT-3A', 'type' => 'Lecture', 'semester' => '1st', 'school_year' => '2025-2026'],
            ['user_id' => $student->id, 'subject_code' => 'IT321', 'subject_name' => 'Mobile Computing', 'instructor' => 'Prof. Maria Santos', 'room' => 'IT Lab 3', 'day' => 'Wednesday', 'time_start' => '07:30:00', 'time_end' => '09:00:00', 'units' => 3, 'section' => 'BSIT-3A', 'type' => 'Lecture/Laboratory', 'semester' => '1st', 'school_year' => '2025-2026'],
            ['user_id' => $student->id, 'subject_code' => 'IT325', 'subject_name' => 'Capstone Project 1', 'instructor' => 'Prof. Maria Santos', 'room' => 'IT Lab 4', 'day' => 'Thursday', 'time_start' => '13:00:00', 'time_end' => '16:00:00', 'units' => 3, 'section' => 'BSIT-3A', 'type' => 'Laboratory', 'semester' => '1st', 'school_year' => '2025-2026'],
            ['user_id' => $student->id, 'subject_code' => 'IT322', 'subject_name' => 'Web Systems', 'instructor' => 'Prof. Jose Reyes', 'room' => 'IT Lab 1', 'day' => 'Friday', 'time_start' => '09:00:00', 'time_end' => '10:30:00', 'units' => 3, 'section' => 'BSIT-3A', 'type' => 'Laboratory', 'semester' => '1st', 'school_year' => '2025-2026'],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
}