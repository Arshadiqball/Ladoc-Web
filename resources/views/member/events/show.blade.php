@extends('layouts.app')

@section('title', $event['event_name'] ?? 'Event Details')

@php
    $eventId = $event['_id'] ?? '';
    $eventName = $event['event_name'] ?? 'Event';
    $eventImages = $event['event_images'] ?? [];
    $eventDescription = $event['description'] ?? '';
    $eventDate = isset($event['event_date']) ? \Carbon\Carbon::parse($event['event_date']) : null;
    $startTime = isset($event['start_time']) ? \Carbon\Carbon::parse($event['start_time']) : null;
    $endTime = isset($event['end_time']) ? \Carbon\Carbon::parse($event['end_time']) : null;
    $eventCategory = $event['category'] ?? '';
    $eventPrice = $event['ticket_price'] ?? 0;
    $eventCapacity = $event['capacity'] ?? 0;
    $attendeesCount = $event['attendees_count'] ?? 0;
    $venueDetails = $event['venueDetails'] ?? null;
    $venueName = $venueDetails['user_name'] ?? $venueDetails['company_name'] ?? '';
    $venueProfile = $venueDetails['profile'] ?? asset('assets/img/default-venue.jpg');
    $venueAddress = $venueDetails['address'] ?? '';
    $isFeatured = $event['is_featured'] ?? false;
    $isTrending = $event['is_trending'] ?? false;
@endphp

@section('content')
<div class="cs_dashboard_content">
    {{-- Breadcrumb --}}
    <div class="cs_breadcrumb_wrapper">
        <a href="{{ route('member.dashboard') }}" class="cs_breadcrumb_link">Dashboard</a>
        <span class="cs_breadcrumb_sep">/</span>
        <a href="{{ route('member.events.index') }}" class="cs_breadcrumb_link">Events</a>
        <span class="cs_breadcrumb_sep">/</span>
        <span class="cs_breadcrumb_current">{{ Str::limit($eventName, 30) }}</span>
    </div>

    <div class="cs_height_20"></div>

    {{-- Event Details Card --}}
    <div class="cs_event_details_wrapper">
        {{-- Event Header --}}
        <div class="cs_event_header">
            {{-- Image Gallery --}}
            @if(count($eventImages) > 0)
                <div class="cs_event_gallery">
                    <div class="cs_gallery_main">
                        <img src="{{ $eventImages[0] }}" alt="{{ $eventName }}" id="mainImage">

                        {{-- Badges Overlay --}}
                        <div class="cs_event_badges_overlay">
                            @if($isFeatured)
                                <span class="cs_badge cs_badge_featured">
                                    <i class="fa-solid fa-star"></i> Featured
                                </span>
                            @endif
                            @if($isTrending)
                                <span class="cs_badge cs_badge_trending">
                                    <i class="fa-solid fa-fire"></i> Trending
                                </span>
                            @endif
                        </div>
                    </div>

                    @if(count($eventImages) > 1)
                        <div class="cs_gallery_thumbnails">
                            @foreach($eventImages as $index => $image)
                                <div class="cs_thumbnail {{ $index === 0 ? 'active' : '' }}"
                                     onclick="changeImage('{{ $image }}', this)">
                                    <img src="{{ $image }}" alt="Image {{ $index + 1 }}">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- Event Title & Meta --}}
            <div class="cs_event_header_info">
                @if($eventCategory)
                    <span class="cs_category_tag">{{ $eventCategory }}</span>
                @endif

                <h1 class="cs_event_detail_title">{{ $eventName }}</h1>

                <div class="cs_event_quick_info">
                    @if($eventDate)
                        <div class="cs_quick_info_item">
                            <i class="fa-solid fa-calendar-days"></i>
                            <div>
                                <span class="cs_info_label">Date</span>
                                <span class="cs_info_value">{{ $eventDate->format('l, F d, Y') }}</span>
                            </div>
                        </div>
                    @endif

                    @if($startTime && $endTime)
                        <div class="cs_quick_info_item">
                            <i class="fa-solid fa-clock"></i>
                            <div>
                                <span class="cs_info_label">Time</span>
                                <span class="cs_info_value">{{ $startTime->format('g:i A') }} - {{ $endTime->format('g:i A') }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="cs_quick_info_item">
                        <i class="fa-solid fa-ticket"></i>
                        <div>
                            <span class="cs_info_label">Price</span>
                            <span class="cs_info_value">
                                @if($eventPrice > 0)
                                    AED {{ number_format($eventPrice) }}
                                @else
                                    Free Entry
                                @endif
                            </span>
                        </div>
                    </div>

                    @if($eventCapacity > 0)
                        <div class="cs_quick_info_item">
                            <i class="fa-solid fa-users"></i>
                            <div>
                                <span class="cs_info_label">Capacity</span>
                                <span class="cs_info_value">{{ $attendeesCount }} / {{ $eventCapacity }}</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="cs_divider"></div>

        {{-- Event Description --}}
        @if($eventDescription)
            <div class="cs_event_section">
                <h2 class="cs_section_title">About This Event</h2>
                <div class="cs_event_description">
                    {!! nl2br(e($eventDescription)) !!}
                </div>
            </div>

            <div class="cs_divider"></div>
        @endif

        {{-- Venue Information --}}
        @if($venueDetails)
            <div class="cs_event_section">
                <h2 class="cs_section_title">Venue</h2>
                <div class="cs_venue_card">
                    <div class="cs_venue_avatar">
                        <img src="{{ $venueProfile }}" alt="{{ $venueName }}">
                    </div>
                    <div class="cs_venue_info">
                        <h3 class="cs_venue_name">{{ $venueName }}</h3>
                        @if($venueAddress)
                            <p class="cs_venue_address">
                                <i class="fa-solid fa-location-dot"></i>
                                {{ $venueAddress }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="cs_divider"></div>
        @endif

        {{-- Action Buttons --}}
        <div class="cs_event_section">
            <div class="cs_event_actions">
                <button type="button" class="cs_btn cs_btn_primary cs_btn_lg">
                    <i class="fa-solid fa-ticket me-2"></i>
                    Book Now
                </button>
                <button type="button" class="cs_btn cs_btn_secondary cs_btn_lg">
                    <i class="fa-solid fa-share-nodes me-2"></i>
                    Share Event
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Event Details Wrapper */
    .cs_event_details_wrapper {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        padding: 40px;
    }

    /* Event Header */
    .cs_event_header {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    /* Gallery */
    .cs_event_gallery {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .cs_gallery_main {
        position: relative;
        height: 400px;
        border-radius: 15px;
        overflow: hidden;
        background: rgba(0, 0, 0, 0.5);
    }

    .cs_gallery_main img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cs_event_badges_overlay {
        position: absolute;
        top: 20px;
        left: 20px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .cs_gallery_thumbnails {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 10px;
    }

    .cs_thumbnail {
        height: 80px;
        border-radius: 10px;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .cs_thumbnail:hover,
    .cs_thumbnail.active {
        border-color: #D4AF37;
    }

    .cs_thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Event Header Info */
    .cs_event_header_info {
        display: flex;
        flex-direction: column;
    }

    .cs_category_tag {
        display: inline-block;
        background: rgba(212, 175, 55, 0.2);
        color: #D4AF37;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 700;
        width: fit-content;
        margin-bottom: 15px;
    }

    .cs_event_detail_title {
        color: #fff;
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 25px;
        line-height: 1.3;
    }

    .cs_event_quick_info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .cs_quick_info_item {
        display: flex;
        gap: 15px;
        padding: 20px;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 15px;
        border: 1px solid rgba(212, 175, 55, 0.1);
    }

    .cs_quick_info_item i {
        color: #D4AF37;
        font-size: 24px;
        width: 30px;
        flex-shrink: 0;
    }

    .cs_info_label {
        display: block;
        color: rgba(255, 255, 255, 0.6);
        font-size: 12px;
        margin-bottom: 3px;
    }

    .cs_info_value {
        display: block;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
    }

    /* Section Title */
    .cs_section_title {
        color: #fff;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    /* Description */
    .cs_event_description {
        color: rgba(255, 255, 255, 0.8);
        font-size: 16px;
        line-height: 1.8;
    }

    /* Venue Card */
    .cs_venue_card {
        display: flex;
        gap: 20px;
        padding: 25px;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 15px;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .cs_venue_avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        overflow: hidden;
        border: 3px solid #D4AF37;
        flex-shrink: 0;
    }

    .cs_venue_avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cs_venue_info {
        flex: 1;
    }

    .cs_venue_name {
        color: #fff;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .cs_venue_address {
        color: rgba(255, 255, 255, 0.7);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }

    .cs_venue_address i {
        color: #D4AF37;
    }

    /* Event Actions */
    .cs_event_actions {
        display: flex;
        gap: 15px;
    }

    .cs_btn_lg {
        padding: 15px 35px;
        font-size: 16px;
        flex: 1;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .cs_event_header {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .cs_gallery_main {
            height: 300px;
        }

        .cs_event_detail_title {
            font-size: 28px;
        }

        .cs_event_quick_info {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .cs_event_details_wrapper {
            padding: 20px;
        }

        .cs_gallery_main {
            height: 250px;
        }

        .cs_event_detail_title {
            font-size: 24px;
        }

        .cs_quick_info_item {
            padding: 15px;
        }

        .cs_quick_info_item i {
            font-size: 20px;
        }

        .cs_venue_card {
            flex-direction: column;
            text-align: center;
        }

        .cs_venue_avatar {
            margin: 0 auto;
        }

        .cs_event_actions {
            flex-direction: column;
        }

        .cs_btn_lg {
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function changeImage(imageUrl, thumbnail) {
        document.getElementById('mainImage').src = imageUrl;

        // Update active thumbnail
        document.querySelectorAll('.cs_thumbnail').forEach(t => t.classList.remove('active'));
        thumbnail.classList.add('active');
    }
</script>
@endpush
