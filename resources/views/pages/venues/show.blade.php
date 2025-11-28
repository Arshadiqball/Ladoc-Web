{{-- resources/views/pages/venues/show.blade.php --}}
@extends('layouts.app')

@section('title', $venue['company_name'] ?? $venue['user_name'] . ' - La Dolce Vita')
@section('meta_description', $venue['description'] ?? '')

@section('content')
    {{-- Property Details Section --}}
    <section>
        <div class="cs_height_100 cs_height_lg_80"></div>
        <div class="container">
            {{-- Property Header --}}
            <div class="cs_property_header d-flex align-items-end justify-content-between gap-3 flex-wrap cs_mb_32">
                <div class="cs_property_header_left">
                    <h2 class="cs_property_title cs_fs_39 mb-0">{{ $venue['company_name'] ?? $venue['user_name'] ?? 'Venue' }}</h2>
                    <p class="cs_property_subtitle cs_primary_color mb-0">
                        <span>{{ $venue['venue_location'] ?? 'Dubai, UAE' }}</span>
                    </p>
                </div>
                <div class="cs_property_header_right">
                    <h3 class="cs_property_price cs_fs_39 cs_mb_8 gold-text" data-aos="zoom-in">
                        {{ isset($venue['events']) ? count($venue['events']) : 0 }} Events
                    </h3>
                    <p class="cs_fs_20 cs_semibold mb-0">{{ $venue['venue_location'] ?? 'Dubai, UAE' }}</p>
                </div>
            </div>

            <div class="row">
                {{-- Right Column (Description & Tags) --}}
                <div class="col-xl-6 order-xl-2">
                    {{-- What We Offer Tags --}}
                    @if (!empty($venue['what_we_offer']) && is_array($venue['what_we_offer']))
                        <div class="mb-3">
                            @foreach ($venue['what_we_offer'] as $offer)
                                <span
                                    class="cs_property_price cs_property_tags cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10">
                                    {{ $offer }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Description --}}
                    <div class="cs_single_property_content cs_radius_20 mb-4">
                        <div class="cs_property_desc">
                            <h3 class="cs_fs_25 cs_semibold cs_mb_15" data-aos="fade-down">Description</h3>
                            <p class="mb-0">{{ $venue['description'] ?? 'No description available' }}</p>
                        </div>
                    </div>

                    {{-- Additional Info --}}
                    @if (!empty($venue['instagram_handler']) || !empty($venue['website']) || !empty($venue['google_review_link']))
                        <div class="cs_single_property_content cs_radius_20 mb-4">
                            <div class="cs_property_desc">
                                <h3 class="cs_fs_25 cs_semibold cs_mb_15" data-aos="fade-down">Connect With Us</h3>
                                <ul class="list-unstyled">
                                    @if (!empty($venue['instagram_handler']))
                                        <li class="mb-2">
                                            <span class="cs_primary_color">Instagram:</span>
                                            <a href="https://instagram.com/{{ ltrim($venue['instagram_handler'], '@') }}" target="_blank">
                                                {{ $venue['instagram_handler'] }}
                                            </a>
                                        </li>
                                    @endif
                                    @if (!empty($venue['website']))
                                        <li class="mb-2">
                                            <span class="cs_primary_color">Website:</span>
                                            <a href="{{ Str::startsWith($venue['website'], 'http') ? $venue['website'] : 'https://' . $venue['website'] }}" target="_blank">
                                                {{ $venue['website'] }}
                                            </a>
                                        </li>
                                    @endif
                                    @if (!empty($venue['google_review_link']))
                                        <li class="mb-2">
                                            <span class="cs_primary_color">Google Reviews:</span>
                                            <a href="{{ $venue['google_review_link'] }}" target="_blank">
                                                Leave a Review
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{-- View Events Button --}}
                    <a href="{{ route('events.index', ['venue' => $venue['_id'] ?? '']) }}"
                        class="w-100 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 aos-init aos-animate"
                        data-aos="fade-up">
                        <span>View All Events</span>
                    </a>
                </div>

                {{-- Left Column (Image Slider) --}}
                <div class="col-xl-6 order-xl-1">
                    <div class="cs_slider cs_style_1 cs_slider_gap_24 cs_hover_show_arrows position-relative">
                        <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                            data-variable-width="0" data-slides-per-view="1" data-xs-slides="1" data-sm-slides="1"
                            data-md-slides="1" data-lg-slides="1" data-add-slides="1">
                            <div class="cs_slider_wrapper">
                                {{-- Profile/Featured Image --}}
                                @if (!empty($venue['profile']))
                                    <div class="cs_slide">
                                        <div class="cs_property_banner cs_radius_20 position-relative">
                                            <img src="{{ $venue['profile'] }}"
                                                alt="{{ $venue['company_name'] ?? $venue['user_name'] ?? 'Venue' }}"
                                                onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                        </div>
                                    </div>
                                @else
                                    <div class="cs_slide">
                                        <div class="cs_property_banner cs_radius_20 position-relative">
                                            <img src="{{ asset('no-image.jpg') }}"
                                                alt="{{ $venue['company_name'] ?? $venue['user_name'] ?? 'Venue' }}">
                                        </div>
                                    </div>
                                @endif

                                {{-- Gallery Images (if available) --}}
                                @if (!empty($venue['gallery_images']) && is_array($venue['gallery_images']))
                                    @foreach ($venue['gallery_images'] as $image)
                                        <div class="cs_slide">
                                            <div class="cs_property_banner cs_radius_20 position-relative">
                                                <img src="{{ $image }}"
                                                    alt="{{ $venue['company_name'] ?? $venue['user_name'] ?? 'Venue' }}"
                                                    onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div class="cs_height_0 cs_height_lg_40"></div>
                            <div class="cs_slider_arrows cs_style_1 cs_type_2">
                                <div class="cs_left_arrow cs_center cs_white_bg cs_primary_color cs_shadow_1 cs_transition_4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15 19.92L8.48 13.4C7.71 12.63 7.71 11.37 8.48 10.6L15 4.08"
                                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                                <div class="cs_right_arrow cs_center cs_white_bg cs_primary_color cs_shadow_1 cs_transition_4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.91016 19.92L15.4302 13.4C16.2002 12.63 16.2002 11.37 15.4302 10.6L8.91016 4.08"
                                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                            stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_134 cs_height_lg_80"></div>
    </section>

    {{-- Venue Contact Information Section --}}
    <section class="cs_gray_bg_1">
        <div class="cs_height_100 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_section_heading cs_style_1 text-center">
                <h2 class="cs_section_title cs_fs_50 mb-0" data-aos="fade-up">Contact Information</h2>
            </div>
            <div class="cs_height_50 cs_height_lg_30"></div>
            <div class="row cs_gap_y_20">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cs_iconbox cs_style_1 text-center">
                        <div class="cs_iconbox_icon cs_primary_color cs_center cs_mb_18" >
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.97 18.33c0 .36-.08.73-.25 1.09-.17.36-.39.7-.68 1.02-.49.54-1.03.93-1.64 1.18-.6.25-1.25.38-1.95.38-1.02 0-2.11-.24-3.26-.73s-2.3-1.15-3.44-1.98c-1.14-.84-2.24-1.79-3.28-2.85-1.03-1.06-1.98-2.14-2.82-3.25-.83-1.11-1.48-2.21-1.96-3.3-.48-1.09-.72-2.12-.72-3.08 0-.68.12-1.33.36-1.93.24-.61.62-1.17 1.15-1.67C4.15.76 4.85.32 5.59.32c.28 0 .56.06.81.18.26.12.49.3.67.56l2.32 3.27c.18.25.31.48.4.7.09.21.14.42.14.61 0 .24-.07.48-.21.71-.13.23-.32.47-.56.71l-.76.79c-.11.11-.16.24-.16.4 0 .08.01.15.03.23.03.08.06.14.08.2.18.33.49.76.93 1.28.45.52.93 1.05 1.45 1.58.54.53 1.06 1.02 1.59 1.47.52.44.95.74 1.29.92.05.02.11.05.18.08.08.03.16.04.25.04.17 0 .3-.06.41-.17l.76-.75c.25-.25.49-.44.72-.56.23-.14.46-.21.71-.21.19 0 .39.04.61.13.22.09.45.22.7.39l3.31 2.35c.26.18.44.39.55.64.1.25.16.5.16.78z" fill="currentColor"/>
                            </svg>
                        </div>
                        <h3 class="cs_iconbox_title cs_fs_25 cs_mb_10">Phone</h3>
                        <div class="cs_iconbox_subtitle">
                            @if (!empty($venue['phone']))
                                <a href="tel:+{{ $venue['ccode'] ?? '' }}{{ $venue['phone'] }}">
                                    +{{ $venue['ccode'] ?? '' }} {{ $venue['phone'] }}
                                </a>
                            @else
                                <span>Not available</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cs_iconbox cs_style_1 text-center">
                        <div class="cs_iconbox_icon cs_primary_color cs_center cs_mb_18">
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17 20.5H7C4 20.5 2 19 2 15.5V8.5C2 5 4 3.5 7 3.5H17C20 3.5 22 5 22 8.5V15.5C22 19 20 20.5 17 20.5Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17 9L13.87 11.5C12.84 12.32 11.15 12.32 10.12 11.5L7 9" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="cs_iconbox_title cs_fs_25 cs_mb_10">Email</h3>
                        <div class="cs_iconbox_subtitle">
                            @if (!empty($venue['email']))
                                <a href="mailto:{{ $venue['email'] }}">{{ $venue['email'] }}</a>
                            @else
                                <span>Not available</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="cs_iconbox cs_style_1 text-center">
                        <div class="cs_iconbox_icon cs_primary_color cs_center cs_mb_18">
                            <svg width="50" height="50" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 13.43C13.7231 13.43 15.12 12.0331 15.12 10.31C15.12 8.58687 13.7231 7.19 12 7.19C10.2769 7.19 8.88 8.58687 8.88 10.31C8.88 12.0331 10.2769 13.43 12 13.43Z" stroke="currentColor" stroke-width="1.5"/>
                                <path d="M3.62001 8.49C5.59001 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.39001 20.54C5.63001 17.88 2.47001 13.57 3.62001 8.49Z" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                        </div>
                        <h3 class="cs_iconbox_title cs_fs_25 cs_mb_10">Location</h3>
                        <div class="cs_iconbox_subtitle">{{ $venue['venue_location'] ?? 'Dubai, UAE' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_100 cs_height_lg_80"></div>
    </section>

    {{-- Events at this Venue --}}
    {{-- @if (!empty($venue['events']) && count($venue['events']) > 0)
        <section>
            <div class="cs_height_100 cs_height_lg_80"></div>
            <div class="container">
                <div class="cs_section_heading cs_style_1 d-flex align-items-center justify-content-between">
                    <h2 class="cs_section_title cs_fs_50 mb-0" data-aos="fade-up">Upcoming Events</h2>
                    <a href="{{ route('events.index', ['venue' => $venue['_id'] ?? '']) }}"
                        class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                        data-aos="fade-up">
                        <span>View All Events</span>
                    </a>
                </div>
                <div class="cs_height_50 cs_height_lg_30"></div>
                <div class="row">
                    @foreach (array_slice($venue['events'], 0, 3) as $event)
                        <div class="col-xl-4 col-md-6">
                            <div class="cs_card cs_style_1 cs_radius_20 overflow-hidden cs_mb_30" data-aos="fade-up">
                                <a href="{{ route('events.show', $event['slug'] ?? $event['_id'] ?? '') }}"
                                    class="cs_card_thumb position-relative d-block cs_mb_20"
                                    aria-label="View event details link">
                                    <img src="{{ !empty($event['featured_image']) ? $event['featured_image'] : asset('no-image.jpg') }}"
                                        class="cs_card_img_front"
                                        alt="{{ $event['name'] ?? 'Event' }}"
                                        onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                    @if (!empty($event['event_type']))
                                        <span class="cs_property_badge cs_white_color cs_primary_bg cs_radius_5">
                                            {{ ucfirst($event['event_type']) }} 🥂
                                        </span>
                                    @endif
                                </a>
                                <div class="cs_card_content">
                                    <ul class="cs_property_features cs_mb_23 list-unstyled">
                                        @if (!empty($event['event_date']))
                                            <li>
                                                <span class="cs_primary_color">
                                                    <svg width="20" height="20" viewBox="0 0 24 24"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M8 2V5M16 2V5M3.5 9.09H20.5M21 8.5V17C21 20 19.5 22 16 22H8C4.5 22 3 20 3 17V8.5C3 5.5 4.5 3.5 8 3.5H16C19.5 3.5 21 5.5 21 8.5Z"
                                                            stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </span>
                                                {{ \Carbon\Carbon::parse($event['event_date'])->format('F d, Y') }}
                                            </li>
                                        @endif
                                        @if (!empty($event['event_time']))
                                            <li>
                                                <span class="cs_primary_color">
                                                    <svg width="20" height="20" viewBox="0 0 24 24"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"
                                                            fill="currentColor" />
                                                        <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                                {{ \Carbon\Carbon::parse($event['event_time'])->format('g:i A') }}
                                            </li>
                                        @endif
                                    </ul>
                                    <h3 class="cs_property_title cs_fs_25 cs_mb_10">
                                        <a href="{{ route('events.show', $event['slug'] ?? $event['_id'] ?? '') }}"
                                            aria-label="View event details link">
                                            {{ $event['name'] ?? 'Event' }}
                                        </a>
                                    </h3>
                                    <div class="cs_property_info">
                                        <div class="cs_property_info_text">
                                            <div class="cs_property_location_text">
                                                <span>
                                                    <svg width="20" height="20" viewBox="0 0 20 20"
                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M10.001 19.9992L9.4143 19.5033C7.5793 17.9508 1.5918 12.5633 1.5918 8.40917C1.5918 3.7725 5.3643 0 10.001 0C14.6376 0 18.4101 3.7725 18.4101 8.40917C18.4101 12.5633 12.4226 17.9508 10.5876 19.5033L10.001 19.9992ZM10.001 0.833333C5.82346 0.833333 2.42513 4.23167 2.42513 8.40917C2.42513 12.3025 8.69513 17.8033 9.9518 18.8675L10.001 18.9092L10.0501 18.8675C11.3068 17.8042 17.5768 12.3025 17.5768 8.40917C17.5768 4.23167 14.1785 0.833333 10.001 0.833333Z"
                                                            fill="currentColor" />
                                                        <path
                                                            d="M9.99935 11.6667C8.16102 11.6667 6.66602 10.1717 6.66602 8.33333C6.66602 6.495 8.16102 5 9.99935 5C11.8377 5 13.3327 6.495 13.3327 8.33333C13.3327 10.1717 11.8377 11.6667 9.99935 11.6667ZM9.99935 5.83333C8.62102 5.83333 7.49935 6.955 7.49935 8.33333C7.49935 9.71167 8.62102 10.8333 9.99935 10.8333C11.3777 10.8333 12.4993 9.71167 12.4993 8.33333C12.4993 6.955 11.3777 5.83333 9.99935 5.83333Z"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <p class="mb-0">{{ $event['location'] ?? $venue['venue_location'] ?? 'Dubai, UAE' }}</p>
                                            </div>
                                        </div>
                                        <div class="cs_property_info_price">
                                            @if (!empty($event['price']))
                                                <span class="cs_property_price cs_fs_25 cs_semibold cs_primary_color">
                                                    AED {{ number_format($event['price']) }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="cs_height_134 cs_height_lg_80"></div>
        </section>
    @endif --}}
@endsection

@push('scripts')
    <script>
        // Initialize sliders
        $(document).ready(function() {
            // Initialize main image slider
            $('.cs_slider_container').each(function() {
                var $this = $(this);
                var autoplay = $this.data('autoplay') == 1;
                var loop = $this.data('loop') == 1;
                var speed = $this.data('speed') || 800;
                var center = $this.data('center') == 1;
                var variableWidth = $this.data('variable-width') == 1;

                $this.find('.cs_slider_wrapper').slick({
                    autoplay: autoplay,
                    infinite: loop,
                    speed: speed,
                    centerMode: center,
                    variableWidth: variableWidth,
                    slidesToShow: $this.data('lg-slides') || 1,
                    slidesToScroll: 1,
                    prevArrow: $this.parent().find('.cs_left_arrow'),
                    nextArrow: $this.parent().find('.cs_right_arrow'),
                    responsive: [{
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: $this.data('md-slides') || 1,
                            }
                        },
                        {
                            breakpoint: 768,
                            settings: {
                                slidesToShow: $this.data('sm-slides') || 1,
                            }
                        },
                        {
                            breakpoint: 576,
                            settings: {
                                slidesToShow: $this.data('xs-slides') || 1,
                            }
                        }
                    ]
                });
            });
        });
    </script>
@endpush
