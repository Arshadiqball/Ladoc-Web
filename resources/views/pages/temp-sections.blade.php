    {{-- Trending Events Section --}}
    <section class="cs_trending_events">
        <div class="cs_height_120 cs_height_lg_80"></div>
        <div class="container">
            {{-- Section Header --}}
            <div class="cs_section_heading cs_style_1 text-center cs_mb_60" data-aos="fade-up">
                <div class="cs_section_heading_left">
                    <h2 class="cs_section_title cs_fs_50 cs_semibold mb-0">Trending Events</h2>
                    <div class="cs_height_10"></div>
                    <p class="cs_section_subtitle cs_fs_18 mb-0">What everyone's talking about</p>
                </div>
            </div>

            {{-- Events Grid --}}
            @if (count($trendingEvents) > 0)
                <div class="row cs_gap_y_30">
                    @foreach ($trendingEvents as $event)
                        <div class="col-lg-4 col-md-6">
                            <x-event-card :event="$event" />
                        </div>
                    @endforeach
                </div>

                {{-- View All Button --}}
                <div class="text-center cs_mt_50" data-aos="fade-up">
                    <a href="{{ route('events.index', ['filter' => 'trending']) }}"
                        class="cs_btn cs_style_1 cs_primary_bg cs_white_color cs_radius_20 cs_medium">
                        <span>View All Trending Events</span>
                        <i class="fa-solid fa-fire ms-2"></i>
                    </a>
                </div>
            @else
                <div class="text-center" data-aos="fade-up">
                    <div class="cs_empty_state">
                        <i class="fa-solid fa-fire cs_fs_72 cs_primary_color cs_mb_20"></i>
                        <h3 class="cs_fs_32 cs_semibold cs_mb_10">No Trending Events</h3>
                        <p class="cs_fs_18 mb-0">Be the first to discover new events!</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="cs_height_120 cs_height_lg_80"></div>
    </section>
