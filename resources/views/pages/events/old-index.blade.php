{{-- resources/views/pages/events/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Events - La Dolce Vita')
@section('meta_description', 'Discover upcoming events and experiences in Dubai')

@section('content')
    {{-- Hero Section --}}
    <section class="cs_page_heading cs_bg_filed" data-src="{{ asset('assets/img/Day2-0342.jpg') }}">
        <div class="container">
            <div class="cs_page_heading_in">
                <h1 class="cs_page_heading_title cs_fs_61 gold-text" data-aos="fade-down">
                    Upcoming Events
                </h1>
                <ol class="breadcrumb cs_fs_18 cs_white_color">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active">Events</li>
                </ol>
            </div>
        </div>
    </section>

    {{-- Events Listing --}}
    <section>
        <div class="cs_height_127 cs_height_lg_80"></div>
        <div class="container">
            <div class="row">
                {{-- Filters --}}
                <div class="col-lg-3">
                    <aside class="cs_sidebar">
                        <div class="cs_sidebar_widget">
                            <h3 class="cs_sidebar_widget_title cs_fs_20 cs_semibold cs_mb_16">
                                <span>Filters</span>
                            </h3>
                            <form action="{{ route('events.index') }}" method="GET">
                                {{-- Category Filter --}}
                                <div class="cs_sidebar_widget_content cs_mb_30">
                                    <label class="cs_form_label">Category</label>
                                    <select name="category" class="cs_form_field cs_radius_10">
                                        <option value="">All Categories</option>

                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->slug }}"
                                                {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Date Filter --}}
                                <div class="cs_sidebar_widget_content cs_mb_30">
                                    <label class="cs_form_label">Date</label>
                                    <input type="date"
                                           name="date"
                                           value="{{ request('date') }}"
                                           class="cs_form_field cs_radius_10">
                                </div>

                                {{-- Search --}}
                                <div class="cs_sidebar_widget_content cs_mb_30">
                                    <label class="cs_form_label">Search</label>
                                    <input type="text"
                                           name="search"
                                           value="{{ request('search') }}"
                                           placeholder="Search events..."
                                           class="cs_form_field cs_radius_10">
                                </div>

                                <button type="submit" class="cs_btn cs_style_1 cs_primary_bg cs_white_color w-100">
                                    Apply Filters
                                </button>
                            </form>
                        </div>
                    </aside>
                </div>

                {{-- Events Grid --}}
                <div class="col-lg-9">
                    <div class="cs_property_list_wrapper" data-aos="fade-up">
                        <div class="cs_property_list_header d-flex align-items-center justify-content-between gap-3 flex-wrap">
                            <p class="cs_primary_color cs_primary_font mb-0">
                                <span class="cs_fs_20 cs_semibold me-1">{{ $events->total() }}</span> Events Found
                            </p>
                        </div>
                        <div class="cs_height_50 cs_height_lg_50"></div>

                        @if($events->count() > 0)
                            <div class="row cs_gap_y_45">
                                @foreach($events as $event)
                                    <div class="col-xl-4 col-md-6">
                                        <x-event-card :event="$event" />
                                    </div>
                                @endforeach
                            </div>

                            {{-- Pagination --}}
                            <div class="cs_height_50"></div>
                            {{ $events->links() }}
                        @else
                            <div class="text-center py-5">
                                <h3>No events found</h3>
                                <p>Try adjusting your filters</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
@endsection
