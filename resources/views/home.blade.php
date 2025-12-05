@extends('layouts.master_home')

@section('home_content')
@php
$sliders = DB::table('sliders')->get();
@endphp

<!-- Hero Slider Section -->
<section class="hero-slider" data-aos="fade-in">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($sliders as $index => $slider)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" 
                        class="{{ $index === 0 ? 'active' : '' }}" 
                        aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                        aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        
        <div class="carousel-inner">
            @foreach($sliders as $index => $slider)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    <div class="hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset($slider->image) }}');">
                        <div class="hero-content">
                            <h1 data-aos="fade-up" data-aos-delay="100">{{ $slider->title ?? 'Welcome to CECUR' }}</h1>
                            <p data-aos="fade-up" data-aos-delay="200">{{ $slider->description ?? 'Leading global research center towards urban resilience' }}</p>
                            <a href="{{ route('show.about') }}" class="btn-modern btn-primary-modern" data-aos="fade-up" data-aos-delay="300">
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>



<!-- About Section - Bento Grid -->
<section class="container my-5">
    <div class="bento-grid bento-grid-2">
        <div class="bento-card featured" data-aos="fade-right">
            <h2 class="display-5">About Us</h2>
            <p class="lead">Answer the global challenge of climate crisis resilience, especially in urban areas.</p>
            <p>How we started and the journey of CECUR to become a leading global research center towards urban resilience.</p>
            <a href="{{ route('show.about') }}" class="btn-modern btn-outline-modern" style="color: white; border-color: white;">
                Learn More
            </a>
        </div>
        
        <div class="bento-card" data-aos="fade-left">
            <h4 class="mb-4">Our Vision</h4>
            <p class="mb-4"><strong>A leading global research center towards urban resilience.</strong></p>
            
            <h4 class="mb-3">Our Mission</h4>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Research on global challenges</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Gender equality and inclusivity</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Global network collaboration</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Capacity enhancement</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Urban resiliency promotion</li>
            </ul>
        </div>
    </div>
</section>

<!-- Team Section - Bento Grid -->
<section class="container my-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-4 text-gradient">Our Team</h2>
        <p class="lead text-muted">The team members of CECUR</p>
    </div>
    
    <div class="bento-grid bento-grid-3">
        @foreach($brands as $index => $team)
            <div class="bento-card {{ $index === 0 ? 'span-2' : '' }}" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="bento-card-image">
                    <img src="{{ asset($team->brand_image) }}" alt="{{ $team->brand_name }}">
                </div>
                <span class="badge bg-primary mb-2">{{ $team->jabatan }}</span>
                <h4>{{ $team->brand_name }}</h4>
            </div>
        @endforeach
    </div>
    
    <div class="text-center mt-4" data-aos="fade-up">
        <a href="{{ route('show.team') }}" class="btn-modern btn-outline-modern">
            See All Team Members
        </a>
    </div>
</section>

<!-- Projects Section - Bento Grid -->
<section class="container my-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-4 text-gradient">Our Projects</h2>
        <p class="lead text-muted">Our latest achievement in 2019, we awarded prestigious grants from the Adaptation Fund (AF) worth USD 825,000</p>
    </div>
    
    <div class="bento-grid bento-grid-2">
        @foreach($images as $index => $project)
            <div class="bento-card {{ $index === 0 ? 'row-span-2' : '' }}" data-aos="flip-left" data-aos-delay="{{ $index * 100 }}">
                <div class="bento-card-image">
                    <img src="{{ asset($project->p_image) }}" alt="{{ $project->name }}">
                </div>
                <h4 class="mt-3">{{ $project->name }}</h4>
                <p class="text-muted">{{ Str::limit($project->focus ?? '', 100) }}</p>
                <a href="{{ route('project.show', $project->id) }}" class="btn-modern btn-primary-modern btn-sm">
                    View Project
                </a>
            </div>
        @endforeach
    </div>
    
    <div class="text-center mt-4" data-aos="fade-up">
        <a href="{{ route('show.project') }}" class="btn-modern btn-outline-modern">
            See All Projects
        </a>
    </div>
</section>

<!-- News & Events Section - Bento Grid -->
<section class="container my-5 mb-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="display-4 text-gradient">News & Events</h2>
        <p class="lead text-muted">Access a wide range of valuable resources to enhance knowledge, skills, and productivity</p>
    </div>
    
    <div class="bento-grid bento-grid-2">
        @foreach($news as $index => $article)
            <div class="bento-card {{ $index === 0 ? 'span-2' : '' }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="bento-card-image">
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
                </div>
                <span class="badge bg-primary mb-2">{{ \Carbon\Carbon::parse($article->created_at)->format('M d, Y') }}</span>
                <h4>{{ $article->title }}</h4>
                <p class="text-muted">{!! Str::limit(strip_tags($article->content), 150) !!}</p>
                <a href="{{ route('read.news', $article->id) }}" class="btn-modern btn-primary-modern btn-sm">
                    Read More
                </a>
            </div>
        @endforeach
    </div>
    
    <div class="text-center mt-4" data-aos="fade-up">
        <a href="{{ route('show.news') }}" class="btn-modern btn-outline-modern">
            View All News
        </a>
    </div>
</section>

@endsection

@push('styles')
<style>
    /* Additional hero slider styles */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: var(--primary-blue);
        padding: 20px;
        border-radius: 50%;
    }
    
    .carousel-indicators [data-bs-target] {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin: 0 6px;
    }
</style>
@endpush
