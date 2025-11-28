@extends('layouts.app')

@section('title', 'Invite Details')

@php
    $eventDetails = $invite['eventDetails'] ?? null;
    $userDetails = $invite['userDetails'] ?? null;
    $venueDetails = $invite['venueDetails'] ?? null;
    $guests = $invite['guest'] ?? [];
    $qrCode = $invite['qr_code'] ?? '';
    $description = $invite['description'] ?? '';
    $status = $invite['status'] ?? '';
    $isCancel = $invite['is_cancel'] ?? false;

    $eventName = $eventDetails['event_name'] ?? 'Event';
    $eventDate = isset($eventDetails['event_date']) ? \Carbon\Carbon::parse($eventDetails['event_date']) : null;
    $startTime = isset($eventDetails['start_time']) ? \Carbon\Carbon::parse($eventDetails['start_time']) : null;
    $endTime = isset($eventDetails['end_time']) ? \Carbon\Carbon::parse($eventDetails['end_time']) : null;

    $userName = $userDetails['user_name'] ?? (auth()->user()->name ?? '');
    $userProfile = $userDetails['profile'] ?? asset('logo-1.png');

    $venueName = $venueDetails['user_name'] ?? ($venueDetails['company_name'] ?? '');

    // Check if event is in future and more than 3 hours away
    $now = now();
    $canCancel =
        $startTime &&
        !$isCancel &&
        $status !== 'attended' &&
        $status !== 'closed' &&
        $startTime->diffInHours($now, false) > 3;
    $canSeeGuests = $endTime && $endTime->isFuture();
@endphp

@section('content')
    {{-- Page Header --}}
    {{-- <div class="cs_page_heading cs_primary_bg cs_center">
        <div class="container">
            <div class="cs_breadcrumb">
                <a href="{{ route('member.invites.index') }}">Invites</a>
                <span class="cs_breadcrumb_sep">/</span>
                <span>{{ $eventName }}</span>
            </div>
            <h1 class="cs_white_color cs_fs_48 cs_semibold mb-0">Invite</h1>
        </div>
    </div> --}}

    <div class="cs_height_100 cs_height_lg_80"></div>
    <div class="container">
        <div class="cs_profile_wrapper">
            <div class="row cs_gap_y_30">
                {{-- Sidebar --}}
                <div class="col-lg-3">
                    <x-user-sidebar active="invites" />
                </div>
                {{-- Main Content --}}
                <div class="col-lg-9">
                    <div class="cs_invite_detail_wrapper">
                        {{-- User Profile Section --}}
                        {{-- <div class="cs_detail_section text-center">
                            <div class="cs_profile_image">
                                <img src="{{ $userProfile }}" alt="{{ $userName }}">
                            </div>
                            @if ($userName)
                                <h2 class="cs_profile_name">{{ $userName }}</h2>
                            @endif
                        </div> --}}

                        {{-- <div class="cs_section_divider"></div> --}}

                        {{-- Event Information --}}
                        <div class="cs_detail_section">
                            <div class="cs_info_row">
                                <label class="cs_info_label">Event Name</label>
                                <p class="cs_info_text cs_white_color">{{ $eventName }}</p>
                            </div>

                            @if ($eventDate)
                                <div class="cs_info_meta_item">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>{{ $eventDate->format('l, F d, Y') }}</span>
                                </div>
                            @endif

                            @if ($startTime && $endTime)
                                <div class="cs_info_meta_item">
                                    <i class="fa-regular fa-clock"></i>
                                    <span>{{ $startTime->format('g:i A') }} - {{ $endTime->format('g:i A') }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="cs_section_divider"></div>

                        {{-- Description --}}
                        @if ($description)
                            <div class="cs_detail_section">
                                <div class="cs_description_box">
                                    {!! nl2br(e($description)) !!}
                                </div>
                            </div>

                            <div class="cs_height_20"></div>
                        @endif

                        {{-- QR Code --}}
                        @if ($qrCode)
                            <div class="cs_detail_section">
                                <div class="cs_qr_wrapper">
                                    <div class="cs_qr_overlay">
                                        <img src="{{ asset('assets/img/celeb.webp') }}" alt="Background">
                                    </div>
                                    <div class="cs_qr_content">

                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($qrCode) }}&bgcolor=ffffff&color=000000"
                                            alt="QR Code">
                                    </div>
                                </div>
                            </div>

                            <div class="cs_height_20"></div>
                        @endif

                        {{-- Invited Guests --}}
                        @if (count($guests) > 0)
                            <div class="cs_detail_section">
                                <h3 class="cs_section_heading">Invited Guests</h3>
                                <div class="cs_guests_container">
                                    @foreach ($guests as $guest)
                                        @php
                                            $guestName = $guest['name'] ?? '';
                                            $guestInstagram = $guest['instagram_handler'] ?? '';
                                        @endphp

                                        <div class="cs_guest_row">
                                            <div class="cs_guest_info">
                                                <span class="cs_guest_name">{{ $guestName }}</span>
                                            </div>
                                            @if ($guestInstagram)
                                                <div class="cs_guest_social">
                                                    <a href="https://instagram.com/{{ ltrim($guestInstagram, '@') }}"
                                                        target="_blank" rel="noopener noreferrer" class="cs_instagram_link">
                                                        {{ $guestInstagram }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="cs_height_20"></div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="cs_detail_section">
                            @if ($canSeeGuests)
                                <button type="button"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20 w-100 cs_mb_15">
                                    <span>See Who Is Joining You</span>
                                </button>
                            @endif

                            <button type="button"
                                class="cs_btn cs_style_1 cs_radius_20 w-100 cs_mb_15 {{ $canCancel ? 'cs_danger_btn' : 'cs_disabled_btn' }}"
                                {{ $canCancel ? 'onclick=showCancelModal()' : 'disabled' }}>
                                <span>Cancel Invite</span>
                            </button>

                            <a href="{{ route('events.show', $eventId) }}"
                                class="cs_btn cs_style_1 cs_black26_bg cs_greyA6_color cs_radius_20 w-100">
                                <span>View Event Details</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="cs_height_140 cs_height_lg_80"></div>

    {{-- Cancel Modal --}}
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content cs_modal_style">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Invite</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to cancel this event?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="cs_btn cs_style_1 cs_black32_bg cs_greyA6_color cs_radius_20"
                        data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="cs_btn cs_style_1 cs_danger_btn cs_radius_20" onclick="confirmCancel()">
                        Yes
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Page Heading */
        .cs_page_heading {
            padding: 60px 0 40px;
        }

        .cs_breadcrumb {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        .cs_breadcrumb a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .cs_breadcrumb a:hover {
            color: #fff;
        }

        .cs_breadcrumb_sep {
            color: rgba(255, 255, 255, 0.4);
        }

        /* Detail Wrapper */
        .cs_invite_detail_wrapper {
            background: rgba(26, 26, 26, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
            padding: 40px;
        }

        /* Detail Section */
        .cs_detail_section {
            margin-bottom: 30px;
        }

        .cs_detail_section:last-child {
            margin-bottom: 0;
        }

        /* Profile Section */
        .cs_profile_image {
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #D4AF37;
        }

        .cs_profile_image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cs_profile_name {
            color: #fff;
            font-size: 28px;
            font-weight: 600;
            margin: 0;
        }

        /* Section Divider */
        .cs_section_divider {
            height: 1px;
            background: rgba(212, 175, 55, 0.2);
            margin: 30px 0;
        }

        /* Info Row */
        .cs_info_row {
            margin-bottom: 15px;
        }

        .cs_info_label {
            color: #D4AF37;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
            display: block;
        }

        .cs_info_text {
            font-size: 18px;
            margin: 0;
        }

        .cs_info_meta_item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 12px;
            font-size: 16px;
        }

        .cs_info_meta_item i {
            color: #D4AF37;
            font-size: 18px;
        }

        /* Description Box */
        .cs_description_box {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 15px;
            padding: 25px;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
        }

        /* QR Code */
        .cs_qr_wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 300px;
        }

        .cs_qr_overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .cs_qr_overlay img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(0.3);
        }

        .cs_qr_content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        .cs_qr_content img {
            display: block;
            width: 200px;
            height: 200px;
        }

        /* Section Heading */
        .cs_section_heading {
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* Guests Container */
        .cs_guests_container {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 15px;
            padding: 20px;
        }

        .cs_guest_row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }

        .cs_guest_row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .cs_guest_row:first-child {
            padding-top: 0;
        }

        .cs_guest_name {
            color: #fff;
            font-size: 16px;
        }

        .cs_instagram_link {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 14px;
        }

        .cs_instagram_link:hover {
            color: #D4AF37;
        }

        /* Buttons */
        .cs_danger_btn {
            background: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #fff !important;
        }

        .cs_danger_btn:hover {
            background: #c82333 !important;
            border-color: #bd2130 !important;
        }

        .cs_disabled_btn {
            background: rgba.cs_disabled_btn {
                background: rgba(108, 117, 125, 0.5) !important;
                border-color: rgba(108, 117, 125, 0.5) !important;
                color: rgba(255, 255, 255, 0.5) !important;
                cursor: not-allowed;
                opacity: 0.6;
            }

            .cs_black26_bg {
                background: rgba(38, 38, 38, 0.8) !important;
                border: 1px solid rgba(212, 175, 55, 0.2) !important;
            }

            .cs_black26_bg:hover {
                background: rgba(212, 175, 55, 0.1) !important;
                border-color: #D4AF37 !important;
            }

            .cs_greyA6_color {
                color: rgba(166, 166, 166, 0.9) !important;
            }

            .cs_black32_bg {
                background: rgba(50, 50, 50, 0.8) !important;
            }

            /* Modal */
            .cs_modal_style .modal-content {
                background: rgba(26, 26, 26, 0.98);
                border: 1px solid rgba(212, 175, 55, 0.2);
                border-radius: 20px;
            }

            .cs_modal_style .modal-header {
                border-bottom: 1px solid rgba(212, 175, 55, 0.2);
                padding: 25px;
            }

            .cs_modal_style .modal-header .modal-title {
                color: #fff;
                font-weight: 600;
                font-size: 20px;
            }

            .cs_modal_style .modal-header .btn-close {
                filter: invert(1);
                opacity: 0.8;
            }

            .cs_modal_style .modal-body {
                padding: 30px 25px;
                color: rgba(255, 255, 255, 0.8);
                font-size: 16px;
            }

            .cs_modal_style .modal-footer {
                border-top: 1px solid rgba(212, 175, 55, 0.2);
                padding: 20px 25px;
                gap: 10px;
            }

            /* Responsive */
            @media (max-width: 991px) {
                .cs_invite_detail_wrapper {
                    padding: 30px;
                }

                .cs_profile_image {
                    width: 120px;
                    height: 120px;
                }

                .cs_profile_name {
                    font-size: 24px;
                }

                .cs_qr_wrapper {
                    height: 250px;
                }

                .cs_qr_content img {
                    width: 160px;
                    height: 160px;
                }
            }

            @media (max-width: 767px) {
                .cs_page_heading {
                    padding: 40px 0 30px;
                }

                .cs_page_heading h1 {
                    font-size: 32px !important;
                }

                .cs_invite_detail_wrapper {
                    padding: 25px 20px;
                }

                .cs_profile_image {
                    width: 100px;
                    height: 100px;
                }

                .cs_profile_name {
                    font-size: 20px;
                }

                .cs_info_text {
                    font-size: 16px;
                }

                .cs_description_box {
                    padding: 20px;
                }

                .cs_qr_wrapper {
                    height: 220px;
                }

                .cs_qr_content {
                    padding: 15px;
                }

                .cs_qr_content img {
                    width: 140px;
                    height: 140px;
                }

                .cs_guest_row {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 5px;
                }

                .cs_modal_style .modal-header,
                .cs_modal_style .modal-body,
                .cs_modal_style .modal-footer {
                    padding: 20px;
                }
            }
    </style>
@endpush

@push('scripts')
    <script>
        function showCancelModal() {
            const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
            modal.show();
        }

        function confirmCancel() {
            const btn = event.target;
            const originalText = btn.innerHTML;

            // Disable button and show loading
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Canceling...';

            fetch('{{ route('member.invites.cancel') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        event_id: '{{ $eventId }}',
                        invitation_id: '{{ $invitationId }}'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success toast
                        showToast('success', data.message || 'Invitation canceled successfully');

                        // Redirect after 2 seconds
                        setTimeout(() => {
                            window.location.href = '{{ route('member.invites.index') }}';
                        }, 2000);
                    } else {
                        showToast('error', data.message || 'Failed to cancel invitation');
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('error', 'An error occurred. Please try again.');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                })
                .finally(() => {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('cancelModal'));
                    if (modal) modal.hide();
                });
        }

        function showToast(type, message) {
            // Remove existing toasts
            document.querySelectorAll('.cs_toast_notification').forEach(el => el.remove());

            // Create toast
            const toast = document.createElement('div');
            toast.className = `cs_toast_notification cs_toast_${type}`;
            toast.innerHTML = `
            <div class="cs_toast_content">
                <i class="fa-solid fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
            <button type="button" class="cs_toast_close" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-times"></i>
            </button>
        `;

            document.body.appendChild(toast);

            // Auto remove after 5 seconds
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.classList.add('cs_toast_hide');
                    setTimeout(() => toast.remove(), 300);
                }
            }, 5000);
        }
    </script>

    <style>
        /* Toast Notifications */
        .cs_toast_notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            max-width: 400px;
            background: rgba(26, 26, 26, 0.98);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .cs_toast_notification.cs_toast_hide {
            animation: slideOutRight 0.3s ease;
        }

        .cs_toast_success {
            border-left: 4px solid #28a745;
        }

        .cs_toast_error {
            border-left: 4px solid #dc3545;
        }

        .cs_toast_content {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            flex: 1;
        }

        .cs_toast_content i {
            font-size: 20px;
        }

        .cs_toast_success .cs_toast_content i {
            color: #28a745;
        }

        .cs_toast_error .cs_toast_content i {
            color: #dc3545;
        }

        .cs_toast_close {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            font-size: 16px;
            padding: 5px;
            transition: color 0.3s ease;
        }

        .cs_toast_close:hover {
            color: #fff;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        @media (max-width: 767px) {
            .cs_toast_notification {
                right: 10px;
                left: 10px;
                min-width: auto;
                max-width: none;
            }
        }
    </style>
@endpush
