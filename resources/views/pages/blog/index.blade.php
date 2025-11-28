@extends('layouts.app')

@section('title', 'Blog - Latest News & Updates')
@push('styles')
<style>
    /* Page Header */
    .cs_page_header {
        padding: 100px 0 80px;
        text-align: center;
        position: relative;
    }

    .cs_page_header_in {
        position: relative;
        z-index: 2;
    }

    .cs_page_title {
        margin-bottom: 15px;
    }

    .cs_page_subtitle {
        opacity: 0.9;
    }

    /* Blog Filters */
    .cs_blog_filters {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 15px;
        padding: 25px;
    }

    .cs_form_field {
        background: rgba(0, 0, 0, 0.3);
        border: 1px solid rgba(212, 175, 55, 0.3);
        color: #fff;
        padding: 12px 20px;
        border-radius: 10px;
    }

    .cs_form_field:focus {
        background: rgba(0, 0, 0, 0.5);
        border-color: #D4AF37;
        color: #fff;
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
    }

    .cs_form_field::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    /* Pagination */
    .cs_pagination {
        display: flex;
        justify-content: center;
    }

    .cs_pagination_list {
        display: flex;
        gap: 10px;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .cs_pagination_item {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 10px;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .cs_pagination_item:hover,
    .cs_pagination_item.active {
        background: #D4AF37;
        border-color: #D4AF37;
        color: #1a1a1a;
        transform: translateY(-2px);
    }

    /* Empty State */
    .cs_empty_state i {
        display: block;
        opacity: 0.5;
    }

    .cs_empty_state h3 {
        color: #fff;
        margin-bottom: 15px;
    }

    .cs_empty_state p {
        color: rgba(255, 255, 255, 0.6);
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 767px) {
        .cs_page_header {
            padding: 60px 0 40px;
        }

        .cs_page_title {
            font-size: 42px !important;
        }

        .cs_page_subtitle {
            font-size: 16px !important;
        }

        .cs_blog_filters {
            padding: 20px;
        }

        .cs_pagination_item {
            width: 40px;
            height: 40px;
            font-size: 14px;
        }
    }
</style>
@endpush
@section('content')
{{-- Page Header --}}
<section class="cs_page_header cs_primary_bg">
    <div class="container">
        <div class="cs_page_header_in">
            <h1 class="cs_page_title cs_fs_72 cs_white_color cs_semibold">Our Blog</h1>
            <p class="cs_page_subtitle cs_fs_20 cs_white_color">Stay updated with the latest news and insights</p>
        </div>
    </div>
</section>

{{-- Blog Content --}}
<section class="cs_blog_section">
    <div class="cs_height_140 cs_height_lg_80"></div>
    <div class="container">
        <div class="row">
            {{-- Main Content --}}
            <div class="col-lg-8">
                {{-- Search & Filter --}}
                {{-- <div class="cs_blog_filters cs_mb_40">
                    <form action="{{ route('blog.index') }}" method="GET" class="cs_search_form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text"
                                       name="search"
                                       class="form-control cs_form_field"
                                       placeholder="Search articles..."
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="category" class="form-select cs_form_field">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="cs_btn cs_style_1 cs_primary_bg w-100">
                                    <i class="fa-solid fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div> --}}

                {{-- Blog Posts Grid --}}
                @if(count($posts) > 0)
                    <div class="row cs_gap_y_40">
                        @foreach($posts as $post)
                            <div class="col-md-6">
                                @include('components.blog-card', ['post' => $post])
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    @if($pagination['total_pages'] > 1)
                        <div class="cs_pagination cs_mt_60">
                            <ul class="cs_pagination_list">
                                {{-- Previous --}}
                                @if($pagination['current_page'] > 1)
                                    <li>
                                        <a href="{{ route('blog.index', array_merge(request()->query(), ['page' => $pagination['current_page'] - 1])) }}"
                                           class="cs_pagination_item">
                                            <i class="fa-solid fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif

                                {{-- Pages --}}
                                @for($i = 1; $i <= $pagination['total_pages']; $i++)
                                    <li>
                                        <a href="{{ route('blog.index', array_merge(request()->query(), ['page' => $i])) }}"
                                           class="cs_pagination_item {{ $i == $pagination['current_page'] ? 'active' : '' }}">
                                            {{ $i }}
                                        </a>
                                    </li>
                                @endfor

                                {{-- Next --}}
                                @if($pagination['current_page'] < $pagination['total_pages'])
                                    <li>
                                        <a href="{{ route('blog.index', array_merge(request()->query(), ['page' => $pagination['current_page'] + 1])) }}"
                                           class="cs_pagination_item">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                @else
                    <div class="cs_empty_state text-center py-5">
                        <i class="fa-regular fa-newspaper cs_fs_72 cs_primary_color mb-3"></i>
                        <h3 class="cs_fs_32 cs_semibold">No Posts Found</h3>
                        <p class="cs_fs_18">{{ request('search') ? 'Try adjusting your search terms' : 'Check back soon for new articles!' }}</p>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                @include('components.blog-sidebar', ['featuredBlogs' => $featuredBlogs, 'categories' => $categories])
            </div>
        </div>
    </div>
    <div class="cs_height_140 cs_height_lg_80"></div>
</section>
@endsection
