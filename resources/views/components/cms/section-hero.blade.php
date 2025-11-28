@php
    $content = $section['content'] ?? [];
    $padding = $content['padding'] ?? 'medium';
    $paddingMap = [
        'small' => 'py-3',
        'medium' => 'py-5',
        'large' => 'py-6'
    ];
    $paddingClass = $paddingMap[$padding] ?? 'py-5';
    $bgColor = $content['background_color'] ?? '#1D1D26';
    $textColor = $content['text_color'] ?? '#FFFFFF';
    $alignment = $content['alignment'] ?? 'center';
    $images = $content['images'] ?? [];
@endphp

<section class="cs_hero_section {{ $paddingClass }}"
         style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <div class="container">
        <div class="row">
            <div class="col-12 text-{{ $alignment }}">
                @if(isset($section['section_title']) && $section['section_title'])
                    <h2 class="cs_section_heading mb-3">{{ $section['section_title'] }}</h2>
                @endif

                @if(isset($section['section_subtitle']) && $section['section_subtitle'])
                    <p class="cs_section_subtitle mb-4">{{ $section['section_subtitle'] }}</p>
                @endif

                {!! $content['text'] ?? '' !!}

                @if(isset($content['cta_text']) && $content['cta_text'] && isset($content['cta_url']) && $content['cta_url'])
                    <div class="mt-4">
                        <a href="{{ $content['cta_url'] }}"
                           class="cs_btn cs_style_1 {{ $content['cta_style'] === 'secondary' ? 'cs_secondary_bg' : 'cs_primary_bg' }} cs_white_color cs_radius_20">
                            <span>{{ $content['cta_text'] }}</span>
                            <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .cs_hero_section h1 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .cs_hero_section p {
        font-size: 18px;
        opacity: 0.9;
    }

    @media (max-width: 768px) {
        .cs_hero_section h1 {
            font-size: 32px;
        }
    }
</style>
@endpush
