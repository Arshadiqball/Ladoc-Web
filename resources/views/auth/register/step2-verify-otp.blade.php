@extends('layouts.guest')

@section('title', 'Register - Verify OTP')

@section('content')
<section class="cs_authentication_section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="cs_auth_card">
                    {{-- Back Button --}}
                    <a href="{{ route('member.register.authentication') }}" class="cs_back_btn">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>

                    {{-- Logo --}}
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="La Dolce Vita" style="height: 80px;">
                        </a>
                    </div>

                    {{-- Title --}}
                    <div class="cs_auth_header">
                        <h2 class="cs_fs_31 cs_semibold mb-2">Code Verification</h2>
                        <div class="cs_title_underline"></div>
                        <p class="cs_auth_subtitle mt-3">
                            Enter the OTP <strong>sent to your email</strong> address to verify your identity and continue
                        </p>
                    </div>

                    {{-- Success/Error Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- OTP Form --}}
                    <form action="{{ route('member.register.verify-otp.submit') }}" method="POST" id="otpForm">
                        @csrf

                        {{-- OTP Input Boxes --}}
                        <div class="cs_otp_container mb-4">
                            <input type="text" class="cs_otp_input" maxlength="1" pattern="\d" data-index="0" required>
                            <input type="text" class="cs_otp_input" maxlength="1" pattern="\d" data-index="1" required>
                            <input type="text" class="cs_otp_input" maxlength="1" pattern="\d" data-index="2" required>
                            <input type="text" class="cs_otp_input" maxlength="1" pattern="\d" data-index="3" required>
                            <input type="hidden" name="otp" id="otpValue">
                        </div>
                        @error('otp')
                            <small class="text-danger d-block text-center mb-3">{{ $message }}</small>
                        @enderror

                        {{-- Submit Button --}}
                        <button type="submit"
                                class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100 mb-3"
                                id="verifyBtn"
                                disabled>
                            <span class="btn-text">
                                <i class="fa-solid fa-check me-2"></i>
                                Verify
                            </span>
                            <span class="btn-spinner d-none">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                Verifying...
                            </span>
                        </button>

                        {{-- Success Message --}}
                        <div class="alert alert-info text-center mb-3">
                            <i class="fa-solid fa-circle-check me-2"></i>
                            OTP sent successfully
                        </div>

                        {{-- Resend OTP --}}
                        <div class="text-center">
                            <p class="mb-0">
                                Didn't receive the code?
                                <a href="#" class="cs_primary_color cs_semibold" id="resendBtn">Resend</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .cs_otp_container {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .cs_otp_input {
        width: 60px;
        height: 60px;
        text-align: center;
        font-size: 24px;
        font-weight: 600;
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 12px;
        background: rgba(15, 15, 15, 0.8);
        color: #fff;
        transition: all 0.3s ease;
    }

    .cs_otp_input:focus {
        border-color: #D4AF37;
        outline: none;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    .cs_otp_input.filled {
        border-color: #D4AF37;
        background: rgba(212, 175, 55, 0.1);
    }
</style>
@endpush

@push('scripts')
<script>
    // OTP Input Handler
    const otpInputs = document.querySelectorAll('.cs_otp_input');
    const otpValue = document.getElementById('otpValue');
    const verifyBtn = document.getElementById('verifyBtn');
    const otpForm = document.getElementById('otpForm');

    otpInputs.forEach((input, index) => {
        input.addEventListener('input', function(e) {
            const value = e.target.value;

            // Only allow numbers
            if (!/^\d$/.test(value)) {
                e.target.value = '';
                return;
            }

            // Add filled class
            if (value) {
                e.target.classList.add('filled');
            } else {
                e.target.classList.remove('filled');
            }

            // Move to next input
            if (value && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }

            // Update hidden input and check if all filled
            updateOtpValue();
        });

        input.addEventListener('keydown', function(e) {
            // Move to previous input on backspace
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                otpInputs[index - 1].focus();
            }
        });

        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text').slice(0, 4);

            if (/^\d{4}$/.test(pastedData)) {
                pastedData.split('').forEach((char, i) => {
                    if (otpInputs[i]) {
                        otpInputs[i].value = char;
                        otpInputs[i].classList.add('filled');
                    }
                });
                updateOtpValue();
                otpInputs[3].focus();
            }
        });
    });

    function updateOtpValue() {
        const otp = Array.from(otpInputs).map(input => input.value).join('');
        otpValue.value = otp;

        // Enable/disable verify button
        if (otp.length === 4) {
            verifyBtn.disabled = false;
        } else {
            verifyBtn.disabled = true;
        }
    }

    // Form submission
    otpForm.addEventListener('submit', function() {
        const textSpan = verifyBtn.querySelector('.btn-text');
        const spinnerSpan = verifyBtn.querySelector('.btn-spinner');

        verifyBtn.disabled = true;
        textSpan.classList.add('d-none');
        spinnerSpan.classList.remove('d-none');
    });

    // Resend OTP
    document.getElementById('resendBtn').addEventListener('click', function(e) {
        e.preventDefault();

        const btn = this;
        btn.textContent = 'Sending...';
        btn.style.pointerEvents = 'none';

        fetch('{{ route("member.register.resend-otp") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
                    <i class="fa-solid fa-circle-check me-2"></i>
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                otpForm.insertBefore(alert, otpForm.firstChild);

                // Clear OTP inputs
                otpInputs.forEach(input => {
                    input.value = '';
                    input.classList.remove('filled');
                });
                otpInputs[0].focus();
                updateOtpValue();
            } else {
                alert('Failed to resend OTP. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        })
        .finally(() => {
            btn.textContent = 'Resend';
            btn.style.pointerEvents = 'auto';
        });
    });

    // Auto-focus first input
    otpInputs[0].focus();
</script>
@endpush
