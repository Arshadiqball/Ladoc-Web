{{-- resources/views/pages/about.blade.php --}}
@extends('layouts.app')

@section('title', 'About Us - La Dolce Vita')
@section('meta_description', 'Learn more about La Dolce Vita and our mission to bring the best events and venues in Dubai')

@section('content')
    {{-- Page Header --}}
    <section class="cs_page_header cs_primary_bg cs_bg_filed" data-src="{{ asset('assets/img/Day2-0342.jpg') }}">
        <div class="container">
            <div class="cs_page_header_in">
                <h1 class="cs_page_header_title cs_fs_61 gold-text" data-aos="fade-down">
                    About La Dolce Vita
                </h1>
                <p class="cs_fs_18 cs_white_color">Discover your next unforgettable experience</p>
            </div>
        </div>
    </section>

    {{-- About Content --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="{{ asset('assets/img/Day2-0342.jpg') }}"
                         alt="About La Dolce Vita"
                         class="w-100 cs_radius_20">
                </div>
                <div class="col-lg-6">
                    <h2 class="cs_fs_49 cs_semibold gold-text mb-4" data-aos="fade-down">
                        Living the Sweet Life
                    </h2>
                    <p class="cs_fs_18 mb-3">
                        La Dolce Vita is Dubai's premier platform for discovering and experiencing the finest venues and events.
                        We connect you with unforgettable moments at the most exceptional locations across the city.
                    </p>
                    <p class="cs_fs_18 mb-3">
                        From intimate gatherings to grand celebrations, we curate experiences that reflect the vibrant
                        spirit of Dubai's lifestyle and entertainment scene.
                    </p>
                    <p class="cs_fs_18">
                        Our mission is simple: to help you live the life you deserve, filled with extraordinary moments
                        at remarkable venues.
                    </p>
                </div>
            </div>
        </div>
        <div class="cs_height_80"></div>
    </section>

    {{-- Features Section --}}
    <section class="cs_gray2_bg">
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="cs_fs_49 cs_semibold gold-text mb-3" data-aos="fade-down">
                    Why Choose Us
                </h2>
                <p class="cs_fs_18">Experience the difference with La Dolce Vita</p>
            </div>
            <div class="row cs_gap_y_30">
                <div class="col-lg-4">
                    <div class="cs_feature_card cs_white_bg cs_radius_20 p-4 text-center">
                        <div class="cs_feature_icon cs_primary_bg cs_white_color cs_radius_10 mb-3 mx-auto"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-star cs_fs_31"></i>
                        </div>
                        <h3 class="cs_fs_25 cs_semibold mb-3">Curated Selection</h3>
                        <p>Only the finest venues and events make it to our platform, ensuring quality every time.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cs_feature_card cs_white_bg cs_radius_20 p-4 text-center">
                        <div class="cs_feature_icon cs_primary_bg cs_white_color cs_radius_10 mb-3 mx-auto"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-clock cs_fs_31"></i>
                        </div>
                        <h3 class="cs_fs_25 cs_semibold mb-3">Real-Time Updates</h3>
                        <p>Stay informed with the latest events and availability across all venues.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cs_feature_card cs_white_bg cs_radius_20 p-4 text-center">
                        <div class="cs_feature_icon cs_primary_bg cs_white_color cs_radius_10 mb-3 mx-auto"
                             style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <i class="fa-solid fa-headset cs_fs_31"></i>
                        </div>
                        <h3 class="cs_fs_25 cs_semibold mb-3">24/7 Support</h3>
                        <p>Our dedicated team is always here to help you plan the perfect experience.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection
