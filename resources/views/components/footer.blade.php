{{-- resources/views/components/footer.blade.php --}}
<footer class="cs_footer cs_style_1 cs_primary_bg cs_bg_filed" data-src="{{ asset('assets/img/footer-bg-1.svg') }}">
    <div class="container">
        <div class="cs_footer_main">
            <div class="row cs_gap_y_30">
                {{-- Logo & Newsletter Section --}}
                <div class="col-xl-5 col-lg-4">
                    <div class="cs_footer_widget cs_text_widget">
                        <div class="cs_logo" data-aos="zoom-in">
                            <img src="{{ asset('assets/img/logo.png') }}" alt="{{ config('app.name') }}">
                        </div>
                        <div class="cs_newsletter cs_style_1">
                            <h3 class="cs_newsletter_heading cs_fs_20 cs_semibold cs_white_color cs_mb_37 cs_mb_lg_20">
                                Subscribe Our Newsletter for Update:
                            </h3>
                            <form action="{{ route('newsletter.subscribe') }}" method="POST"
                                class="cs_newsletter_form cs_style_1 position-relative">
                                @csrf
                                <input type="email" name="email" placeholder="Enter Email Address"
                                    autocomplete="email" required>
                                <button type="submit" class="cs_send_icon cs_white_color position-absolute">
                                    <i class="fa-regular fa-paper-plane"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>



                {{-- Quick Links --}}
                <div class="col-xl-4 col-lg-4 col-6">
                    <div class="cs_footer_widget cs_menu_widget">
                        <h3 class="cs_footer_widget_title cs_fs_20 cs_semibold cs_white_color cs_mb_17">
                            Quick Links
                        </h3>
                        <ul class="cs_footer_menu cs_gray_color cs_mp_0">
                            <li><a href="{{ route('about') }}" aria-label="About Us">About Us</a></li>
                            <li><a href="{{ route('contact-us') }}" aria-label="Contact Us">Contact Us</a></li>
                            <li><a href="{{ route('faqs') }}" aria-label="FAQs">FAQ's</a></li>
                            <li><a href="{{ route('privacy') }}" aria-label="Privacy Policy">Privacy Policy</a></li>
                            <li><a href="{{ route('terms') }}" aria-label="Terms & Conditions">Terms & Conditions</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-xl-3 col-lg-4">
                    <div class="cs_footer_widget cs_contact_widget">
                        <h3 class="cs_footer_widget_title cs_fs_20 cs_semibold cs_white_color cs_mb_17">
                            Contact Us
                        </h3>
                        <ul class="cs_contact_list cs_gray_color cs_mp_0">
                            <li>
                                <span class="cs_contact_icon cs_center cs_radius_100 cs_white_color">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10.001 19.9992L9.4143 19.5033C7.5793 17.9508 1.5918 12.5633 1.5918 8.40917C1.5918 3.7725 5.3643 0 10.001 0C14.6376 0 18.4101 3.7725 18.4101 8.40917C18.4101 12.5633 12.4226 17.9508 10.5876 19.5033L10.001 19.9992ZM10.001 0.833333C5.82346 0.833333 2.42513 4.23167 2.42513 8.40917C2.42513 12.3025 8.69513 17.8033 9.9518 18.8675L10.001 18.9092L10.0501 18.8675C11.3068 17.8042 17.5768 12.3025 17.5768 8.40917C17.5768 4.23167 14.1785 0.833333 10.001 0.833333Z"
                                            fill="currentColor" />
                                        <path
                                            d="M9.99935 11.6667C8.16102 11.6667 6.66602 10.1717 6.66602 8.33333C6.66602 6.495 8.16102 5 9.99935 5C11.8377 5 13.3327 6.495 13.3327 8.33333C13.3327 10.1717 11.8377 11.6667 9.99935 11.6667ZM9.99935 5.83333C8.62102 5.83333 7.49935 6.955 7.49935 8.33333C7.49935 9.71167 8.62102 10.8333 9.99935 10.8333C11.3777 10.8333 12.4993 9.71167 12.4993 8.33333C12.4993 6.955 11.3777 5.83333 9.99935 5.83333Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <p class="mb-0">{{ $contactInfo['address'] ?? '123 Sheikh Zayed Road, Business Bay, Dubai' }}</p>
                            </li>
                            <li>
                                <span class="cs_contact_icon cs_center cs_white_color cs_radius_100">
                                    <svg width="17" height="15" viewBox="0 0 17 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M15.4168 1.6642C15.3772 1.55157 15.2837 1.46657 15.1668 1.43753C15.0407 1.40707 12.0473 0.68457 8.50065 0.68457C5.01778 0.68457 1.96415 1.40636 1.83594 1.43753C1.71836 1.46586 1.62344 1.55228 1.58378 1.66632C1.54836 1.76974 0.708984 4.2404 0.708984 7.50015C0.708984 10.7599 1.54836 13.2299 1.58378 13.334C1.62344 13.4487 1.71907 13.5352 1.83736 13.5635C1.86923 13.5713 5.08082 14.3157 8.49994 14.3157C12.0388 14.3157 15.0393 13.5932 15.1654 13.5628C15.2822 13.5337 15.3772 13.4487 15.4161 13.3347C15.4515 13.232 16.2909 10.7804 16.2909 7.50015C16.2909 4.19224 15.4508 1.7662 15.4154 1.6642H15.4168ZM8.50065 1.3929C11.4601 1.3929 14.0922 1.92415 14.8069 2.08282C14.8735 2.29886 14.989 2.69836 15.1101 3.24095C14.8374 3.53845 13.6821 4.76528 11.9779 6.08349C10.5945 7.15307 9.01348 8.07674 8.50065 8.36928C7.98711 8.07745 6.40611 7.15378 5.02344 6.08349C3.32628 4.77095 2.17311 3.54907 1.89403 3.24449C2.01444 2.70261 2.12848 2.30099 2.19436 2.08282C2.92111 1.92557 5.59153 1.3929 8.49994 1.3929H8.50065ZM14.8062 12.9182C14.088 13.0762 11.453 13.6074 8.50065 13.6074C5.64182 13.6074 2.93032 13.0733 2.19436 12.9161C2.00311 12.2885 1.41732 10.1437 1.41732 7.50015C1.41732 6.20745 1.55828 5.03232 1.72403 4.0959C2.25244 4.6399 3.24836 5.60607 4.58994 6.64307C6.30482 7.96978 8.24848 9.04007 8.33065 9.08469C8.38378 9.11374 8.44186 9.12861 8.50065 9.12861C8.55944 9.12861 8.61823 9.11374 8.67065 9.08469C8.75282 9.04007 10.6958 7.96978 12.4107 6.64307C13.7551 5.60324 14.7524 4.63565 15.2801 4.09236C15.4444 5.0224 15.5833 6.19399 15.5833 7.50015C15.5833 10.1564 14.9961 12.2949 14.8055 12.9182H14.8062Z"
                                            fill="currentColor"></path>
                                    </svg>
                                </span>
                                <a href="mailto:{{ $contactInfo['email'] ?? 'info@ladolcevitaentertainment.com' }}"
                                    aria-label="Send Email link">{{ $contactInfo['email'] ?? 'info@ladolcevitaentertainment.com' }}</a>
                            </li>
                            <li>
                                <span class="cs_contact_icon cs_center cs_white_color cs_radius_100">
                                    <svg width="17" height="15" viewBox="0 0 17 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.6458 7.79167C16.4503 7.79167 16.2917 7.633 16.2917 7.4375C16.2917 3.72725 13.2727 0.708333 9.5625 0.708333C9.367 0.708333 9.20833 0.549667 9.20833 0.354167C9.20833 0.158667 9.367 0 9.5625 0C13.6637 0 17 3.33625 17 7.4375C17 7.633 16.8413 7.79167 16.6458 7.79167ZM14.1667 7.4375C14.1667 4.89883 12.1012 2.83333 9.5625 2.83333C9.367 2.83333 9.20833 2.992 9.20833 3.1875C9.20833 3.383 9.367 3.54167 9.5625 3.54167C11.7109 3.54167 13.4583 5.28912 13.4583 7.4375C13.4583 7.633 13.617 7.79167 13.8125 7.79167C14.008 7.79167 14.1667 7.633 14.1667 7.4375ZM15.7491 15.7753L16.4418 14.9784C16.8017 14.6186 17 14.1397 17 13.6312C17 13.1226 16.8017 12.643 16.4071 12.2535L14.6745 10.9267C13.9322 10.1844 12.7245 10.1837 11.9807 10.9246L10.8956 11.9829C8.28892 10.9211 6.16533 8.79537 5.02067 6.10158L6.07467 5.02138C6.81771 4.27833 6.81771 3.06921 6.10512 2.36087L4.7175 0.559583C3.99712 -0.160792 2.72496 -0.143792 2.04 0.543292L1.20842 1.26863C0.428542 2.04425 0 3.09754 0 4.233C0 9.72187 7.27812 17 12.767 17C13.9025 17 14.955 16.5715 15.7491 15.7753Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <a href="tel:{{ $contactInfo['phone'] ?? '+971-2508750' }}"
                                    aria-label="Make a call link">{{ $contactInfo['phone'] ?? '+971-2508750' }}</a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>

        {{-- Copyright --}}
        <div class="cs_footer_bottom cs_gray_color">
            <div class="cs_footer_text">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All Rights Reserved.
            </div>
        </div>
    </div>
</footer>
