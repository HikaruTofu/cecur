@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Page Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="display-3 text-gradient">Our Projects</h1>
        <p class="lead text-muted">Explore our impactful initiatives and partnerships towards urban resilience</p>
    </div>

    <!-- Projects Grid -->
    <div class="bento-grid bento-grid-2">
        @forelse($images as $index => $project)
            <div class="bento-card {{ $index % 3 === 0 ? 'row-span-2' : '' }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                @if($project->p_image)
                    <div class="bento-card-image">
                        <img src="{{ asset($project->p_image) }}" alt="{{ $project->name }}">
                    </div>
                @endif
                
                <h3 class="mt-3 mb-2">{{ $project->name }}</h3>
                
                @if($project->focus)
                    <p class="text-muted mb-2"><strong>Focus:</strong> {{ $project->focus }}</p>
                @endif
                
                @if($project->location)
                    <p class="text-muted mb-2">
                        <i class="bi bi-geo-alt-fill"></i> {{ $project->location }}
                    </p>
                @endif
                
                @if($project->duration)
                    <p class="text-muted mb-3">
                        <i class="bi bi-calendar-range"></i> {{ $project->duration }}
                    </p>
                @endif
                
                <a href="{{ route('project.show', $project->id) }}" class="btn-modern btn-primary-modern btn-sm">
                    View Details
                </a>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">No projects available at the moment.</p>
            </div>
        @endforelse
    </div>
</div>

@endsection
