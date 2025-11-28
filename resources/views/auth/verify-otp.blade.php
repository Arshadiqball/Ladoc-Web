@extends('layouts.guest')

@section('title', 'Verify OTP - La Dolce Vita')

@section('content')
    <section class="cs_height_150 cs_height_lg_80"></section>

    <section class="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="cs_auth_card cs_gray2_bg cs_radius_20 cs_type_1">
                        {{-- Back Button --}}
                        <a href="{{ route('password.request') }}" class="cs_back_btn cs_center cs_radius_50 mb-4">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>

                        {{-- Header --}}
                        <div class="text-center cs_mb_30">
                            <h2 class="cs_fs_39 cs_semibold cs_mb_15">Code Verification</h2>
                            <div class="cs_heading_line cs_mb_15"></div>
                            <p class="cs_fs_16 text-muted">
                                Enter the OTP <span class="cs_primary_color cs_semibold">sent to your email</span> address to verify your identity and continue
                            </p>
                        </div>

                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show cs_mb_20">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Error Messages --}}
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show cs_mb_20">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show cs_mb_20">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- OTP Form --}}
                        <form action="{{ route('password.verify-otp.submit') }}" method="POST" class="cs_contact_form cs_type_1">
                            @csrf

                            {{-- OTP Input Boxes --}}
                            <div class="cs_mb_30">
                                <div class="cs_otp_inputs d-flex justify-content-center gap-3">
                                    <input type="text" maxlength="1" class="cs_otp_box cs_center cs_radius_10" data-index="0" autofocus>
                                    <input type="text" maxlength="1" class="cs_otp_box cs_center cs_radius_10" data-index="1">
                                    <input type="text" maxlength="1" class="cs_otp_box cs_center cs_radius_10" data-index="2">
                                    <input type="text" maxlength="1" class="cs_otp_box cs_center cs_radius_10" data-index="3">
                                </div>
                                <input type="hidden" name="otp" id="otp" value="{{ old('otp') }}">
                            </div>

                            {{-- Verify Button --}}
                            <button type="submit"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100 cs_fs_18">
                                <span>Verify</span>
                            </button>

                            {{-- Resend OTP --}}
                            <div class="text-center cs_mt_20">
                                <p class="cs_fs_14 mb-0">
                                    Didn't receive the code?
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('resend-form').submit();"
                                       class="cs_primary_color cs_semibold">Resend</a>
                                </p>
                            </div>
                        </form>

                        {{-- Resend OTP Form --}}
                        <form id="resend-form" action="{{ route('password.resend-otp') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cs_height_150 cs_height_lg_80"></section>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const otpBoxes = document.querySelectorAll('.cs_otp_box');
                const otpHidden = document.getElementById('otp');

                otpBoxes.forEach((box, index) => {
                    // Move to next box on input
                    box.addEventListener('input', function(e) {
                        if (this.value.length === 1) {
                            if (index < otpBoxes.length - 1) {
                                otpBoxes[index + 1].focus();
                            }
                        }
                        updateOtpValue();
                    });

                    // Move to previous box on backspace
                    box.addEventListener('keydown', function(e) {
                        if (e.key === 'Backspace' && this.value === '') {
                            if (index > 0) {
                                otpBoxes[index - 1].focus();
                            }
                        }
                    });

                    // Only allow numbers
                    box.addEventListener('keypress', function(e) {
                        if (!/[0-9]/.test(e.key)) {
                            e.preventDefault();
                        }
                    });

                    // Handle paste
                    box.addEventListener('paste', function(e) {
                        e.preventDefault();
                        const pastedData = e.clipboardData.getData('text');
                        if (/^\d{4}$/.test(pastedData)) {
                            pastedData.split('').forEach((char, i) => {
                                if (otpBoxes[i]) {
                                    otpBoxes[i].value = char;
                                }
                            });
                            otpBoxes[3].focus();
                            updateOtpValue();
                        }
                    });
                });

                function updateOtpValue() {
                    let otp = '';
                    otpBoxes.forEach(box => {
                        otp += box.value;
                    });
                    otpHidden.value = otp;
                }
            });
        </script>
    @endpush

    @push('styles')
        <style>
            .cs_otp_box {
                width: 70px;
                height: 70px;
                font-size: 24px;
                font-weight: 600;
                text-align: center;
                border: 2px solid rgba(212, 175, 55, 0.3);
                background: rgba(46, 46, 46, 0.5);
                color: #fff;
                transition: all 0.3s ease;
            }

            .cs_otp_box:focus {
                outline: none;
                border-color: #D4AF37;
                box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
            }

            @media (max-width: 575px) {
                .cs_otp_box {
                    width: 60px;
                    height: 60px;
                    font-size: 20px;
                }
            }
        </style>
    @endpush
@endsection
