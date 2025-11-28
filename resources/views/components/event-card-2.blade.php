@props(['event'])

@php
    $eventImage = $event['eventImages'][0]['image'] ?? asset('assets/img/default-event.jpg');
    $eventName = $event['event_name'] ?? 'Event';
    $eventDate = isset($event['event_date']) ? \Carbon\Carbon::parse($event['event_date'])->format('D, M d, Y') : '';
    $startTime = isset($event['start_time']) ? \Carbon\Carbon::parse($event['start_time'])->format('g:i A') : '';
    $endTime = isset($event['end_time']) ? \Carbon\Carbon::parse($event['end_time'])->format('g:i A') : '';
    $location = $event['event_location'] ?? '';
    $category = $event['category'] ?? '';
    $availableSpots = $event['available_spot'] ?? 0;
    $isEventFull = $event['is_event_full'] ?? false;
    $venueDetails = $event['venueDetails'] ?? [];
    $venueName = $venueDetails['company_name'] ?? $venueDetails['user_name'] ?? '';
    $venueImage = $venueDetails['profile'] ?? asset('logo-1.png');
@endphp

<div class="cs_event_card cs_radius_20 overflow-hidden" data-aos="fade-up">
    {{-- Event Image --}}
    <div class="cs_event_image position-relative">
        <img src="{{ $eventImage }}" alt="{{ $eventName }}" class="w-100"
            style="width: 100%; height: 300px; object-fit: cover;"
            onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';"
        >

        {{-- Event Status Badge --}}
        @if($isEventFull)
            <span class="cs_badge cs_badge_danger position-absolute">Fully Booked</span>
        @elseif($availableSpots > 0)
            <span class="cs_badge cs_badge_success position-absolute">{{ $availableSpots }} Spots Left</span>
        @endif

        {{-- Category Badge --}}
        @if($category)
            <span class="cs_category_badge position-absolute">{{ $category }}</span>
        @endif
    </div>

    {{-- Event Details --}}
    <div class="cs_event_body">
        {{-- Event Name --}}
        <h3 class="cs_event_title cs_fs_24 cs_semibold cs_mb_10">
            <a href="{{ route('event.details', $event['_id']) }}">{{ $eventName }}</a>
        </h3>

        {{-- Venue Info --}}
        @if($venueName)
            <div class="cs_venue_info d-flex align-items-center cs_mb_15">
                <img src="{{ $venueImage }}" alt="{{ $venueName }}" class="cs_venue_avatar cs_radius_50">
                <span class="cs_fs_14 cs_medium ms-2">{{ $venueName }}</span>
            </div>
        @endif

        {{-- Event Date & Time --}}
        <div class="cs_event_meta cs_mb_10">
            <div class="cs_meta_item d-flex align-items-center cs_mb_8">
                <i class="fa-regular fa-calendar cs_primary_color me-2"></i>
                <span class="cs_fs_14">{{ $eventDate }}</span>
            </div>
            @if($startTime && $endTime)
                <div class="cs_meta_item d-flex align-items-center cs_mb_8">
                    <i class="fa-regular fa-clock cs_primary_color me-2"></i>
                    <span class="cs_fs_14">{{ $startTime }} - {{ $endTime }}</span>
                </div>
            @endif
        </div>

        {{-- Event Location --}}
        @if($location)
            <div class="cs_event_location d-flex align-items-start cs_mb_15">
                <i class="fa-solid fa-location-dot cs_primary_color me-2 mt-1"></i>
                <span class="cs_fs_14">{{ Str::limit($location, 60) }}</span>
            </div>
        @endif

        {{-- Offerings --}}
        @if(isset($event['offering']) && count($event['offering']) > 0)
            <div class="cs_event_offerings cs_mb_15">
                <div class="d-flex flex-wrap gap-2">
                    @foreach(array_slice($event['offering'], 0, 3) as $offering)
                        <span class="cs_offering_badge">{{ $offering }}</span>
                    @endforeach
                    @if(count($event['offering']) > 3)
                        <span class="cs_offering_badge cs_more">+{{ count($event['offering']) - 3 }} more</span>
                    @endif
                </div>
            </div>
        @endif

        {{-- Action Button --}}
        <a href="{{ route('event.details', $event['_id']) }}"
           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_10 w-100 cs_center">
            <span>{{ $isEventFull ? 'View Details' : 'View Details' }}</span>
            <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

@push('styles')
<style>
    .cs_event_card {
        background: rgba(26, 26, 26, 0.8);
        border: 1px solid rgba(212, 175, 55, 0.2);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .cs_event_card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        border-color: rgba(212, 175, 55, 0.5);
    }

    .cs_event_image {
        height: 250px;
        overflow: hidden;
    }

    .cs_event_image img {
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .cs_event_card:hover .cs_event_image img {
        transform: scale(1.1);
    }

    .cs_badge {
        top: 15px;
        right: 15px;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        z-index: 10;
    }

    .cs_badge_danger {
        background: rgba(220, 53, 69, 0.9);
        color: #fff;
    }

    .cs_badge_success {
        background: rgba(40, 167, 69, 0.9);
        color: #fff;
    }

    .cs_category_badge {
        top: 15px;
        left: 15px;
        background: rgba(212, 175, 55, 0.9);
        color: #1a1a1a;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        z-index: 10;
    }

    .cs_event_body {
        padding: 25px;
    }

    .cs_event_title a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .cs_event_title a:hover {
        color: #D4AF37;
    }

    .cs_venue_avatar {
        width: 35px;
        height: 35px;
        object-fit: cover;
        border: 2px solid #D4AF37;
    }

    .cs_venue_info span {
        color: rgba(255, 255, 255, 0.8);
    }

    .cs_event_meta .cs_meta_item {
        color: rgba(255, 255, 255, 0.7);
    }

    .cs_event_location {
        color: rgba(255, 255, 255, 0.7);
    }

    .cs_offering_badge {
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        color: #D4AF37;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
    }

    .cs_offering_badge.cs_more {
        background: rgba(212, 175, 55, 0.2);
    }

    @media (max-width: 767px) {
        .cs_event_image {
            height: 200px;
        }

        .cs_event_body {
            padding: 20px;
        }
    }
</style>
@endpush
