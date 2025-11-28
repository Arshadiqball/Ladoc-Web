{{-- resources/views/components/event-card.blade.php --}}
@props(['event'])

@php
    // Check if $event is an array (from API) or an object (Eloquent model)
    $isArray = is_array($event);

    // Helper function to get value from array or object
    $getValue = function($key, $default = null) use ($event, $isArray) {
        if ($isArray) {
            return $event[$key] ?? $default;
        }
        return $event->{$key} ?? $default;
    };

    // Extract values based on source type
    if ($isArray) {
        // API data structure
        $eventId = $getValue('_id');
        $eventSlug = $eventId; // Use ID as slug for API data
        $eventTitle = $getValue('event_name', 'Event');
        $eventImage = isset($event['eventImages'][0]['image']) ? $event['eventImages'][0]['image'] : asset('assets/img/default-event.jpg');
        $eventHoverImage = isset($event['eventImages'][1]['image']) ? $event['eventImages'][1]['image'] : $eventImage;
        $categoryName = $getValue('category', 'Event');
        $eventDate = isset($event['event_date']) ? \Carbon\Carbon::parse($event['event_date'])->format('M d, Y') : 'Date TBA';
        $startTime = isset($event['start_time']) ? \Carbon\Carbon::parse($event['start_time'])->format('g:i A') : '';
        $endTime = isset($event['end_time']) ? \Carbon\Carbon::parse($event['end_time'])->format('g:i A') : '';
        $eventTime = $endTime ? "$startTime - $endTime" : ($startTime ?: 'Time TBA');
        $venueName = isset($event['venueDetails']['company_name']) ? $event['venueDetails']['company_name'] : (isset($event['venueDetails']['user_name']) ? $event['venueDetails']['user_name'] : 'Venue TBA');
        $eventDescription = $getValue('special_instructions', '');
    } else {
        // Eloquent model structure
        $eventSlug = $getValue('slug');
        $eventTitle = $getValue('title', 'Event');
        $eventImage = $getValue('image', asset('assets/img/default-event.jpg'));
        $eventHoverImage = $getValue('hover_image', $eventImage);
        $categoryName = $getValue('category_name', 'Event');
        $eventDate = optional($event->date)->format('M d, Y') ?? 'Date TBA';
        $eventTime = $getValue('time', 'Time TBA');
        $venueName = optional($event->venue)->name ?? 'Venue TBA';
        $eventDescription = $getValue('description', '');
    }
@endphp

<div class="cs_card cs_style_1">
    <a href="{{ route('events.show', $eventSlug) }}"
       aria-label="View event details link"
       class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">

        <img src="{{ $eventImage }}"
             class="cs_card_img_front"
             alt="{{ $eventTitle }}"
             style="width: 100%; height: 300px; object-fit: cover;"
             onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';"
            >
        <img src="{{ $eventHoverImage }}"
             class="cs_card_img_back"
             alt="{{ $eventTitle }}">
        <span class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
            {{ $categoryName }}
        </span>
    </a>
    <div class="cs_card_content">
        <ul class="cs_property_features cs_mb_23 list-unstyled">
            <li>
                <span class="cs_primary_color">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M17 14C17.5523 14 18 13.5523 18 13C18 12.4477 17.5523 12 17 12C16.4477 12 16 12.4477 16 13C16 13.5523 16.4477 14 17 14Z" fill="currentColor"/>
                        <path d="M17 18C17.5523 18 18 17.5523 18 17C18 16.4477 17.5523 16 17 16C16.4477 16 16 16.4477 16 17C16 17.5523 16.4477 18 17 18Z" fill="currentColor"/>
                    </svg>
                </span>
                <span>{{ $eventDate }}</span>
            </li>
            <li>
                <span class="cs_primary_color">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" fill="currentColor"/>
                        <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z" fill="currentColor"/>
                    </svg>
                </span>
                <span>{{ $eventTime }}</span>
            </li>
            <li>
                <span class="cs_primary_color">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="currentColor"/>
                    </svg>
                </span>
                <span>{{ $venueName }}</span>
            </li>
        </ul>
        <h3 class="cs_card_title cs_fs_25 cs_semibold cs_mb_17">
            <a href="{{ route('events.show', $eventSlug) }}"
               aria-label="Event details page link">{{ $eventTitle }}</a>
        </h3>
        <p class="cs_card_subtitle mb-0">{{ Str::limit(strip_tags($eventDescription), 100) }}</p>
        <div class="cs_height_25"></div>
        <a href="{{ route('events.show', $eventSlug) }}"
           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20"
           aria-label="Event details page link">
            <span>View Details</span>
            <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </a>
    </div>
</div>
