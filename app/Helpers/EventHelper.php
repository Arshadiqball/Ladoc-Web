<?php

namespace App\Helpers;

use Carbon\Carbon;

class EventHelper
{
    /**
     * Format event data from API for consistent display
     */
    public static function formatEvent($event)
    {
        return [
            'id' => $event['_id'] ?? $event['id'] ?? null,
            'name' => $event['event_name'] ?? $event['name'] ?? 'Event',
            'image' => $event['eventImg'] ?? $event['event_image'] ?? asset('assets/img/default-event.jpg'),
            'date' => isset($event['event_date']) ? Carbon::parse($event['event_date']) : null,
            'location' => $event['location'] ?? $event['venue_name'] ?? '',
            'description' => $event['description'] ?? '',
            'price' => $event['price'] ?? 0,
            'is_featured' => $event['is_featured'] ?? false,
            'is_trending' => $event['is_trending'] ?? false,
        ];
    }

    /**
     * Format multiple events
     */
    public static function formatEvents($events)
    {
        return array_map([self::class, 'formatEvent'], $events);
    }
}
