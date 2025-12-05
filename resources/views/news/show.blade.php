@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Article Header -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Back Button -->
            <div class="mb-4" data-aos="fade-up">
                <a href="{{ route('show.news') }}" class="btn-modern btn-outline-modern btn-sm">
                    <i class="bi bi-arrow-left me-2"></i> Back to News
                </a>
            </div>

            <!-- Article Title & Meta -->
            <div class="mb-4" data-aos="fade-up" data-aos-delay="100">
                <span class="badge bg-primary mb-3">{{ \Carbon\Carbon::parse($news->created_at)->format('F d, Y') }}</span>
                <h1 class="display-4 mb-3">{{ $news->title }}</h1>
                <p class="text-muted">
                    <i class="bi bi-person-circle me-2"></i> By {{ $news->author ?? 'CECUR Team' }}
                </p>
            </div>

            <!-- Featured Image -->
            @if($news->image)
            <div class="bento-card-image mb-5" data-aos="zoom-in" data-aos-delay="200">
                <img src="{{ asset($news->image) }}" alt="{{ $news->title }}" style="border-radius: var(--border-radius-lg); width: 100%; height: auto;">
            </div>
            @endif

            <!-- Article Content -->
            <div class="bento-card" data-aos="fade-up" data-aos-delay="300">
                <div class="article-content">
                    {!! $news->content !!}
                </div>
            </div>

            <!-- Share Section -->
            <div class="mt-5 text-center" data-aos="fade-up" data-aos-delay="400">
                <h5 class="mb-3">Share this article</h5>
                <div class="d-flex justify-content-center gap-2">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($news->title) }}" target="_blank" class="btn btn-info">
                        <i class="bi bi-twitter"></i>
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-primary">
                        <i class="bi bi-linkedin"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .article-content {
        line-height: 1.8;
        font-size: 18px;
    }
    
    .article-content p {
        margin-bottom: 1.5rem;
    }
    
    .article-content h2,
    .article-content h3,
    .article-content h4 {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    
    .article-content img {
        max-width: 100%;
        height: auto;
        border-radius: var(--border-radius-md);
        margin: 2rem 0;
    }
    
    .article-content ul,
    .article-content ol {
        margin-bottom: 1.5rem;
        padding-left: 2rem;
    }
    
    .article-content li {
        margin-bottom: 0.5rem;
    }
</style>
@endpush
