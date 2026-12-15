<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;
use App\Models\User;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@university.edu')->first();
        $faculty = User::where('email', 'msantos@university.edu')->first();

        if (!$admin || !$faculty) {
            return;
        }

        $announcements = [
            [
                'user_id' => $admin->id,
                'title' => 'Enrollment for Second Semester Now Open',
                'body' => 'Students may now enroll for the second semester via the student portal.',
                'category' => 'Academic',
                'priority' => 'high',
                'is_pinned' => true,
                'expires_at' => now()->addDays(30),
            ],
            [
                'user_id' => $faculty->id,
                'title' => 'Library Hours Extended',
                'body' => 'The library will remain open until 11 PM during exam week.',
                'category' => 'General',
                'priority' => 'medium',
                'is_pinned' => false,
                'expires_at' => now()->addDays(14),
            ],
            [
                'user_id' => $admin->id,
                'title' => 'Campus Health Fair 2025',
                'body' => 'Free check-ups and wellness activities on December 5.',
                'category' => 'Event',
                'priority' => 'medium',
                'is_pinned' => false,
                'expires_at' => now()->addDays(7),
            ],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }
    }
}