@extends('layouts.guest')

@section('title', 'Register - Complete Profile')

@section('content')
<section class="cs_authentication_section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="cs_auth_card">
                    {{-- Back Button --}}
                    <a href="{{ route('member.register.verify-otp') }}" class="cs_back_btn">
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
                        <h2 class="cs_fs_31 cs_semibold mb-2">Register New Account</h2>
                        <div class="cs_title_underline"></div>
                        <p class="cs_auth_subtitle mt-3">Enter your details below</p>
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
                    <form action="{{ route('member.register.complete') }}" method="POST" enctype="multipart/form-data" id="registrationForm">
                        @csrf

                        {{-- Profile Picture Upload --}}
                        <div class="text-center mb-4">
                            <div class="cs_profile_upload_wrapper">
                                <div class="cs_profile_preview" id="profilePreview">
                                    <i class="fa-solid fa-user" id="profileIcon"></i>
                                    <img src="" alt="Profile" id="profileImage" style="display: none;">
                                </div>
                                <label for="profileInput" class="cs_upload_btn">
                                    <i class="fa-solid fa-camera"></i>
                                </label>
                                <input type="file"
                                       id="profileInput"
                                       name="profile"
                                       accept="image/*"
                                       class="d-none"
                                       required>
                            </div>
                            @error('profile')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- First Name (Disabled) --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                First Name
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="text"
                                       class="cs_form_field"
                                       value="{{ $registrationData['first_name'] }}"
                                       disabled>
                            </div>
                        </div>

                        {{-- Last Name (Disabled) --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                                Last Name
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="text"
                                       class="cs_form_field"
                                       value="{{ $registrationData['last_name'] }}"
                                       disabled>
                            </div>
                        </div>

                        {{-- Email (Disabled) --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                Email
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="email"
                                       class="cs_form_field"
                                       value="{{ $registrationData['email'] }}"
                                       disabled>
                            </div>
                        </div>

                        {{-- Phone Number (Disabled) --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                Phone Number
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="text"
                                       class="cs_form_field"
                                       value="{{ $registrationData['ccode'] }} {{ $registrationData['phone'] }}"
                                       disabled>
                            </div>
                        </div>

                        {{-- Date of Birth --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-calendar"></i>
                                </span>
                                Date of Birth <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="date"
                                       class="cs_form_field @error('dob') is-invalid @enderror"
                                       name="dob"
                                       value="{{ old('dob') }}"
                                       max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                                       required>
                            </div>
                            @error('dob')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Main Occupation --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-briefcase"></i>
                                </span>
                                Occupation <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <select class="cs_form_field @error('main_occupation') is-invalid @enderror"
                                        name="main_occupation"
                                        id="mainOccupation"
                                        required>
                                    <option value="">Select Occupation</option>
                                    @foreach($occupations as $occupation)
                                        <option value="{{ $occupation['_id'] }}" {{ old('main_occupation') == $occupation['_id'] ? 'selected' : '' }}>
                                            {{ $occupation['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('main_occupation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Sub Occupation --}}
                        <div class="mb-3" id="subOccupationContainer" style="display: none;">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-briefcase"></i>
                                </span>
                                Sub Occupation <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <select class="cs_form_field @error('occupation') is-invalid @enderror"
                                        name="occupation"
                                        id="subOccupation"
                                        required>
                                    <option value="">Select Sub Occupation</option>
                                </select>
                            </div>
                            @error('occupation')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Country of Residence --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-globe"></i>
                                </span>
                                Country of Residence <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <select class="cs_form_field @error('country') is-invalid @enderror"
                                        name="country"
                                        required>
                                    <option value="">Select Country</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country['name'] }}" {{ old('country') == $country['name'] ? 'selected' : '' }}>
                                            {{ $country['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('country')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Nationality --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-flag"></i>
                                </span>
                                Nationality <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <select class="cs_form_field @error('nationality') is-invalid @enderror"
                                        name="nationality"
                                        required>
                                    <option value="">Select Nationality</option>
                                    @foreach($nationalities as $nationality)
                                        <option value="{{ $nationality }}" {{ old('nationality') == $nationality ? 'selected' : '' }}>
                                            {{ $nationality }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('nationality')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Instagram Handle --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                 <span class="cs_input_icon">
                                    <i class="fa-brands fa-instagram"></i>
                                </span>
                                Instagram Handle <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <span class="cs_input_prefix">@</span>
                                <input type="text"
                                       class="cs_form_field cs_has_prefix @error('instagram_handler') is-invalid @enderror"
                                       name="instagram_handler"
                                       value="{{ old('instagram_handler') }}"
                                       placeholder="username"
                                       required>
                            </div>
                            @error('instagram_handler')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Number of Followers --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-users"></i>
                                </span>
                                Number of Followers <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="number"
                                       class="cs_form_field @error('followers') is-invalid @enderror"
                                       name="followers"
                                       value="{{ old('followers') }}"
                                       placeholder="Enter number of followers"
                                       min="0"
                                       required>
                            </div>
                            @error('followers')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label class="cs_input_label">
                                <span class="cs_input_icon">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="password"
                                       class="cs_form_field @error('password') is-invalid @enderror"
                                       name="password"
                                       id="password"
                                       placeholder="Enter password (min. 8 characters)"
                                       minlength="8"
                                       required>
                                <button type="button"
                                        class="cs_password_toggle"
                                        onclick="togglePassword('password', 'passwordIcon')">
                                    <i class="fa-solid fa-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Password must be at least 8 characters long</small>
                            @error('password')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">
                            <label class="cs_input_label">
                                 <span class="cs_input_icon">
                                    <i class="fa-solid fa-lock"></i>
                                </span>
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <div class="cs_input_wrapper">
                                <input type="password"
                                       class="cs_form_field @error('confirm_password') is-invalid @enderror"
                                       name="confirm_password"
                                       id="confirmPassword"
                                       placeholder="Re-enter password"
                                       minlength="8"
                                       required>
                                <button type="button"
                                        class="cs_password_toggle"
                                        onclick="togglePassword('confirmPassword', 'confirmPasswordIcon')">
                                    <i class="fa-solid fa-eye" id="confirmPasswordIcon"></i>
                                </button>
                            </div>
                            @error('confirm_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Privacy Policy Checkbox --}}
                        <div class="mb-4">
                            <div class="cs_checkbox_wrapper">
                                <input type="checkbox"
                                       id="privacyPolicy"
                                       name="privacy_policy"
                                       class="cs_checkbox_input @error('privacy_policy') is-invalid @enderror"
                                       required>
                                <label for="privacyPolicy" class="cs_checkbox_label">
                                    <span class="cs_checkbox_box">
                                        <i class="fa-solid fa-check"></i>
                                    </span>
                                    <span class="cs_checkbox_text">
                                        I agree to
                                        <a href="{{ route('privacy') }}" target="_blank" class="cs_primary_color">Privacy Policy</a>
                                        and
                                        <a href="{{ route('terms') }}" target="_blank" class="cs_primary_color">Terms & Conditions</a>
                                    </span>
                                </label>
                            </div>
                            @error('privacy_policy')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- Submit Button --}}
                        <button type="submit"
                                class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100"
                                id="submitBtn">
                            <span class="btn-text">
                                <i class="fa-solid fa-check me-2"></i>
                                Submit Member Request
                            </span>
                            <span class="btn-spinner d-none">
                                <span class="spinner-border spinner-border-sm me-2"></span>
                                Submitting...
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    /* Profile Upload */
    .cs_profile_upload_wrapper {
        position: relative;
        display: inline-block;
    }

    .cs_profile_preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: rgba(26, 26, 26, 0.8);
        border: 2px solid rgba(212, 175, 55, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .cs_profile_preview i {
        font-size: 48px;
        color: rgba(212, 175, 55, 0.5);
    }

    .cs_profile_preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cs_upload_btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #D4AF37;
        border: 3px solid #1a1a1a;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .cs_upload_btn:hover {
        background: #B8941F;
        transform: scale(1.1);
    }

    .cs_upload_btn i {
        color: #fff;
        font-size: 14px;
    }

    /* Input with prefix */
    .cs_input_prefix {
        position: absolute;
        left: 45px;
        top: 50%;
        transform: translateY(-50%);
        color: #D4AF37;
        font-weight: 600;
        z-index: 2;
    }

    .cs_has_prefix {
        padding-left: 60px !important;
    }

    /* Password Toggle */
    .cs_password_toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #D4AF37;
        cursor: pointer;
        padding: 5px;
        z-index: 10;
    }

    .cs_password_toggle:hover {
        color: #B8941F;
    }

    /* Checkbox */
    .cs_checkbox_wrapper {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .cs_checkbox_input {
        display: none;
    }

    .cs_checkbox_label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        user-select: none;
    }

    .cs_checkbox_box {
        min-width: 38px;
        width: 38px;
        height: 38px;
        border: 2px solid #D4AF37;
        border-radius: 8px;
        background: rgba(26, 26, 26, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .cs_checkbox_box i {
        color: #fff;
        font-size: 16px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .cs_checkbox_input:checked + .cs_checkbox_label .cs_checkbox_box {
        background: #D4AF37;
    }

    .cs_checkbox_input:checked + .cs_checkbox_label .cs_checkbox_box i {
        opacity: 1;
    }

    .cs_checkbox_text {
        flex: 1;
        padding-top: 8px;
        line-height: 1.5;
    }
</style>
@endpush

@push('scripts')
<script>
    // Profile Image Preview
    document.getElementById('profileInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileImage').src = e.target.result;
                document.getElementById('profileImage').style.display = 'block';
                document.getElementById('profileIcon').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    // Password Toggle
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Main Occupation Change - Load Sub Occupations
    document.getElementById('mainOccupation').addEventListener('change', function() {
        const mainOccupationId = this.value;
        const subOccupationContainer = document.getElementById('subOccupationContainer');
        const subOccupationSelect = document.getElementById('subOccupation');

        if (mainOccupationId) {
            // Show loading state
            subOccupationSelect.innerHTML = '<option value="">Loading...</option>';
            subOccupationContainer.style.display = 'block';


            // Fetch sub-occupations
            const baseUrl = document.querySelector('meta[name="app-url"]').content;
            fetch(`${baseUrl}/member/register/sub-occupations/${mainOccupationId}`)
                .then(response => response.json())
                .then(data => {
                    subOccupationSelect.innerHTML = '<option value="">Select Sub Occupation</option>';

                    if (data.success && data.data.length > 0) {
                        data.data.forEach(occupation => {
                            const option = document.createElement('option');
                            option.value = occupation._id;
                            option.textContent = occupation.name;
                            subOccupationSelect.appendChild(option);
                        });
                    } else {
                        subOccupationSelect.innerHTML = '<option value="">No sub-occupations available</option>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    subOccupationSelect.innerHTML = '<option value="">Error loading sub-occupations</option>';
                });
        } else {
            subOccupationContainer.style.display = 'none';
            subOccupationSelect.innerHTML = '<option value="">Select Sub Occupation</option>';
        }
    });

    // Form Submission
    document.getElementById('registrationForm').addEventListener('submit', function() {
        const submitBtn = document.getElementById('submitBtn');
        const textSpan = submitBtn.querySelector('.btn-text');
        const spinnerSpan = submitBtn.querySelector('.btn-spinner');

        submitBtn.disabled = true;
        textSpan.classList.add('d-none');
        spinnerSpan.classList.remove('d-none');
    });

    // Password Confirmation Validation
    document.getElementById('confirmPassword').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;

        if (confirmPassword && password !== confirmPassword) {
            this.setCustomValidity('Passwords do not match');
        } else {
            this.setCustomValidity('');
        }
    });
</script>
@endpush
