@props(['event', 'showGuestOption' => true, 'buttonClass' => '', 'fullWidth' => true])

@php
    $baseClass = $fullWidth ? 'w-100 ' : '';
    $baseClass .= 'cs_btn cs_style_1 cs_medium cs_primary_font cs_radius_10 ';
    $baseClass .= $buttonClass;
@endphp

@if(session('node_token'))
    {{-- @dd("HOD",$event) --}}
    {{-- User is logged in --}}
    @if($event['is_already_signup'] ?? false)
        {{-- Already Applied - Show Unregister Option --}}
        <div class="event-action-buttons {{ $fullWidth ? 'w-100' : '' }}">
            <button type="button"
                    onclick="showUnregisterModal('{{ $event['_id'] }}')"
                    class="{{ $baseClass }}cs_white_bg cs_primary_color mb-2">
                <span><i class="fa-solid fa-user-xmark me-2"></i>Unregister</span>
            </button>
            <button type="button"
                    class="{{ $baseClass }}cs_gray_bg cs_white_color"
                    disabled>
                <span><i class="fa-solid fa-check me-2"></i>Already Applied</span>
            </button>
        </div>
    @elseif($event['is_event_full'] ?? false)
        {{-- Event is Full --}}
        <button type="button"
                class="{{ $baseClass }}cs_gray_bg cs_white_color"
                disabled>
            <span><i class="fa-solid fa-users-slash me-2"></i>Event Full</span>
        </button>
    @elseif(($event['show_status'] ?? '') === 'Apply')
        {{-- Can Apply --}}
        @if($showGuestOption)
            <button type="button"
                    onclick="showAttendEventModal('{{ $event['_id'] }}')"
                    class="{{ $baseClass }}cs_primary_bg cs_white_color"
                    data-aos="fade-up">
                <span><i class="fa-solid fa-paper-plane me-2"></i>Apply Now</span>
            </button>
        @else
            <form action="{{ route('events.apply', $event['_id']) }}"
                  method="POST"
                  class="event-apply-form {{ $fullWidth ? 'w-100' : '' }}">
                @csrf
                <button type="submit"
                        class="{{ $baseClass }}cs_primary_bg cs_white_color">
                    <span><i class="fa-solid fa-paper-plane me-2"></i>Apply Now</span>
                </button>
            </form>
        @endif
    @else
        {{-- Other Status --}}
        <button type="button"
                class="{{ $baseClass }}cs_gray_bg cs_white_color"
                disabled>
            <span>{{ $event['show_status'] ?? 'Not Available' }}</span>
        </button>
    @endif
@else
    {{-- User is not logged in --}}
    <div class="d-flex gap-2 {{ $fullWidth ? 'w-100' : '' }}">
        <a href="{{ route('login') }}"
           class="w-50 cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 text-center"
           data-aos="fade-up">
            <span><i class="fa-solid fa-right-to-bracket me-2"></i>Login</span>
        </a>
        <a href="{{ route('register') }}"
           class="w-50 cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10 text-center"
           data-aos="fade-up">
            <span><i class="fa-solid fa-user-plus me-2"></i>Register</span>
        </a>
    </div>
@endif
