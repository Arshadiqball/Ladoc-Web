<div class="cs_blog_sidebar">
    {{-- Featured Posts --}}
    @if(count($featuredBlogs) > 0)
        <div class="cs_sidebar_widget cs_mb_40">
            <h3 class="cs_sidebar_widget_title cs_fs_24 cs_semibold cs_mb_25">Featured Posts</h3>
            <div class="cs_featured_posts">
                @foreach($featuredBlogs as $featured)
                    @php
                        $featuredSlug = $featured['slug'] ?? '';
                        $featuredTitle = $featured['title'] ?? '';
                        $featuredImage = $featured['featured_image'] ?? asset('assets/img/default-blog.jpg');
                        $featuredDate = isset($featured['published_at']) ? \Carbon\Carbon::parse($featured['published_at'])->format('M d, Y') : '';
                    @endphp

                    <div class="cs_featured_post_item">
                        <a href="{{ route('blog.show', $featuredSlug) }}" class="cs_featured_post_image">
                            <img src="{{ $featuredImage }}" alt="{{ $featuredTitle }}">
                        </a>
                        <div class="cs_featured_post_content">
                            <h4 class="cs_featured_post_title">
                                <a href="{{ route('blog.show', $featuredSlug) }}">{{ Str::limit($featuredTitle, 60) }}</a>
                            </h4>
                            <span class="cs_featured_post_date">{{ $featuredDate }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Categories --}}
    @if(count($categories) > 0)
        <div class="cs_sidebar_widget cs_mb_40">
            <h3 class="cs_sidebar_widget_title cs_fs_24 cs_semibold cs_mb_25">Categories</h3>
            <ul class="cs_categories_list">
                <li>
                    <a href="{{ route('blog.index') }}" class="{{ !request('category') ? 'active' : '' }}">
                        All Categories
                    </a>
                </li>
                @foreach($categories as $category)
                    <li>
                        <a href="{{ route('blog.index', ['category' => $category]) }}"
                           class="{{ request('category') === $category ? 'active' : '' }}">
                            {{ $category }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>

@once
@push('styles')
<style>
    .cs_blog_sidebar {
        position: sticky;
        top: 100px;
    }

    .cs_sidebar_widget {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        padding: 30px;
    }

    .cs_sidebar_widget_title {
        color: #fff;
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 25px;
    }

    .cs_sidebar_widget_title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 50px;
        height: 3px;
        background: #D4AF37;
    }

    .cs_featured_post_item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }

    .cs_featured_post_item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .cs_featured_post_image {
        flex-shrink: 0;
        width: 80px;
        height: 80px;
        border-radius: 10px;
        overflow: hidden;
    }

    .cs_featured_post_image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .cs_featured_post_item:hover .cs_featured_post_image img {
        transform: scale(1.1);
    }

    .cs_featured_post_content {
        flex: 1;
    }

    .cs_featured_post_title {
        font-size: 16px;
        margin-bottom: 8px;
    }

    .cs_featured_post_title a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s ease;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cs_featured_post_title a:hover {
        color: #D4AF37;
    }

    .cs_featured_post_date {
        color: rgba(255, 255, 255, 0.5);
        font-size: 13px;
    }

    .cs_categories_list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .cs_categories_list li {
        margin-bottom: 12px;
    }

    .cs_categories_list li a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .cs_categories_list li a:hover,
    .cs_categories_list li a.active {
        background: rgba(212, 175, 55, 0.1);
        color: #D4AF37;
    }

    .cs_categories_list li a:before {
        content: '\f0da';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        margin-right: 10px;
        color: #D4AF37;
    }

    @media (max-width: 991px) {
        .cs_blog_sidebar {
            position: static;
            margin-top: 60px;
        }
    }
</style>
@endpush
@endonce
