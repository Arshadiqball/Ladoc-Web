{{-- resources/views/components/user-sidebar.blade.php --}}
@props(['active' => 'dashboard'])

@php
    $member = member() ?? [];
@endphp

<div class="cs_profile_menu cs_gray2_bg cs_radius_10">
    {{-- Profile Section --}}
    <div class="cs_center_column text-center cs_mb_30">
        <div class="cs_profile_thumbnail cs_radius_100 cs_mb_20">
            <img src="{{ $member['profile_url'] ?? asset('logo-1.png') }}"
                alt="{{ $member['user_name'] ?? 'Member' }}"
                style="width: 100%; height: 150px; object-fit: cover;"
             onerror="this.onerror=null;this.src='{{ asset('logo-1.png') }}';"
                >
        </div>
        <h2 class="cs_profile_title cs_fs_25 cs_semibold mb-0" data-aos="fade-down">
            {{ $member['user_name'] ?? 'Unknown User' }}
        </h2>
        <p class="mb-0 cs_gray_color">{{ $member['email'] ?? '' }}</p>
        <p class="mb-0 cs_gray_color text-capitalize">{{ $member['level'] ?? 'Member' }}</p>
    </div>

    {{-- Sidebar Navigation --}}
    <ul class="cs_dashboard_nav cs_mp_0">
        <li class="{{ $active === 'dashboard' ? 'active' : '' }}">
            <a href="{{ route('user.account') }}" aria-label="Dashboard link">
                <span><i class="fa-solid fa-house"></i></span>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- <li class="{{ $active === 'calendar' ? 'active' : '' }}">
            <a href="{{ route('user.calendar') }}" aria-label="Calendar link">
                <span><i class="fa-solid fa-calendar"></i></span>
                <span>Calendar</span>
            </a>
        </li> --}}

        <li class="{{ $active === 'event' ? 'active' : '' }}">
            <a href="{{ route('member.events.index') }}" aria-label="Event link">
                <span><i class="fa-solid fa-bell"></i></span>
                <span>Event</span>
            </a>
        </li>


        <li class="{{ $active === 'profile' ? 'active' : '' }}">
            <a href="{{ route('user.profile') }}" aria-label="Profile link">
                <span><i class="fa-solid fa-user"></i></span>
                <span>My Profile</span>
            </a>
        </li>

        <li class="{{ $active === 'change-password' ? 'active' : '' }}">
            <a href="{{ route('user.change-password') }}" aria-label="Change Password link">
                <span><i class="fa-solid fa-lock"></i></span>
                <span>Change Password</span>
            </a>
        </li>

        {{-- <li class="{{ $active === 'notifications' ? 'active' : '' }}">
            <a href="{{ route('user.notifications') }}" aria-label="Notifications link">
                <span><i class="fa-solid fa-bell"></i></span>
                <span>Notifications</span>
            </a>
        </li> --}}

        {{-- <li class="{{ $active === 'bookings' ? 'active' : '' }}">
            <a href="{{ route('user.bookings') }}" aria-label="Bookings link">
                <span><i class="fa-solid fa-ticket"></i></span>
                <span>My Bookings</span>
            </a>
        </li> --}}
        <li class="{{ $active === 'access' ? 'active' : '' }}">
            <a href="{{ route('member.invites.index') }}" aria-label="Invites link">
                <span><i class="fa-solid fa-envelope"></i></span>
                <span>Access</span>


                {{-- @if ($unreadInvitesCount ?? 0 > 0)
                    <span class="badge bg-danger ms-2">{{ $unreadInvitesCount }}</span>
                @endif --}}
            </a>
        </li>

        {{-- Logout --}}
        <li>
            <form action="{{ route('member.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="btn btn-link p-0 w-100 text-start text-decoration-none d-flex align-items-center"
                    style="gap: 8px;">
                    <span><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
                    <span>Logout</span>
                </button>
            </form>
        </li>
    </ul>
</div>
