{{-- resources/views/pages/index.blade.php --}}
@extends('layouts.app')

@section('title', 'La Dolce Vita - Live the Life You Deserve')
@section('meta_description', 'Discover uncommon venues and exceptional events in Dubai')
@push('styles')
    <style>
        .cs_empty_state {
            padding: 60px 20px;
        }

        .cs_empty_state i {
            opacity: 0.5;
        }

        .cs_empty_state h3 {
            color: #fff;
        }

        .cs_empty_state p {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Banner Link Wrapper */
        .cs_banner_link {
            display: block;
            text-decoration: none;
            color: inherit;
        }

        /* Banner Image Container */
        .cs_property_banner {
            position: relative;
            overflow: hidden;
            height: 500px;
            border-radius: 20px;
        }

        .cs_property_banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .cs_banner_link:hover .cs_property_banner img {
            transform: scale(1.05);
        }

        /* Banner Content Overlay */
        .cs_banner_content_overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0.2) 0%,
                    rgba(0, 0, 0, 0.5) 50%,
                    rgba(0, 0, 0, 0.8) 100%);
            display: flex;
            align-items: flex-end;
            padding: 40px;
            z-index: 2;
        }

        .cs_banner_text_wrapper {
            width: 100%;
            max-width: 800px;
        }

        .cs_banner_title {
            color: #fff;
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            line-height: 1.2;
        }

        .cs_banner_description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 18px;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        /* Event Meta Info */
        .cs_event_meta_info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 25px;
        }

        .cs_event_meta_item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            font-size: 16px;
            background: rgba(212, 175, 55, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            backdrop-filter: blur(10px);
        }

        .cs_event_meta_item i {
            color: #D4AF37;
            font-size: 16px;
        }

        /* Banner Button */
        .cs_banner_btn_wrapper .cs_btn {
            display: inline-flex;
            pointer-events: none;
            /* Prevent double click since parent is clickable */
        }

        /* Empty Banner State */
        .cs_empty_banner {
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            padding: 80px 20px;
        }

        .cs_empty_banner i {
            opacity: 0.5;
            display: block;
        }

        .cs_empty_banner h3 {
            color: #fff;
        }

        .cs_empty_banner p {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive Styles */
        @media (max-width: 991px) {
            .cs_property_banner {
                height: 400px;
            }

            .cs_banner_content_overlay {
                padding: 30px;
            }

            .cs_banner_title {
                font-size: 36px;
            }

            .cs_banner_description {
                font-size: 16px;
            }

            .cs_event_meta_info {
                gap: 15px;
            }

            .cs_event_meta_item {
                font-size: 14px;
                padding: 6px 12px;
            }
        }

        @media (max-width: 767px) {
            .cs_property_banner {
                height: 350px;
            }

            .cs_banner_content_overlay {
                padding: 20px;
            }

            .cs_banner_title {
                font-size: 28px;
                margin-bottom: 10px;
            }

            .cs_banner_description {
                font-size: 14px;
                margin-bottom: 15px;
            }

            .cs_event_meta_info {
                flex-direction: column;
                gap: 10px;
            }

            .cs_event_meta_item {
                font-size: 13px;
            }
        }

        @media (max-width: 575px) {
            .cs_property_banner {
                height: 300px;
            }

            .cs_banner_title {
                font-size: 24px;
            }

            .cs_banner_description {
                display: none;
                /* Hide description on very small screens */
            }
        }
    </style>
    <style>
        .cs_team_section {
            position: relative;
        }

        .cs_section_subtitle {
            color: rgba(255, 255, 255, 0.7);
        }

        .cs_team.cs_style_1 {
            transition: transform 0.3s ease;
        }

        .cs_team.cs_style_1:hover {
            transform: translateY(-10px);
        }

        .cs_team_thumbnail {
            position: relative;
            overflow: hidden;
            padding-bottom: 120%;
            /* 1:1.2 aspect ratio */
            background: rgba(26, 26, 26, 0.5);
            border: 2px solid rgba(212, 175, 55, 0.2);
        }

        .cs_team_thumbnail img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .cs_team:hover .cs_team_thumbnail img {
            transform: scale(1.1);
        }

        /* Level Badge */
        .cs_level_badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 2;
            backdrop-filter: blur(10px);
        }

        .cs_level_badge.cs_bronze {
            background: rgba(205, 127, 50, 0.9);
            color: #fff;
        }

        .cs_level_badge.cs_silver {
            background: rgba(192, 192, 192, 0.9);
            color: #333;
        }

        .cs_level_badge.cs_gold {
            background: rgba(255, 215, 0, 0.9);
            color: #333;
        }

        .cs_level_badge.cs_platinum {
            background: rgba(229, 228, 226, 0.9);
            color: #333;
        }

        /* Social Overlay */
        .cs_team_social_overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .cs_team:hover .cs_team_social_overlay {
            opacity: 1;
        }

        .cs_team_social_link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 20px;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .cs_team_social_link:hover {
            transform: scale(1.15);
        }

        /* Team Bio */
        .cs_team_bio {
            padding: 20px 10px;
        }

        .cs_team_title {
            color: #fff;
            margin-bottom: 5px;
            font-size: 18px;
        }

        .cs_team_location {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .cs_team_followers {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 12px;
            margin-top: 8px;
        }

        .cs_team_followers i {
            color: #D4AF37;
            font-size: 14px;
        }

        /* Empty State */
        .cs_empty_team_state {
            padding: 80px 20px;
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
        }

        .cs_empty_team_state i {
            opacity: 0.5;
            display: block;
        }

        /* Responsive */
        @media (max-width: 1199px) {
            .cs_team_title {
                font-size: 16px !important;
            }
        }

        @media (max-width: 767px) {
            .cs_section_title {
                font-size: 32px !important;
            }

            .cs_team_thumbnail {
                padding-bottom: 130%;
            }

            .cs_team_title {
                font-size: 14px !important;
            }

            .cs_team_location {
                font-size: 12px;
            }

            .cs_level_badge {
                font-size: 9px;
                padding: 4px 8px;
            }

            .cs_team_social_link {
                width: 35px;
                height: 35px;
                font-size: 16px;
            }
        }

        @media (max-width: 575px) {
            .cs_team_bio {
                padding: 15px 5px;
            }
        }
    </style>
@endpush

@section('content')

    {{-- Hero Section --}}
    <section class="cs_hero cs_style_1 cs_bg_filed" data-src="{{ asset('assets/img/Day2-0342.jpg') }}">
        <div class="container">
            <div class="cs_hero_content cs_center_column">
                <h1 class="cs_hero_title cs_fs_61 text-center mb-0 gold-text" data-aos="fade-down">
                    La Dolce Vita <br> live the life you deserve
                </h1>
                <div class="cs_height_88 cs_height_lg_50"></div>
            </div>
        </div>
    </section>

    {{-- Banner Slider Section --}}
    @if (is_array($banners) && count($banners) > 0)
        <div class="container">
            <div class="home-hero-main cs_slider cs_style_1 cs_slider_gap_24 cs_hover_show_arrows position-relative">
                <div class="cs_slider_container" data-autoplay="1" data-loop="1" data-speed="800" data-center="0"
                    data-variable-width="0" data-slides-per-view="1" data-xs-slides="1" data-sm-slides="1"
                    data-md-slides="1" data-lg-slides="1" data-add-slides="1">
                    <div class="cs_slider_wrapper">
                        @foreach ($banners as $banner)
                            @php
                                $bannerImage = $banner['image'] ?? asset('assets/img/default-banner.jpg');
                                $bannerTitle = $banner['title'] ?? '';
                                $bannerDescription = $banner['description'] ?? '';
                                $redirectionType = $banner['redirection_type'] ?? 'none';
                                $redirectionUrl = $banner['redirection_url'] ?? null;
                                $eventId = $banner['event_id'] ?? null;
                                $venueId = $banner['venue_id'] ?? null;
                                $category = $banner['category'] ?? null;
                                $eventDetails = $banner['eventDetails'] ?? null;

                                // Determine the link URL based on redirection type
                                $linkUrl = null;
                                $linkTarget = '_self';

                                switch ($redirectionType) {
                                    case 'event':
                                        if ($eventId) {
                                            $linkUrl = route('event.details', $eventId);
                                        }
                                        break;

                                    case 'venue':
                                        if ($venueId) {
                                            $linkUrl = route('venues.show', $venueId);
                                        }
                                        break;

                                    case 'category':
                                        if ($category) {
                                            // dd($banner,$category);
                                            $linkUrl = route('events.category', $category);
                                        }
                                        break;

                                    case 'url':
                                        if ($redirectionUrl) {
                                            $linkUrl = $redirectionUrl;
                                            // Check if external URL
                                            if (
                                                filter_var($redirectionUrl, FILTER_VALIDATE_URL) &&
                                                !str_contains($redirectionUrl, config('app.url'))
                                            ) {
                                                $linkTarget = '_blank';
                                            }
                                        }
                                        break;

                                    case 'none':
                                    default:
                                        $linkUrl = null;
                                        break;
                                }
                            @endphp

                            <div class="cs_slide">
                                @if ($linkUrl)
                                    <a href="{{ $linkUrl }}" target="{{ $linkTarget }}"
                                        {{ $linkTarget === '_blank' ? 'rel=noopener noreferrer' : '' }}
                                        aria-label="{{ $bannerTitle }}" class="cs_banner_link">
                                @endif
                                <div class="cs_property_banner cs_radius_20 position-relative">
                                    <img src="{{ $bannerImage }}" alt="{{ $bannerTitle }}">

                                    {{-- Banner Overlay Content --}}
                                    @if ($bannerTitle || $bannerDescription || $eventDetails)
                                        <div class="cs_banner_content_overlay">
                                            <div class="cs_banner_text_wrapper">
                                                @if ($bannerTitle)
                                                    <h2 class="cs_banner_title">{{ $bannerTitle }}</h2>
                                                @endif

                                                @if ($bannerDescription)
                                                    <p class="cs_banner_description">{{ $bannerDescription }}</p>
                                                @endif

                                                @if ($eventDetails)
                                                    <div class="cs_event_meta_info">
                                                        @if (isset($eventDetails['event_name']))
                                                            <div class="cs_event_meta_item">
                                                                <i class="fa-solid fa-ticket"></i>
                                                                <span>{{ $eventDetails['event_name'] }}</span>
                                                            </div>
                                                        @endif

                                                        @if (isset($eventDetails['event_date']))
                                                            <div class="cs_event_meta_item">
                                                                <i class="fa-solid fa-calendar-days"></i>
                                                                <span>{{ \Carbon\Carbon::parse($eventDetails['event_date'])->format('M d, Y') }}</span>
                                                            </div>
                                                        @endif

                                                        @if (isset($eventDetails['category']))
                                                            <div class="cs_event_meta_item">
                                                                <i class="fa-solid fa-tag"></i>
                                                                <span>{{ $eventDetails['category'] }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif

                                                @if ($linkUrl)
                                                    <div class="cs_banner_btn_wrapper">
                                                        <span
                                                            class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20">
                                                            <span>
                                                                @if ($redirectionType === 'event')
                                                                    View Event
                                                                @elseif($redirectionType === 'venue')
                                                                    Visit Venue
                                                                @elseif($redirectionType === 'category')
                                                                    Explore Category
                                                                @else
                                                                    Learn More
                                                                @endif
                                                            </span>
                                                            <span class="cs_btn_arrow">
                                                                <i class="fa-solid fa-arrow-right"></i>
                                                            </span>
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @if ($linkUrl)
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="cs_height_0 cs_height_lg_40"></div>
                    <div class="cs_slider_arrows cs_style_1 cs_type_2">
                        <div class="cs_left_arrow slick-arrow">
                            <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                        <div class="cs_right_arrow slick-arrow">
                            <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        {{-- Fallback when no banners available --}}
        <div class="container">
            <div class="cs_empty_banner cs_radius_20 text-center py-5">
                <i class="fa-regular fa-images cs_fs_72 cs_primary_color mb-3"></i>
                <h3 class="cs_fs_32">No Banners Available</h3>
                <p class="cs_fs_18 mb-0">Check back soon for exciting updates!</p>
            </div>
        </div>
    @endif


    {{-- Banner Slider Section --}}
    {{-- <div class="container">
        <div class="home-hero-main cs_slider cs_style_1 cs_slider_gap_24 cs_hover_show_arrows position-relative">
            <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                data-variable-width="0" data-slides-per-view="1" data-xs-slides="1" data-sm-slides="1" data-md-slides="1"
                data-lg-slides="1" data-add-slides="1">
                <div class="cs_slider_wrapper">
                    @foreach ($banners as $banner)
                        <div class="cs_slide">
                            <div class="cs_property_banner cs_radius_20 position-relative">
                                <img src="{{ asset($banner->image) }}" alt="{{ $banner->title }}">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="cs_height_0 cs_height_lg_40"></div>
                <div class="cs_slider_arrows cs_style_1 cs_type_2">
                    <div class="cs_left_arrow slick-arrow">
                        <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                fill="currentColor" />
                        </svg>
                    </div>
                    <div class="cs_right_arrow slick-arrow">
                        <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                fill="currentColor" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    {{-- Featured Events Section --}}
    <section class="cs_featured_events cs_gray_bg_2">
        <div class="cs_height_120 cs_height_lg_80"></div>
        <div class="container">
            {{-- Section Header --}}
            <div class="cs_section_heading cs_style_1 text-center cs_mb_60" data-aos="fade-up">
                <div class="cs_section_heading_left">
                    <h2 class="cs_section_title cs_fs_50 cs_semibold mb-0">Featured Events</h2>
                    <div class="cs_height_10"></div>
                    <p class="cs_section_subtitle cs_fs_18 mb-0">Exclusive experiences curated for you</p>
                </div>
            </div>

            {{-- Events Grid --}}
            @if (count($featuredEvents) > 0)
                <div class="row cs_gap_y_30">
                    @foreach ($featuredEvents as $event)
                        <div class="col-lg-4 col-md-6">
                            <x-event-card :event="$event" />
                        </div>
                    @endforeach
                </div>

                {{-- View All Button --}}
                <div class="text-center cs_mt_50" data-aos="fade-up">
                    <a href="{{ route('events.index') }}"
                        class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20 cs_medium">
                        <span>View All Events</span>
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            @else
                <div class="text-center" data-aos="fade-up">
                    <div class="cs_empty_state">
                        <i class="fa-regular fa-calendar-xmark cs_fs_72 cs_primary_color cs_mb_20"></i>
                        <h3 class="cs_fs_32 cs_semibold cs_mb_10">No Featured Events</h3>
                        <p class="cs_fs_18 mb-0">Check back soon for exciting new events!</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="cs_height_120 cs_height_lg_80"></div>
    </section>


    {{-- Venues Section --}}
    <section class="cs_slider cs_style_1 cs_gray2_bg position-relative d-none">
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_section_heading cs_style_1 text-center position-relative z-1">
                <h2 class="cs_section_title cs_fs_49 mb-0 gold-text" data-aos="fade-down">Uncommon Venues, <br> Exceptional
                    Events</h2>
            </div>
        </div>
        <div class="cs_height_60 cs_height_lg_50"></div>
        <div class="cs_slider_gap_24 position-relative">
            <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="1"
                data-variable-width="1" data-slides-per-view="responsive" data-xs-slides="1" data-sm-slides="2"
                data-md-slides="3" data-lg-slides="5" data-add-slides="5">
                <div class="cs_slider_wrapper">
                    @forelse($venues as $venue)
                        <div class="cs_slide">
                            <x-venue-card :venue="$venue" />
                        </div>
                    @empty
                        <div class="cs_slide">
                            <p class="text-center">No venues available.</p>
                        </div>
                    @endforelse
                </div>
                <div class="cs_height_50 cs_height_lg_40"></div>
                <div class="cs_center">
                    <div class="cs_pagination cs_style_1"></div>
                </div>
            </div>
        </div>
        <span class="cs_cloud_shape_1 cs_body_color position-absolute">
            <svg width="27" height="17" viewBox="0 0 27 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.4"
                    d="M26.0996 10.9C26.0996 10.8 26.0996 10.7 26.0996 10.6C26.0996 10.5 26.0996 10.4 26.0996 10.3C26.0996 10.2 26.0996 10.2 26.0996 10.1C26.0996 10 25.9996 9.8 25.9996 9.7C25.4996 7.9 24.0996 6.3 22.3996 5.6C21.6996 3 19.1996 1 16.3996 1C13.9996 1 11.8996 2.4 10.7996 4.4C9.79961 3.8 8.69961 3.4 7.39961 3.4C3.89961 3.4 1.09961 6.2 1.09961 9.7C1.09961 13 3.59961 15.7 6.89961 16C7.49961 16.1 7.99961 16.2 7.99961 16.2H15.6996H23.5996C23.6996 16.2 23.6996 16.1 23.7996 16.1H24.3996C25.5996 15 26.3996 13.3 26.3996 11.5C26.0996 11.3 26.0996 11.1 26.0996 10.9Z"
                    stroke="currentColor" stroke-miterlimit="10" />
            </svg>
        </span>
        <span class="cs_cloud_shape_2 cs_body_color position-absolute">
            <svg width="44" height="27" viewBox="0 0 44 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.4"
                    d="M42.7 16.8001C42.7 16.6001 42.7 16.5001 42.7 16.4001C42.7 16.3001 42.7 16.1001 42.6 16.0001C42.6 15.9001 42.6 15.8001 42.5 15.6001C42.5 15.4001 42.4 15.2001 42.3 15.0001C41.4 11.9001 39.2 9.4001 36.3 8.2001C35.1 3.8001 31 0.600098 26.3 0.600098C22.3 0.600098 18.8 2.9001 17 6.3001C15.4 5.2001 13.4 4.6001 11.4 4.6001C5.6 4.6001 1 9.3001 1 15.0001C1 20.5001 5.2 25.0001 10.6 25.4001C11.6 25.6001 12.4 25.7001 12.4 25.7001H25.1H38.2C38.3 25.6001 38.4 25.5001 38.5 25.5001H39.5C41.5 23.6001 42.8 20.9001 42.8 17.9001C42.7 17.4001 42.7 17.1001 42.7 16.8001Z"
                    stroke="currentColor" stroke-miterlimit="10" />
            </svg>
        </span>
        <span class="cs_cloud_shape_3 cs_body_color position-absolute">
            <svg width="27" height="17" viewBox="0 0 27 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.4"
                    d="M26.0996 10.9C26.0996 10.8 26.0996 10.7 26.0996 10.6C26.0996 10.5 26.0996 10.4 26.0996 10.3C26.0996 10.2 26.0996 10.2 26.0996 10.1C26.0996 10 25.9996 9.8 25.9996 9.7C25.4996 7.9 24.0996 6.3 22.3996 5.6C21.6996 3 19.1996 1 16.3996 1C13.9996 1 11.8996 2.4 10.7996 4.4C9.79961 3.8 8.69961 3.4 7.39961 3.4C3.89961 3.4 1.09961 6.2 1.09961 9.7C1.09961 13 3.59961 15.7 6.89961 16C7.49961 16.1 7.99961 16.2 7.99961 16.2H15.6996H23.5996C23.6996 16.2 23.6996 16.1 23.7996 16.1H24.3996C25.5996 15 26.3996 13.3 26.3996 11.5C26.0996 11.3 26.0996 11.1 26.0996 10.9Z"
                    stroke="currentColor" stroke-miterlimit="10" />
            </svg>
        </span>
        <span class="cs_cloud_shape_4 cs_body_color position-absolute">
            <svg width="44" height="27" viewBox="0 0 44 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.4"
                    d="M42.7 16.8001C42.7 16.6001 42.7 16.5001 42.7 16.4001C42.7 16.3001 42.7 16.1001 42.6 16.0001C42.6 15.9001 42.6 15.8001 42.5 15.6001C42.5 15.4001 42.4 15.2001 42.3 15.0001C41.4 11.9001 39.2 9.4001 36.3 8.2001C35.1 3.8001 31 0.600098 26.3 0.600098C22.3 0.600098 18.8 2.9001 17 6.3001C15.4 5.2001 13.4 4.6001 11.4 4.6001C5.6 4.6001 1 9.3001 1 15.0001C1 20.5001 5.2 25.0001 10.6 25.4001C11.6 25.6001 12.4 25.7001 12.4 25.7001H25.1H38.2C38.3 25.6001 38.4 25.5001 38.5 25.5001H39.5C41.5 23.6001 42.8 20.9001 42.8 17.9001C42.7 17.4001 42.7 17.1001 42.7 16.8001Z"
                    stroke="currentColor" stroke-miterlimit="10" />
            </svg>
        </span>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>

    {{-- About Us Section --}}
    <section class="cs_about cs_style_1">
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_section_heading cs_style_1 cs_type_1">
                <div class="cs_section_heading_left">
                    <h2 class="cs_section_title cs_fs_49 mb-0 gold-text" data-aos="fade-down">
                        {{ $luxurySection['sections'][0]['section_title'] }}</h2>
                </div>
                <div class="cs_section_heading_right">
                    <a href="{{ route('about') }}" aria-label="About page link"
                        class="cs_btn cs_style_1 cs_medium cs_primary_font cs_radius_20" data-aos="zoom-in">
                        <span>About Us</span>
                        <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
            <div class="cs_height_60 cs_height_lg_50"></div>
            <div class="cs_about_img_wrapper position-relative">
                @if (!empty($luxurySection['sections'][0]['content']['images']))
                    @php
                        $imageCount = count($luxurySection['sections'][0]['content']['images']);
                    @endphp
                    @foreach ($luxurySection['sections'][0]['content']['images'] as $item)
                        <div class="cs_about_img cs_radius_20">
                            <img src="{{ $item['url'] }}"
                                alt="{{ $item['alt'] ?? 'home-page-luxury-section' }}">
                        </div>
                    @endforeach

                @else
                    <div class="cs_no_images text-secondary text-center py-5">
                        <p>No images available in this section.</p>
                        <img src="{{ asset('assets/img/placeholder-image.svg') }}" alt="No images placeholder"
                            class="mx-auto mt-3" style="max-width: 200px;">
                    </div>
                @endif

                <span class="cs_about_shape_1 position-absolute">
                    <img src="{{ asset('assets/img/border.svg') }}" alt="Border shape">
                </span>
                <span class="cs_about_shape_2 position-absolute">
                    <img src="{{ asset('assets/img/dots.svg') }}" alt="Dots group shape">
                </span>
            </div>
            <div class="cs_height_80 cs_height_lg_50"></div>
            <div class="cs_features_wrapper d-none">
                <div class="cs_iconbox cs_style_1">
                    <span class="cs_iconbox_icon cs_primary_bg cs_white_color cs_center cs_radius_20 cs_mb_22"
                        data-aos="zoom-in">
                        <svg width="35" height="35" viewBox="0 0 35 35" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M27.0966 3.12082L17.9602 0.07436C17.661 -0.0252749 17.3377 -0.0252749 17.0385 0.07436L7.90206 3.12082C6.44942 3.60335 5.18579 4.5314 4.29071 5.7731C3.39562 7.01481 2.91461 8.50701 2.91602 10.0377V17.5C2.91602 28.5294 16.3327 34.6208 16.9073 34.8746C17.0937 34.9574 17.2954 35.0002 17.4994 35.0002C17.7033 35.0002 17.905 34.9574 18.0914 34.8746C18.666 34.6208 32.0827 28.5294 32.0827 17.5V10.0377C32.0841 8.50701 31.6031 7.01481 30.708 5.7731C29.8129 4.5314 28.5493 3.60335 27.0966 3.12082ZM29.166 17.5C29.166 25.4552 19.9508 30.6731 17.4994 31.9214C15.045 30.6775 5.83269 25.4756 5.83269 17.5V10.0377C5.83277 9.11935 6.12184 8.22431 6.65893 7.4794C7.19602 6.73449 7.9539 6.17747 8.82518 5.88728L17.4994 2.9954L26.1735 5.88728C27.0448 6.17747 27.8027 6.73449 28.3398 7.4794C28.8769 8.22431 29.1659 9.11935 29.166 10.0377V17.5Z"
                                fill="currentColor" />
                            <path
                                d="M22.3129 12.1042L16.2054 18.2292L12.9329 14.8167C12.8016 14.6731 12.6428 14.5572 12.466 14.4759C12.2892 14.3946 12.0979 14.3495 11.9034 14.3433C11.709 14.3371 11.5152 14.3698 11.3335 14.4396C11.1519 14.5095 10.9861 14.6149 10.8458 14.7498C10.7056 14.8847 10.5937 15.0463 10.5169 15.2251C10.4401 15.4039 10.3998 15.5962 10.3985 15.7908C10.3971 15.9854 10.4347 16.1783 10.5091 16.3581C10.5835 16.538 10.6931 16.7011 10.8314 16.8379L14.1943 20.3379C14.4451 20.6088 14.7483 20.826 15.0854 20.9764C15.4226 21.1268 15.7867 21.2073 16.1558 21.2129H16.2039C16.5657 21.2141 16.9241 21.1434 17.2583 21.005C17.5925 20.8665 17.8959 20.6631 18.1508 20.4064L24.3808 14.1764C24.5169 14.0407 24.6249 13.8794 24.6986 13.7019C24.7724 13.5244 24.8104 13.3341 24.8106 13.1418C24.8108 12.9496 24.7732 12.7592 24.6998 12.5816C24.6264 12.4039 24.5188 12.2424 24.383 12.1063C24.2472 11.9703 24.086 11.8623 23.9084 11.7885C23.7309 11.7148 23.5406 11.6767 23.3484 11.6765C23.1562 11.6763 22.9658 11.714 22.7881 11.7873C22.6104 11.8607 22.449 11.9684 22.3129 12.1042Z"
                                fill="currentColor" />
                        </svg>
                    </span>
                    <div class="cs_iconbox_info">
                        <h3 class="cs_iconbox_title cs_fs_25 cs_semibold cs_mb_7">VIP Event Access</h3>
                        <p class="mb-0">With a commitment to transparency and integrity, we build lasting relationships
                            and guide you through every step of your property journey.</p>
                    </div>
                </div>
                <div class="cs_iconbox cs_style_1">
                    <span class="cs_iconbox_icon cs_primary_bg cs_white_color cs_center cs_radius_20 cs_mb_22"
                        data-aos="zoom-in">
                        <svg width="35" height="35" viewBox="0 0 35 35" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M31.7873 8.07772L21.579 1.18856C19.1012 -0.482693 15.8988 -0.482693 13.421 1.18856L3.21271 8.07772C1.20021 9.43689 0 11.6958 0 14.124V27.7083C0 31.729 3.27104 35 7.29167 35H27.7083C31.729 35 35 31.729 35 27.7083V14.124C35 11.6973 33.7998 9.43689 31.7873 8.07772ZM11.6667 32.0833C11.6667 28.8663 14.2829 26.25 17.5 26.25C20.7171 26.25 23.3333 28.8663 23.3333 32.0833H11.6667ZM32.0833 27.7083C32.0833 30.1204 30.1204 32.0833 27.7083 32.0833H26.25C26.25 27.2577 22.3256 23.3333 17.5 23.3333C12.6744 23.3333 8.75 27.2577 8.75 32.0833H7.29167C4.87958 32.0833 2.91667 30.1204 2.91667 27.7083V14.124C2.91667 12.6671 3.63708 11.3108 4.84458 10.4971L15.0529 3.60793C15.7967 3.10627 16.6483 2.85543 17.5 2.85543C18.3517 2.85543 19.2033 3.10627 19.9471 3.60793L30.1554 10.4971C31.3629 11.3123 32.0833 12.6671 32.0833 14.124V27.7083ZM17.5 10.2083C14.2829 10.2083 11.6667 12.8246 11.6667 16.0417C11.6667 19.2588 14.2829 21.875 17.5 21.875C20.7171 21.875 23.3333 19.2588 23.3333 16.0417C23.3333 12.8246 20.7171 10.2083 17.5 10.2083ZM17.5 18.9583C15.8915 18.9583 14.5833 17.6502 14.5833 16.0417C14.5833 14.4331 15.8915 13.125 17.5 13.125C19.1085 13.125 20.4167 14.4331 20.4167 16.0417C20.4167 17.6502 19.1085 18.9583 17.5 18.9583Z"
                                fill="currentColor" />
                        </svg>
                    </span>
                    <div class="cs_iconbox_info">
                        <h3 class="cs_iconbox_title cs_fs_25 cs_semibold cs_mb_7">Luxury Transportation</h3>
                        <p class="mb-0">We understand that each client has unique needs, offering customized solutions
                            that fit your specific goals and preferences.</p>
                    </div>
                </div>
                <div class="cs_iconbox cs_style_1">
                    <span class="cs_iconbox_icon cs_primary_bg cs_white_color cs_center cs_radius_20 cs_mb_22"
                        data-aos="zoom-in">
                        <svg width="35" height="35" viewBox="0 0 35 35" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.02056 16.0417C10.8351 16.0417 13.1247 13.7521 13.1247 10.9375C13.1247 8.12292 10.8351 5.83333 8.02056 5.83333C5.20597 5.83333 2.91639 8.12292 2.91639 10.9375C2.91639 13.7521 5.20597 16.0417 8.02056 16.0417ZM8.02056 8.75C9.2266 8.75 10.2081 9.73146 10.2081 10.9375C10.2081 12.1435 9.2266 13.125 8.02056 13.125C6.81451 13.125 5.83306 12.1435 5.83306 10.9375C5.83306 9.73146 6.81451 8.75 8.02056 8.75ZM12.8783 20.8746C12.4276 21.544 11.5235 21.7233 10.8541 21.2742C10.0156 20.7113 9.03555 20.4152 8.02056 20.4152C5.41451 20.4152 3.2343 22.365 2.94701 24.9506C2.86389 25.6958 2.23243 26.2485 1.49889 26.2485C1.44639 26.2485 1.39243 26.2456 1.33701 26.2398C0.536388 26.1508 -0.0396535 25.429 0.0478465 24.6298C0.498471 20.5654 3.92555 17.4985 8.02056 17.4985C9.61597 17.4985 11.156 17.9652 12.4787 18.8504C13.1481 19.2996 13.3274 20.2052 12.8783 20.8746ZM22.6039 10.2083C25.4185 10.2083 27.7081 7.91875 27.7081 5.10417C27.7081 2.28958 25.4185 0 22.6039 0C19.7893 0 17.4997 2.28958 17.4997 5.10417C17.4997 7.91875 19.7893 10.2083 22.6039 10.2083ZM22.6039 2.91667C23.8099 2.91667 24.7914 3.89813 24.7914 5.10417C24.7914 6.31021 23.8099 7.29167 22.6039 7.29167C21.3978 7.29167 20.4164 6.31021 20.4164 5.10417C20.4164 3.89813 21.3978 2.91667 22.6039 2.91667ZM24.7914 14.5833C19.1637 14.5833 14.5831 19.164 14.5831 24.7917C14.5831 30.4194 19.1637 35 24.7914 35C30.4191 35 34.9997 30.4194 34.9997 24.7917C34.9997 19.164 30.4191 14.5833 24.7914 14.5833ZM24.7914 32.0833C20.7708 32.0833 17.4997 28.8123 17.4997 24.7917C17.4997 20.771 20.7708 17.5 24.7914 17.5C28.812 17.5 32.0831 20.771 32.0831 24.7917C32.0831 28.8123 28.812 32.0833 24.7914 32.0833ZM29.4901 23.0242C30.0472 23.6046 30.0283 24.5277 29.4478 25.0863L26.2206 28.1838C25.5614 28.8342 24.6864 29.1623 23.8099 29.1623C22.9335 29.1623 22.0556 28.8342 21.3847 28.1794L19.7339 26.5621C19.1578 25.9977 19.1506 25.0746 19.7135 24.5C20.2764 23.924 21.1995 23.9152 21.7756 24.4796L23.4249 26.0954C23.6349 26.3025 23.9776 26.2981 24.1862 26.0925L27.4281 22.9804C28.007 22.4248 28.9316 22.4408 29.4901 23.0227V23.0242Z"
                                fill="currentColor" />
                        </svg>
                    </span>
                    <div class="cs_iconbox_info">
                        <h3 class="cs_iconbox_title cs_fs_25 cs_semibold cs_mb_7">Personal Shopping Assistant</h3>
                        <p class="mb-0">Our team of real estate experts brings years of industry knowledge to help you
                            make informed decisions in buying or Selling properties.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_134 cs_height_lg_80"></div>
    </section>

    {{-- Trending/Rental Events Section --}}
    <section class="cs_gray2_bg">
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_section_heading cs_style_1 cs_type_1">
                <div class="cs_section_heading_left">
                    <h2 class="cs_section_title cs_fs_49 mb-0 gold-text" data-aos="fade-down">Trending in Dubai <br>
                        Experience Now!</h2>
                </div>
                <div class="cs_section_heading_right">
                    <a href="{{ route('events.index') }}" aria-label="View All Events link"
                        class="cs_btn cs_style_1 cs_medium cs_primary_font cs_radius_20" data-aos="zoom-in">
                        <span>View All Events</span>
                        <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
            <div class="cs_height_60 cs_height_lg_50"></div>
            <div class="cs_slider cs_style_1 cs_hover_show_arrows cs_slider_gap_24 position-relative">
                <div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="800" data-center="0"
                    data-variable-width="0" data-slides-per-view="responsive" data-xs-slides="1" data-sm-slides="2"
                    data-md-slides="2" data-lg-slides="3" data-add-slides="3">
                    <div class="cs_slider_wrapper">
                        @forelse($trendingEvents as $event)
                            <div class="cs_slide">
                                <x-event-card :event="$event" />
                            </div>
                        @empty
                            <div class="col-12 text-center">
                                <p>No trending events available at the moment.</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="cs_height_0 cs_height_lg_40"></div>
                    <div class="cs_slider_arrows cs_style_1">
                        <div class="cs_left_arrow slick-arrow">
                            <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                        <div class="cs_right_arrow slick-arrow">
                            <svg width="42" height="30" viewBox="0 0 42 30" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M41.4142 16.4142C42.1953 15.6332 42.1953 14.3668 41.4142 13.5858L28.6863 0.857864C27.9052 0.0768156 26.6389 0.0768156 25.8579 0.857864C25.0768 1.63891 25.0768 2.90524 25.8579 3.68629L37.1716 15L25.8579 26.3137C25.0768 27.0948 25.0768 28.3611 25.8579 29.1421C26.6389 29.9232 27.9052 29.9232 28.6863 29.1421L41.4142 16.4142ZM0 17H40V13H0V17Z"
                                    fill="currentColor" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_134 cs_height_lg_80"></div>
    </section>

    {{-- Working Process Section --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_card cs_style_3">
                <div class="row cs_gap_y_30 align-items-xl-center">
                    <div class="col-lg-5">
                        <div class="cs_card_thumbnail_wrapper position-relative">
                            <div class="cs_card_thumbnail cs_radius_20">
                                <img src="{{ asset('assets/img/Icy-Dubai-3.jpg') }}" alt="Banner image">
                            </div>
                            <div class="cs_video_block_wrapper">
                                <a href="#" aria-label="" class="cs_video_block cs_style_1 cs_center cs_bg_filed"
                                    data-src="{{ asset('assets/img/Where-are-the-top-night-pool-parties-happening-in-Dubai.webp') }}">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="cs_card_content">
                            <h2 class="cs_card_title cs_fs_49" data-aos="fade-down">How We Connect Influencers and Models
                            </h2>
                            <div class="cs_iconbox_wrapper">
                                <div class="cs_iconbox cs_style_2">
                                    <span class="cs_iconbox_icon cs_center cs_radius_100 position-relative">
                                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <g>
                                                <path
                                                    d="M28.9013 11.3361L19.42 1.85364C18.2466 0.68363 16.6571 0.0266113 15 0.0266113C13.3429 0.0266113 11.7535 0.68363 10.58 1.85364L1.09877 11.3361C0.749297 11.6834 0.472227 12.0965 0.283618 12.5516C0.095009 13.0067 -0.001388 13.4948 1.50994e-05 13.9874V26.2586C1.50994e-05 27.2532 0.395103 28.207 1.09836 28.9103C1.80163 29.6136 2.75545 30.0086 3.75002 30.0086H26.25C27.2446 30.0086 28.1984 29.6136 28.9017 28.9103C29.6049 28.207 30 27.2532 30 26.2586V13.9874C30.0014 13.4948 29.905 13.0067 29.7164 12.5516C29.5278 12.0965 29.2507 11.6834 28.9013 11.3361ZM18.75 27.5086H11.25V22.5911C11.25 21.5966 11.6451 20.6428 12.3484 19.9395C13.0516 19.2362 14.0055 18.8411 15 18.8411C15.9946 18.8411 16.9484 19.2362 17.6517 19.9395C18.3549 20.6428 18.75 21.5966 18.75 22.5911V27.5086ZM27.5 26.2586C27.5 26.5902 27.3683 26.9081 27.1339 27.1425C26.8995 27.3769 26.5815 27.5086 26.25 27.5086H21.25V22.5911C21.25 20.9335 20.5915 19.3438 19.4194 18.1717C18.2473 16.9996 16.6576 16.3411 15 16.3411C13.3424 16.3411 11.7527 16.9996 10.5806 18.1717C9.4085 19.3438 8.75002 20.9335 8.75002 22.5911V27.5086H3.75002C3.41849 27.5086 3.10055 27.3769 2.86613 27.1425C2.63171 26.9081 2.50002 26.5902 2.50002 26.2586V13.9874C2.50117 13.6561 2.63275 13.3386 2.86627 13.1036L12.3475 3.62489C13.0521 2.92356 14.0058 2.52982 15 2.52982C15.9942 2.52982 16.9479 2.92356 17.6525 3.62489L27.1338 13.1074C27.3664 13.3415 27.4979 13.6574 27.5 13.9874V26.2586Z"
                                                    fill="currentColor" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_974_766">
                                                    <rect width="30" height="30" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </span>
                                    <div class="cs_iconbox_info">
                                        <h3 class="cs_iconbox_title cs_fs_31 cs_semibold cs_mb_7">VIP Guest Placement</h3>
                                        <p class="mb-0">We place top models and influencers in the city's most exclusive
                                            nightlife and dining destinations.</p>
                                    </div>
                                </div>
                                <div class="cs_iconbox cs_style_2">
                                    <span class="cs_iconbox_icon cs_center cs_radius_100 position-relative">
                                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M26.2501 26.8749V29.9999H23.7501V26.8749C23.7501 25.1511 22.3488 23.7499 20.6251 23.7499H9.37508C7.65258 23.7499 6.25008 25.1511 6.25008 26.8749V29.9999H3.75008V26.8749C3.75008 23.7736 6.27383 21.2499 9.37508 21.2499H20.6251C23.7263 21.2499 26.2501 23.7736 26.2501 26.8749ZM16.0301 7.61864C17.5988 7.97989 18.8776 9.24864 19.2488 10.8149C19.5001 11.8736 19.3626 12.8886 18.9513 13.7499H20.5838C21.2101 13.7499 21.7576 13.2899 21.8301 12.6674C21.9151 11.9336 21.8838 11.1649 21.7163 10.3786C21.1613 7.77989 19.0526 5.68364 16.4501 5.14864C12.0288 4.23989 8.12633 7.61114 8.12633 11.8749C8.12633 13.7111 8.85008 15.3811 10.0263 16.6149C10.0763 15.5549 10.4588 14.5811 11.0713 13.7949C10.7863 13.2149 10.6263 12.5624 10.6263 11.8736C10.6263 9.12489 13.1738 6.95989 16.0313 7.61739L16.0301 7.61864ZM8.58883 5.03489C10.5001 3.24364 13.0026 2.35864 15.6263 2.52114C20.5313 2.83864 24.3751 7.10739 24.3751 12.2386C24.3751 14.4511 22.5763 16.2499 20.3638 16.2499H17.3676C17.0638 15.2111 16.1051 14.4511 14.9676 14.4511C13.5863 14.4511 12.4676 15.5699 12.4676 16.9511C12.4676 18.3324 13.5863 19.4511 14.9676 19.4511C15.6413 19.4511 16.2538 19.1836 16.7026 18.7499H20.3626C23.9526 18.7499 26.8738 15.8286 26.8738 12.2386C26.8751 5.79239 22.0051 0.427387 15.7876 0.0261371C12.4576 -0.190113 9.29883 0.941137 6.88008 3.21114C4.64633 5.30489 3.30383 8.20614 3.14258 11.2511H5.64633C5.80008 8.87239 6.83133 6.68364 8.59008 5.03489H8.58883Z"
                                                fill="currentColor" />
                                        </svg>
                                    </span>
                                    <div class="cs_iconbox_info">
                                        <h3 class="cs_iconbox_title cs_fs_31 cs_semibold cs_mb_7">Strategic Venue Promotion
                                        </h3>
                                        <p class="mb-0">We help luxury venues attract the right crowd through curated
                                            influencer appearances and social exposure.</p>
                                    </div>
                                </div>
                                <div class="cs_iconbox cs_style_2">
                                    <span class="cs_iconbox_icon cs_center cs_radius_100 position-relative">
                                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M30 10C30 12.06 29.2175 14.1738 28.0238 16.205C27.6813 15.3388 27.1537 14.5363 26.4375 13.8738C27.0925 12.5463 27.5 11.235 27.5 10C27.5 6.61253 24.9237 3.75003 21.875 3.75003C19.0812 3.75003 17.49 4.88128 16.4175 5.86753L11.6375 10.3038C11.1963 10.7463 11.0913 11.49 11.4338 11.9663C11.6575 12.2775 11.9862 12.465 12.3575 12.495C12.7262 12.5288 13.0837 12.3938 13.3425 12.1325L18.5588 7.13878L20.2875 8.94378L18.74 10.425L24.6737 15.6325C26.0638 16.8525 26.4062 18.9013 25.47 20.3975C24.8937 21.3175 23.9525 21.9363 22.8888 22.0925C22.8163 22.1025 22.745 22.1113 22.6725 22.1175C22.6675 22.7613 22.4963 23.3988 22.145 23.9613C21.5688 24.8813 20.6275 25.5 19.5637 25.6563C19.3325 25.6888 19.1025 25.7025 18.8725 25.6913C18.805 26.1688 18.6425 26.6338 18.3787 27.055C17.8025 27.975 16.8612 28.5925 15.7975 28.7488C15.6187 28.775 15.44 28.7875 15.2638 28.7875C14.38 28.7875 13.5225 28.4688 12.85 27.8775L8.97 24.3975C4.87625 20.7 0 15.2013 0 10C0 5.17503 3.645 1.25003 8.125 1.25003C10.1287 1.25003 11.6663 1.72003 12.8725 2.33628L10.8738 4.19128C10.1113 3.92378 9.21125 3.75003 8.125 3.75003C5.07625 3.75003 2.5 6.61253 2.5 10C2.5 13.3425 5.39125 17.7963 10.6438 22.5425L14.5113 26.01C14.7575 26.2263 15.0988 26.3263 15.4362 26.2775C15.7788 26.2275 16.0725 26.0338 16.2612 25.73C16.5487 25.2688 16.4062 24.5838 15.935 24.1713L11.9263 20.36L13.6462 18.545L18.2987 22.9375C18.5225 23.1325 18.8687 23.235 19.2013 23.1825C19.5438 23.1325 19.8375 22.9375 20.0262 22.635C20.3137 22.1738 20.1712 21.4888 19.7 21.075L15.25 17.0463L16.9188 15.1863L21.5963 19.3488C21.8463 19.5688 22.1888 19.6713 22.525 19.6188C22.8675 19.5688 23.1613 19.3738 23.35 19.0713C23.6375 18.61 23.495 17.925 23.0238 17.5113L16.9263 12.16L15.0887 13.9188C14.4 14.6088 13.4487 14.9988 12.4587 14.9988C11.1512 14.9988 10.0525 14.3288 9.4025 13.4263C8.34625 11.9588 8.56 9.84253 9.9 8.50253L14.7188 4.03003C16.0212 2.83378 18.1737 1.24878 21.8725 1.24878C26.3525 1.24878 29.9975 5.17378 29.9975 9.99878L30 10Z"
                                                fill="currentColor" />
                                        </svg>
                                    </span>
                                    <div class="cs_iconbox_info">
                                        <h3 class="cs_iconbox_title cs_fs_31 cs_semibold cs_mb_7">Brand-Aligned Experiences
                                        </h3>
                                        <p class="mb-0">We match talent with venues and events that reflect their
                                            personal style, image, and audience.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>

    {{-- Team/Influencers Section --}}
    <section class="cs_team_section">
        <div class="container">
            <div class="cs_section_heading cs_style_1 text-center">
                <h2 class="cs_section_title cs_fs_49 mb-0 gold-text" data-aos="fade-down" data-aos-offset="100">
                    Meet Our Influencers
                </h2>
                <div class="cs_height_10"></div>
                <p class="cs_section_subtitle cs_fs_18" data-aos="fade-up">
                    Connecting you with Dubai's finest personalities
                </p>
            </div>
            <div class="cs_height_60 cs_height_lg_40"></div>

            @if (is_array($influencers) && count($influencers) > 0)
                <div class="row cs_gap_y_40">
                    @foreach ($influencers as $influencer)
                        @php
                            $influencerId = $influencer['_id'] ?? '';
                            $influencerName = ($influencer['user_name'] ?? '') . ' ' . ($influencer['last_name'] ?? '');
                            $influencerName = trim($influencerName) ?: $influencer['full_name'] ?? 'Member';
                            $influencerProfile = $influencer['profile'] ?? asset('assets/img/default-avatar.jpg');
                            $influencerInstagram = $influencer['instagram_handler'] ?? '';
                            $influencerFollowers = $influencer['followers'] ?? 0;
                            $influencerLevel = $influencer['level'] ?? '';
                            $influencerCountry = $influencer['country'] ?? '';
                            $mainOccupation = $influencer['mainOccupationDetails']['name'] ?? '';
                            $occupation = $influencer['occupationDetails']['name'] ?? '';
                            $displayLocation = $occupation ?: ucfirst($influencerCountry);
                        @endphp

                        <div class="col-xl-2 col-lg-3 col-md-4 col-6" data-aos="fade-up"
                            data-aos-delay="{{ $loop->index * 50 }}">
                            <div class="cs_team cs_style_1">
                                <div class="cs_team_thumbnail cs_radius_20 position-relative">
                                    <img src="{{ $influencerProfile }}" alt="{{ $influencerName }}">

                                    {{-- Level Badge --}}
                                    {{-- @if ($influencerLevel)
                                        <span class="cs_level_badge cs_{{ strtolower($influencerLevel) }}">
                                            {{ $influencerLevel }}
                                        </span>
                                    @endif --}}

                                    {{-- Instagram Overlay --}}
                                    @if ($influencerInstagram)
                                        <div class="cs_team_social_overlay">
                                            <a href="https://instagram.com/{{ ltrim($influencerInstagram, '@') }}"
                                                target="_blank" rel="noopener noreferrer" class="cs_team_social_link"
                                                aria-label="Visit Instagram profile">
                                                <i class="fa-brands fa-instagram"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                <div class="cs_team_bio text-center">
                                    <h3 class="cs_team_title cs_fs_25 cs_semibold mb-0">
                                        {{ Str::limit($influencerName, 25) }}
                                    </h3>

                                    @if ($displayLocation)
                                        <p class="cs_team_location mb-0">{{ $displayLocation }}</p>
                                    @endif

                                    @if ($influencerFollowers)
                                        <div class="cs_team_followers">
                                            <i class="fa-brands fa-instagram"></i>
                                            <span>{{ number_format($influencerFollowers) }} followers</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="cs_empty_team_state text-center" data-aos="fade-up">
                    <i class="fa-solid fa-users cs_fs_72 cs_primary_color cs_mb_20"></i>
                    <h3 class="cs_fs_32 cs_semibold cs_white_color cs_mb_10">No Featured Members Yet</h3>
                    <p class="cs_fs_18 cs_gray_color mb-0">Stay tuned for amazing influencers!</p>
                </div>
            @endif
        </div>
        <div class="cs_height_134 cs_height_lg_80"></div>
    </section>



    {{-- Testimonial Section --}}
    <section class="cs_primary_bg cs_slider cs_style_1 cs_slider_gap_24">
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_section_heading cs_style_1 cs_type_1">
                <div class="cs_section_heading_left">
                    <h2 class="cs_section_title cs_fs_49 cs_white_color mb-0 gold-text" data-aos="fade-right">Real
                        Stories, Real Success <br> from Our Clients</h2>
                </div>
                <div class="cs_section_heading_right" data-aos="fade-left">
                    <div class="cs_slider_arrows cs_style_2">
                        <div class="cs_left_arrow cs_center cs_radius_10 cs_white_color slick-arrow">
                            <i class="fa-solid fa-arrow-left"></i>
                        </div>
                        <div class="cs_right_arrow cs_center cs_radius_10 cs_white_color slick-arrow">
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
                    {{-- @dd($testimonials) --}}
                    @forelse($testimonials as $testimonial)
                        <div class="cs_slide">
                            <div class="cs_testimonial cs_style_1 cs_radius_15">
                                <div class="cs_avatar cs_style_1 cs_mb_40 cs_mb_lg_30 position-relative z-1">
                                    <span class="cs_avatar_icon cs_center cs_radius_100">
                                        <img src="{{ asset($testimonial['image']) }}" alt="{{ $testimonial['name'] }}">
                                    </span>
                                    <div class="cs_avatar_info">
                                        <h3 class="cs_avatar_title cs_fs_25 cs_semibold cs_white_color mb-0">
                                            {{ $testimonial['name'] }}</h3>
                                        <p class="cs_gray_color mb-0">{{ $testimonial['designation'] }}</p>
                                    </div>
                                </div>
                                <div class="cs_testimonial_content cs_mb_40 cs_mb_lg_30 position-relative">
                                    <blockquote>{{ $testimonial['message'] }}</blockquote>
                                    <span class="cs_quote_icon position-absolute">
                                        <img src="{{ asset('assets/img/icons/quote-right.svg') }}" alt="Quote icon">
                                    </span>
                                </div>
                                <div class="cs_rating z-1" data-rating="{{ $testimonial['rating'] }}">
                                    <div class="cs_rating_percentage"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- Static fallback testimonials --}}
                        <div class="cs_slide">
                            <div class="cs_testimonial cs_style_1 cs_radius_15">
                                <div class="cs_avatar cs_style_1 cs_mb_40 cs_mb_lg_30 position-relative z-1">
                                    <span class="cs_avatar_icon cs_center cs_radius_100">
                                        <img src="{{ asset('assets/img/avatar-1.jpg') }}" alt="Avatar">
                                    </span>
                                    <div class="cs_avatar_info">
                                        <h3 class="cs_avatar_title cs_fs_25 cs_semibold cs_white_color mb-0">Michael
                                            Williams</h3>
                                        <p class="cs_gray_color mb-0">Marina</p>
                                    </div>
                                </div>
                                <div class="cs_testimonial_content cs_mb_40 cs_mb_lg_30 position-relative">
                                    <blockquote>Working with them was an incredible experience! They made the entire process
                                        seamless and stress-free.</blockquote>
                                    <span class="cs_quote_icon position-absolute">
                                        <img src="{{ asset('assets/img/icons/quote-right.svg') }}" alt="Quote icon">
                                    </span>
                                </div>
                                <div class="cs_rating z-1" data-rating="5">
                                    <div class="cs_rating_percentage"></div>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>

    {{-- CTA Section --}}
    <section>
        <div class="cs_height_140 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_cta cs_style_1 cs_bg_fixed cs_center_column cs_radius_20 text-center"
                data-src="{{ asset('assets/img/dubai.webp') }}">
                <h2 class="cs_cta_title cs_fs_61 cs_white_color cs_mb_34" data-aos="fade-down">
                    Have a
                    <span>
                        Question?
                        <svg width="248" height="20" viewBox="0 0 248 20" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.5 18.5004C34.3333 10.8337 131 -2.7996 247 4.0004" stroke="currentColor"
                                stroke-width="3" />
                        </svg>
                    </span>
                    Don't <br> Hesitate to Reach Out to Us!
                </h2>
                <a href="{{ route('contact-us') }}" aria-label="View contact page link"
                    class="cs_btn cs_style_1 cs_white_color cs_medium cs_primary_font cs_radius_20" data-aos="zoom-in">
                    <span>Contact Us</span>
                    <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    {{-- Blog Section --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_section_heading cs_style_1 text-center position-relative z-1">
                <h2 class="cs_section_title cs_fs_49 mb-0 gold-text" data-aos="fade-down">Insights to Experience</h2>
            </div>
            <div class="cs_height_60 cs_height_lg_40"></div>
            <div class="row cs_gap_y_30">
                @forelse($latestPosts as $post)
                    <div class="col-lg-4">
                        <x-blog-card :post="$post" />
                    </div>
                @empty
                    {{-- Static fallback posts --}}
                    <div class="col-lg-4">
                        <article class="cs_post cs_style_1">
                            <a href="#" aria-label="Post details page link"
                                class="cs_post_thumbnail cs_radius_10 cs_mb_12 overflow-hidden">
                                <img src="{{ asset('assets/img/LOCK-STOCK-BARREL-1024x683.jpg') }}" alt="Post image">
                            </a>
                            <div class="cs_post_content">
                                <div class="cs_post_meta">
                                    <span class="cs_reading_time">20 min read</span>
                                </div>
                                <h3 class="cs_post_title cs_fs_31 cs_semibold cs_mb_19">
                                    <a href="#" aria-label="Post details page link">UK's sensational Youngr set to
                                        perform at P7 Arena on October 2</a>
                                </h3>
                                <a href="#"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20"
                                    aria-label="Post details page link">
                                    <span>View Details</span>
                                </a>
                            </div>
                        </article>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>

@endsection
