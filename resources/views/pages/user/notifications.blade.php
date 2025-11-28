{{-- resources/views/pages/user/notifications.blade.php --}}
@extends('layouts.app')

@section('title', 'Notifications - La Dolce Vita')

@section('content')
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row">
                {{-- Sidebar --}}
                <div class="col-lg-3">
                    <x-user-sidebar active="notifications" />
                </div>

                {{-- Main Content --}}
                <div class="col-lg-9">
                    <div class="cs_notifications cs_white_bg cs_radius_20 p-4 p-lg-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="cs_fs_31 cs_semibold mb-0">Notifications</h2>
                            @if(isset($unreadCount) && $unreadCount > 0)
                                <span class="badge bg-danger">{{ $unreadCount }} New</span>
                            @endif
                        </div>

                        {{-- Error Message --}}
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Notifications List --}}
                        <div class="cs_notifications_list">
                            @forelse($notifications ?? [] as $notification)
                                <div class="cs_notification_item p-3 mb-3 border cs_radius_10 {{ !$notification['is_read'] ? 'bg-light' : '' }}">
                                    <div class="d-flex align-items-start gap-3">
                                        <div class="cs_notification_icon cs_primary_color">
                                            @php
                                                $iconClass = match($notification['type'] ?? 'default') {
                                                    'event' => 'fa-calendar-check',
                                                    'booking' => 'fa-ticket',
                                                    'venue' => 'fa-star',
                                                    'reminder' => 'fa-bell',
                                                    'invitation' => 'fa-envelope',
                                                    default => 'fa-info-circle'
                                                };
                                            @endphp
                                            <i class="fa-solid {{ $iconClass }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h4 class="cs_fs_18 cs_semibold mb-1">
                                                {{ $notification['title'] ?? 'Notification' }}
                                            </h4>
                                            <p class="mb-1">{{ $notification['message'] ?? '' }}</p>
                                            <small class="cs_gray_color">
                                                {{ \Carbon\Carbon::parse($notification['created_at'])->diffForHumans() }}
                                            </small>
                                        </div>
                                        @if(!$notification['is_read'])
                                            <span class="badge bg-primary">New</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="fa-solid fa-bell-slash fa-3x cs_gray_color mb-3"></i>
                                    <p class="cs_gray_color">No notifications yet</p>
                                </div>
                            @endforelse
                        </div>

                        {{-- Load More --}}
                        @if(isset($totalRecords) && count($notifications ?? []) < $totalRecords)
                            <div class="text-center mt-4">
                                <button class="cs_btn cs_style_1 cs_primary_color cs_medium cs_primary_font cs_radius_20"
                                        onclick="loadMore()">
                                    <span>Load More</span>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>

    @push('scripts')
    <script>
        let currentPage = 1;

        function loadMore() {
            currentPage++;
            window.location.href = `{{ route('user.notifications') }}?page=${currentPage}`;
        }
    </script>
    @endpush
@endsection
