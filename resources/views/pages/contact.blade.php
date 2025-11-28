{{-- resources/views/pages/contact.blade.php --}}
@extends('layouts.app')

@section('title', 'Contact Us - La Dolce Vita')
@section('meta_description', 'Get in touch with La Dolce Vita. We are here to help you plan your perfect event')

@section('content')
    {{-- Page Header --}}
    <section class="cs_page_header cs_primary_bg cs_bg_filed" data-src="{{ asset('assets/img/Day2-0342.jpg') }}">
        <div class="container">
            <div class="cs_page_header_in">
                <h1 class="cs_page_header_title cs_fs_61 gold-text" data-aos="fade-down">
                    Contact Us
                </h1>
                <p class="cs_fs_18 cs_white_color">We'd love to hear from you</p>
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row">
                {{-- Contact Form --}}
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="cs_contact_form cs_white_bg cs_radius_20 p-4 p-lg-5">
                        <h2 class="cs_fs_31 cs_semibold mb-4">Send Us a Message</h2>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label cs_fs_16 cs_semibold">Full Name</label>
                                    <input type="text"
                                           class="form-control cs_form_field cs_radius_10"
                                           id="name"
                                           name="name"
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label cs_fs_16 cs_semibold">Email Address</label>
                                    <input type="email"
                                           class="form-control cs_form_field cs_radius_10"
                                           id="email"
                                           name="email"
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label cs_fs_16 cs_semibold">Phone Number</label>
                                    <input type="tel"
                                           class="form-control cs_form_field cs_radius_10"
                                           id="phone"
                                           name="phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="subject" class="form-label cs_fs_16 cs_semibold">Subject</label>
                                    <input type="text"
                                           class="form-control cs_form_field cs_radius_10"
                                           id="subject"
                                           name="subject"
                                           required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="message" class="form-label cs_fs_16 cs_semibold">Message</label>
                                    <textarea class="form-control cs_form_field cs_radius_10"
                                              id="message"
                                              name="message"
                                              rows="6"
                                              required></textarea>
                                </div>
                            </div>
                            <button type="submit"
                                    class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20">
                                <span>Send Message</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Contact Info --}}
                <div class="col-lg-4">
                    <div class="cs_contact_info cs_white_bg cs_radius_20 p-4">
                        <h3 class="cs_fs_25 cs_semibold mb-4">Contact Information</h3>

                        <div class="cs_contact_item mb-4">
                            <div class="cs_contact_icon cs_primary_color mb-2">
                                <i class="fa-solid fa-location-dot cs_fs_20"></i>
                            </div>
                            <h4 class="cs_fs_18 cs_semibold mb-1">Address</h4>
                            <p class="mb-0">{{ config('contact.address') }}</p>
                        </div>

                        <div class="cs_contact_item mb-4">
                            <div class="cs_contact_icon cs_primary_color mb-2">
                                <i class="fa-solid fa-phone cs_fs_20"></i>
                            </div>
                            <h4 class="cs_fs_18 cs_semibold mb-1">Phone</h4>
                            <p class="mb-0">
                                <a href="tel:{{ config('contact.phone') }}">{{ config('contact.phone') }}</a>
                            </p>
                        </div>

                        <div class="cs_contact_item mb-4">
                            <div class="cs_contact_icon cs_primary_color mb-2">
                                <i class="fa-solid fa-envelope cs_fs_20"></i>
                            </div>
                            <h4 class="cs_fs_18 cs_semibold mb-1">Email</h4>
                            <p class="mb-0">
                                <a href="mailto:{{ config('contact.email') }}">{{ config('contact.email') }}</a>
                            </p>
                        </div>

                        <div class="cs_contact_item">
                            <h4 class="cs_fs_18 cs_semibold mb-3">Follow Us</h4>
                            <div class="cs_social_btns d-flex gap-2">
                                <a href="{{ config('contact.social.facebook') }}"
                                   class="cs_social_btn cs_primary_bg cs_white_color cs_center cs_radius_10"
                                   style="width: 40px; height: 40px;">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="{{ config('contact.social.instagram') }}"
                                   class="cs_social_btn cs_primary_bg cs_white_color cs_center cs_radius_10"
                                   style="width: 40px; height: 40px;">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a href="{{ config('contact.social.twitter') }}"
                                   class="cs_social_btn cs_primary_bg cs_white_color cs_center cs_radius_10"
                                   style="width: 40px; height: 40px;">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="{{ config('contact.social.linkedin') }}"
                                   class="cs_social_btn cs_primary_bg cs_white_color cs_center cs_radius_10"
                                   style="width: 40px; height: 40px;">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection
