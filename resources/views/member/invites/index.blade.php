@extends('layouts.app')

@section('title', 'My Invites')

@section('content')
{{-- Page Header --}}
{{-- <div class="cs_page_heading cs_primary_bg cs_center">
    <div class="container">
        <h1 class="cs_white_color cs_fs_48 cs_semibold mb-0">My Invites</h1>
    </div>
</div> --}}

<div class="cs_height_100 cs_height_lg_80"></div>
<div class="container">
    <div class="cs_profile_wrapper">
        <div class="row cs_gap_y_30">
            <div class="col-lg-3">
                <x-user-sidebar active="access" />
            </div>
             <div class="col-lg-9">
            {{-- Tab Navigation --}}
            <div class="cs_tab_navigation cs_mb_40">
                <ul class="cs_tab_links" role="tablist">
                    <li class="cs_tab_item">
                        <button class="cs_tab_btn {{ $tab === 'invites' ? 'active' : '' }}"
                                data-bs-toggle="tab"
                                data-bs-target="#invites-panel"
                                type="button">
                            <span class="cs_tab_icon">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <span class="cs_tab_text">Invites</span>
                            @if(count($invites['data'] ?? []) > 0)
                                <span class="cs_tab_badge">{{ count($invites['data']) }}</span>
                            @endif
                        </button>
                    </li>
                    <li class="cs_tab_item">
                        <button class="cs_tab_btn {{ $tab === 'requests' ? 'active' : '' }}"
                                data-bs-toggle="tab"
                                data-bs-target="#requests-panel"
                                type="button">
                            <span class="cs_tab_icon">
                                <i class="fa-solid fa-calendar-check"></i>
                            </span>
                            <span class="cs_tab_text">Event Requests</span>
                            @if(count($eventRequests['data'] ?? []) > 0)
                                <span class="cs_tab_badge">{{ count($eventRequests['data']) }}</span>
                            @endif
                        </button>
                    </li>
                </ul>
            </div>

            {{-- Tab Content --}}
            <div class="tab-content">
                {{-- Invites Panel --}}
                <div class="tab-pane fade {{ $tab === 'invites' ? 'show active' : '' }}"
                     id="invites-panel"
                     role="tabpanel">
                    @if(count($invites['data'] ?? []) > 0)
                        <div class="cs_invites_wrapper">
                            @foreach($invites['data'] as $invite)
                                @php
                                    $inviteId = $invite['_id'] ?? '';
                                    $eventId = $invite['event_id'] ?? '';
                                    $eventDetails = $invite['eventDetails'] ?? null;
                                    $venueDetails = $eventDetails['venueDetails'] ?? null;
                                    $venueName = $venueDetails['user_name'] ?? 'Venue';
                                    $venueProfile = $venueDetails['profile'] ?? asset('logo-1.png');
                                    $eventName = $eventDetails['event_name'] ?? 'Event';
                                    $eventDate = isset($eventDetails['event_date']) ? \Carbon\Carbon::parse($eventDetails['event_date']) : null;
                                    $createdAt = isset($invite['created_at']) ? \Carbon\Carbon::parse($invite['created_at']) : null;
                                    $isOpened = ($invite['is_opened'] ?? 'false') === 'true';
                                @endphp

                                <div class="cs_invite_card {{ !$isOpened ? 'cs_unread' : '' }}"
                                     data-invite-id="{{ $inviteId }}">
                                    <a href="{{ route('member.invites.show', $eventId) }}?invitation_id={{ $inviteId }}"
                                       class="cs_invite_inner">
                                        <div class="cs_invite_left">
                                            <div class="cs_invite_avatar">
                                                <img src="{{ asset('/logo-1.png') }}" alt="{{ $venueName }}">
                                            </div>
                                        </div>

                                        <div class="cs_invite_content">
                                            <h3 class="cs_invite_title">
                                                You're in! 🎉 | {{ $venueName }}
                                            </h3>
                                            <p class="cs_invite_subtitle">
                                                Click here for your invite
                                            </p>
                                            <span class="cs_invite_date">
                                                <i class="fa-regular fa-calendar me-1"></i>
                                                {{ $eventDate ? $eventDate->format('D, M d, Y') : ($createdAt ? $createdAt->diffForHumans() : '') }}
                                            </span>
                                        </div>

                                        @if(!$isOpened)
                                            <div class="cs_invite_right">
                                                <span class="cs_unread_dot"></span>
                                            </div>
                                        @endif
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if($invites['total'] > $invites['per_page'])
                            <div class="cs_height_40"></div>
                            <div class="cs_pagination_wrapper">
                                {{-- Add pagination links here --}}
                            </div>
                        @endif
                    @else
                        <div class="cs_empty_box">
                            <div class="cs_empty_icon">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <h3 class="cs_empty_title">No Invites</h3>
                            <p class="cs_empty_text">You don't have any invitations at the moment.</p>
                        </div>
                    @endif
                </div>

                {{-- Event Requests Panel --}}
                <div class="tab-pane fade {{ $tab === 'requests' ? 'show active' : '' }}"
                     id="requests-panel"
                     role="tabpanel">
                    @if(count($eventRequests['data'] ?? []) > 0)
                        <div class="row cs_gap_y_30">
                            @foreach($eventRequests['data'] as $event)
                                <div class="col-lg-4 col-md-6">
                                    @include('components.event-card-2', ['event' => $event])
                                </div>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if($eventRequests['total'] > $eventRequests['per_page'])
                            <div class="cs_height_40"></div>
                            <div class="cs_pagination_wrapper">
                                {{-- Add pagination links here --}}
                            </div>
                        @endif
                    @else
                        <div class="cs_empty_box">
                            <div class="cs_empty_icon">
                                <i class="fa-regular fa-calendar-check"></i>
                            </div>
                            <h3 class="cs_empty_title">No Event Requests</h3>
                            <p class="cs_empty_text">You haven't signed up for any events yet.</p>
                            <div class="cs_height_20"></div>
                            <a href="{{ route('events.index') }}"
                               class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20">
                                <span>Browse Events</span>
                                <span class="cs_btn_arrow">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
<div class="cs_height_140 cs_height_lg_80"></div>
@endsection

@push('styles')
<style>
    /* Tab Navigation */
    .cs_tab_navigation {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 15px;
        padding: 10px;
    }

    .cs_tab_links {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        gap: 10px;
    }

    .cs_tab_item {
        flex: 1;
    }

    .cs_tab_btn {
        width: 100%;
        background: transparent;
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 15px 20px;
        color: rgba(255, 255, 255, 0.7);
        font-weight: 600;
        font-size: 15px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        position: relative;
    }

    .cs_tab_btn:hover {
        background: rgba(212, 175, 55, 0.1);
        color: #D4AF37;
    }

    .cs_tab_btn.active {
        background: #D4AF37;
        color: #1a1a1a;
        border-color: #D4AF37;
    }

    .cs_tab_icon {
        font-size: 18px;
    }

    .cs_tab_badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: #dc3545;
        color: #fff;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 700;
    }

    .cs_tab_btn.active .cs_tab_badge {
        background: #1a1a1a;
        color: #D4AF37;
    }

    /* Invites Wrapper */
    .cs_invites_wrapper {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    /* Invite Card */
    .cs_invite_card {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .cs_invite_card:hover {
        background: rgba(212, 175, 55, 0.05);
        border-color: rgba(212, 175, 55, 0.4);
        transform: translateX(5px);
    }

    .cs_invite_card.cs_unread {
        background: rgba(212, 175, 55, 0.08);
        border-color: rgba(212, 175, 55, 0.3);
    }

    .cs_invite_inner {
        display: flex;
        align-items: center;
        padding: 20px;
        text-decoration: none;
        color: inherit;
    }

    .cs_invite_left {
        flex-shrink: 0;
        margin-right: 15px;
    }

    .cs_invite_avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid #D4AF37;
    }

    .cs_invite_avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cs_invite_content {
        flex: 1;
    }

    .cs_invite_title {
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
        font-family: inherit;
    }

    .cs_invite_subtitle {
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
        margin-bottom: 5px;
    }

    .cs_invite_date {
        color: rgba(255, 255, 255, 0.5);
        font-size: 12px;
        display: flex;
        align-items: center;
    }

    .cs_invite_right {
        flex-shrink: 0;
        margin-left: 15px;
    }

    .cs_unread_dot {
        width: 10px;
        height: 10px;
        background: #dc3545;
        border-radius: 50%;
        display: block;
    }

    /* Empty State */
    .cs_empty_box {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        padding: 80px 40px;
        text-align: center;
    }

    .cs_empty_icon {
        font-size: 72px;
        color: rgba(212, 175, 55, 0.5);
        margin-bottom: 20px;
    }

    .cs_empty_title {
        color: #fff;
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .cs_empty_text {
        color: rgba(255, 255, 255, 0.6);
        font-size: 18px;
        margin-bottom: 0;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .cs_tab_links {
            flex-direction: column;
        }

        .cs_tab_btn {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .cs_tab_navigation {
            padding: 5px;
        }

        .cs_tab_btn {
            padding: 12px 15px;
            font-size: 14px;
        }

        .cs_tab_text {
            font-size: 14px;
        }

        .cs_invite_inner {
            padding: 15px;
        }

        .cs_invite_avatar {
            width: 40px;
            height: 40px;
        }

        .cs_invite_title {
            font-size: 14px;
        }

        .cs_invite_subtitle {
            font-size: 13px;
        }

        .cs_empty_box {
            padding: 60px 20px;
        }

        .cs_empty_icon {
            font-size: 60px;
        }

        .cs_empty_title {
            font-size: 24px;
        }

        .cs_empty_text {
            font-size: 16px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Mark invite as opened when clicked
    document.querySelectorAll('[data-invite-id]').forEach(item => {
        item.addEventListener('click', function() {
            const inviteId = this.getAttribute('data-invite-id');

            // Mark as opened via AJAX
            fetch('{{ route("member.invites.mark-opened") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    notification_id: inviteId
                })
            }).catch(err => console.error('Error marking as opened:', err));
        });
    });
</script>
@endpush
