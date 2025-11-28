@extends('layouts.app')

@section('title', ($event['event_name'] ?? 'Event') . ' - La Dolce Vita')
@section('meta_description', Str::limit($event['description'] ?? 'Exclusive event in Dubai', 160))

@section('content')
    <!-- Start Event Details Section -->
    <div class="cs_height_100 cs_height_lg_80"></div>
    <div class="cs_height_60 cs_height_lg_60"></div>
    <div class="container">
        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <i class="fa-solid fa-circle-info me-2"></i>
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="cs_property_details">
            {{-- Event Header --}}
            <div class="cs_property_header cs_mb_40">
                <div class="cs_property_header_left">
                    <h2 class="cs_fs_49 cs_mb_3" data-aos="fade-down">{{ $event['event_name'] ?? 'Event' }}</h2>
                    <div class="cs_property_location_text">
                        <span>
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <span class="mb-0">{{ $event['event_location'] ?? 'Dubai, UAE' }}</span>
                    </div>
                </div>
                <div class="cs_property_header_right text-end">
                    <h3 class="cs_property_price cs_fs_39 cs_mb_8 gold-text" data-aos="zoom-in">
                        {{ \Carbon\Carbon::parse($event['event_date'])->format('d M Y') }}
                    </h3>
                    <p class="cs_fs_20 cs_semibold mb-0">
                        {{ \Carbon\Carbon::parse($event['start_time'])->format('h:i A') }}
                        @if(isset($event['end_time']))
                            - {{ \Carbon\Carbon::parse($event['end_time'])->format('h:i A') }}
                        @endif
                    </p>
                </div>
            </div>

            <div class="row">
                {{-- Event Info Column --}}
                <div class="col-xl-6 order-xl-2">
                    {{-- Category Badge --}}
                    @if(isset($event['category']))
                        <div class="mb-3">
                            <span class="cs_property_price cs_property_tags cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10">
                                {{ $event['category'] }}
                            </span>
                            @if($event['is_event_full'] ?? false)
                                <span class="cs_property_tags cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 ms-2" style="background: #dc3545;">
                                    Fully Booked
                                </span>
                            @endif
                        </div>
                    @endif

                    {{-- Description --}}
                    <div class="cs_single_property_content cs_radius_20 mb-4">
                        <div class="cs_property_desc">
                            <h3 class="cs_fs_25 cs_semibold cs_mb_15" data-aos="fade-down">Description</h3>
                            @if(isset($event['special_instructions']) && !empty($event['special_instructions']))
                                <div class="cs_special_instructions cs_mb_20">
                                    <pre class="cs_pre_formatted">{{ $event['special_instructions'] }}</pre>
                                </div>
                            @endif
                            @if(isset($event['description']) && !empty($event['description']))
                                <p class="mb-0">{{ $event['description'] }}</p>
                            @endif
                        </div>

                        {{-- Offering --}}
                        @if(isset($event['offering']) && is_array($event['offering']) && count($event['offering']) > 0)
                            <div class="cs_property_desc cs_mt_20">
                                <h4 class="cs_fs_20 cs_semibold cs_mb_10">What's Included:</h4>
                                <ul class="cs_offering_list">
                                    @foreach($event['offering'] as $offer)
                                        <li><i class="fa-solid fa-check cs_primary_color me-2"></i> {{ $offer }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Dress Code --}}
                        @if(isset($event['dress_code']) && is_array($event['dress_code']) && count($event['dress_code']) > 0)
                            <div class="cs_property_desc cs_mt_20">
                                <h4 class="cs_fs_20 cs_semibold cs_mb_10">Dress Code:</h4>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($event['dress_code'] as $code)
                                        <span class="badge bg-secondary">{{ $code }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Spots Available --}}
                    {{-- @if(isset($event['avalible_spot']) && $event['avalible_spot'] > 0)
                        <div class="alert alert-info mb-3">
                            <i class="fa-solid fa-users me-2"></i>
                            <strong>{{ $event['avalible_spot'] }}</strong> spot(s) available
                        </div>
                    @endif --}}

                    {{-- Apply/Login Buttons --}}
                    @if(session('node_token'))
                        {{-- User is logged in --}}
                        {{-- @if($event['is_already_signup'] ?? false)
                            <button type="button"
                                    class="w-100 cs_btn cs_style_1 cs_gray_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                    disabled>
                                <span><i class="fa-solid fa-check me-2"></i>Already Applied</span>
                            </button>
                        @elseif($event['is_event_full'] ?? false)
                            <button type="button"
                                    class="w-100 cs_btn cs_style_1 cs_gray_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                    disabled>
                                <span><i class="fa-solid fa-users-slash me-2"></i>Event Full</span>
                            </button>
                        @elseif(($event['show_status'] ?? '') === 'Apply')
                            <form action="{{ route('events.apply', $event['_id']) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-100 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                        data-aos="fade-up">
                                    <span><i class="fa-solid fa-paper-plane me-2"></i>Apply Now</span>
                                </button>
                            </form>
                        @else
                            <button type="button"
                                    class="w-100 cs_btn cs_style_1 cs_gray_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                    disabled>
                                <span>{{ $event['show_status'] ?? 'Not Available' }}</span>
                            </button>
                        @endif --}}
                        <x-event-apply-button
                            :event="$event"
                            :show-guest-option="true"
                            button-class=""
                            :full-width="true"
                        />
                    @else
                        {{-- User is not logged in --}}
                        <div class="d-flex gap-2">
                            <a href="{{ route('member.login') }}"
                               class="w-50 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 text-center"
                               data-aos="fade-up">
                                <span><i class="fa-solid fa-right-to-bracket me-2"></i>Login to Apply</span>
                            </a>
                            <a href="{{ route('member.register.authentication') }}"
                               class="w-50 cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10 text-center"
                               data-aos="fade-up">
                                <span><i class="fa-solid fa-user-plus me-2"></i>Register</span>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Image Slider Column --}}
                <div class="col-xl-6 order-xl-1">
                    <div class="cs_slider cs_style_1 cs_slider_gap_24 cs_hover_show_arrows position-relative">
                        <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                            data-variable-width="0" data-slides-per-view="1" data-xs-slides="1" data-sm-slides="1"
                            data-md-slides="1" data-lg-slides="1" data-add-slides="1">
                            <div class="cs_slider_wrapper">
                                @if(isset($event['eventImages']) && count($event['eventImages']) > 0)
                                    @foreach($event['eventImages'] as $image)
                                        <div class="cs_slide">
                                            <div class="cs_property_banner cs_radius_20 position-relative">
                                                <img src="{{ $image['image'] }}"
                                                     alt="{{ $event['event_name'] ?? 'Event' }}"
                                                     style="width: 100%; height: 450px; object-fit: cover;"
                                                     onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';">
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="cs_slide">
                                        <div class="cs_property_banner cs_radius_20 position-relative">
                                            <img src="{{ asset('No-Image-Placeholder.svg.png') }}"
                                                 alt="{{ $event['event_name'] ?? 'Event' }}"
                                                 style="width: 100%; height: 450px; object-fit: cover;"
                                                 onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';">
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="cs_height_0 cs_height_lg_40"></div>
                            <div class="cs_slider_arrows cs_style_1 cs_type_2">
                                <div class="cs_left_arrow slick-arrow">
                                    <svg width="42" height="30" viewBox="0 0 42 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z" fill="currentColor"/>
                                    </svg>
                                </div>
                                <div class="cs_right_arrow slick-arrow">
                                    <svg width="42" height="30" viewBox="0 0 42 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z" fill="currentColor"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Venue Features --}}
            @if(isset($event['venueDetail']))
                <ul class="cs_property_features_list cs_mp_0">
                    <li>
                        <div class="cs_center_column text-center">
                            <span class="cs_iconbox_icon cs_center cs_mb_5 cs_primary_color">
                                <i class="fa-solid fa-building"></i>
                            </span>
                            <h2 class="cs_fs_20 cs_semibold mb-0">{{ $event['venueDetail']['user_name'] ?? 'Venue' }}</h2>
                        </div>
                    </li>
                    @if(isset($event['venueDetail']['instagram_handler']))
                        <li>
                            <div class="cs_center_column text-center">
                                <span class="cs_iconbox_icon cs_center cs_mb_5 cs_primary_color">
                                    <i class="fa-brands fa-instagram"></i>
                                </span>
                                <h2 class="cs_fs_20 cs_semibold mb-0">
                                    <a href="https://instagram.com/{{ ltrim($event['venueDetail']['instagram_handler'], '@') }}"
                                       target="_blank" rel="noopener noreferrer" class="gold-text">
                                        {{ $event['venueDetail']['instagram_handler'] }}
                                    </a>
                                </h2>
                            </div>
                        </li>
                    @endif
                    @if(isset($event['venueDetail']['website']))
                        <li>
                            <div class="cs_center_column text-center">
                                <span class="cs_iconbox_icon cs_center cs_mb_5 cs_primary_color">
                                    <i class="fa-solid fa-globe"></i>
                                </span>
                                <h2 class="cs_fs_20 cs_semibold mb-0">
                                    <a href="{{ $event['venueDetail']['website'] }}"
                                       target="_blank" rel="noopener noreferrer" class="gold-text">
                                        Website
                                    </a>
                                </h2>
                            </div>
                        </li>
                    @endif
                    @if(isset($event['venueDetail']['google_review_link']))
                        <li>
                            <div class="cs_center_column text-center">
                                <span class="cs_iconbox_icon cs_center cs_mb_5 cs_primary_color">
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <h2 class="cs_fs_20 cs_semibold mb-0">
                                    <a href="{{ $event['venueDetail']['google_review_link'] }}"
                                       target="_blank" rel="noopener noreferrer" class="gold-text">
                                        Google Reviews
                                    </a>
                                </h2>
                            </div>
                        </li>
                    @endif
                </ul>
            @endif
        </div>

        {{-- Event Details & Location --}}
        <div class="row cs_gap_y_40 mt-5">
            <div class="col-lg-12">
                <div class="cs_single_property_content cs_radius_20">
                    {{-- Event Info --}}
                    <div class="cs_property_info mb-4">
                        <h3 class="cs_fs_25 cs_semibold cs_mb_15" data-aos="fade-down">Event Details</h3>
                        <ul class="cs_property_info_list cs_mp_0">
                            <li>
                                <span class="cs_semibold">Event Date:</span>
                                <span>{{ \Carbon\Carbon::parse($event['event_date'])->format('l, d M Y') }}</span>
                            </li>
                            <li>
                                <span class="cs_semibold">Time:</span>
                                <span>
                                    {{ \Carbon\Carbon::parse($event['start_time'])->format('h:i A') }}
                                    @if(isset($event['end_time']))
                                        - {{ \Carbon\Carbon::parse($event['end_time'])->format('h:i A') }}
                                    @endif
                                </span>
                            </li>
                            <li>
                                <span class="cs_semibold">Category:</span>
                                <span>{{ $event['category'] ?? 'Event' }}</span>
                            </li>
                            @if(isset($event['number_of_guest']))
                                <li>
                                    <span class="cs_semibold">Total Spots:</span>
                                    <span>{{ $event['number_of_guest'] }} guests</span>
                                </li>
                            @endif
                            @if(isset($event['guestCount']))
                                <li>
                                    <span class="cs_semibold">Already Registered:</span>
                                    <span>{{ $event['guestCount'] }} guest(s)</span>
                                </li>
                            @endif
                            @if(isset($event['approve_member']))
                                <li>
                                    <span class="cs_semibold">Approval Type:</span>
                                    <span>{{ $event['approve_member'] }}</span>
                                </li>
                            @endif
                            @if(isset($event['reoccurrence']))
                                <li>
                                    <span class="cs_semibold">Recurrence:</span>
                                    <span>{{ $event['reoccurrence'] }}</span>
                                </li>
                            @endif
                            <li>
                                <span class="cs_semibold">Registration Opens:</span>
                                <span>{{ \Carbon\Carbon::parse($event['start_registration_date'])->format('d M Y, h:i A') }}</span>
                            </li>
                            @if(isset($event['special_event']) && $event['special_event'] == '1')
                                <li>
                                    <span class="cs_semibold">Special Event:</span>
                                    <span class="badge bg-warning">Yes</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    {{-- Location --}}
                    @if(isset($event['event_location']))
                        <div class="cs_property_location">
                            <h3 class="cs_fs_25 cs_semibold cs_mb_15" data-aos="fade-down">Location</h3>
                            <p class="mb-3">
                                <i class="fa-solid fa-location-dot cs_primary_color me-2"></i>
                                <span class="cs_semibold">{{ $event['event_location'] }}</span>
                            </p>
                            @if(isset($event['location']['coordinates']) && is_array($event['location']['coordinates']) && count($event['location']['coordinates']) == 2)
                                <div class="cs_location_map cs_radius_10 cs_mb_10">
                                    <iframe
                                        src="https://www.google.com/maps/embed/v1/place?key=AIzaSyDT4kpp1jhUnlA0URdFTk9lmyZWTW9lTCA&q={{ $event['location']['coordinates'][1] }},{{ $event['location']['coordinates'][0] }}"
                                        width="100%"
                                        height="450"
                                        style="border:0;"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- End Event Details Section -->

    <!-- Start Related Events Section -->
    @if (isset($relatedEvents) && $relatedEvents->count() > 0)
        <section class="cs_slider cs_style_1 cs_slider_gap_24">
            <div class="cs_height_127 cs_height_lg_80"></div>
            <div class="container">
                <div class="cs_section_heading cs_style_1 cs_type_1">
                    <div class="cs_section_heading_left">
                        <h2 class="cs_section_title cs_fs_49 mb-0" data-aos="fade-down" data-aos-offset="100">
                            Similar Events
                        </h2>
                    </div>
                    <div class="cs_section_heading_right">
                        <div class="cs_slider_arrows cs_style_2 cs_type_1" data-aos="fade-left">
                            <div class="cs_left_arrow cs_center cs_radius_10 slick-arrow">
                                <i class="fa-solid fa-arrow-left"></i>
                            </div>
                            <div class="cs_right_arrow cs_center cs_radius_10 slick-arrow">
                                <i class="fa-solid fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cs_height_60 cs_height_lg_40"></div>
                <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                    data-variable-width="0" data-slides-per-view="responsive" data-xs-slides="1" data-sm-slides="2"
                    data-md-slides="2" data-lg-slides="3" data-add-slides="3">
                    <div class="cs_slider_wrapper">
                        @foreach ($relatedEvents as $relatedEvent)
                            <div class="cs_slide">
                                <div class="cs_card cs_style_1">
                                    <a href="{{ route('event.details', $relatedEvent['_id'] ?? '#') }}"
                                        aria-label="View event details"
                                        class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
                                        <img src="{{ $relatedEvent['eventImages'][0]['image'] ?? asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
                                             class="cs_card_img_front"
                                             alt="{{ $relatedEvent['event_name'] ?? 'Event' }}"
                                             style="width: 100%; height: 300px; object-fit: cover;"
                                             onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';">
                                        <span class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
                                            {{ $relatedEvent['category'] ?? 'Event' }}
                                        </span>
                                    </a>
                                    <div class="cs_card_content">
                                        <ul class="cs_property_features cs_mb_23 list-unstyled">
                                            <li>
                                                <span class="cs_primary_color">
                                                    <i class="fa-regular fa-calendar"></i>
                                                </span>
                                                <span>{{ \Carbon\Carbon::parse($relatedEvent['event_date'])->format('d M Y') }}</span>
                                            </li>
                                            <li>
                                                <span class="cs_primary_color">
                                                    <i class="fa-regular fa-clock"></i>
                                                </span>
                                                <span>{{ \Carbon\Carbon::parse($relatedEvent['start_time'])->format('h:i A') }}</span>
                                            </li>
                                        </ul>
                                        <hr class="cs_mb_17 mt-0">
                                        <div class="cs_property_info">
                                            <div class="cs_property_info_text">
                                                <h3 class="cs_property_title cs_fs_25 cs_mb_10">
                                                    <a href="{{ route('event.details', $relatedEvent['_id'] ?? '#') }}"
                                                        aria-label="View event details">
                                                        {{ Str::limit($relatedEvent['event_name'] ?? 'Event', 50) }}
                                                    </a>
                                                </h3>
                                                <div class="cs_property_location_text">
                                                    <span>
                                                        <i class="fa-solid fa-location-dot"></i>
                                                    </span>
                                                    <p class="mb-0">
                                                        {{ Str::limit($relatedEvent['event_location'] ?? 'Dubai', 40) }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="cs_property_view_btn">
                                                <a href="{{ route('event.details', $relatedEvent['_id'] ?? '#') }}"
                                                    aria-label="View event details"
                                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20">
                                                    <span>View Details</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="cs_height_134 cs_height_lg_80"></div>
        </section>
    @endif
    <!-- End Related Events Section -->
@endsection

@push('styles')
<style>
    .cs_pre_formatted {
        white-space: pre-wrap;
        font-family: inherit;
        background: rgba(212, 175, 55, 0.1);
        padding: 15px;
        border-radius: 8px;
        border-left: 3px solid #D4AF37;
        line-height: 1.8;
    }

    .cs_offering_list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .cs_offering_list li {
        padding: 8px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .cs_offering_list li:last-child {
        border-bottom: none;
    }

    .gold-text {
        color: #D4AF37 !important;
    }

    .gold-text:hover {
        color: #B8941F !important;
    }
</style>
@endpush
