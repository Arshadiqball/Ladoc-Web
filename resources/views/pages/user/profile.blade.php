@extends('layouts.app')

@section('title', 'My Profile - La Dolce Vita')

@section('content')
    @php
        $user = member();
    @endphp

    <!-- Start Profile Section -->
    <section class="">
        <div class="cs_height_140 cs_height_lg_80"></div>
        <div class="container">
            <div class="cs_profile_wrapper">
                <div class="row cs_gap_y_30">
                    {{-- Sidebar --}}
                    <div class="col-lg-3">
                        <x-user-sidebar active="profile" />
                    </div>

                    {{-- Main Content --}}
                    <div class="col-lg-9">
                        <div class="cs_profile cs_gray2_bg cs_radius_10">
                            <h2 class="cs_profile_title cs_fs_39 cs_semibold cs_mb_40" data-aos="fade-down">My Profile</h2>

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

                            {{-- Profile Avatar --}}
                            <div class="cs_avatar cs_style_2 cs_mb_40">
                                <div class="cs_avatar_icon cs_center cs_radius_100 position-relative">
                                    <img src="{{ $user['profile_url'] ?? asset('logo-1.png') }}"
                                        alt="Profile thumbnail" id="profilePreview">
                                    <label for="profile" class="cs_thumb_edit cs_center cs_radius_50 position-absolute"
                                        style="cursor: pointer;">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </label>
                                    <input type="file" class="d-none" id="profile" name="profile" form="profileForm"
                                        accept="image/*" onchange="previewImage(this)">
                                </div>
                                <div class="cs_avatar_info">
                                    <h2 class="cs_fs_25 cs_medium cs_mb_10">{{ $user['user_name'] ?? 'User' }}</h2>
                                    <p class="cs_profile_subtitle mb-0">
                                        {{ isset($user['user_type']) && $user['user_type'] === 'venue' ? 'Venue Owner' : 'Member' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Venue Images (for venue users) --}}
                            @if (isset($user['user_type']) && $user['user_type'] === 'venue')
                                <div class="cs_mb_30">
                                    <h3 class="cs_fs_20 cs_semibold cs_mb_15">Venue Images</h3>
                                    <div class="cs_venue_images_grid cs_mb_15" id="venueImagesPreview"
                                        style="display: flex; flex-wrap: wrap; gap: 10px;">
                                        @if (isset($user['userImages']) && count($user['userImages']) > 0)
                                            @foreach ($user['userImages'] as $image)
                                                <div class="position-relative" style="width: 120px; height: 120px;">
                                                    <img src="{{ $image['image'] ?? $image['userImg'] }}"
                                                        class="cs_radius_10"
                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm position-absolute rounded-circle"
                                                        style="top: 5px; right: 5px; width: 25px; height: 25px; padding: 0; font-size: 12px;"
                                                        onclick="markForDeletion('{{ $image['_id'] ?? $image['sId'] }}')">
                                                        <i class="fa-solid fa-times"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <input type="file" class="cs_form_field cs_radius_10" name="images[]"
                                        form="profileForm" accept="image/*" multiple onchange="previewMultipleImages(this)">
                                    <small class="text-muted">You can upload multiple images</small>
                                    <input type="hidden" name="deleted_images" id="deleted_images" form="profileForm"
                                        value="">
                                </div>
                            @endif

                            {{-- Profile Form --}}
                            <form id="profileForm" action="{{ route('user.profile.update') }}" method="POST"
                                enctype="multipart/form-data" class="row cs_contact_form cs_type_1 cs_gap_y_24">
                                @csrf
                                @method('PUT')

                                {{-- First Name --}}
                                <div class="col-sm-6">
                                    <label class="cs_fs_14 cs_medium cs_mb_5">
                                        First Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="user_name" class="cs_form_field cs_radius_10"
                                        placeholder="Enter first name"
                                        value="{{ old('user_name', $user['user_name'] ?? '') }}" required>
                                </div>

                                {{-- Last Name (Member Only) --}}
                                @if (isset($user['user_type']) && $user['user_type'] === 'member')
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Last Name</label>
                                        <input type="text" name="last_name" class="cs_form_field cs_radius_10"
                                            placeholder="Enter last name"
                                            value="{{ old('last_name', $user['last_name'] ?? '') }}">
                                    </div>
                                @endif

                                {{-- Email --}}
                                <div class="col-sm-6">
                                    <label class="cs_fs_14 cs_medium cs_mb_5">
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" name="email" id="email" class="cs_form_field cs_radius_10"
                                        placeholder="Enter email" value="{{ old('email', $user['email'] ?? '') }}"
                                        required>
                                    <small class="text-muted">OTP will be sent if email is changed</small>
                                </div>

                                {{-- Phone Number --}}
                                <div class="col-sm-6">
                                    <label class="cs_fs_14 cs_medium cs_mb_5">Phone Number</label>
                                    <div class="d-flex gap-2">
                                        <input type="text" name="ccode" class="cs_form_field cs_radius_10"
                                            style="max-width: 80px;" placeholder="+971"
                                            value="{{ old('ccode', $user['ccode'] ?? '') }}">
                                        <input type="tel" name="phone"
                                            class="cs_form_field cs_radius_10 flex-grow-1" placeholder="Phone number"
                                            value="{{ old('phone', $user['phone'] ?? '') }}">
                                    </div>
                                </div>

                                {{-- Member Specific Fields --}}
                                @if (isset($user['user_type']) && $user['user_type'] === 'member')
                                    {{-- Date of Birth --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Date of Birth</label>
                                        <input type="date" name="dob" class="cs_form_field cs_radius_10"
                                            value="{{ old('dob', isset($user['dob']) && $user['dob'] ? date('Y-m-d', strtotime($user['dob'])) : '') }}">
                                    </div>

                                    {{-- Occupation (Main) --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Occupation</label>
                                        <div class="cs_input_wrapper">
                                            <select name="main_occupation" id="main_occupation"
                                                class="tom_select cs_radius_10" data-placeholder="Select Occupation">
                                                <option value="">Select Occupation</option>
                                                @foreach ($occupations as $occupation)
                                                    <option value="{{ $occupation['_id'] }}"
                                                        data-sub-occupations='@json($occupation['sub_occupation'] ?? [])'
                                                        {{ old('main_occupation', $user['main_occupation'] ?? '') == $occupation['_id'] ? 'selected' : '' }}>
                                                        {{ $occupation['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Sub Occupation --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Sub Occupation</label>
                                        <div class="cs_input_wrapper">
                                            <select name="occupation" id="sub_occupation" class="tom_select cs_radius_10"
                                                data-placeholder="Select Sub Occupation">
                                                <option value="">Select Sub Occupation</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Country of Residence --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Country of Residence</label>
                                        <div class="cs_input_wrapper">
                                            <select name="country" id="country"
                                                class="tom_select cs_country cs_radius_10"
                                                data-placeholder="Select Country">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ strtolower($country['name']) }}"
                                                        {{ old('country', strtolower($user['country'] ?? '')) == strtolower($country['name']) ? 'selected' : '' }}>
                                                        {{ $country['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Nationality --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Nationality</label>
                                        <div class="cs_input_wrapper">
                                            <select name="nationality" id="nationality" class="tom_select cs_radius_10"
                                                data-placeholder="Select Nationality">
                                                <option value="">Select Nationality</option>
                                                @foreach ($nationalities as $nationality)
                                                    <option value="{{ $nationality }}"
                                                        {{ old('nationality', $user['nationality'] ?? '') == $nationality ? 'selected' : '' }}>
                                                        {{ $nationality }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Instagram Handle --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Instagram Handle</label>
                                        <div class="input-group">
                                            <span class="input-group-text">@</span>
                                            <input type="text" name="instagram_handler" id="instagram_handler"
                                                class="cs_form_field" style="border-radius: 0 10px 10px 0;"
                                                placeholder="username"
                                                value="{{ old('instagram_handler', str_replace('@', '', $user['instagram_handler'] ?? '')) }}">
                                        </div>
                                    </div>

                                    {{-- Number of Followers --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Number of Followers</label>
                                        <input type="number" name="followers" class="cs_form_field cs_radius_10"
                                            placeholder="60288" value="{{ old('followers', $user['followers'] ?? '') }}">
                                    </div>
                                @endif

                                {{-- Venue Specific Fields --}}
                                @if (isset($user['user_type']) && $user['user_type'] === 'venue')
                                    {{-- Company Name --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">
                                            Company Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="company_name" class="cs_form_field cs_radius_10"
                                            placeholder="Enter company name"
                                            value="{{ old('company_name', $user['company_name'] ?? '') }}" required>
                                    </div>

                                    {{-- Number of Venues --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Number of Venues</label>
                                        <input type="number" name="number_of_venues" class="cs_form_field cs_radius_10"
                                            placeholder="1" min="1"
                                            value="{{ old('number_of_venues', $user['number_of_venues'] ?? '') }}">
                                    </div>

                                    {{-- Venue Location --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Venue Location</label>
                                        <input type="text" name="venue_location" class="cs_form_field cs_radius_10"
                                            placeholder="City, Area"
                                            value="{{ old('venue_location', $user['venue_location'] ?? '') }}">
                                    </div>

                                    {{-- Country --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Country</label>
                                        <div class="cs_input_wrapper">
                                            <select name="country" id="country_venue"
                                                class="tom_select cs_country cs_radius_10"
                                                data-placeholder="Select Country">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ strtolower($country['name']) }}"
                                                        {{ old('country', strtolower($user['country'] ?? '')) == strtolower($country['name']) ? 'selected' : '' }}>
                                                        {{ $country['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Website --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Website</label>
                                        <input type="url" name="website" class="cs_form_field cs_radius_10"
                                            placeholder="https://example.com"
                                            value="{{ old('website', $user['website'] ?? '') }}">
                                    </div>

                                    {{-- Instagram Handle --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Instagram Handle</label>
                                        <div class="input-group">
                                            <span class="input-group-text">@</span>
                                            <input type="text" name="instagram_handler" id="instagram_handler_venue"
                                                class="cs_form_field" style="border-radius: 0 10px 10px 0;"
                                                placeholder="username"
                                                value="{{ old('instagram_handler', str_replace('@', '', $user['instagram_handler'] ?? '')) }}">
                                        </div>
                                    </div>

                                    {{-- Google Review Link --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Google Review Link</label>
                                        <input type="url" name="google_review_link"
                                            class="cs_form_field cs_radius_10" placeholder="https://g.page/..."
                                            value="{{ old('google_review_link', $user['google_review_link'] ?? '') }}">
                                    </div>

                                    {{-- Latitude --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Latitude</label>
                                        <input type="text" name="lat" class="cs_form_field cs_radius_10"
                                            placeholder="25.2048"
                                            value="{{ old('lat', isset($user['location']['coordinates'][1]) ? $user['location']['coordinates'][1] : '') }}">
                                    </div>

                                    {{-- Longitude --}}
                                    <div class="col-sm-6">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Longitude</label>
                                        <input type="text" name="long" class="cs_form_field cs_radius_10"
                                            placeholder="55.2708"
                                            value="{{ old('long', isset($user['location']['coordinates'][0]) ? $user['location']['coordinates'][0] : '') }}">
                                    </div>

                                    {{-- What We Offer --}}
                                    <div class="col-lg-12">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">What We Offer</label>
                                        <div id="offerTags" class="cs_form_field cs_radius_10 cs_mb_10"
                                            style="min-height: 50px; display: flex; flex-wrap: wrap; gap: 8px; padding: 10px;">
                                            @if (isset($user['what_we_offer']) && is_array($user['what_we_offer']))
                                                @foreach ($user['what_we_offer'] as $offer)
                                                    <span class="badge bg-primary"
                                                        style="font-size: 14px; padding: 6px 12px;">
                                                        {{ $offer }}
                                                        <i class="fa-solid fa-times ms-1" style="cursor: pointer;"
                                                            onclick="removeOffer(this)"></i>
                                                    </span>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="input-group">
                                            <input type="text" class="cs_form_field"
                                                style="border-radius: 10px 0 0 10px;" id="offerInput"
                                                placeholder="Add offer (e.g., Live DJ, Rooftop, Pool)">
                                            <button type="button" class="cs_btn cs_style_1 cs_primary_bg cs_white_color"
                                                style="border-radius: 0 10px 10px 0; padding: 10px 20px;"
                                                onclick="addOffer()">
                                                <i class="fa-solid fa-plus"></i> Add
                                            </button>
                                        </div>
                                        <input type="hidden" name="what_we_offer" id="what_we_offer"
                                            value='@json($user['what_we_offer'] ?? [])'>
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-lg-12">
                                        <label class="cs_fs_14 cs_medium cs_mb_5">Venue Description</label>
                                        <textarea name="description" rows="5" class="cs_form_field cs_radius_10"
                                            placeholder="Tell us about your venue...">{{ old('description', $user['description'] ?? '') }}</textarea>
                                    </div>
                                @endif

                                {{-- OTP Field (shown when email/phone is changed) --}}
                                <div class="col-lg-12" id="otpField" style="display: none;">
                                    <label class="cs_fs_14 cs_medium cs_mb_5">
                                        Enter OTP <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="otp" id="otp"
                                        class="cs_form_field cs_radius_10" maxlength="4"
                                        placeholder="Enter 4-digit OTP">
                                    <small class="text-muted">OTP has been sent to your email/phone</small>
                                </div>

                                {{-- Submit Button --}}
                                <div class="col-lg-12">
                                    <button type="submit" aria-label="Submit button"
                                        class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                        data-aos="fade-up">
                                        <span>Update Profile</span>
                                    </button>
                                    <a href="{{ route('user.account') }}"
                                        class="cs_btn cs_style_1 cs_white_bg cs_primary_color cs_medium cs_primary_font cs_radius_10 ms-2">
                                        <span>Cancel</span>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_120 cs_height_lg_80"></div>
    </section>
    <!-- End Profile Section -->

    @push('scripts')
        <script>
            const originalEmail = "{{ $user['email'] ?? '' }}";
            const originalPhone = "{{ $user['phone'] ?? '' }}";
            let deletedImages = [];
            let offers = @json($user['what_we_offer'] ?? []);

            // Preview profile image
            function previewImage(input) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('profilePreview').src = e.target.result;
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }

            // Preview multiple images
            function previewMultipleImages(input) {
                if (input.files) {
                    const preview = document.getElementById('venueImagesPreview');

                    Array.from(input.files).forEach(file => {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const div = document.createElement('div');
                            div.className = 'position-relative';
                            div.style.cssText = 'width: 120px; height: 120px;';
                            div.innerHTML = `
                        <img src="${e.target.result}" class="cs_radius_10" style="width: 100%; height: 100%; object-fit: cover;">
                        <span class="badge bg-success position-absolute" style="top: 5px; left: 5px;">New</span>
                    `;
                            preview.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            }

            // Mark image for deletion
            function markForDeletion(imageId) {
                if (confirm('Are you sure you want to delete this image?')) {
                    deletedImages.push(imageId);
                    document.getElementById('deleted_images').value = JSON.stringify(deletedImages);
                    event.target.closest('.position-relative').remove();
                }
            }

            // Add offer tag
            function addOffer() {
                const input = document.getElementById('offerInput');
                const value = input.value.trim();

                if (value && !offers.includes(value)) {
                    offers.push(value);
                    updateOfferTags();
                    document.getElementById('what_we_offer').value = JSON.stringify(offers);
                    input.value = '';
                }
            }

            // Remove offer tag
            function removeOffer(element) {
                const value = element.parentElement.textContent.trim();
                offers = offers.filter(o => o !== value);
                updateOfferTags();
                document.getElementById('what_we_offer').value = JSON.stringify(offers);
            }

            // Update offer tags display
            function updateOfferTags() {
                const container = document.getElementById('offerTags');
                container.innerHTML = offers.map(offer => `
            <span class="badge bg-primary" style="font-size: 14px; padding: 6px 12px;">
                ${offer}
                <i class="fa-solid fa-times ms-1" style="cursor: pointer;" onclick="removeOffer(this)"></i>
            </span>
        `).join('');
            }

            // Check if email or phone changed - show OTP field
            function checkOTPRequired() {
                const otpField = document.getElementById('otpField');
                const currentEmail = document.getElementById('email').value;
                const currentPhone = document.querySelector('input[name="phone"]').value;

                if (currentEmail !== originalEmail || currentPhone !== originalPhone) {
                    otpField.style.display = 'block';
                    document.getElementById('otp').required = true;
                } else {
                    otpField.style.display = 'none';
                    document.getElementById('otp').required = false;
                }
            }

            // Instagram handler formatting (remove @ symbols, keep only valid characters)
            function formatInstagramHandle(input) {
                let value = input.value.replace(/@/g, '');
                value = value.replace(/[^a-zA-Z0-9._]/g, '');
                input.value = value;
            }

            // Allow Enter key to add offer
            const offerInput = document.getElementById('offerInput');
            if (offerInput) {
                offerInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        addOffer();
                    }
                });
            }

            // Initialize on page load
            document.addEventListener('DOMContentLoaded', function() {
                // Email change listener
                const emailField = document.getElementById('email');
                if (emailField) {
                    emailField.addEventListener('change', checkOTPRequired);
                }

                // Phone change listener
                const phoneField = document.querySelector('input[name="phone"]');
                if (phoneField) {
                    phoneField.addEventListener('change', checkOTPRequired);
                }

                // Instagram handler formatting
                const instagramHandlers = document.querySelectorAll('[id^="instagram_handler"]');
                instagramHandlers.forEach(handler => {
                    handler.addEventListener('input', function() {
                        formatInstagramHandle(this);
                    });
                });

                // Wait for TomSelect to initialize
                setTimeout(() => {
                    initializeOccupationDropdowns();
                }, 500);
            });

            // Initialize occupation dropdowns
            function initializeOccupationDropdowns() {
                const mainOccupationSelect = document.getElementById('main_occupation');
                const subOccupationSelect = document.getElementById('sub_occupation');

                if (!mainOccupationSelect || !subOccupationSelect) {
                    console.log('Occupation dropdowns not found');
                    return;
                }

                // Check if TomSelect is initialized
                if (!mainOccupationSelect.tomselect || !subOccupationSelect.tomselect) {
                    console.log('TomSelect not initialized, retrying...');
                    setTimeout(initializeOccupationDropdowns, 200);
                    return;
                }

                const currentMainOccupation = "{{ $user['main_occupation'] ?? '' }}";
                const currentSubOccupation = "{{ $user['occupation'] ?? '' }}";

                console.log('Current Main Occupation:', currentMainOccupation);
                console.log('Current Sub Occupation:', currentSubOccupation);

                // Function to load sub-occupations via AJAX
                function loadSubOccupations(mainOccupationId, setCurrentValue = false) {
                    console.log('Loading sub-occupations for:', mainOccupationId);

                    // Clear sub-occupation options
                    subOccupationSelect.tomselect.clear();
                    subOccupationSelect.tomselect.clearOptions();
                    subOccupationSelect.tomselect.addOption({
                        value: '',
                        text: 'Select Sub Occupation'
                    });
                    subOccupationSelect.tomselect.disable();

                    if (!mainOccupationId) {
                        console.log('No main occupation ID provided');
                        return;
                    }

                    // Show loading state
                    subOccupationSelect.tomselect.addOption({
                        value: 'loading',
                        text: 'Loading...'
                    });
                    subOccupationSelect.tomselect.setValue('loading');

                    // Fetch sub-occupations from API
                    const baseUrl = document.querySelector('meta[name="app-url"]').content;
                    fetch(`${baseUrl}/api/sub-occupations/${mainOccupationId}`)
                        .then(response => response.json())
                        .then(data => {
                            console.log('API Response:', data);

                            // Clear loading state
                            subOccupationSelect.tomselect.clearOptions();
                            subOccupationSelect.tomselect.addOption({
                                value: '',
                                text: 'Select Sub Occupation'
                            });

                            if (data.success && data.data && data.data.length > 0) {
                                // Add sub-occupation options
                                data.data.forEach(subOcc => {
                                    if (subOcc._id && subOcc.name) {
                                        subOccupationSelect.tomselect.addOption({
                                            value: subOcc._id,
                                            text: subOcc.name
                                        });
                                        console.log('Added sub-occupation:', subOcc.name, subOcc._id);
                                    }
                                });

                                // Enable the dropdown
                                subOccupationSelect.tomselect.enable();

                                // Set current value if needed
                                if (setCurrentValue && currentSubOccupation) {
                                    console.log('Setting sub-occupation value to:', currentSubOccupation);
                                    setTimeout(() => {
                                        subOccupationSelect.tomselect.setValue(currentSubOccupation, false);
                                        console.log('Sub-occupation value set');
                                    }, 100);
                                }
                            } else {
                                console.log('No sub-occupations found in API response');
                                subOccupationSelect.tomselect.enable();
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching sub-occupations:', error);
                            subOccupationSelect.tomselect.clearOptions();
                            subOccupationSelect.tomselect.addOption({
                                value: '',
                                text: 'Error loading sub-occupations'
                            });
                            subOccupationSelect.tomselect.enable();
                        });
                }

                // Listen for main occupation changes
                mainOccupationSelect.tomselect.on('change', function(value) {
                    console.log('Main occupation changed to:', value);
                    loadSubOccupations(value, false);
                });

                // Load sub-occupations on page load if main occupation is selected
                if (currentMainOccupation) {
                    console.log('Loading initial sub-occupations...');

                    // Set the main occupation value first
                    mainOccupationSelect.tomselect.setValue(currentMainOccupation, true);

                    // Then load sub-occupations with the current value
                    setTimeout(() => {
                        loadSubOccupations(currentMainOccupation, true);
                    }, 200);
                }
            }
        </script>
    @endpush

    {{-- Temporary Debug: Remove after testing --}}
    @if (isset($user['user_type']) && $user['user_type'] === 'member')
        <script>
            console.log('User Main Occupation:', "{{ $user['main_occupation'] ?? 'none' }}");
            console.log('User Sub Occupation:', "{{ $user['occupation'] ?? 'none' }}");
            console.log('All Occupations:', @json($occupations));
        </script>
    @endif
@endsection
