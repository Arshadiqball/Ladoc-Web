@extends('layouts.guest')

@section('title', 'Registration Successful')

@section('content')
<section class="cs_authentication_section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="cs_auth_card text-center">
                    {{-- Logo --}}
                    <div class="mb-4">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="La Dolce Vita" style="height: 80px;">
                        </a>
                    </div>

                    {{-- Success Icon --}}
                    <div class="cs_success_icon mb-4">
                        <div class="cs_success_circle">
                            <i class="fa-solid fa-check"></i>
                        </div>
                    </div>

                    {{-- Title --}}
                    <div class="cs_auth_header mb-4">
                        <h2 class="cs_fs_31 cs_semibold mb-2">Congratulations</h2>
                        <div class="cs_title_underline mx-auto"></div>
                    </div>

                    {{-- Message --}}
                    <div class="cs_success_message mb-4">
                        <p class="cs_fs_18 mb-0" style="line-height: 1.8;">
                            Your registration process is complete. Your profile is now under review by the admin.
                            You will receive an email once the review is complete. If approved, you will be able
                            to log in to the app. If rejected, you will be notified via email.
                        </p>
                    </div>

                    {{-- OK Button --}}
                    <a href="{{ route('member.login') }}"
                       class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100">
                        <span>
                            <i class="fa-solid fa-arrow-right me-2"></i>
                            Ok
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .cs_success_icon {
        animation: successBounce 0.8s ease-in-out;
    }

    .cs_success_circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #D4AF37 0%, #B8941F 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        box-shadow: 0 10px 40px rgba(212, 175, 55, 0.4);
        position: relative;
    }

    .cs_success_circle::before {
        content: '';
        position: absolute;
        width: 120%;
        height: 120%;
        border-radius: 50%;
        border: 2px solid rgba(212, 175, 55, 0.3);
        animation: ripple 1.5s ease-out infinite;
    }

    .cs_success_circle i {
        font-size: 48px;
        color: #fff;
        animation: checkmark 0.6s ease-in-out 0.3s both;
    }

    @keyframes successBounce {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes checkmark {
        0% {
            transform: scale(0) rotate(-45deg);
            opacity: 0;
        }
        100% {
            transform: scale(1) rotate(0deg);
            opacity: 1;
        }
    }

    @keyframes ripple {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }

    .cs_success_message {
        background: rgba(212, 175, 55, 0.05);
        border-left: 3px solid #D4AF37;
        padding: 20px;
        border-radius: 8px;
    }
</style>
@endpush
