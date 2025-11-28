{{-- resources/views/pages/user/change-password.blade.php --}}
@extends('layouts.app')

@section('title', 'Change Password - La Dolce Vita')

@section('content')
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row">
                {{-- Sidebar --}}
                <div class="col-lg-3">
                    <x-user-sidebar active="change-password" />
                </div>

                {{-- Main Content --}}
                <div class="col-lg-9">
                    <div class="cs_single_property_content cs_radius_20">
                        <h2 class="cs_fs_31 cs_semibold mb-4" data-aos="fade-down">
                            <i class="fa-solid fa-lock me-2 cs_primary_color"></i>
                            Change Password
                        </h2>

                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <i class="fa-solid fa-circle-check me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Error Messages --}}
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="fa-solid fa-circle-exclamation me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <i class="fa-solid fa-circle-exclamation me-2"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('user.password.update') }}" method="POST" id="changePasswordForm">
                            @csrf
                            @method('PUT')

                            {{-- Current Password --}}
                            <div class="mb-4">
                                <label for="current_password" class="cs_input_label cs_fs_16 cs_semibold mb-2">
                                    <i class="fa-solid fa-key me-2 cs_primary_color"></i>
                                    Current Password <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="password"
                                        class="cs_form_field cs_radius_10 @error('current_password') is-invalid @enderror"
                                        id="current_password" name="current_password"
                                        placeholder="Enter your current password" required>
                                    <button type="button"
                                        class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-decoration-none"
                                        onclick="togglePasswordVisibility('current_password')" style="z-index: 10;">
                                        <i class="fa-solid fa-eye" id="current_password_icon"></i>
                                    </button>
                                </div>
                                @error('current_password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- New Password --}}
                            <div class="mb-4">
                                <label for="new_password" class="cs_input_label cs_fs_16 cs_semibold mb-2">
                                    <i class="fa-solid fa-lock me-2 cs_primary_color"></i>
                                    New Password <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="password"
                                        class="cs_form_field cs_radius_10 @error('new_password') is-invalid @enderror"
                                        id="new_password" name="new_password"
                                        placeholder="Enter new password (min. 8 characters)" required>
                                    <button type="button"
                                        class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-decoration-none"
                                        onclick="togglePasswordVisibility('new_password')" style="z-index: 10;">
                                        <i class="fa-solid fa-eye" id="new_password_icon"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <i class="fa-solid fa-info-circle me-1"></i>
                                    Password must be at least 8 characters long
                                </small>
                                @error('new_password')
                                    <small class="text-danger d-block mt-1">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Confirm New Password --}}
                            <div class="mb-4">
                                <label for="new_password_confirmation" class="cs_input_label cs_fs_16 cs_semibold mb-2">
                                    <i class="fa-solid fa-lock-open me-2 cs_primary_color"></i>
                                    Confirm New Password <span class="text-danger">*</span>
                                </label>
                                <div class="position-relative">
                                    <input type="password" class="cs_form_field cs_radius_10" id="new_password_confirmation"
                                        name="new_password_confirmation" placeholder="Re-enter new password" required>
                                    <button type="button"
                                        class="btn btn-link position-absolute end-0 top-50 translate-middle-y text-decoration-none"
                                        onclick="togglePasswordVisibility('new_password_confirmation')"
                                        style="z-index: 10;">
                                        <i class="fa-solid fa-eye" id="new_password_confirmation_icon"></i>
                                    </button>
                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Password Strength Indicator --}}
                            <div class="mb-4" id="passwordStrengthContainer" style="display: none;">
                                <label class="cs_input_label cs_fs_16 cs_semibold mb-2">Password Strength</label>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar" id="passwordStrengthBar" role="progressbar"
                                        style="width: 0%"></div>
                                </div>
                                <small class="text-muted" id="passwordStrengthText"></small>
                            </div>

                            {{-- Submit Buttons --}}
                            <div class="d-flex gap-3">
                                <button type="submit"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                    id="submitBtn">
                                    <span class="btn-text">
                                        <i class="fa-solid fa-floppy-disk me-2"></i>
                                        Update Password
                                    </span>
                                    <span class="btn-spinner d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status"
                                            aria-hidden="true"></span>
                                        Updating...
                                    </span>
                                </button>

                                <a href="{{ route('user.account') }}"
                                    class="cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10">
                                    <span>
                                        <i class="fa-solid fa-arrow-left me-2"></i>
                                        Cancel
                                    </span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection

@push('styles')
    <style>
        .position-relative .btn-link {
            color: #D4AF37;
            padding: 0.5rem;
        }

        .position-relative .btn-link:hover {
            color: #B8941F;
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .progress-bar {
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        .password-weak {
            background-color: #dc3545 !important;
        }

        .password-medium {
            background-color: #ffc107 !important;
        }

        .password-strong {
            background-color: #28a745 !important;
        }

        .btn-text,
        .btn-spinner {
            display: inline-flex;
            align-items: center;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '_icon');

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Password strength checker
        document.getElementById('new_password').addEventListener('input', function() {
            const password = this.value;
            const container = document.getElementById('passwordStrengthContainer');
            const bar = document.getElementById('passwordStrengthBar');
            const text = document.getElementById('passwordStrengthText');

            if (password.length === 0) {
                container.style.display = 'none';
                return;
            }

            container.style.display = 'block';

            let strength = 0;

            // Length check
            if (password.length >= 8) strength += 25;
            if (password.length >= 12) strength += 25;

            // Character variety checks
            if (/[a-z]/.test(password)) strength += 12.5;
            if (/[A-Z]/.test(password)) strength += 12.5;
            if (/[0-9]/.test(password)) strength += 12.5;
            if (/[^a-zA-Z0-9]/.test(password)) strength += 12.5;

            bar.style.width = strength + '%';
            bar.classList.remove('password-weak', 'password-medium', 'password-strong');

            if (strength < 40) {
                bar.classList.add('password-weak');
                text.textContent = 'Weak password';
                text.style.color = '#dc3545';
            } else if (strength < 70) {
                bar.classList.add('password-medium');
                text.textContent = 'Medium strength password';
                text.style.color = '#ffc107';
            } else {
                bar.classList.add('password-strong');
                text.textContent = 'Strong password';
                text.style.color = '#28a745';
            }
        });

        // Form submission with loading state
        document.getElementById('changePasswordForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            const textSpan = submitBtn.querySelector('.btn-text');
            const spinnerSpan = submitBtn.querySelector('.btn-spinner');

            submitBtn.disabled = true;
            textSpan.classList.add('d-none');
            spinnerSpan.classList.remove('d-none');
        });

        // Password confirmation validation
        document.getElementById('new_password_confirmation').addEventListener('input', function() {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = this.value;

            if (confirmPassword && newPassword !== confirmPassword) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
@endpush
