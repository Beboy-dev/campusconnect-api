<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('email', 'student@university.edu')->first();

        if (!$student) {
            return;
        }

        $notifications = [
            [
                'user_id' => $student->id,
                'title' => 'Welcome to CampusConnect!',
                'message' => 'We are glad to have you on board. Explore the app and stay updated.',
                'type' => 'success',
                'is_read' => false,
                'action_url' => null,
            ],
            [
                'user_id' => $student->id,
                'title' => 'New Announcement: Enrollment Open',
                'message' => 'The enrollment for second semester is now open. Register now!',
                'type' => 'info',
                'is_read' => false,
                'action_url' => '/announcements',
            ],
            [
                'user_id' => $student->id,
                'title' => 'Event Reminder: Tech Summit 2025',
                'message' => 'Dont forget to RSVP for the Tech Summit 2025 on December 10.',
                'type' => 'warning',
                'is_read' => false,
                'action_url' => '/events',
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}