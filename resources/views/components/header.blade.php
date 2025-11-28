{{-- resources/views/components/header.blade.php --}}

<header
    class="cs_site_header cs_style_1 cs_sticky_header cs_primary_color cs_fs_14 cs_medium cs_primary_font text-uppercase">
    <div class="cs_header_main position-relative">
        <div class="container">
            <div class="cs_main_header_in">
                {{-- Logo --}}
                <div class="cs_main_header_left">
                    <a href="{{ route('home') }}" aria-label="Home page link" class="cs_site_brand">
                        <img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('app.name') }}">
                    </a>
                </div>

                {{-- Main Navigation --}}
                <div class="cs_main_header_center">
                    <div class="cs_nav">
                        <div class="cs_nav_list_wrap">
                            <ul class="cs_nav_list cs_mp_0">
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                    <a href="{{ route('home') }}">Home</a>
                                </li>

                                {{-- Venues --}}
                                <li class="{{ request()->is('venues*') ? 'active' : '' }}">
                                    <a href="{{ route('venues.index') }}">Venues</a>
                                </li>

                                {{-- Events Dropdown --}}
                                <li class="menu-item-has-children {{ request()->is('events*') ? 'active' : '' }}">
                                    <a href="{{ route('events.index') }}">Events</a>
                                    <ul class="cs_dropdown_list cs_mp_0">
                                        @foreach ($eventCategories as $category)
                                            <li>
                                                <a href="{{ route('events.index', ['category' => $category['name']]) }}"
                                                    aria-label="Nav link">{{ $category['name'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                                <li class="{{ request()->routeIs('blog*') ? 'active' : '' }}">
                                    <a href="{{ route('blog.index') }}">Blog</a>
                                </li>

                                <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                                    <a href="{{ route('contact-us') }}" aria-label="Nav link">Contact</a>
                                </li>
                            </ul>

                            {{-- Mobile Only User Menu --}}
                            <ul class="cs_right_nav_list cs_mp_0 only_mobile">
                                @if (session('node_token'))
                                    @php
                                        $user = member();
                                        $firstName = $user['user_name'] ?? 'User';
                                        $firstName = explode(' ', trim($firstName))[0];
                                        $userAvatar = $user['profile'] ?? asset('assets/img/default-avatar.png');
                                    @endphp

                                    <li class="menu-item-has-children cs_user_profile_menu">
                                        <a href="{{ route('user.account') }}" aria-label="Profile menu"
                                            class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize d-flex align-items-center gap-2">
                                            <img style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; border: 2px solid #fff;"
                                                src="{{ $userAvatar }}" alt="{{ $firstName }}"
                                                onerror="this.src='{{ asset('assets/img/default-avatar.png') }}'">
                                            <span>Hi, {{ $firstName }}</span>
                                            <i class="fa-solid fa-chevron-down ms-1" style="font-size: 12px;"></i>
                                        </a>
                                        <ul class="cs_dropdown_list cs_mp_0">
                                            <li>
                                                <a href="{{ route('user.account') }}" aria-label="Dashboard link">
                                                    <i class="fa-solid fa-gauge me-2"></i>Dashboard
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.profile') }}" aria-label="Profile link">
                                                    <i class="fa-solid fa-user me-2"></i>My Profile
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.change-password') }}"
                                                    aria-label="Change password link">
                                                    <i class="fa-solid fa-lock me-2"></i>Change Password
                                                </a>
                                            </li>
                                            <li>
                                                <hr class="dropdown-divider"
                                                    style="border-color: rgba(212, 175, 55, 0.2); margin: 8px 0;">
                                            </li>
                                            <li>
                                                <a href="{{ route('member.logout') }}" aria-label="Logout link"
                                                    onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
                                                    style="color: #dc3545;">
                                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                                </a>
                                                <form id="logout-form-mobile" action="{{ route('member.logout') }}"
                                                    method="POST" class="d-none">
                                                    @csrf
                                                </form>
                                            </li>
                                        </ul>
                                    </li>
                                @else
                                    <li>
                                        <a href="{{ route('member.login') }}" aria-label="Login page link"
                                            class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                            <span>Login Members</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('member.register.authentication') }}"
                                            aria-label="Register page link"
                                            class="cs_btn cs_style_1 cs_white_bg cs_primary_color cs_fs_16 cs_radius_20 text-capitalize">
                                            <span>Join with Us</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>

                            <span class="cs_close_nav"></span>
                        </div>
                    </div>
                </div>

                {{-- Right Side Actions (Desktop Only) --}}
                <div class="cs_main_header_right">
                    <ul class="cs_right_nav_list cs_mp_0">
                        @if (session('node_token'))
                            @php
                                $user = member();
                                $firstName = $user['user_name'] ?? 'User';
                                $firstName = explode(' ', trim($firstName))[0];
                                $userAvatar = $user['profile'] ?? asset('assets/img/default-avatar.png');
                            @endphp

                            <li class="menu-item-has-children cs_user_profile_menu">
                                <a href="{{ route('user.account') }}" aria-label="Profile menu"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize d-flex align-items-center gap-2">
                                    <img style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover; border: 2px solid #fff;"
                                        src="{{ $userAvatar }}" alt="{{ $firstName }}"
                                        onerror="this.src='{{ asset('assets/img/default-avatar.png') }}'">
                                    <span>Hi, {{ $firstName }}</span>
                                    <i class="fa-solid fa-chevron-down ms-1" style="font-size: 12px;"></i>
                                </a>
                                <ul class="cs_dropdown_list cs_mp_0">
                                    <li>
                                        <a href="{{ route('user.account') }}" aria-label="Dashboard link">
                                            <i class="fa-solid fa-gauge me-2"></i>Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('user.profile') }}" aria-label="Profile link">
                                            <i class="fa-solid fa-user me-2"></i>My Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('user.change-password') }}"
                                            aria-label="Change password link">
                                            <i class="fa-solid fa-lock me-2"></i>Change Password
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider"
                                            style="border-color: rgba(212, 175, 55, 0.2); margin: 8px 0;">
                                    </li>
                                    <li>
                                        <a href="{{ route('member.logout') }}" aria-label="Logout link"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                            style="color: #dc3545;">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                                        </a>
                                        <form id="logout-form" action="{{ route('member.logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('member.login') }}" aria-label="Login page link"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_fs_16 cs_white_color cs_radius_20 text-capitalize">
                                    <span>Login Members</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('member.register.authentication') }}"
                                    aria-label="Register page link"
                                    class="cs_btn cs_style_1 cs_white_bg cs_primary_color cs_fs_16 cs_radius_20 text-capitalize">
                                    <span>Join with Us</span>
                                </a>
                            </li>
                        @endif
                    </ul>

                    {{-- Mobile Menu Toggle Button --}}
                    <button class="cs_menu_toggle">
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="cs_height_100 cs_height_lg_80"></div>

@push('styles')
    <style>
        /* User Profile Dropdown Styles */
        .cs_user_profile_menu {
            position: relative;
        }

        .cs_user_profile_menu .cs_dropdown_list {
            position: absolute;
            top: 100%;
            right: 0;
            /* Align to right edge of button */
            left: auto;
            min-width: 220px;
            padding: 8px 0;
            margin-top: 10px;
            background: rgba(26, 26, 26, 0.98);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        /* Show dropdown on hover */
        .cs_user_profile_menu:hover .cs_dropdown_list {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Dropdown arrow (optional) */
        .cs_user_profile_menu .cs_dropdown_list::before {
            content: '';
            position: absolute;
            top: -6px;
            right: 20px;
            width: 12px;
            height: 12px;
            background: rgba(26, 26, 26, 0.98);
            border-top: 1px solid rgba(212, 175, 55, 0.3);
            border-left: 1px solid rgba(212, 175, 55, 0.3);
            transform: rotate(45deg);
        }

        .cs_user_profile_menu .cs_dropdown_list li {
            list-style: none;
        }

        .cs_user_profile_menu .cs_dropdown_list li a {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            text-transform: none;
            color: #e0e0e0;
            text-decoration: none;
            font-size: 14px;
        }

        .cs_user_profile_menu .cs_dropdown_list li a:hover {
            background: rgba(212, 175, 55, 0.1);
            padding-left: 25px;
            color: #D4AF37;
        }

        .cs_user_profile_menu .cs_dropdown_list li a i {
            color: #D4AF37;
            width: 20px;
            font-size: 14px;
            margin-right: 0;
        }

        /* Dropdown divider */
        .dropdown-divider {
            height: 1px;
            margin: 8px 0;
            overflow: hidden;
            background-color: rgba(212, 175, 55, 0.2);
            border: none;
        }

        /* Logout link red color */
        .cs_user_profile_menu .cs_dropdown_list li a[href*="logout"] {
            color: #dc3545 !important;
        }

        .cs_user_profile_menu .cs_dropdown_list li a[href*="logout"]:hover {
            background: rgba(220, 53, 69, 0.1);
            color: #ff4d4d !important;
        }

        .cs_user_profile_menu .cs_dropdown_list li a[href*="logout"] i {
            color: #dc3545 !important;
        }

        /* User profile button styles */
        .cs_user_profile_menu>a {
            position: relative;
            white-space: nowrap;
        }

        .cs_user_profile_menu>a img {
            transition: transform 0.3s ease;
        }

        .cs_user_profile_menu>a:hover img {
            transform: scale(1.05);
        }

        /* Chevron icon rotation on hover */
        .cs_user_profile_menu>a i.fa-chevron-down {
            transition: transform 0.3s ease;
            margin-left: 4px;
        }

        .cs_user_profile_menu:hover>a i.fa-chevron-down {
            transform: rotate(180deg);
        }

        /* Mobile specific styles */
        @media (max-width: 991px) {
            .cs_right_nav_list.only_mobile {
                display: block !important;
            }

            .cs_main_header_right .cs_right_nav_list {
                display: none;
            }

            .cs_user_profile_menu .cs_dropdown_list {
                position: static;
                margin-top: 10px;
                opacity: 1;
                visibility: visible;
                transform: none;
                display: none;
            }

            .cs_user_profile_menu:hover .cs_dropdown_list,
            .cs_user_profile_menu.active .cs_dropdown_list {
                display: block;
            }

            .cs_user_profile_menu .cs_dropdown_list::before {
                display: none;
            }
        }

        @media (min-width: 992px) {
            .cs_right_nav_list.only_mobile {
                display: none !important;
            }
        }

        /* Ensure dropdown appears above other content */
        .cs_site_header {
            z-index: 999;
        }

        .cs_main_header_in {
            position: relative;
        }
    </style>
@endpush
