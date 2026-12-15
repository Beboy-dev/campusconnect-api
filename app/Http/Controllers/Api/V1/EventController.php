<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponseTrait;
use App\Models\Event;
use App\Models\EventRsvp;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EventController extends Controller
{
    use ApiResponseTrait;

    /**
     * GET /api/v1/events
     *
     * Get all events.
     * Optional filters:
     * ?category=Academic
     * ?status=upcoming
     * ?free=true
     */
    public function index(Request $request): JsonResponse
    {
        $query = Event::with('organizer:id,name,role');

        // Only apply category filter when it actually has a value.
        // This prevents scopeByCategory() from receiving null.
        if ($request->filled('category')) {
            $query->byCategory($request->query('category'));
        }

        // Only apply status filter when it actually has a value.
        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        // Apply free-event filter only when free=true.
        if ($request->boolean('free')) {
            $query->free();
        }

        $events = $query
            ->orderBy('date')
            ->orderBy('time_start')
            ->get();

        // Add computed fields required by Module 12.
        $events->each(function ($event) {
            $event->append([
                'rsvp_count',
                'seats_available',
                'is_full',
            ]);
        });

        return $this->successResponse(
            $events,
            'Events retrieved.'
        );
    }

    /**
     * GET /api/v1/events/{id}
     *
     * Get a single event.
     */
    public function show(string $id): JsonResponse
    {
        $event = Event::with('organizer:id,name,role')->find($id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        $event->append([
            'rsvp_count',
            'seats_available',
            'is_full',
        ]);

        return $this->successResponse(
            $event,
            'Event retrieved.'
        );
    }

    /**
     * POST /api/v1/events
     *
     * Create a new event.
     * Faculty/Admin only through route middleware.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'required',
                'string',
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],

            'date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],

            'time_start' => [
                'required',
                'date_format:H:i:s',
            ],

            'time_end' => [
                'required',
                'date_format:H:i:s',
                'after:time_start',
            ],

            'category' => [
                'required',
                'string',
                'max:100',
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1',
            ],

            'is_free' => [
                'nullable',
                'boolean',
            ],

            'contact_email' => [
                'nullable',
                'email',
            ],

            'registration_deadline' => [
                'nullable',
                'date',
                'before_or_equal:date',
            ],
        ]);

        $event = Event::create(
            array_merge(
                $validated,
                [
                    'user_id' => $request->user()->id,
                    'status' => 'upcoming',
                    'is_free' => $validated['is_free'] ?? true,
                ]
            )
        );

        $event->load('organizer:id,name,role');

        $event->append([
            'rsvp_count',
            'seats_available',
            'is_full',
        ]);

        return $this->successResponse(
            $event,
            'Event created.',
            201
        );
    }

    /**
     * PUT /api/v1/events/{id}
     *
     * Update an existing event.
     * Faculty/Admin only through route middleware.
     */
    public function update(
        Request $request,
        string $id
    ): JsonResponse {
        $event = Event::find($id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        $validated = $request->validate([
            'title' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'description' => [
                'sometimes',
                'string',
            ],

            'location' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'date' => [
                'sometimes',
                'date',
            ],

            'time_start' => [
                'sometimes',
                'date_format:H:i:s',
            ],

            'time_end' => [
                'sometimes',
                'date_format:H:i:s',
            ],

            'category' => [
                'sometimes',
                'string',
                'max:100',
            ],

            'capacity' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'status' => [
                'sometimes',
                'in:upcoming,ongoing,past,cancelled',
            ],

            'is_free' => [
                'sometimes',
                'boolean',
            ],

            'contact_email' => [
                'sometimes',
                'nullable',
                'email',
            ],

            'registration_deadline' => [
                'sometimes',
                'nullable',
                'date',
            ],
        ]);

        $event->update($validated);

        $event->load('organizer:id,name,role');

        $event->append([
            'rsvp_count',
            'seats_available',
            'is_full',
        ]);

        return $this->successResponse(
            $event,
            'Event updated.'
        );
    }

    /**
     * DELETE /api/v1/events/{id}
     *
     * Delete an event.
     * Faculty/Admin only through route middleware.
     */
    public function destroy(string $id): JsonResponse
    {
        $event = Event::find($id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        $title = $event->title;

        $event->delete();

        return $this->successResponse(
            null,
            "\"{$title}\" deleted."
        );
    }

    /**
     * POST /api/v1/events/{id}/rsvp
     *
     * RSVP authenticated user to an event.
     */
    public function rsvp(
        Request $request,
        string $id
    ): JsonResponse {
        $event = Event::find($id);

        if (!$event) {
            return $this->notFoundResponse('Event');
        }

        $user = $request->user();

        /**
         * CHECK 1
         * Prevent duplicate RSVP.
         *
         * This check must happen before capacity checking
         * so an existing RSVP receives the correct
         * "already RSVPed" response.
         */
        $existing = EventRsvp::where(
            'user_id',
            $user->id
        )
            ->where(
                'event_id',
                $event->id
            )
            ->first();

        if ($existing) {
            return $this->errorResponse(
                'You have already RSVPed to this event.',
                409
            );
        }

        /**
         * CHECK 2
         * Check event capacity.
         */
        if ($event->is_full) {
            return $this->errorResponse(
                'This event is fully booked.',
                409
            );
        }

        /**
         * CHECK 3
         * Check registration deadline.
         */
        if (
            $event->registration_deadline &&
            now()->gt(
                $event->registration_deadline->copy()->endOfDay()
            )
        ) {
            return $this->errorResponse(
                'Registration deadline has passed.',
                422
            );
        }

        /**
         * All validation checks passed.
         * Create RSVP.
         */
        $rsvp = EventRsvp::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'status' => 'confirmed',
            'rsvp_at' => now(),
        ]);

        return $this->successResponse(
            [
                'rsvp_id' => $rsvp->id,

                'event_id' => $event->id,

                'event_title' => $event->title,

                'event_date' => $event
                    ->date
                    ->toDateString(),

                'event_location' => $event->location,

                'user_name' => $user->name,

                'status' => 'confirmed',

                'rsvp_at' => $rsvp
                    ->rsvp_at
                    ->toDateTimeString(),
            ],
            "RSVP confirmed for \"{$event->title}\".",
            201
        );
    }
}