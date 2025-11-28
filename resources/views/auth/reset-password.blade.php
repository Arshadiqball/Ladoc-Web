@extends('layouts.guest')

@section('title', 'Reset Password - La Dolce Vita')

@section('content')
    <section class="cs_height_150 cs_height_lg_80"></section>

    <section class="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="cs_auth_card cs_gray2_bg cs_radius_20 cs_type_1">
                        {{-- Back Button --}}
                        <a href="{{ route('password.verify-otp') }}" class="cs_back_btn cs_center cs_radius_50 mb-4">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>

                        {{-- Header --}}
                        <div class="text-center cs_mb_30">
                            <h2 class="cs_fs_39 cs_semibold cs_mb_15">Reset Password</h2>
                            <div class="cs_heading_line cs_mb_15"></div>
                            <p class="cs_fs_16 text-muted">
                                Your new password must be different from your previously used password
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

                        {{-- Reset Password Form --}}
                        <form action="{{ route('password.update') }}" method="POST" class="cs_contact_form cs_type_1">
                            @csrf

                            {{-- New Password Field --}}
                            <div class="cs_mb_24">
                                <label class="cs_fs_14 cs_medium cs_mb_8">New Password</label>
                                <div class="cs_input_wrapper position-relative">
                                    <span class="cs_input_icon position-absolute">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input type="password" name="password" id="password"
                                           class="cs_form_field cs_radius_10"
                                           placeholder="Enter new password"
                                           required>
                                    <span class="cs_input_toggle position-absolute" onclick="togglePassword('password')">
                                        <i class="fa-regular fa-eye" id="password-icon"></i>
                                    </span>
                                </div>
                            </div>

                            {{-- Confirm Password Field --}}
                            <div class="cs_mb_24">
                                <label class="cs_fs_14 cs_medium cs_mb_8">Confirm New Password</label>
                                <div class="cs_input_wrapper position-relative">
                                    <span class="cs_input_icon position-absolute">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           class="cs_form_field cs_radius_10"
                                           placeholder="Confirm new password"
                                           required>
                                    <span class="cs_input_toggle position-absolute" onclick="togglePassword('password_confirmation')">
                                        <i class="fa-regular fa-eye" id="password_confirmation-icon"></i>
                                    </span>
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100 cs_fs_18">
                                <span>Update</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cs_height_150 cs_height_lg_80"></section>

    @push('scripts')
        <script>
            function togglePassword(fieldId) {
                const field = document.getElementById(fieldId);
                const icon = document.getElementById(fieldId + '-icon');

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
        </script>
    @endpush
@endsection
