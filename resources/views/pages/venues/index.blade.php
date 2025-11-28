{{-- resources/views/pages/venues/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Venues - La Dolce Vita')
@section('meta_description', 'Explore our collection of exceptional venues in Dubai')

@section('content')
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
                                <span class="cs_fs_20 cs_semibold me-1">Discover Venues</span>
                                @if($totalRecords > 0)
                                    <span class="cs_fs_16">({{ $totalRecords }} venues found)</span>
                                @endif
                            </p>
                        </div>

                        {{-- Clear Filters Button --}}
                        @if($searchTerm || $selectedLocation)
                            <a href="{{ route('venues.index') }}"
                               class="cs_btn cs_style_1 cs_secondary_bg cs_white_color cs_medium cs_primary_font cs_radius_10">
                                <i class="fa-solid fa-times me-2"></i>
                                <span>Clear Filters</span>
                            </a>
                        @endif
                    </div>

                    {{-- Filters Section --}}
                    <div class="cs_filters_wrapper mb-4" style="background: rgba(30, 30, 30, 0.5); border-radius: 15px; padding: 20px;">
                        <form action="{{ route('venues.index') }}" method="GET" id="venueFilterForm">
                            <div class="row g-3">
                                {{-- Search Filter --}}
                                <div class="col-lg-4 col-md-6">
                                    <div class="cs_filter_group">
                                        <label class="cs_filter_label" style="color: #D4AF37; font-weight: 600; margin-bottom: 8px; display: block;">
                                            <i class="fa-solid fa-search me-2"></i>
                                            Search Venues
                                        </label>
                                        <input type="text"
                                               name="search"
                                               class="form-control"
                                               placeholder="Search by name, location..."
                                               value="{{ $searchTerm ?? '' }}"
                                               style="background: rgba(50, 50, 50, 0.8); border: 1px solid rgba(212, 175, 55, 0.3); color: white; border-radius: 8px; padding: 10px 15px;">
                                    </div>
                                </div>

                               {{-- Location Filter (Text Input) --}}
                                <div class="col-lg-4 col-md-6">
                                    <div class="cs_filter_group">
                                        <label class="cs_filter_label" style="color: #D4AF37; font-weight: 600; margin-bottom: 8px; display: block;">
                                            <i class="fa-solid fa-location-dot me-2"></i>
                                            Location
                                        </label>
                                        <input type="text"
                                               name="location"
                                               class="form-control"
                                               placeholder="Enter location (e.g., Dubai, Bluewaters)"
                                               value="{{ $selectedLocation ?? '' }}"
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
                                <a href="{{ route('venues.index') }}"
                                   class="cs_btn cs_style_1 cs_secondary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                   style="flex: 1;">
                                    <i class="fa-solid fa-redo me-2"></i>
                                    <span>Reset</span>
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="cs_height_30"></div>

                    {{-- Venues Grid --}}
                    @if(!empty($venues) && $venues->count() > 0)
                        <div class="row cs_gap_y_45">
                            @foreach($venues as $venue)
                                <div class="col-xl-4 col-md-6">
                                    <div class="cs_card cs_style_1">
                                        <a href="{{ route('venues.show', $venue['_id']) }}"
                                           aria-label="View venue details"
                                           class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
                                            {{-- Profile Image --}}
                                            <img src="{{ !empty($venue['profile']) ? $venue['profile'] : asset('no-image.jpg') }}"
                                                 class="cs_card_img_front"
                                                 alt="{{ $venue['company_name'] ?? $venue['user_name'] ?? 'Venue' }}"
                                                 style="width: 100%; height: 300px; object-fit: cover;"
                                                 onerror="this.onerror=null;this.src='{{ asset('no-image.jpg') }}';">
                                            {{-- Featured Badge --}}
                                            @if(!empty($venue['is_featured']) && $venue['is_featured'])
                                                <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                                    Featured
                                                </span>
                                            @endif
                                        </a>

                                        <div class="cs_card_content">
                                            <hr class="cs_mb_17 mt-0">
                                            {{-- Venue Name --}}
                                            <h3 class="cs_property_title cs_fs_25 cs_mb_10">
                                                <a href="{{ route('venues.show', $venue['_id']) }}"
                                                   aria-label="View venue details">
                                                    {{ Str::limit($venue['company_name'] ?? $venue['user_name'] ?? 'Unnamed Venue', 50) }}
                                                </a>
                                            </h3>

                                            {{-- Venue Info --}}
                                            <div class="cs_property_info">
                                                <div class="cs_property_location_text d-flex align-items-center gap-2">
                                                    <span>
                                                        <i class="fa-solid fa-location-dot"></i>
                                                    </span>
                                                    <p class="mb-0">
                                                        {{ Str::limit($venue['venue_location'] ?? 'Dubai, UAE', 40) }}
                                                    </p>
                                                </div>
                                                <div class="cs_property_view_btn">
                                                    <a href="{{ route('venues.show', $venue['_id']) }}"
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

                        {{-- Pagination --}}
                        @if ($totalPages > 1)
                            <div class="cs_height_60 cs_height_lg_50"></div>
                            <ul class="cs_pagination_box cs_mp_0">
                                {{-- Previous Button --}}
                                @if ($hasPreviousPages)
                                    <li>
                                        <a href="{{ route('venues.index', array_merge(request()->except('page'), ['page' => $currentPage - 1])) }}"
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
                                               href="{{ route('venues.index', array_merge(request()->except('page'), ['page' => $page])) }}">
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
                                        <a href="{{ route('venues.index', array_merge(request()->except('page'), ['page' => $currentPage + 1])) }}"
                                           aria-label="Next page"
                                           class="cs_pagination_arrow cs_pagination_arrow_right cs_center">
                                            <i class="fa-solid fa-chevron-right"></i>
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
                    @else
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fa-solid fa-map-marker-alt" style="font-size: 64px; color: #D4AF37;"></i>
                            </div>
                            <h3>No venues found</h3>
                            <p class="text-muted">
                                @if($searchTerm || $selectedLocation)
                                    No venues match your filters:
                                    @if($searchTerm) "{{ $searchTerm }}" @endif
                                    @if($selectedLocation) in "{{ ucwords(str_replace('-', ' ', $selectedLocation)) }}" @endif
                                    . Try adjusting your search criteria.
                                @else
                                    Check back soon for new venues!
                                @endif
                            </p>
                            @if($searchTerm || $selectedLocation)
                                <a href="{{ route('venues.index') }}"
                                   class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 mt-3">
                                    <span>Clear Filters</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof TomSelect !== 'undefined') {
            document.querySelectorAll('.tom_select').forEach(select => {
                new TomSelect(select, {
                    hideSelected: false,
                    closeAfterSelect: true
                });
            });
        }

        // Enter key submit for search
        document.querySelector('input[name="search"]')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('venueFilterForm').submit();
            }
        });
    });
</script>
@endpush
