@php
    $content = $section['content'] ?? [];
    $cards = $content['cards'] ?? [];
    $padding = $content['padding'] ?? 'medium';
    $paddingMap = ['small' => 'py-3', 'medium' => 'py-4', 'large' => 'py-5'];
    $paddingClass = $paddingMap[$padding] ?? 'py-4';
@endphp

<section class="cs_cards_section {{ $paddingClass }}">
    <div class="container">
        @if(isset($section['section_title']))
            <h2 class="cs_section_heading text-center mb-5">{{ $section['section_title'] }}</h2>
        @endif

        <div class="row cs_gap_y_30">
            @foreach($cards as $card)
                <div class="col-lg-4 col-md-6">
                    <div class="cs_card_item cs_radius_20">
                        @if(isset($card['image']))
                            <img src="{{ $card['image'] }}" alt="{{ $card['title'] ?? '' }}" class="cs_card_image">
                        @endif
                        <div class="cs_card_content">
                            @if(isset($card['title']))
                                <h3 class="cs_card_title">{{ $card['title'] }}</h3>
                            @endif
                            @if(isset($card['description']))
                                <p class="cs_card_description">{{ $card['description'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
