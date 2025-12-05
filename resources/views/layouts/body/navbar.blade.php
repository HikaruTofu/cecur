@php
// Navbar data is provided by AppServiceProvider
@endphp

<nav class="navbar navbar-expand-lg navbar-modern">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('frontend/assets/img/logo2-removebg-preview.png') }}" alt="CECUR Logo" height="28" style="max-width: 90px; object-fit: contain;" class="d-inline-block align-top">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>

                <!-- About -->
                <li class="nav-item dropdown">
                    <a class="nav-link {{ request()->is('About/*') ? 'active' : '' }}" href="{{ route('show.about') }}">About</a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-links">
                                <a href="{{ route('show.about') }}" class="mega-menu-link">Our Story</a>
                                <a href="{{ route('porfolio') }}" class="mega-menu-link">Portfolio</a>
                            </div>
                            <div class="mega-menu-preview">
                                <img src="https://via.placeholder.com/600x400/20578f/ffffff?text=About+CECUR" alt="About">
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Team -->
                <li class="nav-item dropdown">
                    <a class="nav-link {{ request()->is('team') ? 'active' : '' }}" href="{{ route('show.team') }}">Team</a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-links">
                                <a href="{{ route('show.team') }}" class="mega-menu-link">Meet the Team</a>
                                @if(isset($menuTeamMembers) && $menuTeamMembers->isNotEmpty())
                                    @foreach($menuTeamMembers->take(4) as $member)
                                        <a href="{{ route('show.team') }}#{{ Str::slug($member->brand_name) }}" class="mega-menu-link" data-preview="{{ asset($member->brand_image) }}">{{ $member->jabatan }}</a>
                                    @endforeach
                                @endif
                            </div>
                            <div class="mega-menu-preview">
                                @if(isset($menuTeamMembers) && $menuTeamMembers->isNotEmpty())
                                    <img id="team-preview" src="{{ asset($menuTeamMembers->first()->brand_image) }}" alt="Team">
                                @else
                                    <img src="https://via.placeholder.com/600x400/20578f/ffffff?text=Team" alt="Team">
                                @endif
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Projects -->
                <li class="nav-item dropdown">
                    <a class="nav-link {{ request()->is('kemitraan') || request()->is('project/*') ? 'active' : '' }}" href="{{ route('show.project') }}">Our Project</a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-links">
                                <a href="{{ route('show.project') }}" class="mega-menu-link">All Projects</a>
                                @if(isset($menuProjects) && $menuProjects->isNotEmpty())
                                    @foreach($menuProjects as $project)
                                        <a href="{{ route('project.show', $project->id) }}" class="mega-menu-link" data-preview="{{ asset($project->p_image) }}">{{ Str::limit($project->name, 40) }}</a>
                                    @endforeach
                                @endif
                            </div>
                            <div class="mega-menu-preview">
                                @if(isset($menuProjects) && $menuProjects->isNotEmpty())
                                    <img id="project-preview" src="{{ asset($menuProjects->first()->p_image) }}" alt="Projects">
                                @else
                                    <img src="https://via.placeholder.com/600x400/20578f/ffffff?text=Projects" alt="Projects">
                                @endif
                            </div>
                        </div>
                    </div>
                </li>

                <!-- News -->
                <li class="nav-item dropdown">
                    <a class="nav-link {{ request()->is('news') || request()->is('blog') || request()->is('event') || request()->is('media') ? 'active' : '' }}" href="{{ route('show.news') }}">News</a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-links">
                                <a href="{{ route('show.news') }}" class="mega-menu-link" @if(isset($menuLatestNews) && $menuLatestNews) data-preview="{{ asset($menuLatestNews->image) }}" @endif>News & Updates</a>
                                <a href="{{ route('show.blog') }}" class="mega-menu-link" @if(isset($menuLatestBlog) && $menuLatestBlog) data-preview="{{ asset($menuLatestBlog->image) }}" @endif>Blog</a>
                                <a href="{{ route('show.event') }}" class="mega-menu-link" @if(isset($menuLatestEvent) && $menuLatestEvent) data-preview="{{ asset($menuLatestEvent->image) }}" @endif>Events</a>
                                <a href="{{ route('show.media') }}" class="mega-menu-link" @if(isset($menuLatestMedia) && $menuLatestMedia) data-preview="{{ asset($menuLatestMedia->image) }}" @endif>Media</a>
                            </div>
                            <div class="mega-menu-preview">
                                @if(isset($menuLatestNews) && $menuLatestNews)
                                    <img id="news-preview" src="{{ asset($menuLatestNews->image) }}" alt="News">
                                @else
                                    <img src="https://via.placeholder.com/600x400/20578f/ffffff?text=News" alt="News">
                                @endif
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Partners - V1 Style Category Links -->
                <li class="nav-item dropdown">
                    <a class="nav-link {{ request()->is('partner') ? 'active' : '' }}" href="{{ route('show.partner') }}">Partners</a>
                    <div class="mega-menu">
                        <div class="mega-menu-content">
                            <div class="mega-menu-links">
                                <a href="{{ route('show.partner') }}" class="mega-menu-link">Our Partners</a>
                                <a href="{{ route('show.partner', ['section' => 'funding']) }}" class="mega-menu-link">Funding Partners</a>
                                <a href="{{ route('show.partner', ['section' => 'city']) }}" class="mega-menu-link">Government</a>
                                <a href="{{ route('show.partner', ['section' => 'implementing']) }}" class="mega-menu-link">Implementation Partners</a>
                                <a href="{{ route('show.partner', ['section' => 'university']) }}" class="mega-menu-link">University</a>
                            </div>
                            <div class="mega-menu-preview">
                                <img src="{{ asset('frontend/assets/img/Our partner.JPG') }}" alt="Partners">
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const megaMenuLinks = document.querySelectorAll('[data-preview]');
    megaMenuLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            const previewSrc = this.getAttribute('data-preview');
            if (!previewSrc) return;
            const megaMenu = this.closest('.mega-menu');
            const previewImg = megaMenu ? megaMenu.querySelector('.mega-menu-preview img') : null;
            if (previewImg) {
                previewImg.style.opacity = '0';
                setTimeout(() => {
                    previewImg.src = previewSrc;
                    previewImg.style.opacity = '1';
                }, 150);
            }
        });
    });
    
    const navbar = document.querySelector('.navbar-modern');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }
});
</script>
