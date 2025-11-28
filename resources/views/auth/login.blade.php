{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('title', 'Member Login - La Dolce Vita')

@section('content')
    <!-- Start Login Form Section -->
    <div class="cs_contact cs_style_1">
        <div class="container">
            <div class="row cs_gap_y_40">
                <div class="col-xl-6 col-lg-6 offset-xl-1 order-lg-2">
                    <div class="cs_contact_map pt-0">
                        <img src="{{ asset('assets/img/Billionaire-Dubai-Popular-Nightclubsto-Enjoy-Dubai-Nightlife-Scene-1.webp') }}" alt="Apartment image">
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 cs_center_column">
                    <div class="cs_height_100 cs_height_lg_0"></div>
                    <div class="cs_contact_form_wrapper cs_gray2_bg cs_radius_20">
                        <h3 class="cs_contact_form_heading cs_fs_39 cs_semibold cs_mb_30 gold-text" data-aos="fade-down">
                            Login with your account
                        </h3>

                        {{-- Error / Success Alerts --}}
                        @if ($errors->any())
                            <div class="alert alert-danger cs_mb_20">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger cs_mb_20">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success cs_mb_20">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- Updated route name: member.login.submit --}}
                        <form action="{{ route('member.login.submit') }}" method="POST"
                            class="cs_contact_form cs_type_1 row cs_gap_y_24 cs_mb_30" autocomplete="off">
                            @csrf
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10"
                                           type="email"
                                           name="email"
                                           placeholder="Email Address"
                                           value="{{ old('email') }}"
                                           required
                                           autofocus>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10"
                                           type="password"
                                           name="password"
                                           placeholder="Password"
                                           required>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between gap-3 flex-wrap">
                                    {{-- <div class="cs_custom_checkbox">
                                        <input type="checkbox" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>
                                        <label for="remember">Remember me</label>
                                    </div> --}}
                                    <a href="{{ route('password.request') }}"
                                        class="cs_text_btn cs_style_1 cs_medium cs_primary_color cs_primary_font">
                                        Forgot Password?
                                    </a>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                    data-aos="fade-up">
                                    <span>Login Account</span>
                                </button>
                            </div>
                        </form>

                        {{-- <p class="cs_or_login cs_center cs_mb_24"><span>Or login with</span></p>
                        <div class="cs_social_btns cs_style_2 cs_mb_24">
                            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#"><i class="fa-brands fa-google"></i></a>
                        </div> --}}
                        <p class="cs_primary_font mb-0">
                            Don't have an account?
                            <a href="{{ route('member.register.authentication') }}"
                                class="cs_text_btn cs_style_1 cs_primary_color cs_medium">
                                Register Now
                            </a>
                        </p>
                    </div>
                    <div class="cs_height_100 cs_height_lg_80"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Login Form Section -->
@endsection
