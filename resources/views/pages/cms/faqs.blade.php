@extends('layouts.app')

@section('title', $page['title'])

@section('content')
@php
    $sections = $page['sections'] ?? [];
    usort($sections, function($a, $b) {
        return ($a['display_order'] ?? 0) <=> ($b['display_order'] ?? 0);
    });
@endphp

@foreach($sections as $section)
    @if($section['is_visible'] ?? true)
        @include('components.cms.section-' . $section['section_type'], ['section' => $section])
     @else
        @include('components.cms.section-default', ['section' => $section])
    @endif
@endforeach
@endsection
