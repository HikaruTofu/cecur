@extends('layouts.master_home')

@section('home_content')

<div class="container" style="margin-top: 120px;">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto text-center" data-aos="fade-up">
            <h1 class="display-3 text-gradient mb-4">About CECUR</h1>
            <p class="lead">Center for Climate and Urban Resilience</p>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="bento-grid bento-grid-2 mb-5">
        <div class="bento-card featured" data-aos="fade-right">
            <h2 class="mb-4">Our Vision</h2>
            <p class="lead mb-0">A leading global research center towards urban resilience.</p>
        </div>

        <div class="bento-card" data-aos="fade-left">
            <h3 class="mb-4">Our Mission</h3>
            <ul class="list-unstyled">
                <li class="mb-3">
                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                    <strong>Research on global challenges</strong> and urban resilience focusing on gender equality and inclusivity
                </li>
                <li class="mb-3">
                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                    <strong>Cooperate and collaborate</strong> with the global network on promoting local initiatives and best practices
                </li>
                <li class="mb-3">
                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                    <strong>Enhance cities' capacity</strong> and civic participation to respond to pressing urban challenges
                </li>
                <li class="mb-3">
                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                    <strong>Advocate better policies</strong> on pressing urban issues in the region
                </li>
                <li class="mb-3">
                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                    <strong>Promote urban resiliency</strong> through public space and nature-based solutions
                </li>
            </ul>
        </div>
    </div>

    <!-- About Content -->
    <div class="row mb-5">
        <div class="col-lg-10 mx-auto">
            <div class="bento-card" data-aos="fade-up">
                <h3 class="mb-4">Our Story</h3>
                <p class="mb-4">
                    CECUR was established to address the growing challenges of climate change and urban development. 
                    We recognized the urgent need for research-based solutions that promote resilient and sustainable cities.
                </p>
                <p class="mb-4">
                    Our work focuses on the intersection of climate adaptation, urban planning, and community engagement. 
                    We believe that resilient cities are built through collaboration between researchers, policymakers, 
                    and local communities.
                </p>
                <p>
                    Through our research initiatives, partnerships, and advocacy work, we strive to create cities that 
                    can withstand and adapt to the challenges of climate change while ensuring equity and inclusivity for all residents.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
