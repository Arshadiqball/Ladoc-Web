@extends('layouts.app')

@section('title', $page['seo']['meta_title'] ?? $page['title'])
@section('meta_description', $page['seo']['meta_description'] ?? $page['description'])
@section('meta_keywords', implode(', ', $page['seo']['meta_keywords'] ?? []))

@section('content')
@php
    $sections = $page['sections'] ?? [];
    usort($sections, function($a, $b) {
        return ($a['display_order'] ?? 0) <=> ($b['display_order'] ?? 0);
    });
@endphp

    {{-- Render Sections --}}
    @foreach($sections as $section)
        @if($section['is_visible'] ?? true)
            @include('components.cms.section-' . $section['section_type'], ['section' => $section])
        @else
            @include('components.cms.section-default', ['section' => $section])
        @endif
    @endforeach

@endsection
