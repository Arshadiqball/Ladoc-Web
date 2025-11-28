@php
    $content = $section['content'] ?? [];
    $videoUrl = $content['video_url'] ?? '';
    $videoType = $content['video_type'] ?? 'youtube';
    $padding = $content['padding'] ?? 'medium';
    $paddingMap = ['small' => 'py-3', 'medium' => 'py-4', 'large' => 'py-5'];
    $paddingClass = $paddingMap[$padding] ?? 'py-4';
@endphp

<section class="cs_video_section {{ $paddingClass }}">
    <div class="container">
        @if(isset($section['section_title']))
            <h2 class="cs_section_heading text-center mb-5">{{ $section['section_title'] }}</h2>
        @endif

        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="cs_video_wrapper cs_radius_20">
                    @if($videoUrl)
                        <iframe src="{{ $videoUrl }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                                class="w-100"></iframe>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
