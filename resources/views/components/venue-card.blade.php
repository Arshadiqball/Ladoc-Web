{{-- resources/views/components/venue-card.blade.php --}}
@props(['venue'])

<a href="{{ route('venues.show', $venue->slug) }}"
   aria-label="Click to view venue"
   class="cs_card cs_style_2 cs_radius_20 position-relative">
    <div class="cs_card_overlay position-absolute"></div>
    <img src="{{ $venue->image }}" alt="{{ $venue->name }}">
    <div class="cs_card_text position-absolute z-1">
        <h3 class="cs_fs_25 cs_semibold cs_white_color mb-0">{{ $venue->name }}</h3>
        <p class="cs_white_color mb-0">{{ $venue->events_count }} Events</p>
    </div>
</a>
