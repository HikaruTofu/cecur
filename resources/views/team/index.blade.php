@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Page Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="display-3 text-gradient">Our Team</h1>
        <p class="lead text-muted">Meet the dedicated professionals driving CECUR's mission</p>
    </div>

    <!-- Team Grid -->
    <div class="bento-grid bento-grid-3">
        @forelse($brands as $index => $member)
            <div class="bento-card {{ $index === 0 ? 'span-2' : '' }}" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}" id="{{ Str::slug($member->brand_name) }}">
                @if($member->brand_image)
                    <div class="bento-card-image">
                        <img src="{{ asset($member->brand_image) }}" alt="{{ $member->brand_name }}">
                    </div>
                @endif
                
                <span class="badge bg-primary mb-2">{{ $member->jabatan }}</span>
                <h4>{{ $member->brand_name }}</h4>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">No team members available at the moment.</p>
            </div>
        @endforelse
    </div>

    <!-- Join Our Team Section -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="bento-card featured text-center" data-aos="fade-up">
                <h3 class="mb-3">Join Our Team</h3>
                <p>We're always looking for talented individuals passionate about urban resilience and climate action.</p>
                <a href="{{ route('contact') }}" class="btn-modern btn-outline-modern" style="color: white; border-color: white;">
                    Get in Touch
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
