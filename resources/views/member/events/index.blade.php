@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <section>
        <div class="cs_height_140 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_profile_wrapper">
                <div class="row cs_gap_y_30">
                    {{-- Sidebar --}}
                    <div class="col-lg-3">
                        <x-user-sidebar active="events" />
                    </div>
                    {{-- Main Content --}}
                    <div class="col-lg-9">

                        <div class="cs_dashboard_content">
                            {{-- Page Header --}}
                            <div class="cs_dashboard_header">
                                <h1 class="cs_dashboard_title">Events</h1>
                                <p class="cs_dashboard_subtitle">Discover and book amazing events in Dubai</p>
                            </div>

                            {{-- Filters Section --}}
                            <div class="cs_filters_wrapper">
                                <form action="{{ route('member.events.index') }}" method="GET" id="filtersForm">
                                    <input type="hidden" name="tab" value="{{ $tab }}">

                                    <div class="row g-3">
                                        {{-- Search Filter --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="cs_filter_group">
                                                <label class="cs_filter_label">
                                                    <i class="fa-solid fa-search"></i>
                                                    Search Events
                                                </label>
                                                <input type="text" name="search" class="cs_filter_input"
                                                    placeholder="Search by name, venue..." value="{{ $search }}">
                                            </div>
                                        </div>

                                        {{-- Category Filter --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="cs_filter_group">
                                                <label class="cs_filter_label">
                                                    Category
                                                </label>
                                                <select name="category" class="cs_filter_select">
                                                    <option value="">All Categories</option>
                                                    @foreach ($categories['categories'] as $cat)

                                                        @php
                                                            $catValue = $cat['name'] ?? $cat['_id'] ?? '';
                                                            $catLabel = $cat['name'] ?? $cat['_id'] ?? '';
                                                        @endphp

                                                        <option value="{{ $catValue }}"
                                                            {{ $category === $catValue ? 'selected' : '' }}>
                                                            {{ $catLabel }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        {{-- Date Filter --}}
                                        <div class="col-lg-4 col-md-6">
                                            <div class="cs_filter_group">
                                                <label class="cs_filter_label">
                                                    <i class="fa-solid fa-calendar"></i>
                                                    Date
                                                </label>
                                                <input type="date" name="date" class="cs_filter_input"
                                                    value="{{ $date }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Filter Actions --}}
                                    <div class="cs_filter_actions">
                                        <button type="submit" class="cs_btn cs_btn_primary">
                                            <i class="fa-solid fa-filter me-2"></i>
                                            Apply Filters
                                        </button>
                                        <a href="{{ route('member.events.index') }}" class="cs_btn cs_btn_secondary">
                                            <i class="fa-solid fa-redo me-2"></i>
                                            Reset
                                        </a>
                                    </div>
                                </form>
                            </div>

                            <div class="cs_height_30"></div>

                            {{-- Tab Navigation --}}
                            <div class="cs_dashboard_tabs">
                                <button class="cs_tab_btn {{ $tab === 'all' ? 'active' : '' }}" onclick="switchTab('all')"
                                    data-tab="all">
                                    All Events
                                    <span class="cs_count_badge">{{ $events['pagination']['total_records'] }}</span>
                                </button>
                                <button class="cs_tab_btn {{ $tab === 'trending' ? 'active' : '' }}"
                                    onclick="switchTab('trending')" data-tab="trending">
                                    Trending
                                </button>
                                <button class="cs_tab_btn {{ $tab === 'featured' ? 'active' : '' }}"
                                    onclick="switchTab('featured')" data-tab="featured">
                                    Featured
                                </button>
                            </div>

                            <div class="cs_height_40"></div>

                            {{-- Events Grid --}}
                            @if (count($events['data']) > 0)
                                <div class="cs_events_grid">
                                    @foreach ($events['data'] as $event)
                                        @php
                                            $eventId = $event['_id'] ?? '';
                                            $eventName = $event['event_name'] ?? 'Event';
                                            $eventImage =
                                                $event['eventImages'][0]['image'] ?? asset('logo-1.png');
                                            $eventDate = isset($event['event_date'])
                                                ? \Carbon\Carbon::parse($event['event_date'])
                                                : null;
                                            $eventStartTime = isset($event['start_time'])
                                                ? \Carbon\Carbon::parse($event['start_time'])
                                                : null;
                                            $eventCategory = $event['category'] ?? '';
                                            $eventVenue =
                                                $event['venueName'] ?? '';
                                            $eventPrice = $event['ticket_price'] ?? 0;
                                            $isFeatured = $event['is_featured'] ?? false;
                                            $isTrending = $event['is_trending'] ?? false;
                                            $loc = $event['event_location'] ?? '';
                                        @endphp

                                        <div class="cs_event_card">
{{-- @dd($events['data']) --}}
                                            <a href="{{ route('event.details', $eventId) }}" class="cs_event_link">
                                                {{-- Event Image --}}
                                                <div class="cs_event_image">
                                                    <img src="{{ !empty($eventImage) ? $eventImage : asset('logo-1.png') }}" alt="{{ $eventName }}" onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';">

                                                    {{-- Badges --}}
                                                    <div class="cs_event_badges">
                                                        @if ($isFeatured)
                                                            <span class="cs_badge cs_badge_featured">
                                                                <i class="fa-solid fa-star"></i> Featured
                                                            </span>
                                                        @endif
                                                        @if ($isTrending)
                                                            <span class="cs_badge cs_badge_trending">
                                                                <i class="fa-solid fa-fire"></i> Trending
                                                            </span>
                                                        @endif
                                                    </div>

                                                    {{-- Category Badge --}}
                                                    @if ($eventCategory)
                                                        <div class="cs_event_category">
                                                            {{ $eventCategory }}
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Event Info --}}
                                                <div class="cs_event_info">
                                                    <h3 class="cs_event_title">{{ Str::limit($eventName, 160) }}</h3>

                                                    {{-- Meta Info --}}
                                                    <div class="cs_event_meta">
                                                        @if ($eventDate)
                                                            <div class="cs_meta_item">
                                                                <i class="fa-regular fa-calendar"></i>
                                                                <span>{{ $eventDate->format('M d, Y') }}</span>
                                                            </div>
                                                        @endif

                                                        @if ($eventStartTime)
                                                            <div class="cs_meta_item">
                                                                <i class="fa-regular fa-clock"></i>
                                                                <span>{{ $eventStartTime->format('g:i A') }}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    {{-- @dd($events) --}}
                                                    {{-- Venue --}}
                                                    @if ($eventVenue)
                                                        <div class="cs_event_venue">
                                                            <i class="fa-solid fa-location-dot"></i>
                                                            <span>{{ $eventVenue }} | {{ $loc }}</span>
                                                        </div>
                                                    @endif

                                                    {{-- Price --}}
                                                    {{-- <div class="cs_event_price">
                                                        @if ($eventPrice > 0)
                                                            <span class="cs_price_amount">AED
                                                                {{ number_format($eventPrice) }}</span>
                                                        @else
                                                            <span class="cs_price_free">Free Entry</span>
                                                        @endif
                                                    </div> --}}
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Pagination --}}
                                @if ($events['pagination']['total_pages'] > 1)
                                    <div class="cs_height_40"></div>
                                    <div class="cs_pagination_wrapper">
                                        <nav aria-label="Events pagination">
                                            <ul class="cs_pagination">
                                                {{-- Previous --}}
                                                @if ($events['pagination']['current_page'] > 1)
                                                    <li class="cs_page_item">
                                                        <a href="{{ route('member.events.index', array_merge(request()->all(), ['page' => $events['pagination']['current_page'] - 1])) }}"
                                                            class="cs_page_link">
                                                            <i class="fa-solid fa-chevron-left"></i>
                                                        </a>
                                                    </li>
                                                @endif

                                                {{-- Page Numbers --}}
                                                @for ($i = 1; $i <= $events['pagination']['total_pages']; $i++)
                                                    @if ($i == 1 || $i == $events['pagination']['total_pages'] || abs($i - $events['pagination']['current_page']) < 3)
                                                        <li
                                                            class="cs_page_item {{ $i == $events['pagination']['current_page'] ? 'active' : '' }}">
                                                            <a href="{{ route('member.events.index', array_merge(request()->all(), ['page' => $i])) }}"
                                                                class="cs_page_link">
                                                                {{ $i }}
                                                            </a>
                                                        </li>
                                                    @elseif(abs($i - $events['pagination']['current_page']) == 3)
                                                        <li class="cs_page_item">
                                                            <span class="cs_page_link">...</span>
                                                        </li>
                                                    @endif
                                                @endfor

                                                {{-- Next --}}
                                                @if ($events['pagination']['current_page'] < $events['pagination']['total_pages'])
                                                    <li class="cs_page_item">
                                                        <a href="{{ route('member.events.index', array_merge(request()->all(), ['page' => $events['pagination']['current_page'] + 1])) }}"
                                                            class="cs_page_link">
                                                            <i class="fa-solid fa-chevron-right"></i>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </nav>

                                        <div class="cs_pagination_info">
                                            Showing {{ count($events['data']) }} of
                                            {{ $events['pagination']['total_records'] }} events
                                        </div>
                                    </div>
                                @endif
                            @else
                                {{-- Empty State --}}
                                <div class="cs_empty_state">
                                    <div class="cs_empty_icon">
                                        <i class="fa-regular fa-calendar-xmark"></i>
                                    </div>
                                    <h3>No Events Found</h3>
                                    <p>Try adjusting your filters or check back later for new events.</p>
                                    <a href="{{ route('member.events.index') }}" class="cs_btn cs_btn_primary">
                                        <i class="fa-solid fa-redo me-2"></i>
                                        Clear Filters
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        /* Filters Wrapper */
        .cs_filters_wrapper {
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
            padding: 25px;
        }

        .cs_filter_group {
            margin-bottom: 0;
        }

        .cs_filter_label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .cs_filter_label i {
            color: #D4AF37;
            font-size: 14px;
        }

        .cs_filter_input,
        .cs_filter_select {
            width: 100%;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 10px;
            padding: 12px 15px;
            color: #fff;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .cs_filter_input:focus,
        .cs_filter_select:focus {
            background: rgba(0, 0, 0, 0.5);
            border-color: #D4AF37;
            outline: none;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }

        .cs_filter_input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .cs_filter_select option {
            background: #1a1a1a;
            color: #fff;
        }

        .cs_filter_actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* Dashboard Tabs (from invites) */
        .cs_dashboard_tabs {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .cs_tab_btn {
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 12px;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cs_tab_btn i {
            font-size: 18px;
        }

        .cs_tab_btn:hover {
            background: rgba(212, 175, 55, 0.1);
            border-color: rgba(212, 175, 55, 0.4);
            color: #D4AF37;
        }

        .cs_tab_btn.active {
            background: #D4AF37;
            border-color: #D4AF37;
            color: #1a1a1a;
        }

        .cs_count_badge {
            background: #dc3545;
            color: #fff;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 700;
        }

        .cs_tab_btn.active .cs_count_badge {
            background: #1a1a1a;
            color: #D4AF37;
        }

        /* Events Grid */
        .cs_events_grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        /* Event Card */
        .cs_event_card {
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .cs_event_card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.2);
            border-color: rgba(212, 175, 55, 0.4);
        }

        .cs_event_link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .cs_event_image {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .cs_event_image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .cs_event_card:hover .cs_event_image img {
            transform: scale(1.1);
        }

        .cs_event_badges {
            position: absolute;
            top: 15px;
            left: 15px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cs_badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            backdrop-filter: blur(10px);
        }

        .cs_badge_featured {
            background: rgba(255, 193, 7, 0.9);
            color: #1a1a1a;
        }

        .cs_badge_trending {
            background: rgba(220, 53, 69, 0.9);
            color: #fff;
        }

        .cs_event_category {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(212, 175, 55, 0.9);
            color: #1a1a1a;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            backdrop-filter: blur(10px);
        }

        .cs_event_info {
            padding: 20px;
        }

        .cs_event_title {
            color: #fff;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .cs_event_meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 12px;
        }

        .cs_meta_item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
        }

        .cs_meta_item i {
            color: #D4AF37;
            font-size: 14px;
            width: 16px;
        }

        .cs_event_venue {
            display: flex;
            align-items: center;
            gap: 8px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            margin-bottom: 12px;
        }

        .cs_event_venue i {
            color: #D4AF37;
            font-size: 14px;
        }

        .cs_event_price {
            padding-top: 12px;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }

        .cs_price_amount {
            color: #D4AF37;
            font-size: 18px;
            font-weight: 700;
        }

        .cs_price_free {
            color: #28a745;
            font-size: 16px;
            font-weight: 700;
        }

        /* Pagination */
        .cs_pagination_wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .cs_pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 8px;
        }

        .cs_page_item.active .cs_page_link {
            background: #D4AF37;
            border-color: #D4AF37;
            color: #1a1a1a;
        }

        .cs_page_link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .cs_page_link:hover {
            background: rgba(212, 175, 55, 0.1);
            border-color: #D4AF37;
            color: #D4AF37;
        }

        .cs_pagination_info {
            color: rgba(255, 255, 255, 0.6);
            font-size: 14px;
        }

        /* Empty State */
        .cs_empty_state {
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
            padding: 60px 40px;
            text-align: center;
        }

        .cs_empty_icon {
            font-size: 64px;
            color: rgba(212, 175, 55, 0.3);
            margin-bottom: 20px;
        }

        .cs_empty_state h3 {
            color: #fff;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .cs_empty_state p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Buttons */
        .cs_btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .cs_btn_primary {
            background: #D4AF37;
            color: #1a1a1a;
        }

        .cs_btn_primary:hover {
            background: #c49b2e;
            transform: translateY(-2pxtransform: translateY(-2px);
                    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
            }

            .cs_btn_secondary {
                background: rgba(50, 50, 50, 0.8);
                color: rgba(255, 255, 255, 0.8);
                border: 1px solid rgba(212, 175, 55, 0.2);
            }

            .cs_btn_secondary:hover {
                background: rgba(212, 175, 55, 0.1);
                border-color: #D4AF37;
                color: #D4AF37;
            }

            /* Responsive */
            @media (max-width: 1199px) {
                .cs_events_grid {
                    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                    gap: 20px;
                }
            }

            @media (max-width: 991px) {
                .cs_filters_wrapper {
                    padding: 20px;
                }

                .cs_dashboard_tabs {
                    flex-direction: column;
                }

                .cs_tab_btn {
                    width: 100%;
                    justify-content: flex-start;
                }

                .cs_events_grid {
                    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                }

                .cs_filter_actions {
                    flex-direction: column;
                }

                .cs_btn {
                    width: 100%;
                }
            }

            @media (max-width: 767px) {
                .cs_dashboard_content {
                    padding: 15px;
                }

                .cs_dashboard_title {
                    font-size: 24px;
                }

                .cs_filters_wrapper {
                    padding: 15px;
                }

                .cs_tab_btn {
                    padding: 12px 20px;
                    font-size: 14px;
                }

                .cs_events_grid {
                    grid-template-columns: 1fr;
                    gap: 15px;
                }

                .cs_event_image {
                    height: 180px;
                }

                .cs_event_info {
                    padding: 15px;
                }

                .cs_event_title {
                    font-size: 16px;
                }

                .cs_empty_state {
                    padding: 40px 20px;
                }

                .cs_empty_icon {
                    font-size: 48px;
                }

                .cs_empty_state h3 {
                    font-size: 20px;
                }

                .cs_pagination_wrapper {
                    flex-direction: column;
                }

                .cs_pagination {
                    flex-wrap: wrap;
                    justify-content: center;
                }
            }
    </style>
@endpush

@push('scripts')
    <script>
        function switchTab(tabName) {
            // Get current URL params
            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            url.searchParams.set('page', '1'); // Reset to page 1 when switching tabs

            // Redirect to new URL
            window.location.href = url.toString();
        }

        // Auto-submit form on select change
        document.querySelectorAll('.cs_filter_select').forEach(select => {
            select.addEventListener('change', function() {
                // Optional: Auto-submit on change
                // document.getElementById('filtersForm').submit();
            });
        });

        // Handle Enter key in search input
        document.querySelectorAll('.cs_filter_input[type="text"]').forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('filtersForm').submit();
                }
            });
        });
    </script>
@endpush
