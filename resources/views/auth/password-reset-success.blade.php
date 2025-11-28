@extends('layouts.guest')

@section('title', 'Password Reset Successful - La Dolce Vita')

@section('content')
    <section class="cs_height_150 cs_height_lg_80"></section>

    <section class="">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="cs_auth_card cs_gray2_bg cs_radius_20 cs_type_1 text-center">
                        {{-- Success Icon --}}
                        <div class="cs_success_icon cs_center mx-auto cs_mb_30">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>

                        {{-- Header --}}
                        <div class="text-center cs_mb_30">
                            <h2 class="cs_fs_39 cs_semibold cs_mb_15">Successfully</h2>
                            <div class="cs_heading_line mx-auto cs_mb_15"></div>
                            <p class="cs_fs_16 text-muted">
                                Your password has been reset successfully
                            </p>
                        </div>

                        {{-- Login Button --}}
                        <a href="{{ route('member.login') }}"
                           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_10 w-100 cs_fs_18">
                            <span>Ok</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cs_height_150 cs_height_lg_80"></section>

    @push('styles')
        <style>
            .cs_success_icon {
                width: 100px;
                height: 100px;
                border-radius: 50%;
                background: rgba(212, 175, 55, 0.1);
            }

            .cs_success_icon i {
                font-size: 60px;
                color: #D4AF37;
            }
        </style>
    @endpush
@endsection
