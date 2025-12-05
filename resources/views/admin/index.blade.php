@extends('admin.admin_master')

@section('page_title', 'Dashboard')

@section('admin')

@php
    // Fetch real statistics
    $projectCount = \App\Models\Project::count();
    $newsCount = \App\Models\News::where('type', 'news')->count();
    $blogCount = \App\Models\News::where('type', 'blog')->count();
    $eventCount = \App\Models\News::where('type', 'event')->count();
    $mediaCount = \App\Models\News::where('type', 'media')->count();
    $partnerCount = \App\Models\Multipic::count();
    $teamCount = \App\Models\Brand::count();
    $userCount = \App\Models\User::count();
    
    // Recent activity (last 5 logs)
    $recentLogs = \App\Models\Log::latest()->limit(5)->get();
@endphp

<!-- Welcome Card -->
<div class="bento-card featured mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2 class="mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
            <p class="mb-0 opacity-75">Here's what's happening with your website today.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-light">
                <i class="bi bi-box-arrow-up-right me-2"></i>Visit Website
            </a>
        </div>
    </div>
</div>

<!-- Traffic Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="bento-card h-100">
            <h4 class="mb-4">Weekly Traffic <small class="text-muted fs-6">(Last 7 Days)</small></h4>
            <div style="height: 250px;">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="bento-card h-100">
            <h4 class="mb-4">Monthly Traffic <small class="text-muted fs-6">(Last 12 Months)</small></h4>
            <div style="height: 250px;">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('all.project') }}" class="text-decoration-none">
            <div class="bento-card-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="bento-card-stat-label mb-2">Total Projects</p>
                        <h2 class="bento-card-stat-value">{{ $projectCount }}</h2>
                        <a href="{{ route('all.project') }}" class="bento-card-stat-link">View All →</a>
                    </div>
                    <i class="bi bi-box-seam bento-card-stat-icon" style="color: #20578f;"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('all.brand') }}" class="text-decoration-none">
            <div class="bento-card-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="bento-card-stat-label mb-2">Team Members</p>
                        <h2 class="bento-card-stat-value">{{ $teamCount }}</h2>
                        <a href="{{ route('all.brand') }}" class="bento-card-stat-link">Manage Team →</a>
                    </div>
                    <i class="bi bi-people bento-card-stat-icon" style="color: #00d4aa;"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('multi.image') }}" class="text-decoration-none">
            <div class="bento-card-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="bento-card-stat-label mb-2">Partners</p>
                        <h2 class="bento-card-stat-value">{{ $partnerCount }}</h2>
                        <a href="{{ route('multi.image') }}" class="bento-card-stat-link">Manage Partners →</a>
                    </div>
                    <i class="bi bi-images bento-card-stat-icon" style="color: #ff6b35;"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-lg-3 col-md-6">
        <a href="{{ route('home.user') }}" class="text-decoration-none">
            <div class="bento-card-stat">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="bento-card-stat-label mb-2">Total Users</p>
                        <h2 class="bento-card-stat-value">{{ $userCount }}</h2>
                        <a href="{{ route('home.user') }}" class="bento-card-stat-link">User Management →</a>
                    </div>
                    <i class="bi bi-person-gear bento-card-stat-icon" style="color: #7c3aed;"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- News & Events Statistics -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="bento-card">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 48px; height: 48px; background: rgba(32, 87, 143, 0.1);">
                    <i class="bi bi-newspaper" style="font-size: 24px; color: #20578f;"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ $newsCount }}</h5>
                    <small class="text-muted">News Articles</small>
                </div>
            </div>
            <a href="{{ route('all.news') }}" class="btn btn-sm btn-admin-outline w-100">Manage News</a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="bento-card">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 48px; height: 48px; background: rgba(0, 212, 170, 0.1);">
                    <i class="bi bi-pencil-square" style="font-size: 24px; color: #00d4aa;"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ $blogCount }}</h5>
                    <small class="text-muted">Blog Posts</small>
                </div>
            </div>
            <a href="{{ route('all.blog') }}" class="btn btn-sm btn-admin-outline w-100">Manage Blog</a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="bento-card">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 48px; height: 48px; background: rgba(255, 107, 53, 0.1);">
                    <i class="bi bi-calendar-event" style="font-size: 24px; color: #ff6b35;"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ $eventCount }}</h5>
                    <small class="text-muted">Events</small>
                </div>
            </div>
            <a href="{{ route('all.event') }}" class="btn btn-sm btn-admin-outline w-100">Manage Events</a>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="bento-card">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                     style="width: 48px; height: 48px; background: rgba(124, 58, 237, 0.1);">
                    <i class="bi bi-camera-video" style="font-size: 24px; color: #7c3aed;"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ $mediaCount }}</h5>
                    <small class="text-muted">Media Coverage</small>
                </div>
            </div>
            <a href="{{ route('all.media') }}" class="btn btn-sm btn-admin-outline w-100">Manage Media</a>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row">
    <div class="col-lg-8">
        <div class="bento-card">
            <h4 class="mb-4">Recent Activity</h4>
            @forelse($recentLogs as $log)
                <div class="d-flex align-items-start mb-3 pb-3 border-bottom">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                         style="width: 40px; height: 40px; background: rgba(32, 87, 143, 0.1);">
                        <i class="bi bi-activity" style="color: #20578f;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-1"><strong>{{ $log->user_name }}</strong></p>
                        <p class="mb-1 text-muted small">{{ $log->comment }}</p>
                        <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center py-4">No recent activity</p>
            @endforelse
            
            <a href="{{ route('logs') }}" class="btn btn-admin-outline w-100 mt-3">View All Logs</a>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="bento-card">
            <h4 class="mb-4">Quick Actions</h4>
            <div class="d-grid gap-2">
                <a href="{{ route('add.project') }}" class="btn btn-admin-primary">
                    <i class="bi bi-plus-circle me-2"></i>Add New Project
                </a>
                <a href="{{ route('add.news') }}" class="btn btn-admin-outline">
                    <i class="bi bi-plus-circle me-2"></i>Add News Article
                </a>
                <a href="{{ route('store.image') }}" class="btn btn-admin-outline">
                    <i class="bi bi-plus-circle me-2"></i>Add Partner
                </a>
                <a href="{{ route('add.slider') }}" class="btn btn-admin-outline">
                    <i class="bi bi-plus-circle me-2"></i>Add Slider
                </a>
            </div>
        </div>

        <div class="bento-card mt-4" style="background: linear-gradient(135deg, #20578f 0%, #1a4672 100%); color: white;">
            <h5 class="mb-3">Need Help?</h5>
            <p class="mb-3" style="color: rgba(255,255,255,0.9);">Check out the documentation or contact support for assistance.</p>
            <a href="#" class="btn btn-light btn-sm">
                <i class="bi bi-book me-2"></i>View Documentation
            </a>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Common Chart Options
        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    titleColor: '#333',
                    bodyColor: '#333',
                    borderColor: '#ddd',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [2, 4], color: '#f0f0f0' },
                    ticks: { stepSize: 1 }
                },
                x: { grid: { display: false } }
            }
        };

        // Weekly Chart
        const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');
        new Chart(ctxWeekly, {
            type: 'line',
            data: {
                labels: {!! json_encode($weekDates ?? []) !!},
                datasets: [{
                    label: 'Visitors',
                    data: {!! json_encode($weekCounts ?? []) !!},
                    borderColor: '#20578f',
                    backgroundColor: 'rgba(32, 87, 143, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: commonOptions
        });

        // Monthly Chart
        const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctxMonthly, {
            type: 'bar', // Bar chart for monthly view
            data: {
                labels: {!! json_encode($monthLabels ?? []) !!},
                datasets: [{
                    label: 'Visitors',
                    data: {!! json_encode($monthCounts ?? []) !!},
                    backgroundColor: '#00d4aa',
                    borderRadius: 4,
                    hoverBackgroundColor: '#00b38f'
                }]
            },
            options: commonOptions
        });
    });
</script>
@endpush