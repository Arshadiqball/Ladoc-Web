@php
    $content = $section['content'] ?? [];
    $accordionItems = $content['accordion_items'] ?? [];
    usort($accordionItems, function($a, $b) {
        return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
    });
    $padding = $content['padding'] ?? 'medium';
    $paddingClass = $padding === 'large' ? 'py-5' : 'py-4';
    $accordionId = 'accordion_' . ($section['section_id'] ?? uniqid());
@endphp

<section class="cs_accordion_section {{ $paddingClass }}">
    <div class="container">
        @if(isset($section['section_title']))
            <h2 class="cs_fs_40 cs_semibold text-center mb-5">{{ $section['section_title'] }}</h2>
        @endif

        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="accordion cs_accordion_style" id="{{ $accordionId }}">
                    @foreach($accordionItems as $index => $item)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $accordionId }}{{ $index }}">
                                <button class="accordion-button {{ $index === 0 ? '' : 'collapsed' }}"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $accordionId }}{{ $index }}"
                                        aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $accordionId }}{{ $index }}">
                                    {{ $item['title'] ?? '' }}
                                </button>
                            </h2>
                            <div id="collapse{{ $accordionId }}{{ $index }}"
                                 class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                 aria-labelledby="heading{{ $accordionId }}{{ $index }}"
                                 data-bs-parent="#{{ $accordionId }}">
                                <div class="accordion-body">
                                    {!! $item['content'] ?? '' !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
    .cs_accordion_style .accordion-item {
        border: 1px solid rgba(212, 175, 55, 0.2);
        background: rgba(26, 26, 26, 0.5);
        margin-bottom: 15px;
        border-radius: 10px;
        overflow: hidden;
    }

    .cs_accordion_style .accordion-button {
        background: transparent;
        color: #fff;
        font-weight: 600;
        padding: 20px 25px;
        border: none;
    }

    .cs_accordion_style .accordion-button:not(.collapsed) {
        background: rgba(212, 175, 55, 0.1);
        color: #D4AF37;
        box-shadow: none;
    }

    .cs_accordion_style .accordion-button:focus {
        box-shadow: none;
        border-color: transparent;
    }

    .cs_accordion_style .accordion-body {
        padding: 20px 25px;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.8;
    }
</style>
@endpush
