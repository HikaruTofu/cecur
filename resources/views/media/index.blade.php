@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Page Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="display-3 text-gradient">Media Coverage</h1>
        <p class="lead text-muted">Stay informed with our latest media coverage and press releases</p>
    </div>

    <!-- Category Tabs -->
    <div class="mb-5" data-aos="fade-up" data-aos-delay="100">
        <ul class="nav nav-pills justify-content-center" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{ route('show.news') }}" class="nav-link">
                    News
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{ route('show.blog') }}" class="nav-link">
                    Blog
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{ route('show.event') }}" class="nav-link">
                    Events
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#media-tab" type="button">
                    Media
                </button>
            </li>
        </ul>
    </div>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Media Tab -->
        <div class="tab-pane fade show active" id="media-tab">
            <div class="bento-grid bento-grid-3">
                @forelse($news as $index => $article)
                    <div class="bento-card {{ $index === 0 ? 'span-2' : '' }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        @if($article->image)
                            <div class="bento-card-image">
                                <img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
                            </div>
                        @endif
                        <span class="badge bg-primary mb-2">{{ \Carbon\Carbon::parse($article->created_at)->format('M d, Y') }}</span>
                        <h4>{{ $article->title }}</h4>
                        <p class="text-muted mb-3">{!! Str::limit(strip_tags($article->content), 150) !!}</p>
                        <a href="{{ route('read.news', $article->id) }}" class="btn-modern btn-primary-modern btn-sm">
                            Read More
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted">No media coverage available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .nav-pills .nav-link {
        border-radius: var(--border-radius-md);
        padding: 12px 32px;
        margin: 0 8px;
        font-weight: 600;
        transition: all var(--transition-fast);
    }
    
    .nav-pills .nav-link.active {
        background-color: var(--primary-blue);
    }
    
    .nav-pills .nav-link:not(.active) {
        background-color: var(--neutral-light);
        color: var(--neutral-dark);
    }
    
    .nav-pills .nav-link:not(.active):hover {
        background-color: rgba(32, 87, 143, 0.1);
        color: var(--primary-blue);
    }
</style>
@endpush

