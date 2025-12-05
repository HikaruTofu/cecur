<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <title>CECUR - Center for Climate and Urban Resilience</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Leading global research center towards urban resilience. Research on global challenges and urban resilience focusing on gender equality and inclusivity.">
    <meta name="keywords" content="climate change, urban resilience, sustainability, research, Indonesia">
    <meta name="author" content="CECUR">
    
    <!-- Google Fonts - Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3.2 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- INLINED CUSTOM CSS -->
    <style>
        :root {
            /* Modern Color Palette - Premium Blues & Accents */
            --primary-blue: #20578f;
            --primary-blue-dark: #1a4672;
            --primary-blue-light: #2d6ba8;
            --accent-teal: #00d4aa;
            --accent-orange: #ff6b35;
            --accent-purple: #7c3aed;
            --neutral-dark: #1e293b;
            --neutral-medium: #64748b;
            --neutral-light: #f1f5f9;
            --neutral-white: #ffffff;
            
            /* Typography */
            --font-primary: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --font-heading: 'Outfit', 'Inter', sans-serif;
            
            /* Spacing & Sizing */
            --nav-height: 80px;
            --border-radius-sm: 12px;
            --border-radius-md: 16px;
            --border-radius-lg: 24px;
            --border-radius-xl: 32px;
            
            /* Shadows */
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            --shadow-hover: 0 12px 48px rgba(0, 0, 0, 0.15);
            
            /* Transitions */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-base: 300ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 500ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            color: var(--neutral-dark);
            background-color: var(--neutral-light);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
            font-weight: 700;
            line-height: 1.2;
            color: var(--primary-blue);
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: color var(--transition-fast);
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        html {
            scroll-behavior: smooth;
        }

        /* FLOATING NAVBAR STYLES */
        .navbar-modern {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 64px);
            max-width: 1400px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-md);
            padding: 16px 32px;
            z-index: 1000;
            transition: all var(--transition-base);
        }

        .navbar-modern.scrolled {
            top: 10px;
            box-shadow: var(--shadow-lg);
            background: rgba(255, 255, 255, 0.95);
        }

        .navbar-modern .navbar-brand {
            font-family: var(--font-heading);
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-blue);
            transition: transform var(--transition-fast);
        }

        .navbar-modern .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-modern .nav-link {
            color: var(--neutral-dark);
            font-weight: 500;
            padding: 8px 20px;
            margin: 0 4px;
            border-radius: var(--border-radius-sm);
            transition: all var(--transition-fast);
            position: relative;
        }

        .navbar-modern .nav-link:hover {
            color: var(--primary-blue);
            background-color: rgba(32, 87, 143, 0.08);
        }

        .navbar-modern .nav-link.active {
            color: var(--primary-blue);
            background-color: rgba(32, 87, 143, 0.12);
        }

        .navbar-toggler {
            border: none;
            padding: 8px;
            background: var(--primary-blue);
            border-radius: var(--border-radius-sm);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(32, 87, 143, 0.2);
        }

        /* MEGA MENU STYLES */
        .nav-item.dropdown {
            position: relative;
        }

        /* Invisible hover bridge to prevent menu disappearing */
        .nav-item.dropdown::before {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 20px;
            background: transparent;
            z-index: 1000;
        }

        .mega-menu {
            display: none;
            position: absolute;
            top: calc(100% + 4px); /* Small gap for visual separation but bridge covers it */
            left: 50%;
            transform: translateX(-50%);
            background: var(--neutral-white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 32px;
            width: 600px;
            max-width: 90vw;
            opacity: 0;
            animation: fadeInMenu var(--transition-base) forwards;
            z-index: 1001;
        }

        @keyframes fadeInMenu {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        /* Hover trigger for mega menu */
        .nav-item.dropdown:hover .mega-menu {
            display: block;
        }

        .mega-menu-content {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 32px;
        }

        .mega-menu-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .mega-menu-link {
            padding: 12px 16px;
            border-radius: var(--border-radius-sm);
            transition: all var(--transition-fast);
            color: var(--neutral-dark);
            font-weight: 500;
            cursor: pointer;
        }

        .mega-menu-link:hover {
            background-color: rgba(32, 87, 143, 0.08);
            color: var(--primary-blue);
            transform: translateX(4px);
        }

        .mega-menu-preview {
            border-radius: var(--border-radius-md);
            overflow: hidden;
            position: relative;
            aspect-ratio: 4 / 3;
        }

        .mega-menu-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity var(--transition-base);
        }

        /* BENTO GRID SYSTEM */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            padding: 24px 0;
        }

        .bento-grid-2 {
            grid-template-columns: repeat(2, 1fr);
        }

        .bento-grid-3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .bento-grid-4 {
            grid-template-columns: repeat(4, 1fr);
        }

        .bento-card {
            background: var(--neutral-white);
            border-radius: var(--border-radius-lg);
            padding: 32px;
            box-shadow: var(--shadow-sm);
            transition: all var(--transition-base);
            position: relative;
            overflow: hidden;
        }

        .bento-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-4px);
        }

        .bento-card.span-2 {
            grid-column: span 2;
        }

        .bento-card.span-3 {
            grid-column: span 3;
        }

        .bento-card.row-span-2 {
            grid-row: span 2;
        }

        .bento-card-image {
            border-radius: var(--border-radius-md);
            overflow: hidden;
            margin-bottom: 20px;
            aspect-ratio: 16 / 9;
        }

        .bento-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform var(--transition-slow);
        }

        .bento-card:hover .bento-card-image img {
            transform: scale(1.05);
        }

        .bento-card.featured {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-light) 100%);
            color: var(--neutral-white);
        }

        .bento-card.featured h1,
        .bento-card.featured h2,
        .bento-card.featured h3 {
            color: var(--neutral-white);
        }

        /* HERO SLIDER */
        .hero-slider {
            margin-top: calc(var(--nav-height) + 40px);
            border-radius: var(--border-radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .hero-slide {
            position: relative;
            min-height: 600px;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content {
            text-align: center;
            color: var(--neutral-white);
            padding: 40px;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-lg);
            max-width: 800px;
        }

        .hero-content h1 {
            font-size: 56px;
            margin-bottom: 20px;
            color: var(--neutral-white);
        }

        .hero-content p {
            font-size: 20px;
            margin-bottom: 30px;
        }

        /* BUTTONS */
        .btn-modern {
            padding: 14px 32px;
            border-radius: var(--border-radius-md);
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all var(--transition-base);
            display: inline-block;
        }

        .btn-primary-modern {
            background: var(--primary-blue);
            color: var(--neutral-white);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary-modern:hover {
            background: var(--primary-blue-dark);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
            color: var(--neutral-white);
        }

        .btn-outline-modern {
            background: transparent;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
        }

        .btn-outline-modern:hover {
            background: var(--primary-blue);
            color: var(--neutral-white);
        }

        /* FOOTER */
        footer.modern-footer {
            background: var(--neutral-dark);
            color: var(--neutral-light);
            padding: 60px 0 30px;
            margin-top: 80px;
        }

        footer.modern-footer h5 {
            color: var(--neutral-white);
            margin-bottom: 20px;
        }

        footer.modern-footer a {
            color: var(--neutral-light);
            transition: color var(--transition-fast);
        }

        footer.modern-footer a:hover {
            color: var(--accent-teal);
        }

        footer .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
            color: var(--neutral-medium);
        }

        /* UTILITY CLASSES */
        .text-gradient {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .bento-grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
            .bento-grid-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar-modern {
                width: calc(100% - 32px);
                padding: 12px 20px;
            }
            .bento-grid,
            .bento-grid-2,
            .bento-grid-3,
            .bento-grid-4 {
                grid-template-columns: 1fr;
            }
            .bento-card.span-2,
            .bento-card.span-3 {
                grid-column: span 1;
            }
            .hero-content h1 {
                font-size: 36px;
            }
            .mega-menu {
                width: calc(100vw - 32px);
                padding: 24px;
            }
            .mega-menu-content {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .mega-menu-preview {
                display: none !important;
            }
            .mega-menu-links {
                width: 100%;
            }
        }
    </style>
    
    <!-- Additional Page Styles -->
    @stack('styles')
</head>
<body>
    
    <!-- Modern Floating Navbar -->
    @include('layouts.body.navbar')
    
    <!-- Main Content -->
    <main id="main-content">
        @yield('home_content')
    </main>
    
    <!-- Modern Footer -->
    @include('layouts.body.footer')
    
    <!-- Back to Top Button -->
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center" 
       style="position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; background: var(--primary-blue); color: white; border-radius: 50%; display: none; z-index: 999; box-shadow: var(--shadow-md); transition: all 0.3s;">
        <i class="bi bi-arrow-up"></i>
    </a>
    
    <!-- Bootstrap 5.3.2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
        
        // Back to Top Button
        const backToTop = document.querySelector('.back-to-top');
        
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.style.display = 'flex';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    </script>
    
    <!-- Additional Page Scripts -->
    @stack('scripts')
</body>
</html>
