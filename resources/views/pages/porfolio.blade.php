@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Page Header -->
    <div class="text-center mb-5" data-aos="fade-up">
        <h1 class="display-3 text-gradient">Portfolio</h1>
        <p class="lead text-muted">Our comprehensive collection of research, projects, and achievements</p>
    </div>

    <!-- Portfolio Grid -->
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="bento-grid bento-grid-2">
                <!-- Research Portfolio -->
                <div class="bento-card" data-aos="fade-up">
                    <h3 class="mb-3"><i class="bi bi-journal-text text-primary me-2"></i> Research</h3>
                    <p class="mb-4">Our research portfolio includes studies on urban resilience, climate adaptation, and sustainable development.</p>
                    <a href="{{ route('show.news') }}" class="btn-modern btn-primary-modern btn-sm">
                        View Research
                    </a>
                </div>

                <!-- Projects Portfolio -->
                <div class="bento-card" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="mb-3"><i class="bi bi-briefcase text-primary me-2"></i> Projects</h3>
                    <p class="mb-4">Explore our portfolio of impactful projects addressing urban challenges across different regions.</p>
                    <a href="{{ route('show.project') }}" class="btn-modern btn-primary-modern btn-sm">
                        View Projects
                    </a>
                </div>

                <!-- Publications -->
                <div class="bento-card span-2" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="mb-3"><i class="bi bi-file-text text-primary me-2"></i> Publications</h3>
                    <p class="mb-4">Access our publications, reports, and academic papers on urban resilience and climate action.</p>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="p-3" style="background-color: var(--neutral-light); border-radius: var(--border-radius-sm);">
                                <h6>Recent Publication</h6>
                                <p class="text-muted mb-0">Urban Resilience Framework for Southeast Asian Cities (2024)</p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="p-3" style="background-color: var(--neutral-light); border-radius: var(--border-radius-sm);">
                                <h6>Research Report</h6>
                                <p class="text-muted mb-0">Climate Adaptation Strategies in Coastal Cities (2023)</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('show.blog') }}" class="btn-modern btn-primary-modern btn-sm">
                        View All Publications
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection