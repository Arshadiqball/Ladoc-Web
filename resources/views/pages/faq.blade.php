{{-- resources/views/pages/faq.blade.php --}}
@extends('layouts.app')

@section('title', 'FAQ - La Dolce Vita')
@section('meta_description', 'Frequently asked questions about La Dolce Vita venues and events')

@section('content')
    {{-- Page Header --}}
    <section class="cs_page_header cs_primary_bg cs_bg_filed" data-src="{{ asset('assets/img/Day2-0342.jpg') }}">
        <div class="container">
            <div class="cs_page_header_in">
                <h1 class="cs_page_header_title cs_fs_61 gold-text" data-aos="fade-down">
                    Frequently Asked Questions
                </h1>
                <p class="cs_fs_18 cs_white_color">Find answers to common questions</p>
            </div>
        </div>
    </section>

    {{-- FAQ Section --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cs_faq_wrapper">
                        <div class="accordion" id="faqAccordion">
                            {{-- FAQ Item 1 --}}
                            <div class="accordion-item cs_white_bg cs_radius_10 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button cs_fs_20 cs_semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq1">
                                        How do I book an event?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Simply browse our events, select the one you're interested in, and click the "Book Now" button.
                                        You'll need to create an account or log in to complete your booking.
                                    </div>
                                </div>
                            </div>

                            {{-- FAQ Item 2 --}}
                            <div class="accordion-item cs_white_bg cs_radius_10 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed cs_fs_20 cs_semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq2">
                                        Can I cancel my booking?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Cancellation policies vary by venue and event. Please check the specific event details for
                                        cancellation terms. Most bookings can be cancelled up to 24 hours before the event.
                                    </div>
                                </div>
                            </div>

                            {{-- FAQ Item 3 --}}
                            <div class="accordion-item cs_white_bg cs_radius_10 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed cs_fs_20 cs_semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq3">
                                        What payment methods do you accept?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        We accept all major credit cards (Visa, Mastercard, American Express), debit cards,
                                        and various digital payment methods including Apple Pay and Google Pay.
                                    </div>
                                </div>
                            </div>

                            {{-- FAQ Item 4 --}}
                            <div class="accordion-item cs_white_bg cs_radius_10 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed cs_fs_20 cs_semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq4">
                                        Do I need to create an account?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Yes, creating an account allows you to book events, manage your bookings, save favorite venues,
                                        and receive personalized recommendations and exclusive offers.
                                    </div>
                                </div>
                            </div>

                            {{-- FAQ Item 5 --}}
                            <div class="accordion-item cs_white_bg cs_radius_10 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed cs_fs_20 cs_semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq5">
                                        Are there age restrictions for events?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Age restrictions vary by event and venue. This information is clearly displayed on each
                                        event page. Most venues require guests to be 21+ for evening events.
                                    </div>
                                </div>
                            </div>

                            {{-- FAQ Item 6 --}}
                            <div class="accordion-item cs_white_bg cs_radius_10 mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed cs_fs_20 cs_semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#faq6">
                                        How do I become a member?
                                    </button>
                                </h2>
                                <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Click on "Join with Us" in the navigation menu and select your member type
                                        (Guest, Singer, Dancer, or Influencer). Fill out the registration form to create your account.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Still Have Questions --}}
                    <div class="cs_height_60"></div>
                    <div class="text-center cs_white_bg cs_radius_20 p-5">
                        <h3 class="cs_fs_31 cs_semibold mb-3">Still Have Questions?</h3>
                        <p class="mb-4">Can't find the answer you're looking for? Get in touch with our support team.</p>
                        <a href="{{ route('contact') }}"
                           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20">
                            <span>Contact Us</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection
