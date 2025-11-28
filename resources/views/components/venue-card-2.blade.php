{{-- resources/views/components/venue-card-2.blade.php --}}
@props(['venue'])

<div class="cs_card cs_style_1">
    <a href="{{ route('venues.show', $venue->slug) }}"
       aria-label="View property details link"
       class="cs_card_thumbnail cs_radius_20 cs_mb_17 position-relative">
        <img src="{{ $venue->featured_image ? asset('storage/' . $venue->featured_image) : asset('assets/img/Friday_Shuffle_1500x1500-min.webp') }}"
             class="cs_card_img_front"
             alt="{{ $venue->name }}">
        <img src="{{ $venue->hover_image ? asset('storage/' . $venue->hover_image) : asset('assets/img/45091310_1906299909488627_5520962979043999744_o-Cropped-1280x670.jpg') }}"
             class="cs_card_img_back"
             alt="{{ $venue->name }}">

        {{-- Venue Logo Badge --}}
        @if($venue->logo)
            <span style="width: 50px; height: 50px;"
                  class="cs_property_price cs_primary_bg cs_fs_20 cs_white_color cs_semibold cs_primary_font cs_radius_10 position-absolute">
                <img src="{{ asset('storage/' . $venue->logo) }}"
                     alt="{{ $venue->name }}"
                     style="width: 100%; height: 100%; object-fit: contain;">
            </span>
        @endif
    </a>

    <div class="cs_card_content">
        <hr class="cs_mb_17 mt-0">

        {{-- Venue Name --}}
        <h3 class="cs_property_title cs_fs_25 cs_mb_10">
            <a href="{{ route('venues.show', $venue->slug) }}"
               aria-label="View property details link">
                {{ $venue->name }}
            </a>
        </h3>

        {{-- Venue Info --}}
        <div class="cs_property_info">
            <div class="cs_property_info_text">
                <div class="cs_property_location_text">
                    <span>
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.001 19.9992L9.4143 19.5033C7.5793 17.9508 1.5918 12.5633 1.5918 8.40917C1.5918 3.7725 5.3643 0 10.001 0C14.6376 0 18.4101 3.7725 18.4101 8.40917C18.4101 12.5633 12.4226 17.9508 10.5876 19.5033L10.001 19.9992ZM10.001 0.833333C5.82346 0.833333 2.42513 4.23167 2.42513 8.40917C2.42513 12.3025 8.69513 17.8033 9.9518 18.8675L10.001 18.9092L10.0501 18.8675C11.3068 17.8042 17.5768 12.3025 17.5768 8.40917C17.5768 4.23167 14.1785 0.833333 10.001 0.833333Z" fill="currentColor"/>
                            <path d="M9.99935 11.6667C8.16102 11.6667 6.66602 10.1717 6.66602 8.33333C6.66602 6.495 8.16102 5 9.99935 5C11.8377 5 13.3327 6.495 13.3327 8.33333C13.3327 10.1717 11.8377 11.6667 9.99935 11.6667ZM9.99935 5.83333C8.62102 5.83333 7.49935 6.955 7.49935 8.33333C7.49935 9.71167 8.62102 10.8333 9.99935 10.8333C11.3777 10.8333 12.4993 9.71167 12.4993 8.33333C12.4993 6.955 11.3777 5.83333 9.99935 5.83333Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <p class="mb-0">
                        {{ $venue->location ?? '217 Horizon Heights' }}
                    </p>
                </div>
            </div>
            <div class="cs_property_view_btn">
                <a href="{{ route('venues.show', $venue->slug) }}"
                   aria-label="View property details link"
                   class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_medium cs_primary_font cs_radius_20">
                    <span>View Details</span>
                </a>
            </div>
        </div>
    </div>
</div>
