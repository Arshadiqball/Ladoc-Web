@extends('layouts.guest')

@section('title', 'Register - Authentication')

@section('content')
<section class="cs_authentication_section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="cs_auth_card">
                    {{-- Logo --}}
                    <div class="text-center mb-4">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="La Dolce Vita" style="height: 80px;">
                        </a>
                    </div>

                    {{-- Title --}}
                    <div class="cs_auth_header">
                        <h2 class="cs_fs_31 cs_semibold mb-2">Authentication</h2>
                        <div class="cs_title_underline"></div>
                        <p class="cs_auth_subtitle mt-3">Enter your email address to receive the OTP for secure login</p>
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

                    {{-- Form --}}
                    <form action="{{ route('member.register.send-otp') }}" method="POST" id="authenticationForm">
                        @csrf

                        {{-- First Name --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                First Name <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="text"
                                       class="cs_form_field @error('first_name') is-invalid @enderror"
                                       name="first_name"
                                       value="{{ old('first_name') }}"
                                       placeholder="Enter your first name"
                                       required>
                            </div>
                            @error('first_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Last Name --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                Last Name <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">

                                <input type="text"
                                       class="cs_form_field @error('last_name') is-invalid @enderror"
                                       name="last_name"
                                       value="{{ old('last_name') }}"
                                       placeholder="Enter your last name"
                                       required>
                            </div>
                            @error('last_name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                Email <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="email"
                                       class="cs_form_field @error('email') is-invalid @enderror"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="your.email@example.com"
                                       required>
                            </div>
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Phone Number with Country Code --}}
                        <div class="mb-4">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                Phone Number <span class="text-danger">*</span>
                            </label>
                            <div class="row g-2">
                                <div class="col-4">
                                    <select class="cs_form_field cs_phone_select @error('ccode') is-invalid @enderror"
                                            name="ccode"
                                            required>
                                        <option value="+971" {{ old('ccode') == '+971' ? 'selected' : '' }}>🇦🇪 +971</option>
                                        <option value="+1" {{ old('ccode') == '+1' ? 'selected' : '' }}>🇺🇸 +1</option>
                                        <option value="+44" {{ old('ccode') == '+44' ? 'selected' : '' }}>🇬🇧 +44</option>
                                        <option value="+92" {{ old('ccode') == '+92' ? 'selected' : '' }}>🇵🇰 +92</option>
                                        <option value="+91" {{ old('ccode') == '+91' ? 'selected' : '' }}>🇮🇳 +91</option>
                                        <option value="+966" {{ old('ccode') == '+966' ? 'selected' : '' }}>🇸🇦 +966</option>
                                    </select>
                                </div>
                                <div class="col-8">
                                    <input type="number"
                                           class="cs_form_field @error('phone') is-invalid @enderror"
                                           name="phone"
                                           value="{{ old('phone') }}"
                                           placeholder="Phone Number"
                                           required>
                                </div>
                            </div>
                            @error('ccode')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                                class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100"
                                id="submitBtn">
                            <span class="btn-text">
                                <i class="fa-solid fa-paper-plane me-2"></i>
                                Send OTP
                            </span>
                            <span class="btn-spinner d-none">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                Sending...
                            </span>
                        </button>

                        {{-- Login Link --}}
                        <div class="text-center mt-4">
                            <p class="mb-0">
                                Already have an account?
                                <a href="{{ route('member.login') }}" class="cs_primary_color cs_semibold">Login</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('authenticationForm').addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        const textSpan = submitBtn.querySelector('.btn-text');
        const spinnerSpan = submitBtn.querySelector('.btn-spinner');

        submitBtn.disabled = true;
        textSpan.classList.add('d-none');
        spinnerSpan.classList.remove('d-none');
    });
</script>
@endpush
