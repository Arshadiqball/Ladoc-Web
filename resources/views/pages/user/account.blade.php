{{-- resources/views/pages/user/account.blade.php --}}
@extends('layouts.app')

@section('title', 'My Account - La Dolce Vita')

@section('content')
    <section>
        <div class="cs_height_140 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_profile_wrapper">
                <div class="row cs_gap_y_30">
                    @php
                        $member = member() ?? [];
                        $userName = $member['user_name']
                            ? $member['user_name'] . ' ' . ($member['last_name'] ?? '')
                            : '-';
                        $userImage = $member['profile_url'] ?? asset('logo-1.jpg');
                        $followers = $member['followers'] ?? '-';
                        $instagram = $member['instagram_handler'] ?? '-';
                        $level = $member['level'] ?? '-';
                    @endphp

                    {{-- Sidebar --}}
                    <div class="col-lg-3">
                        <x-user-sidebar active="dashboard" />
                    </div>

                    {{-- Main Content --}}
                    <div class="col-lg-9">
                        <div class="cs_dashboard_content_wrapper">
                            {{-- Dashboard Header --}}
                            <div class="cs_dashboard_header mb-4">
                                <h2 class="cs_fs_49 cs_semibold gold-text mb-2" data-aos="fade-down">
                                    Welcome, {{ $userName }}!
                                </h2>
                                <p class="cs_fs_18">Manage your account and view your activities</p>
                            </div>

                            {{-- Stats Cards --}}
                            <div class="row cs_gap_y_24 cs_mb_40 cs_mb_lg_30">
                                <div class="col-xxl-4 col-md-6">
                                    <div class="cs_admin_iconbox cs_radius_5" data-aos="zoom-in">
                                        <span class="cs_admin_iconbox_icon cs_center cs_radius_10">
                                            <i class="fa-brands fa-instagram"></i>
                                        </span>
                                        <div class="cs_admin_iconbox_right">
                                            <h3 class="cs_fs_25 cs_semibold cs_mb_2">Followers</h3>
                                            <p class="cs_medium cs_primary_font mb-0">{{ number_format($followers) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-md-6">
                                    <div class="cs_admin_iconbox cs_radius_5" data-aos="zoom-in">
                                        <span class="cs_admin_iconbox_icon cs_center cs_radius_10">
                                            <i class="fa-brands fa-instagram"></i>
                                        </span>
                                        <div class="cs_admin_iconbox_right">
                                            <h3 class="cs_fs_25 cs_semibold cs_mb_2">Instagram</h3>
                                            @if (!empty($instagram) && $instagram !== '-')
                                                <p class="cs_medium cs_primary_font mb-0">
                                                    <a href="https://instagram.com/{{ ltrim($instagram, '@') }}"
                                                        target="_blank" rel="noopener noreferrer" class="gold-text">
                                                        {{ $instagram }}
                                                    </a>
                                                </p>
                                            @else
                                                <p class="cs_medium mb-0 text-muted">Not provided</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                {{-- <div class="col-xxl-4 col-md-6">
                                    <div class="cs_admin_iconbox cs_radius_5" data-aos="zoom-in">
                                        <span class="cs_admin_iconbox_icon cs_center cs_radius_10">
                                            <i class="fa-solid fa-star"></i>
                                        </span>
                                        <div class="cs_admin_iconbox_right">
                                            <h3 class="cs_fs_25 cs_semibold cs_mb_2">Level</h3>
                                            <p class="cs_medium cs_primary_font mb-0">{{ $level }}</p>
                                        </div>
                                    </div>
                                </div> --}}
                            </div>

                            {{-- Upcoming Events Table --}}
                            <div class="cs_dashboard_contentbox">
                                {{-- Events Header with Pagination Info --}}
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h3 class="cs_fs_25 cs_semibold mb-0">Upcoming Events</h3>
                                    <div class="cs_pagination_info">
                                        <span class="cs_fs_14">
                                            Showing
                                            {{ $upcomingEvents->count() > 0 ? ($currentPage - 1) * $perPage + 1 : 0 }}
                                            to {{ min($currentPage * $perPage, $totalRecords) }}
                                            of {{ number_format($totalRecords) }} events
                                        </span>
                                    </div>
                                </div>

                                <div class="cs_property_list cs_gray2_bg cs_radius_10">
                                    <div class="overflow-x-auto">
                                        <table class="cs_property_table">
                                            <thead>
                                                <tr>
                                                    <th class="cs_medium cs_gray2_bg">Image</th>
                                                    <th class="cs_medium cs_gray2_bg">Event Details</th>
                                                    <th class="cs_medium cs_gray2_bg">Date</th>
                                                    <th class="cs_medium cs_gray2_bg">Time</th>
                                                    <th class="cs_medium cs_gray2_bg">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($upcomingEvents) && $upcomingEvents->count() > 0)
                                                    @foreach ($upcomingEvents as $event)
                                                        <tr>
                                                            <td class="property_thumbnail">
                                                                <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                                    aria-label="Event details page link">
                                                                    <img alt="{{ $event['event_name'] ?? 'Event' }}"
                                                                        src="{{ $event['eventImages'][0]['image'] ?? asset('logo-1.png') }}"
                                                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;"
                                                                        onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';">
                                                                </a>
                                                            </td>
                                                            <td>
                                                                <div class="cs_property_info">
                                                                    <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                                        aria-label="Event details page link">
                                                                        <h2 class="cs_fs_20 cs_semibold cs_mb_3">
                                                                            {{ $event['event_name'] ?? 'Event Name' }}
                                                                        </h2>
                                                                    </a>
                                                                    <p class="cs_fs_14 mb-2">
                                                                        <i class="fa-solid fa-location-dot"></i>
                                                                        {{ Str::limit($event['event_location'] ?? 'Location', 50) }}
                                                                    </p>
                                                                    @if (isset($event['category']))
                                                                        <span
                                                                            class="badge bg-primary cs_fs_12">{{ $event['category'] }}</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="cs_fs_16">
                                                                    {{ \Carbon\Carbon::parse($event['event_date'])->format('d M Y') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="cs_fs_16">
                                                                    {{ \Carbon\Carbon::parse($event['start_time'])->format('h:i A') }}
                                                                </span>
                                                            </td>
                                                            <td class="cs_actions">
                                                                <a href="{{ route('event.details', $event['_id'] ?? '#') }}"
                                                                    class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                                                    <span>View Details</span>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" class="text-center py-5">
                                                            <div class="cs_empty_state">
                                                                <i
                                                                    class="fa-solid fa-calendar-xmark cs_fs_60 cs_gray_color mb-3"></i>
                                                                <p class="cs_fs_18 cs_gray_color mb-0">No upcoming events
                                                                    found.</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Pagination --}}
                                    @if ($totalPages > 1)
                                        <div class="cs_pagination_wrapper cs_gray2_bg">
                                            <ul class="cs_pagination cs_mp_0">
                                                {{-- Previous Button --}}
                                                @if ($hasPreviousPages)
                                                    <li>
                                                        <a href="{{ route('user.account', ['page' => $currentPage - 1, 'limit' => $perPage]) }}"
                                                            class="cs_pagination_item cs_center">
                                                            <i class="fa-solid fa-angle-left"></i>
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <span class="cs_pagination_item cs_center disabled">
                                                            <i class="fa-solid fa-angle-left"></i>
                                                        </span>
                                                    </li>
                                                @endif

                                                {{-- Page Numbers --}}
                                                @php
                                                    $startPage = max(1, $currentPage - 2);
                                                    $endPage = min($totalPages, $currentPage + 2);
                                                @endphp

                                                @if ($startPage > 1)
                                                    <li>
                                                        <a href="{{ route('user.account', ['page' => 1, 'limit' => $perPage]) }}"
                                                            class="cs_pagination_item cs_center">1</a>
                                                    </li>
                                                    @if ($startPage > 2)
                                                        <li><span class="cs_pagination_item cs_center">...</span></li>
                                                    @endif
                                                @endif

                                                @for ($i = $startPage; $i <= $endPage; $i++)
                                                    <li>
                                                        <a href="{{ route('user.account', ['page' => $i, 'limit' => $perPage]) }}"
                                                            class="cs_pagination_item cs_center {{ $i == $currentPage ? 'active' : '' }}">
                                                            {{ $i }}
                                                        </a>
                                                    </li>
                                                @endfor

                                                @if ($endPage < $totalPages)
                                                    @if ($endPage < $totalPages - 1)
                                                        <li><span class="cs_pagination_item cs_center">...</span></li>
                                                    @endif
                                                    <li>
                                                        <a href="{{ route('user.account', ['page' => $totalPages, 'limit' => $perPage]) }}"
                                                            class="cs_pagination_item cs_center">{{ $totalPages }}</a>
                                                    </li>
                                                @endif

                                                {{-- Next Button --}}
                                                @if ($hasMorePages)
                                                    <li>
                                                        <a href="{{ route('user.account', ['page' => $currentPage + 1, 'limit' => $perPage]) }}"
                                                            class="cs_pagination_item cs_center">
                                                            <i class="fa-solid fa-angle-right"></i>
                                                        </a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <span class="cs_pagination_item cs_center disabled">
                                                            <i class="fa-solid fa-angle-right"></i>
                                                        </span>
                                                    </li>
                                                @endif
                                            </ul>

                                            {{-- Per Page Selector --}}
                                            <div class="cs_per_page_selector">
                                                <label for="perPage" class="cs_fs_14 me-2">Show:</label>
                                                <select id="perPage" class="cs_form_field"
                                                    onchange="changePerPage(this.value)">
                                                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10
                                                    </option>
                                                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25
                                                    </option>
                                                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50
                                                    </option>
                                                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection

@push('styles')
    <style>
        /* Pagination Wrapper */
        .cs_pagination_wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Pagination List */
        .cs_pagination {
            display: flex;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .cs_pagination_item {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 8px 12px;
            border-radius: 8px;
            background: rgba(212, 175, 55, 0.1);
            color: #D4AF37;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .cs_pagination_item:hover:not(.disabled) {
            background: #D4AF37;
            color: #1a1a1a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        }

        .cs_pagination_item.active {
            background: #D4AF37;
            color: #1a1a1a;
            border-color: #D4AF37;
            font-weight: 700;
        }

        .cs_pagination_item.disabled {
            opacity: 0.4;
            cursor: not-allowed;
            background: rgba(212, 175, 55, 0.05);
        }

        /* Per Page Selector */
        .cs_per_page_selector {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cs_per_page_selector label {
            color: #D4AF37;
            font-weight: 500;
        }

        .cs_per_page_selector select {
            width: auto;
            min-width: 80px;
            padding: 8px 12px;
            border-radius: 8px;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            color: #D4AF37;
            cursor: pointer;
        }

        /* Pagination Info */
        .cs_pagination_info {
            color: #999;
            font-size: 14px;
        }

        /* Empty State */
        .cs_empty_state {
            padding: 40px 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .cs_pagination_wrapper {
                flex-direction: column;
                text-align: center;
            }

            .cs_pagination {
                flex-wrap: wrap;
                justify-content: center;
            }

            .cs_pagination_item {
                min-width: 35px;
                height: 35px;
                font-size: 14px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function changePerPage(perPage) {
            const url = new URL(window.location.href);
            url.searchParams.set('limit', perPage);
            url.searchParams.set('page', 1); // Reset to first page
            window.location.href = url.toString();
        }
    </script>
@endpush
