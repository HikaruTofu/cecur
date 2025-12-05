@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Page Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="display-3 text-gradient">Our Partners</h1>
        <p class="lead text-muted">Collaborating with organizations worldwide for urban resilience</p>
    </div>

    <!-- Partners Grid - ONLY VALID IMAGES, NO BROKEN PLACEHOLDERS -->
    <div class="bento-grid bento-grid-4">
        @forelse($images as $index => $partner)
            @if($partner->image && file_exists(public_path($partner->image)))
                <div class="bento-card text-center" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}" id="partner-{{ $partner->id }}">
                    <div class="mb-3">
                        <img src="{{ asset($partner->image) }}" alt="Partner Logo" 
                             style="max-width: 150px; height: auto; object-fit: contain;">
                    </div>
                </div>
            @endif
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">No partners available at the moment.</p>
            </div>
        @endforelse
    </div>

    <!-- Partnership CTA -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="bento-card featured text-center" data-aos="fade-up">
                <h3 class="mb-3">Become a Partner</h3>
                <p>Interested in collaborating with CECUR? We welcome partnerships that advance urban resilience and climate action.</p>
                <a href="{{ route('contact') }}" class="btn-modern btn-outline-modern" style="color: white; border-color: white;">
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
