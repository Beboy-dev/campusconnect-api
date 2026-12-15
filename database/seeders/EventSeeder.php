<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@university.edu')->first();

        if (!$admin) {
            return;
        }

        $events = [
            [
                'user_id'               => $admin->id,
                'title'                 => 'Tech Summit 2025',
                'description'           => 'Annual technology conference featuring industry speakers.',
                'location'              => 'Main Auditorium',
                'date'                  => '2025-12-10',
                'time_start'            => '09:00:00',
                'time_end'              => '17:00:00',
                'category'              => 'Academic',
                'status'                => 'upcoming',
                'capacity'              => 200,
                'is_free'               => true,
                'contact_email'         => 'tech@university.edu',
                'registration_deadline' => '2025-12-05',
            ],
            [
                'user_id'               => $admin->id,
                'title'                 => 'Job Fair 2025',
                'description'           => 'Connect with top employers and explore career opportunities.',
                'location'              => 'University Gymnasium',
                'date'                  => '2025-11-25',
                'time_start'            => '10:00:00',
                'time_end'              => '16:00:00',
                'category'              => 'Career',
                'status'                => 'upcoming',
                'capacity'              => 150,
                'is_free'               => true,
                'contact_email'         => 'careers@university.edu',
                'registration_deadline' => '2025-11-20',
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}