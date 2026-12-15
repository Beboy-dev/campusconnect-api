<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description', 'location',
        'date', 'time_start', 'time_end', 'category',
        'status', 'capacity', 'is_free', 'contact_email',
        'registration_deadline',
    ];

    protected $casts = [
        'date'                  => 'date',
        'registration_deadline' => 'date',
        'is_free'               => 'boolean',
        'capacity'              => 'integer',
    ];

    // ─── Relationships ─────────────────────────────────────────────

    /**
     * The user who organizes this event.
     */
    public function organizer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias for backwards compatibility.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * All RSVP records for this event.
     */
    public function rsvps()
    {
        return $this->hasMany(EventRsvp::class);
    }

    /**
     * All users who have RSVPed (many-to-many via event_rsvps).
     */
    public function attendees()
    {
        return $this->belongsToMany(User::class, 'event_rsvps')
                    ->withPivot('status', 'rsvp_at')
                    ->withTimestamps();
    }

    // ─── Computed Accessors ────────────────────────────────────────

    /**
     * Number of confirmed RSVPs.
     */
    public function getRsvpCountAttribute(): int
    {
        return $this->rsvps()->where('status', 'confirmed')->count();
    }

    /**
     * Seats still available.
     */
    public function getSeatsAvailableAttribute(): int
    {
        return max(0, $this->capacity - $this->rsvp_count);
    }

    /**
     * Is the event fully booked?
     */
    public function getIsFullAttribute(): bool
    {
        return $this->rsvp_count >= $this->capacity;
    }

    // ─── Query Scopes ──────────────────────────────────────────────

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
                     ->where('date', '>=', now()->toDateString());
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }
}