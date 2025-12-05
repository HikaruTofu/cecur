@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Back Button -->
    <div class="mb-4" data-aos="fade-up">
        <a href="{{ route('show.project') }}" class="btn-modern btn-outline-modern btn-sm">
            <i class="bi bi-arrow-left me-2"></i> Back to Projects
        </a>
    </div>

    <!-- Project Header -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5" data-aos="fade-up" data-aos-delay="100">
                <h1 class="display-4">{{ $project->name }}</h1>
            </div>
        </div>
    </div>

    <!-- Project Image -->
    @if($project->p_image)
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="bento-card-image" data-aos="zoom-in" data-aos-delay="200">
                <img src="{{ asset($project->p_image) }}" alt="{{ $project->name }}" 
                     style="border-radius: var(--border-radius-lg); width: 100%; height: auto;">
            </div>
        </div>
    </div>
    @endif

    <!-- Project Details Grid -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="bento-grid bento-grid-2">
                @if($project->focus)
                <div class="bento-card" data-aos="fade-up" data-aos-delay="300">
                    <h5 class="mb-3"><i class="bi bi-bullseye text-primary me-2"></i> Focus Area</h5>
                    <p>{{ $project->focus }}</p>
                </div>
                @endif

                @if($project->scope)
                <div class="bento-card" data-aos="fade-up" data-aos-delay="350">
                    <h5 class="mb-3"><i class="bi bi-diagram-3 text-primary me-2"></i> Scope</h5>
                    <p>{{ $project->scope }}</p>
                </div>
                @endif

                @if($project->location)
                <div class="bento-card" data-aos="fade-up" data-aos-delay="400">
                    <h5 class="mb-3"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Location</h5>
                    <p>{{ $project->location }}</p>
                </div>
                @endif

                @if($project->duration)
                <div class="bento-card" data-aos="fade-up" data-aos-delay="450">
                    <h5 class="mb-3"><i class="bi bi-calendar-range text-primary me-2"></i> Duration</h5>
                    <p>{{ $project->duration }}</p>
                </div>
                @endif

                @if($project->partners)
                <div class="bento-card" data-aos="fade-up" data-aos-delay="500">
                    <h5 class="mb-3"><i class="bi bi-people-fill text-primary me-2"></i> Partners</h5>
                    <p>{{ $project->partners }}</p>
                </div>
                @endif

                @if($project->issues)
                <div class="bento-card" data-aos="fade-up" data-aos-delay="550">
                    <h5 class="mb-3"><i class="bi bi-exclamation-triangle text-primary me-2"></i> Key Issues</h5>
                    <p>{{ $project->issues }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Project Content -->
    @if($project->content)
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="bento-card" data-aos="fade-up" data-aos-delay="600">
                <h3 class="mb-4">Project Description</h3>
                <div class="project-content">
                    {!! $project->content !!}
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .project-content {
        line-height: 1.8;
        font-size: 18px;
    }
    
    .project-content p {
        margin-bottom: 1.5rem;
    }
    
    .project-content h2,
    .project-content h3,
    .project-content h4 {
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    
    .project-content img {
        max-width: 100%;
        height: auto;
        border-radius: var(--border-radius-md);
        margin: 2rem 0;
    }
</style>
@endpush
