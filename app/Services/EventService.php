<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Carbon;

class EventService
{
    /**
     * Get featured events
     */
    public function getFeaturedEvents($limit = 6)
    {
        return Event::with(['venue', 'category'])
            ->featured()
            ->active()
            ->upcoming()
            ->orderBy('start_date')
            ->take($limit)
            ->get();
    }

    /**
     * Get events by date range
     */
    public function getEventsByDateRange(Carbon $startDate, Carbon $endDate)
    {
        return Event::with(['venue', 'category'])
            ->active()
            ->whereBetween('start_date', [$startDate, $endDate])
            ->orderBy('start_date')
            ->get();
    }

    /**
     * Search events
     */
    public function searchEvents($query, $filters = [])
    {
        $events = Event::with(['venue', 'category'])
            ->active()
            ->upcoming();

        // Search by title or description
        if ($query) {
            $events->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });
        }

        // Filter by category
        if (isset($filters['category'])) {
            $events->where('category_id', $filters['category']);
        }

        // Filter by venue
        if (isset($filters['venue'])) {
            $events->where('venue_id', $filters['venue']);
        }

        // Filter by date
        if (isset($filters['date'])) {
            $events->whereDate('start_date', $filters['date']);
        }

        // Filter by price range
        if (isset($filters['min_price'])) {
            $events->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $events->where('price', '<=', $filters['max_price']);
        }

        return $events->orderBy('start_date')->paginate(12);
    }

    /**
     * Get related events
     */
    public function getRelatedEvents(Event $event, $limit = 3)
    {
        return Event::with(['venue', 'category'])
            ->active()
            ->upcoming()
            ->where('id', '!=', $event->id)
            ->where(function ($query) use ($event) {
                $query->where('venue_id', $event->venue_id)
                      ->orWhere('category_id', $event->category_id);
            })
            ->orderBy('start_date')
            ->take($limit)
            ->get();
    }
}
