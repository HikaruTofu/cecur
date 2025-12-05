<aside class="admin-sidebar">
    <!-- Brand -->
    <div class="admin-sidebar-brand">
        <a href="{{ url('/admin') }}">
            <img src="{{ asset('frontend/assets/img/1696903700930-removebg-preview.png') }}" alt="CECUR Logo">
        </a>
    </div>

    <!-- Sidebar Menu -->
    <ul class="admin-sidebar-menu">
        
        <!-- Dashboard -->
        <li class="sidebar-menu-item">
            <a href="{{ url('/admin') }}" class="sidebar-menu-link {{ request()->is('admin') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- Content Management -->
        <li class="sidebar-menu-header">Content Management</li>
        
        <li class="sidebar-menu-item">
            <a href="{{ route('home.about') }}" class="sidebar-menu-link {{ request()->is('about/*') ? 'active' : '' }}">
                <i class="bi bi-info-circle"></i>
                <span>About</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="{{ route('all.project') }}" class="sidebar-menu-link {{ request()->is('project/*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Projects</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="{{ route('all.brand') }}" class="sidebar-menu-link {{ request()->is('brand/*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Team</span>
            </a>
        </li>

        <!-- News & Events -->
        <li class="sidebar-menu-header">News & Events</li>
        
        <li class="sidebar-menu-item">
            <a class="sidebar-collapse-btn" data-bs-toggle="collapse" href="#newsCollapse" role="button" aria-expanded="false" aria-controls="newsCollapse">
                <div class="d-flex align-items-center">
                    <i class="bi bi-newspaper"></i>
                    <span>News Management</span>
                </div>
                <i class="bi bi-chevron-down"></i>
            </a>
            <div class="collapse" id="newsCollapse">
                <ul class="sidebar-submenu">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('all.news') }}" class="sidebar-menu-link {{ request()->is('news/*') ? 'active' : '' }}">
                            <span>News</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('all.blog') }}" class="sidebar-menu-link {{ request()->is('blog/*') ? 'active' : '' }}">
                            <span>Blog</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('all.event') }}" class="sidebar-menu-link {{ request()->is('event/*') ? 'active' : '' }}">
                            <span>Events</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('all.media') }}" class="sidebar-menu-link {{ request()->is('media/*') ? 'active' : '' }}">
                            <span>Media Coverage</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Media -->
        <li class="sidebar-menu-header">Media</li>
        
        <li class="sidebar-menu-item">
            <a href="{{ route('multi.image') }}" class="sidebar-menu-link {{ request()->is('multi/*') ? 'active' : '' }}">
                <i class="bi bi-images"></i>
                <span>Partners</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="{{ route('home.slider') }}" class="sidebar-menu-link {{ request()->is('slider/*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i>
                <span>Sliders</span>
            </a>
        </li>

        <!-- Settings -->
        <li class="sidebar-menu-header">Settings</li>
        
        <li class="sidebar-menu-item">
            <a class="sidebar-collapse-btn" data-bs-toggle="collapse" href="#contactCollapse" role="button" aria-expanded="false" aria-controls="contactCollapse">
                <div class="d-flex align-items-center">
                    <i class="bi bi-envelope"></i>
                    <span>Contact</span>
                </div>
                <i class="bi bi-chevron-down"></i>
            </a>
            <div class="collapse" id="contactCollapse">
                <ul class="sidebar-submenu">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.contact') }}" class="sidebar-menu-link">
                            <span>Contact Profile</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.message') }}" class="sidebar-menu-link">
                            <span>Messages</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="sidebar-menu-item">
            <a href="{{ route('home.user') }}" class="sidebar-menu-link {{ request()->is('user/*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i>
                <span>Users</span>
            </a>
        </li>

        <li class="sidebar-menu-item">
            <a href="{{ route('logs') }}" class="sidebar-menu-link {{ request()->is('admin/log') ? 'active' : '' }}">
                <i class="bi bi-activity"></i>
                <span>Activity Logs</span>
            </a>
        </li>

    </ul>
</aside>
