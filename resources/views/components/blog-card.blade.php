@php
    $postId = $post['_id'] ?? null;
    $postSlug = $post['slug'] ?? '';
    $postTitle = $post['title'] ?? 'Untitled';
    $postExcerpt = $post['excerpt'] ?? '';
    $postFeaturedImage = $post['featured_image'] ?? asset('assets/img/default-blog.jpg');
    $postCategory = $post['category'] ?? 'Uncategorized';
    $postPublishedAt = isset($post['published_at']) ? \Carbon\Carbon::parse($post['published_at']) : null;
    $postAuthor = $post['authorDetails']['name'] ?? 'Admin';
    $postReadingTime = $post['reading_time'] ?? 5;
@endphp

<div class="cs_blog_card" data-aos="fade-up">
    <a href="{{ route('blog.show', $postSlug) }}" class="cs_blog_card_image">
        <img src="{{ $postFeaturedImage }}" alt="{{ $postTitle }}" class="w-100">
        <span class="cs_blog_category cs_primary_bg">{{ $postCategory }}</span>
    </a>

    <div class="cs_blog_card_content">
        <div class="cs_blog_meta">
            <span class="cs_blog_meta_item">
                <i class="fa-regular fa-calendar"></i>
                {{ $postPublishedAt ? $postPublishedAt->format('M d, Y') : 'Recently' }}
            </span>
            <span class="cs_blog_meta_item">
                <i class="fa-regular fa-clock"></i>
                {{ $postReadingTime }} min read
            </span>
        </div>

        <h3 class="cs_blog_title cs_fs_24 cs_semibold">
            <a href="{{ route('blog.show', $postSlug) }}">{{ $postTitle }}</a>
        </h3>

        <p class="cs_blog_excerpt">{{ Str::limit(strip_tags($postExcerpt), 120) }}</p>

        <div class="cs_blog_footer">
            <div class="cs_blog_author">
                <i class="fa-regular fa-user"></i>
                <span>{{ $postAuthor }}</span>
            </div>
            <a href="{{ route('blog.show', $postSlug) }}" class="cs_read_more cs_primary_color">
                Read More <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</div>

@once
@push('styles')
<style>
    .cs_blog_card {
        background: rgba(26, 26, 26, 0.8);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .cs_blog_card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        border-color: rgba(212, 175, 55, 0.5);
    }

    .cs_blog_card_image {
        position: relative;
        height: 250px;
        overflow: hidden;
        display: block;
    }

    .cs_blog_card_image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .cs_blog_card:hover .cs_blog_card_image img {
        transform: scale(1.1);
    }

    .cs_blog_category {
        position: absolute;
        top: 15px;
        left: 15px;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        z-index: 2;
    }

    .cs_blog_card_content {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .cs_blog_meta {
        display: flex;
        gap: 20px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .cs_blog_meta_item {
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .cs_blog_meta_item i {
        color: #D4AF37;
    }

    .cs_blog_title {
        margin-bottom: 15px;
    }

    .cs_blog_title a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s ease;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cs_blog_title a:hover {
        color: #D4AF37;
    }

    .cs_blog_excerpt {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 20px;
        line-height: 1.6;
        flex: 1;
    }

    .cs_blog_footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 15px;
        border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .cs_blog_author {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
    }

    .cs_blog_author i {
        color: #D4AF37;
    }

    .cs_read_more {
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .cs_read_more:hover {
        color: #fff !important;
    }

    @media (max-width: 767px) {
        .cs_blog_card_image {
            height: 200px;
        }

        .cs_blog_card_content {
            padding: 20px;
        }
    }
</style>
@endpush
@endonce
