@extends('layouts.app')

@section('title', $page['seo']['meta_title'] ?? $page['title'])
@section('meta_description', $page['seo']['meta_description'] ?? $page['description'])

@push('styles')
    <style>
        .bg-dark {
            background-color: #1C2526 !important;
        }

        .text-gold {
            color: #D4A017 !important;
        }

        .border-gold {
            border-color: #D4A017 !important;
        }

        .focus\:ring-gold:focus {
            --tw-ring-color: #D4A017 !important;
        }

        .focus\:border-gold:focus {
            border-color: #D4A017 !important;
        }

        .bg-gold {
            background-color: #D4A017 !important;
        }

        .bg-gold-dark:hover {
            background-color: #B8860B !important;
        }

        .btn-close-gold {
            filter: invert(68%) sepia(98%) saturate(360%) hue-rotate(0deg) brightness(90%) contrast(90%);
        }

        .cs_form_field {
            border-radius: 15px;
            background-color: rgba(26, 26, 26, 0.8);
            border: 1px solid #D4A017;
            transition: all 0.3s ease;
            color: #fff;
            padding: 12px 15px;
        }

        .cs_form_field:focus {
            box-shadow: 0 0 0 0.2rem rgba(212, 160, 23, 0.25);
            outline: none;
        }

        .alert {
            border-radius: 15px;
            border: 1px solid #D4A017;
            background-color: rgba(26, 26, 26, 0.9);
            color: #D4A017;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .cs_contact_form {
            padding: 100px 0;
        }

        .cs_contact_form h2 {
            font-size: 2.5rem !important;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .cs_contact_form p {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 2.5rem;
        }

        .cs_btn.cs_style_1 {
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .cs_btn_arrow {
            margin-left: 10px;
        }

        @media (max-width: 991px) {
            .cs_contact_form {
                padding: 60px 0;
            }

            .cs_contact_form h2 {
                font-size: 2rem !important;
            }

            .cs_contact_form p {
                font-size: 1rem;
            }

            .cs_form_field {
                padding: 10px 12px;
            }

            .cs_btn.cs_style_1 {
                padding: 10px 25px;
            }
        }

        @media (max-width: 767px) {
            .cs_contact_form {
                padding: 40px 0;
            }

            .cs_contact_form h2 {
                font-size: 1.75rem !important;
            }

            .cs_contact_form p {
                font-size: 0.875rem;
            }

            .col-lg-8 {
                padding: 0 15px;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $sections = $page['sections'] ?? [];
        usort($sections, function ($a, $b) {
            return ($a['display_order'] ?? 0) <=> ($b['display_order'] ?? 0);
        });
    @endphp

    {{-- Hero Section --}}
    @foreach ($sections as $section)
        @if (($section['is_visible'] ?? true) && $section['section_type'] !== 'form')
            @include('components.cms.section-' . $section['section_type'], ['section' => $section])
        @endif
    @endforeach

    {{-- Contact Form Section --}}
    @foreach ($sections as $section)
        @if (($section['is_visible'] ?? true) && $section['section_type'] === 'form')
            <section class="cs_contact_form bg-dark"
                style="background-color: {{ $section['content']['background_color'] ?? '#1C2526' }};">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2">
                            @if (isset($section['section_title']))
                                <h2 class="cs_fs_48 cs_semibold text-center text-gold mb-4">{{ $section['section_title'] }}
                                </h2>
                            @endif

                            @if (isset($section['section_subtitle']))
                                <p class="text-center cs_fs_18 mb-5 text-gray-300">{{ $section['section_subtitle'] }}</p>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fa-solid fa-circle-check me-2"></i>
                                    {{ session('success') }}
                                    <button type="button" class="btn-close btn-close-gold"
                                        data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close btn-close-gold"
                                        data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form action="{{ route('cms.contact.submit') }}" method="POST" class="cs_contact_form_style">
                                @csrf

                                @php
                                    $formFields = $section['content']['form_fields'] ?? [];
                                    usort($formFields, function ($a, $b) {
                                        return ($a['order'] ?? 0) <=> ($b['order'] ?? 0);
                                    });
                                @endphp
                                @foreach ($formFields as $field)
                                    <div class="mb-5">
                                        <label for="{{ $field['field_name'] }}" class="form-label text-gold mb-2 cs_fs_16">
                                            @php
                                                $fieldLabel = ucwords(str_replace('_', ' ', $field['field_name']));
                                            @endphp
                                            {{ $fieldLabel }}
                                        </label>

                                        @if ($field['field_type'] === 'text' || $field['field_type'] === 'email' || $field['field_type'] === 'phone')
                                            <input
                                                type="{{ $field['field_type'] === 'phone' ? 'tel' : $field['field_type'] }}"
                                                name="{{ $field['field_name'] }}" id="{{ $field['field_name'] }}"
                                                class="form-control cs_form_field w-100 @error($field['field_name']) is-invalid @enderror"
                                                placeholder="{{ $field['placeholder'] }}"
                                                value="{{ old($field['field_name']) }}"
                                                style="padding: 1rem"
                                                {{ $field['required'] ?? false ? 'required' : '' }}>
                                        @elseif($field['field_type'] === 'select')
                                            <select name="{{ $field['field_name'] }}" id="{{ $field['field_name'] }}"
                                                class="form-select cs_form_field w-100 @error($field['field_name']) is-invalid @enderror"
                                                 style="padding: 1rem"
                                                {{ $field['required'] ?? false ? 'required' : '' }}>
                                                <option value="" class="text-gray-400">{{ $field['placeholder'] }}
                                                </option>
                                                @foreach ($field['options'] ?? [] as $option)
                                                    <option value="{{ $option }}"
                                                        {{ old($field['field_name']) === $option ? 'selected' : '' }}
                                                        class="text-white">
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @elseif($field['field_type'] === 'textarea')
                                            <textarea name="{{ $field['field_name'] }}" id="{{ $field['field_name'] }}"
                                                style="padding: 1rem"
                                                class="form-control cs_form_field w-100 @error($field['field_name']) is-invalid @enderror"
                                                placeholder="{{ $field['placeholder'] }}" rows="5" {{ $field['required'] ?? false ? 'required' : '' }}>{{ old($field['field_name']) }}</textarea>
                                        @endif

                                        @error($field['field_name'])
                                            <div class="invalid-feedback text-gold cs_fs_14">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach

                                <div class="text-center">
                                    <button type="submit"
                                        class="cs_btn cs_style_1 bg-gold text-black cs_medium cs_radius_20 bg-gold-dark:hover">
                                        <span>Send Message</span>
                                        <span class="cs_btn_arrow"><i class="fa-solid fa-paper-plane"></i></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endforeach
@endsection
