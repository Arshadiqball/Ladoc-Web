{{-- resources/views/pages/events/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Events - La Dolce Vita')
@section('meta_description', 'Discover upcoming events and experiences in Dubai')

@section('content')
    <!-- Start Property List Section -->
    <section>
        <div class="cs_height_100 cs_height_lg_80"></div>
        <div class="cs_height_60 cs_height_lg_50"></div>
        <div class="container">
            <div class="row cs_gap_y_40">
                <div class="col-lg-12">
                    <div class="cs_property_list_wrapper" data-aos="fade-up">

                        {{-- Header --}}
                        <div class="cs_property_list_header d-flex align-items-center justify-content-between gap-3 flex-wrap mb-4">
                            <div>
                                <p class="cs_primary_color cs_primary_font mb-0">
                                    <span class="cs_fs_20 cs_semibold me-1">Upcoming Events</span>
                                    @if($totalRecords > 0)
                                        <span class="cs_fs_16">({{ $totalRecords }} events found)</span>
                                    @endif
                                </p>
                            </div>

                            {{-- Clear Filters Button --}}
                            @if($searchTerm || $selectedCategory || $selectedDate)
                                <a href="{{ route('events.index') }}"
                                   class="cs_btn cs_style_1 cs_secondary_bg cs_white_color cs_medium cs_primary_font cs_radius_10">
                                    <i class="fa-solid fa-times me-2"></i>
                                    <span>Clear Filters</span>
                                </a>
                            @endif
                        </div>

                        {{-- Filters Section --}}
                        <div class="cs_filters_wrapper mb-4" style="background: rgba(30, 30, 30, 0.5); border-radius: 15px; padding: 20px;">
                            <form action="{{ route('events.index') }}" method="GET" id="filterForm">
                                <div class="row g-3">
                                    {{-- Search Filter --}}
                                    <div class="col-lg-4 col-md-6">
                                        <div class="cs_filter_group">
                                            <label class="cs_filter_label" style="color: #D4AF37; font-weight: 600; margin-bottom: 8px; display: block;">
                                                <i class="fa-solid fa-search me-2"></i>
                                                Search Events
                                            </label>
                                            <input type="text"
                                                   name="search"
                                                   class="form-control"
                                                   placeholder="Search by name, venue, location..."
                                                   value="{{ $searchTerm }}"
                                                   style="background: rgba(50, 50, 50, 0.8); border: 1px solid rgba(212, 175, 55, 0.3); color: white; border-radius: 8px; padding: 10px 15px;">
                                        </div>
                                    </div>

                                    {{-- Category Filter --}}
                                    <div class="col-lg-4 col-md-6">
                                        <div class="cs_filter_group">
                                            <label class="cs_filter_label" style="color: #D4AF37; font-weight: 600; margin-bottom: 8px; display: block;">
                                                <i class="fa-solid fa-layer-group me-2"></i>
                                                Category
                                            </label>
                                            <select name="category"
                                                    class="form-control"
                                                    style="background: rgba(50, 50, 50, 0.8); border: 1px solid rgba(212, 175, 55, 0.3); color: white; border-radius: 8px; padding: 10px 15px;">
                                                <option value="">All Categories</option>
                                                <option value="Breakfast" {{ $selectedCategory == 'Breakfast' ? 'selected' : '' }}>Breakfast</option>
                                                <option value="Lunch" {{ $selectedCategory == 'Lunch' ? 'selected' : '' }}>Lunch</option>
                                                <option value="Dinner" {{ $selectedCategory == 'Dinner' ? 'selected' : '' }}>Dinner</option>
                                                <option value="Brunch" {{ $selectedCategory == 'Brunch' ? 'selected' : '' }}>Brunch</option>
                                                <option value="Club" {{ $selectedCategory == 'Club' ? 'selected' : '' }}>Club</option>
                                                <option value="Pool and Beach Venue" {{ $selectedCategory == 'Pool and Beach Venue' ? 'selected' : '' }}>Pool and Beach Venue</option>
                                                <option value="Special Event" {{ $selectedCategory == 'Special Event' ? 'selected' : '' }}>Special Event</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Date Filter --}}
                                    <div class="col-lg-4 col-md-6">
                                        <div class="cs_filter_group">
                                            <label class="cs_filter_label" style="color: #D4AF37; font-weight: 600; margin-bottom: 8px; display: block;">
                                                <i class="fa-solid fa-calendar me-2"></i>
                                                Event Date
                                            </label>
                                            <input type="date"
                                                   name="date"
                                                   class="form-control"
                                                   value="{{ $selectedDate }}"
                                                   min="{{ date('Y-m-d') }}"
                                                   style="background: rgba(50, 50, 50, 0.8); border: 1px solid rgba(212, 175, 55, 0.3); color: white; border-radius: 8px; padding: 10px 15px;">
                                        </div>
                                    </div>
                                </div>

                                {{-- Filter Actions --}}
                                <div class="d-flex gap-2 mt-3">
                                    <button type="submit"
                                            class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                            style="flex: 1;">
                                        <i class="fa-solid fa-filter me-2"></i>
                                        <span>Apply Filters</span>
                                    </button>
                                    <a href="{{ route('events.index') }}"
                                       class="cs_btn cs_style_1 cs_secondary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                       style="flex: 1;">
                                        <i class="fa-solid fa-redo me-2"></i>
                                        <span>Reset</span>
                                    </a>
                                </div>
                            </form>
                        </div>

                        <div class="cs_height_30"></div>

                        {{-- Events Grid --}}
                        @if ($events->count() > 0)
                            <div class="row cs_gap_y_45">
                                @foreach ($events as $event)
                                    <div class="col-xl-4 col-md-6">
                                        <div class="cs_card cs_style_1">
                                            <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                aria-label="View event details"
                                                class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
                                                @if(isset($event['eventImages']) && count($event['eventImages']) > 0)
                                                    <img src="{{ !empty($event['eventImages'][0]['image']) ? $event['eventImages'][0]['image'] : asset('no-image.jpg') }}"
                                                         class="cs_card_img_front"
                                                         alt="{{ $event['event_name'] ?? 'Event' }}"
                                                         style="width: 100%; height: 300px; object-fit: cover;"
                                                         onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                                    @if(count($event['eventImages']) > 1)
                                                        <img src="{{ !empty($event['eventImages'][1]['image']) ? $event['eventImages'][1]['image'] : asset('no-image.jpg') }}"
                                                             class="cs_card_img_back"
                                                             alt="{{ $event['event_name'] ?? 'Event' }}"
                                                             style="width: 100%; height: 300px; object-fit: cover;"
                                                             onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                                    @else
                                                        <img src="{{ !empty($event['eventImages'][0]['image']) ? $event['eventImages'][0]['image'] : asset('no-image.jpg') }}"
                                                             class="cs_card_img_back"
                                                             alt="{{ $event['event_name'] ?? 'Event' }}"
                                                             style="width: 100%; height: 300px; object-fit: cover;"
                                                             onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                                    @endif
                                                @else
                                                    <img src="{{ asset('no-image.jpg') }}"
                                                         class="cs_card_img_front"
                                                         alt="{{ $event['event_name'] ?? 'Event' }}"
                                                         style="width: 100%; height: 300px; object-fit: cover;"
                                                         onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                                    <img src="{{ asset('no-image.jpg') }}"
                                                         class="cs_card_img_back"
                                                         alt="{{ $event['event_name'] ?? 'Event' }}"
                                                         style="width: 100%; height: 300px; object-fit: cover;"
                                                         onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                                @endif
                                                <span class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
                                                    {{ $event['category'] ?? 'Event' }}
                                                </span>
                                            </a>
                                            <div class="cs_card_content">
                                                <ul class="cs_property_features cs_mb_23 list-unstyled">
                                                    <li>
                                                        <span class="cs_primary_color">
                                                            <i class="fa-regular fa-calendar"></i>
                                                        </span>
                                                        <span>{{ \Carbon\Carbon::parse($event['event_date'] ?? now())->format('d M Y') }}</span>
                                                    </li>
                                                    <li>
                                                        <span class="cs_primary_color">
                                                            <i class="fa-regular fa-clock"></i>
                                                        </span>
                                                        <span>{{ \Carbon\Carbon::parse($event['start_time'] ?? now())->format('h:i A') }}</span>
                                                    </li>
                                                </ul>
                                                <hr class="cs_mb_17 mt-0">
                                                <div class="cs_property_info">
                                                    <div class="cs_property_info_text">
                                                        <h3 class="cs_property_title cs_fs_25 cs_mb_10">
                                                            <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                                aria-label="View event details">
                                                                {{ Str::limit($event['event_name'] ?? 'Event', 50) }}
                                                            </a>
                                                        </h3>
                                                        <div class="cs_property_location_text">
                                                            <span>
                                                                <i class="fa-solid fa-location-dot"></i>
                                                            </span>
                                                            <p class="mb-0">
                                                                {{ Str::limit($event['event_location'] ?? 'Dubai, UAE', 40) }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <div class="cs_property_view_btn">
                                                        <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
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
                        @else
                            <div class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fa-solid fa-calendar-xmark" style="font-size: 64px; color: #D4AF37;"></i>
                                </div>
                                <h3>No events found</h3>
                                <p class="text-muted">
                                    @if($searchTerm || $selectedCategory || $selectedDate)
                                        No events match your filters. Try adjusting your search criteria.
                                    @else
                                        Check back soon for new events!
                                    @endif
                                </p>
                                @if($searchTerm || $selectedCategory || $selectedDate)
                                    <a href="{{ route('events.index') }}"
                                       class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 mt-3">
                                        <span>Clear Filters</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Pagination --}}
                    @if ($totalPages > 1)
                        <div class="cs_height_60 cs_height_lg_50"></div>
                        <ul class="cs_pagination_box cs_mp_0">
                            {{-- Previous Button --}}
                            @if ($hasPreviousPages)
                                <li>
                                    <a href="{{ route('events.index', array_merge(request()->except('page'), ['page' => $currentPage - 1])) }}"
                                       aria-label="Previous page"
                                       class="cs_pagination_arrow cs_pagination_arrow_left cs_center cs_secondary_color">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <span class="cs_pagination_arrow cs_pagination_arrow_left cs_center cs_secondary_color disabled">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </span>
                                </li>
                            @endif

                            {{-- Page Numbers --}}
                            @for ($page = 1; $page <= $totalPages; $page++)
                                @if ($page == $currentPage)
                                    <li>
                                        <a class="cs_pagination_item cs_center active" href="#">{{ $page }}</a>
                                    </li>
                                @elseif ($page == 1 || $page == $totalPages || abs($page - $currentPage) < 2)
                                    <li>
                                        <a class="cs_pagination_item cs_center"
                                           href="{{ route('events.index', array_merge(request()->except('page'), ['page' => $page])) }}">
                                            {{ $page }}
                                        </a>
                                    </li>
                                @elseif (abs($page - $currentPage) == 2)
                                    <li>
                                        <span class="cs_pagination_item cs_center">...</span>
                                    </li>
                                @endif
                            @endfor

                            {{-- Next Button --}}
                            @if ($hasMorePages)
                                <li>
                                    <a href="{{ route('events.index', array_merge(request()->except('page'), ['page' => $currentPage + 1])) }}"
                                       aria-label="Next page"
                                       class="cs_pagination_arrow cs_pagination_arrow_right cs_center">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <span class="cs_pagination_arrow cs_pagination_arrow_right cs_center disabled">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </span>
                                </li>
                            @endif
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
    <!-- End Property List Section -->
@endsection

@push('scripts')
<script>
    // Enter key submit for search
    document.querySelector('input[name="search"]')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('filterForm').submit();
        }
    });
</script>
@endpush
