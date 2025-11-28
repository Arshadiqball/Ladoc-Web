@php
    $content = $section['content'] ?? [];
    $padding = $content['padding'] ?? 'medium';
    $paddingMap = [
        'small' => 'py-3',
        'medium' => 'py-4',
        'large' => 'py-5'
    ];
    $paddingClass = $paddingMap[$padding] ?? 'py-4';
    $bgColor = $content['background_color'] ?? 'transparent';
    $textColor = $content['text_color'] ?? 'inherit';
    $alignment = $content['alignment'] ?? 'left';
@endphp

<section class="cs_text_section {{ $paddingClass }}"
         style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <div class="container">
        @if(isset($section['section_title']) && $section['section_title'])
            <h2 class="cs_section_heading text-center mb-4">{{ $section['section_title'] }}</h2>
        @endif

        @if(isset($section['section_subtitle']) && $section['section_subtitle'])
            <p class="cs_section_subtitle text-center mb-5">{{ $section['section_subtitle'] }}</p>
        @endif

        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="cs_text_content text-{{ $alignment }}">
                    {!! $content['text'] ?? '' !!}
                </div>

                @if(isset($content['cta_text']) && $content['cta_text'] && isset($content['cta_url']) && $content['cta_url'])
                    <div class="text-{{ $alignment }} mt-4">
                        <a href="{{ $content['cta_url'] }}"
                           class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20">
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
    .cs_text_section {
        line-height: 1.8;
    }

    .cs_section_heading {
        font-size: 36px;
        font-weight: 600;
        color: #fff;
    }

    .cs_section_subtitle {
        font-size: 18px;
        color: rgba(255, 255, 255, 0.8);
    }

    .cs_text_content {
        color: rgba(255, 255, 255, 0.9);
    }

    .cs_text_content h1,
    .cs_text_content h2,
    .cs_text_content h3,
    .cs_text_content h4,
    .cs_text_content h5,
    .cs_text_content h6 {
        color: #fff;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .cs_text_content h2 {
        font-size: 32px;
    }

    .cs_text_content h3 {
        font-size: 28px;
    }

    .cs_text_content p {
        margin-bottom: 20px;
    }

    .cs_text_content ul,
    .cs_text_content ol {
        margin-bottom: 20px;
        padding-left: 30px;
    }

    .cs_text_content ul li,
    .cs_text_content ol li {
        margin-bottom: 10px;
    }

    .cs_text_content a {
        color: #D4AF37;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .cs_text_content a:hover {
        color: #fff;
    }

    .cs_text_content strong {
        color: #D4AF37;
    }

    @media (max-width: 991px) {
        .cs_section_heading {
            font-size: 32px;
        }

        .cs_text_content h2 {
            font-size: 28px;
        }

        .cs_text_content h3 {
            font-size: 24px;
        }
    }

    @media (max-width: 767px) {
        .cs_section_heading {
            font-size: 28px;
        }

        .cs_text_content h2 {
            font-size: 24px;
        }

        .cs_text_content h3 {
            font-size: 20px;
        }
    }
</style>
@endpush
