{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')

@section('title', 'Member Registration - La Dolce Vita')

@section('content')
    <!-- Start Register Form Section -->
    <div class="cs_contact cs_style_1">
        <div class="container">
            <div class="row cs_gap_y_40">
                <div class="col-xl-6 col-lg-6 offset-xl-1 order-lg-2">
                    <div class="cs_contact_map h-100 pt-0">
                        <img src="{{ asset('assets/img/hero-bg-7.jpg') }}" alt="Apartment image">
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="cs_height_100 cs_height_lg_0"></div>
                    <div class="cs_contact_form_wrapper cs_gray2_bg cs_radius_20">
                        <h3 class="cs_contact_form_heading cs_fs_39 cs_semibold cs_mb_30 gold-text" data-aos="fade-down">
                            Create your account</h3>

                        @if ($errors->any())
                            <div class="alert alert-danger cs_mb_20">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success cs_mb_20">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('member.register.authentication') }}" method="POST"
                            class="cs_contact_form cs_type_1 row cs_gap_y_24 cs_mb_30">
                            @csrf
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10" type="text" name="name"
                                        placeholder="Your name" autocomplete="given-name" value="{{ old('name') }}"
                                        required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10" type="email" name="email"
                                        placeholder="Your email" autocomplete="email" value="{{ old('email') }}" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10" type="number" name="phone"
                                        placeholder="Phone number" value="{{ old('phone') }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <select class="tom_select cs_country" name="member_type">
                                        <option disabled {{ old('member_type') ? '' : 'selected' }}>I am a</option>
                                        <option value="guest" {{ old('member_type') == 'guest' ? 'selected' : '' }}>Guest
                                        </option>
                                        <option value="singer" {{ old('member_type') == 'singer' ? 'selected' : '' }}>Singer
                                        </option>
                                        <option value="dancer" {{ old('member_type') == 'dancer' ? 'selected' : '' }}>
                                            Dancer</option>
                                        <option value="influencer"
                                            {{ old('member_type') == 'influencer' ? 'selected' : '' }}>Influencer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <select class="tom_select cs_country" name="country">
                                        <option disabled {{ old('country') ? '' : 'selected' }}>Country</option>
                                        <option value="usa" {{ old('country') == 'usa' ? 'selected' : '' }}>United
                                            States</option>
                                        <option value="australia" {{ old('country') == 'australia' ? 'selected' : '' }}>
                                            Australia</option>
                                        <option value="afganisthan"
                                            {{ old('country') == 'afganisthan' ? 'selected' : '' }}>Afganisthan</option>
                                        <option value="england" {{ old('country') == 'england' ? 'selected' : '' }}>England
                                        </option>
                                        <option value="france" {{ old('country') == 'france' ? 'selected' : '' }}>France
                                        </option>
                                        <option value="germany" {{ old('country') == 'germany' ? 'selected' : '' }}>Germany
                                        </option>
                                        <option value="netherlands"
                                            {{ old('country') == 'netherlands' ? 'selected' : '' }}>Netherlands</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10" type="text" name="address"
                                        placeholder="Address" value="{{ old('address') }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10" type="password" name="password"
                                        placeholder="Password" autocomplete="new-password" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <input class="cs_form_field cs_radius_10" type="password" name="password_confirmation"
                                        placeholder="Confirm Password" autocomplete="new-password" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_custom_checkbox">
                                    <input type="checkbox" name="terms" id="terms"
                                        {{ old('terms') ? 'checked' : '' }} required>
                                    <label for="terms">I agree with the Terms & Conditions</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="cs_input_wrapper">
                                    <button type="submit"
                                        class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10"
                                        data-aos="fade-up">
                                        <span>Register</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                        <p class="cs_or_login cs_center cs_mb_24"><span>Or signup with</span></p>
                        <div class="cs_social_btns cs_style_2 cs_mb_24">
                            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#"><i class="fa-brands fa-google"></i></a>
                        </div>
                        <p class="cs_primary_font mb-0">
                            Already have an account? <a href="{{ route('member.login') }}"
                                class="cs_text_btn cs_style_1 cs_primary_color cs_medium">Login Now</a>
                        </p>
                    </div>
                    <div class="cs_height_100 cs_height_lg_80"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Register Form Section -->
@endsection
