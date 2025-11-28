@php
    $content = $section['content'] ?? [];
    $padding = $content['padding'] ?? 'medium';
    $paddingMap = ['small' => 'py-3', 'medium' => 'py-4', 'large' => 'py-5'];
    $paddingClass = $paddingMap[$padding] ?? 'py-4';
@endphp

<section class="cs_default_section {{ $paddingClass }}">
    <div class="container">
        @if(isset($section['section_title']) && $section['section_title'])
            <h2 class="cs_section_heading text-center mb-4">{{ $section['section_title'] }}</h2>
        @endif

        @if(isset($section['section_subtitle']) && $section['section_subtitle'])
            <p class="text-center mb-5">{{ $section['section_subtitle'] }}</p>
        @endif

        <div class="row">
            <div class="col-12">
                {!! $content['text'] ?? '' !!}
            </div>
        </div>
    </div>
</section>
