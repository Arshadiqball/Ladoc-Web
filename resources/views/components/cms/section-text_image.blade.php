@php
    $content = $section['content'] ?? [];
    $layout = $content['layout'] ?? 'left';
    $padding = $content['padding'] ?? 'medium';
    $paddingMap = [
        'small' => 'py-3',
        'medium' => 'py-4',
        'large' => 'py-5'
    ];
    $paddingClass = $paddingMap[$padding] ?? 'py-4';
    $images = $content['images'] ?? [];
    $hasImages = count($images) > 0;
    $bgColor = $content['background_color'] ?? 'transparent';
    $textColor = $content['text_color'] ?? 'inherit';
@endphp

<section class="cs_text_image_section {{ $paddingClass }}"
         style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
    <div class="container">
        @if(isset($section['section_title']) && $section['section_title'])
            <h2 class="cs_section_heading text-center mb-5">{{ $section['section_title'] }}</h2>
        @endif

        <div class="row align-items-center {{ $layout === 'right' ? 'flex-row-reverse' : '' }}">
            <div class="col-lg-{{ $hasImages ? '6' : '12' }}">
                <div class="cs_section_content">
                    {!! $content['text'] ?? '' !!}

                    @if(isset($content['cta_text']) && $content['cta_text'] && isset($content['cta_url']) && $content['cta_url'])
                        <div class="mt-4">
                            <a href="{{ $content['cta_url'] }}"
                               class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20">
                                <span>{{ $content['cta_text'] }}</span>
                                <span class="cs_btn_arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            @if($hasImages)
                <div class="col-lg-6">
                    <div class="cs_section_images">
                        @foreach($images as $image)
                            <img src="{{ $image }}"
                                 alt="{{ $section['section_title'] ?? '' }}"
                                 class="img-fluid rounded mb-3">
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

@push('styles')
<style>
    .cs_text_image_section h2 {
        font-size: 32px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .cs_section_content {
        line-height: 1.8;
    }

    .cs_section_content h2 {
        font-size: 28px;
        margin-bottom: 15px;
    }

    .cs_section_content p {
        margin-bottom: 15px;
    }
</style>
@endpush
