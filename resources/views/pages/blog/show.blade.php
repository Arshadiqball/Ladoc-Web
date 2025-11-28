@extends('layouts.app')

@php
    $postTitle = $post['title'] ?? 'Blog Post';
    $postExcerpt = $post['excerpt'] ?? '';
    $postContent = $post['content'] ?? '';
    $postFeaturedImage = $post['featured_image'] ?? asset('assets/img/default-blog.jpg');
    $postCategory = $post['category'] ?? 'Uncategorized';
    $postPublishedAt = isset($post['published_at']) ? \Carbon\Carbon::parse($post['published_at']) : null;
    $postAuthor = $post['authorDetails']['name'] ?? 'Admin';
    $postReadingTime = $post['reading_time'] ?? 5;
    $postTags = $post['tags'] ?? [];
@endphp

@section('title', $postTitle)
@section('meta_description', strip_tags($postExcerpt))

@section('content')
{{-- Hero Section with Featured Image --}}
<section class="cs_blog_hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.7)), url('{{ $postFeaturedImage }}');">
    <div class="container">
        <div class="cs_blog_hero_content">
            <div class="cs_blog_category_badge cs_primary_bg">{{ $postCategory }}</div>
            <h1 class="cs_blog_hero_title cs_fs_60 cs_white_color cs_semibold">{{ $postTitle }}</h1>

            <div class="cs_blog_hero_meta">
                <span class="cs_meta_item">
                    <i class="fa-regular fa-user"></i>
                    {{ $postAuthor }}
                </span>
                <span class="cs_meta_item">
                    <i class="fa-regular fa-calendar"></i>
                    {{ $postPublishedAt ? $postPublishedAt->format('M d, Y') : 'Recently' }}
                </span>
                <span class="cs_meta_item">
                    <i class="fa-regular fa-clock"></i>
                    {{ $postReadingTime }} min read
                </span>
            </div>
        </div>
    </div>
</section>

{{-- Blog Content --}}
<section class="cs_blog_content_section">
    <div class="cs_height_100 cs_height_lg_60"></div>
    <div class="container">
        <div class="row">
            {{-- Main Content --}}
            <div class="col-lg-8">
                <article class="cs_blog_article">
                    {{-- Excerpt --}}
                    @if($postExcerpt)
                        <div class="cs_blog_excerpt cs_mb_40">
                            <p class="cs_fs_20">{{ $postExcerpt }}</p>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="cs_blog_content">
                        {!! $postContent !!}
                    </div>

                    {{-- Tags --}}
                    @if(count($postTags) > 0)
                        <div class="cs_blog_tags cs_mt_50">
                            <h4 class="cs_fs_20 cs_semibold cs_mb_20">Tags:</h4>
                            <div class="cs_tags_wrapper">
                                @foreach($postTags as $tag)
                                    <a href="{{ route('blog.index', ['search' => $tag]) }}" class="cs_tag">
                                        {{ $tag }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Share Buttons --}}
                    <div class="cs_blog_share cs_mt_50">
                        <h4 class="cs_fs_20 cs_semibold cs_mb_20">Share This Post:</h4>
                        <div class="cs_share_buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $post['slug'])) }}"
                               target="_blank"
                               class="cs_share_btn cs_facebook"
                               aria-label="Share on Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $post['slug'])) }}&text={{ urlencode($postTitle) }}"
                               target="_blank"
                               class="cs_share_btn cs_twitter"
                               aria-label="Share on Twitter">
                                <i class="fa-brands fa-twitter"></i>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('blog.show', $post['slug'])) }}&title={{ urlencode($postTitle) }}"
                               target="_blank"
                               class="cs_share_btn cs_linkedin"
                               aria-label="Share on LinkedIn">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                            <a href="https://wa.me/?text={{ urlencode($postTitle . ' ' . route('blog.show', $post['slug'])) }}"
                               target="_blank"
                               class="cs_share_btn cs_whatsapp"
                               aria-label="Share on WhatsApp">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Author Bio --}}
                    <div class="cs_author_bio cs_mt_60">
                        <div class="cs_author_avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>
                        <div class="cs_author_info">
                            <h4 class="cs_author_name cs_fs_24 cs_semibold">{{ $postAuthor }}</h4>
                            <p class="cs_author_desc">Content Creator & Editor</p>
                        </div>
                    </div>
                </article>

                {{-- Related Posts --}}
                @if(count($relatedPosts) > 0)
                    <div class="cs_related_posts cs_mt_100">
                        <h2 class="cs_section_title cs_fs_40 cs_semibold cs_mb_50">Related Articles</h2>
                        <div class="row cs_gap_y_40">
                            @foreach($relatedPosts as $related)
                                <div class="col-md-6">
                                    @include('components.blog-card', ['post' => $related])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                @include('components.blog-sidebar', ['featuredBlogs' => $featuredBlogs, 'categories' => []])
            </div>
        </div>
    </div>
    <div class="cs_height_100 cs_height_lg_60"></div>
</section>
@endsection

@push('styles')
<style>
    /* Hero Section */
    .cs_blog_hero {
        position: relative;
        min-height: 500px;
        display: flex;
        align-items: center;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .cs_blog_hero_content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        padding: 60px 0;
    }

    .cs_blog_category_badge {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        margin-bottom: 20px;
    }

    .cs_blog_hero_title {
        margin-bottom: 25px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        line-height: 1.2;
    }

    .cs_blog_hero_meta {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .cs_blog_hero_meta .cs_meta_item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.9);
        font-size: 16px;
    }

    .cs_blog_hero_meta .cs_meta_item i {
        color: #D4AF37;
    }

    /* Article Content */
    .cs_blog_article {
        background: rgba(26, 26, 26, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        padding: 50px;
    }

    .cs_blog_excerpt {
        padding: 25px;
        background: rgba(212, 175, 55, 0.1);
        border-left: 4px solid #D4AF37;
        border-radius: 10px;
    }

    .cs_blog_excerpt p {
        color: rgba(255, 255, 255, 0.9);
        font-style: italic;
        line-height: 1.8;
        margin: 0;
    }

    .cs_blog_content {
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.9;
    }

    .cs_blog_content h1,
    .cs_blog_content h2,
    .cs_blog_content h3,
    .cs_blog_content h4,
    .cs_blog_content h5,
    .cs_blog_content h6 {
        color: #fff;
        margin-top: 40px;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .cs_blog_content h2 {
        font-size: 32px;
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        padding-bottom: 15px;
    }

    .cs_blog_content h3 {
        font-size: 28px;
    }

    .cs_blog_content h4 {
        font-size: 24px;
    }

    .cs_blog_content p {
        margin-bottom: 25px;
    }

    .cs_blog_content ul,
    .cs_blog_content ol {
        margin-bottom: 25px;
        padding-left: 30px;
    }

    .cs_blog_content ul li,
    .cs_blog_content ol li {
        margin-bottom: 12px;
        line-height: 1.8;
    }

    .cs_blog_content blockquote {
        margin: 30px 0;
        padding: 25px 30px;
        background: rgba(212, 175, 55, 0.1);
        border-left: 4px solid #D4AF37;
        border-radius: 10px;
        font-style: italic;
    }

    .cs_blog_content img {
        max-width: 100%;
        height: auto;
        border-radius: 15px;
        margin: 30px 0;
    }

    .cs_blog_content a {
        color: #D4AF37;
        text-decoration: underline;
        transition: color 0.3s ease;
    }

    .cs_blog_content a:hover {
        color: #fff;
    }

    .cs_blog_content code {
        background: rgba(212, 175, 55, 0.1);
        color: #D4AF37;
        padding: 2px 8px;
        border-radius: 4px;
        font-family: monospace;
    }

    .cs_blog_content pre {
        background: rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 10px;
        padding: 20px;
        overflow-x: auto;
        margin: 25px 0;
    }

    .cs_blog_content pre code {
        background: transparent;
        padding: 0;
    }

    /* Tags */
    .cs_blog_tags {
        padding-top: 30px;
        border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .cs_tags_wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .cs_tag {
        display: inline-block;
        padding: 8px 18px;
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        border-radius: 20px;
        color: #D4AF37;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .cs_tag:hover {
        background: #D4AF37;
        color: #1a1a1a;
        border-color: #D4AF37;
    }

    /* Share Buttons */
    .cs_blog_share {
        padding-top: 30px;
        border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .cs_share_buttons {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .cs_share_btn {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .cs_share_btn:hover {
        transform: translateY(-3px);
    }

    .cs_share_btn.cs_facebook {
        background: #3b5998;
    }

    .cs_share_btn.cs_twitter {
        background: #1da1f2;
    }

    .cs_share_btn.cs_linkedin {
        background: #0077b5;
    }

    .cs_share_btn.cs_whatsapp {
        background: #25d366;
    }

    /* Author Bio */
    .cs_author_bio {
        display: flex;
        gap: 20px;
        padding: 30px;
        background: rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.3);
        border-radius: 15px;
    }

    .cs_author_avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(212, 175, 55, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #D4AF37;
        font-size: 32px;
        flex-shrink: 0;
    }

    .cs_author_info {
        flex: 1;
    }

    .cs_author_name {
        color: #fff;
        margin-bottom: 8px;
    }

    .cs_author_desc {
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
    }

    /* Related Posts */
    .cs_related_posts .cs_section_title {
        color: #fff;
        position: relative;
        padding-bottom: 20px;
    }

    .cs_related_posts .cs_section_title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 80px;
        height: 4px;
        background: #D4AF37;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .cs_blog_hero {
            min-height: 400px;
        }

        .cs_blog_hero_title {
            font-size: 42px !important;
        }

        .cs_blog_article {
            padding: 35px;
        }

        .cs_blog_content h2 {
            font-size: 28px;
        }

        .cs_blog_content h3 {
            font-size: 24px;
        }
    }

    @media (max-width: 767px) {
        .cs_blog_hero {
            min-height: 350px;
        }

        .cs_blog_hero_title {
            font-size: 32px !important;
        }

        .cs_blog_hero_meta {
            gap: 15px;
        }

        .cs_blog_hero_meta .cs_meta_item {
            font-size: 14px;
        }

        .cs_blog_article {
            padding: 25px;
        }

        .cs_blog_excerpt {
            padding: 20px;
        }

        .cs_blog_content h2 {
            font-size: 24px;
        }

        .cs_blog_content h3 {
            font-size: 20px;
        }

        .cs_author_bio {
            flex-direction: column;
            text-align: center;
        }

        .cs_author_avatar {
            margin: 0 auto;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scroll for anchor links
    document.querySelectorAll('.cs_blog_content a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endpush
