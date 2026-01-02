<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="FUN HIGH DIGITAL - Solutions digitales innovantes pour entreprises et particuliers">
    <meta name="keywords" content="digital, solutions, entreprises, développement, web, mobile">
    <meta name="author" content="FUN HIGH DIGITAL">
    <title>@yield('title', 'FUN HIGH DIGITAL - Solutions Digitales Innovantes')</title>

    <!-- Preload CSS -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"></noscript>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" media="print" onload="this.media='all'">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-color: #09104c;
            --secondary-color: #4f46e5;
            --accent-color: #06b6d4;
            --text-light: #f8fafc;
            --text-dark: #1e293b;
            --glass-bg: rgba(255, 255, 255, 0.1);
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --border-radius: 16px;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        /* Desktop: Fixed footer with padding */
        @media (min-width: 768px) {
            body {
                padding-top: 0;
                padding-bottom: 80px;
            }
            
            .footer {
                position: fixed !important;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 1020;
            }
        }

        /* Mobile: Static footer without padding */
        @media (max-width: 767px) {
            body {
                padding-top: 0;
                padding-bottom: 0;
            }
            
            .footer {
                position: static !important;
                margin-top: auto;
            }
            
            /* Ensure full height on mobile */
            html, body {
                min-height: 100vh;
            }
            
            #app-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }
            
            main {
                flex: 1;
            }
        }

        /* Enhanced Navbar */
        .navbar {
            backdrop-filter: blur(20px) saturate(180%);
            background: linear-gradient(135deg, 
                rgba(9, 16, 76, 0.95) 0%, 
                rgba(79, 70, 229, 0.9) 100%
            ) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--transition);
            box-shadow: var(--shadow-soft);
            padding: 8px 0;
        }

        .navbar.scrolled {
            background: linear-gradient(135deg, 
                rgba(9, 16, 76, 0.98) 0%, 
                rgba(79, 70, 229, 0.95) 100%
            ) !important;
            box-shadow: var(--shadow-hover);
        }

        .navbar-brand {
            transition: var(--transition);
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
        }

        .logo-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .logo-circle::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: rotate(45deg);
            transition: var(--transition);
            opacity: 0;
        }

        .logo-circle:hover {
            transform: scale(1.1) rotate(5deg);
            border-color: rgba(255, 255, 255, 0.6);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .logo-circle:hover::before {
            opacity: 1;
            animation: shimmer 0.8s ease-in-out;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }

        .text-logo {
            background: linear-gradient(135deg, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
            font-size: 1.3rem;
            letter-spacing: -0.3px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Modern Navigation Links */
        .nav-link {
            position: relative;
            font-weight: 500;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            padding: 8px 16px !important;
            border-radius: 6px;
            transition: var(--transition);
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: var(--transition);
        }

        .nav-link:hover {
            color: var(--text-light) !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            left: 100%;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: var(--text-light) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-color), #ffffff);
            border-radius: 3px;
        }

        /* Enhanced Hamburger Menu */
        .navbar-toggler {
            border: none;
            padding: 8px;
            border-radius: 8px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        .navbar-toggler:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* Modern Footer */
        .footer {
            background: linear-gradient(135deg, 
                rgba(9, 16, 76, 0.98) 0%, 
                rgba(79, 70, 229, 0.95) 100%
            );
            backdrop-filter: blur(20px) saturate(180%);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1);
        }

        .footer-content {
            padding: 12px 0;
        }

        .footer-item {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            margin: 3px;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            font-size: 0.85rem;
        }

        .footer-item:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .footer-item i {
            font-size: 0.9em;
            margin-right: 6px;
            color: var(--accent-color);
        }

        .footer-item a {
            color: var(--text-light);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-item a:hover {
            color: var(--accent-color);
        }

        .copyright {
            background: rgba(0, 0, 0, 0.2);
            padding: 8px;
            border-radius: 6px;
            margin-top: 10px;
            backdrop-filter: blur(10px);
            font-size: 0.75rem;
        }

        /* Main Content Enhancements */
        main {
            min-height: 60vh;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
        }

        /* Mobile Optimizations */
        @media (max-width: 767px) {
            .navbar-nav {
                background: rgba(0, 0, 0, 0.2);
                border-radius: 10px;
                margin-top: 12px;
                padding: 10px;
                backdrop-filter: blur(10px);
            }

            .nav-link {
                margin: 2px 0;
                text-align: center;
                padding: 6px 12px !important;
            }

            .logo-circle {
                width: 38px;
                height: 38px;
            }

            .text-logo {
                font-size: 1.1rem;
            }

            .footer-content .row > div {
                margin-bottom: 4px;
            }

            .footer-item {
                font-size: 0.8rem;
                padding: 4px 8px;
                margin: 2px;
            }

            .footer-content {
                padding: 8px 0;
            }

            .copyright {
                padding: 6px;
                margin-top: 6px;
                font-size: 0.7rem;
            }
        }

        /* Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Print Styles */
        @media print {
            .navbar, .footer { 
                display: none !important; 
            }
            body { 
                padding: 0 !important; 
            }
            * {
                box-shadow: none !important;
                background: none !important;
            }
        }

        /* Page transition effects */
        .page-transition {
            opacity: 0;
            transform: translateY(20px);
            animation: pageLoad 0.6s ease-out forwards;
        }

        @keyframes pageLoad {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    @stack('styles')
</head>

<body>
    <div id="app-container">
        <!-- NAVBAR -->
        <nav class="navbar navbar-expand-lg navbar-dark shadow-sm position-fixed w-100 top-0" id="mainNavbar" style="z-index: 1030;">
            <div class="container-fluid px-4">
                <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" aria-label="Retour à l'accueil">
                    <img src="{{ asset('images/Logo2.jpg') }}" alt="Logo FUN HIGH DIGITAL" class="logo-circle me-2" loading="lazy">
                    <span class="text-logo mb-0">FUN HIGH DIGITAL</span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                        aria-expanded="false" aria-label="Menu navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                <i class="bi bi-house-door me-1"></i>Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                <i class="bi bi-info-circle me-1"></i>À propos
                            </a>
                        </li> 
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">
                                <i class="bi bi-gear me-1"></i>Services
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                                <i class="bi bi-envelope me-1"></i>Contact
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- CONTENU PRINCIPAL -->
        <main class="container-fluid px-4 page-transition" id="main-content" style="margin-top: 65px;">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="footer text-white">
            <div class="container footer-content">
                <div class="row justify-content-center g-2">
                    <div class="col-md-auto">
                        <div class="footer-item">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span><strong>Adresse :</strong> Fidjrossè, Cotonou, Bénin</span>
                        </div>
                    </div>
                    <div class="col-md-auto">
                        <div class="footer-item">
                            <i class="bi bi-telephone-fill"></i>
                            <span><strong>Téléphone :</strong> <a href="tel:+22997083208">(+229) 97083208</a></span>
                        </div>
                    </div>
                    <div class="col-md-auto">
                        <div class="footer-item">
                            <i class="bi bi-envelope-fill"></i>
                            <span><strong>Email :</strong> <a href="mailto:julessogadji789@gmail.com">julessogadji789@gmail.com</a></span>
                        </div>
                    </div>
                </div>
                
                <div class="text-center">
                    <div class="copyright">
                        <small>
                            © <span id="current-year">{{ date('Y') }}</span> FUN HIGH DIGITAL — 
                            Solutions Digitales Innovantes | Tous droits réservés
                        </small>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update current year
            const yearElement = document.getElementById('current-year');
            if (yearElement) {
                yearElement.textContent = new Date().getFullYear();
            }

            // Navbar scroll effect
            const navbar = document.getElementById('mainNavbar');
            if (navbar) {
                window.addEventListener('scroll', function() {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    
                    if (scrollTop > 50) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                }, { passive: true });
            }

            // Auto-collapse mobile menu after click
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
            const menuToggle = document.getElementById('navbarNav');
            
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992 && menuToggle && menuToggle.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(menuToggle);
                        bsCollapse.hide();
                    }
                });
            });

            // Theme system (simple)
            const storedTheme = localStorage.getItem('theme');
            if (storedTheme && (storedTheme === 'dark' || storedTheme === 'light')) {
                document.documentElement.setAttribute('data-bs-theme', storedTheme);
            }
        });
    </script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" 
            crossorigin="anonymous"></script>

    @stack('scripts')
</body>
</html>