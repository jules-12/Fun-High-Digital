<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="FUN HIGH DIGITAL - Solutions digitales pour entreprises et particuliers">
    <title>@yield('title', 'FUN HIGH DIGITAL')</title>

    <!-- Preload CSS -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></noscript>

    <!-- Bootstrap Icons avec fallback -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" media="print" onload="this.media='all'">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    
    <style>
        :root {
            --primary-color: #09104c;
            --secondary-color: #4f46e5;
            --text-light: #ebeeee;
        }
        
        body {
            padding-top: 90px;
            padding-bottom: 90px;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            scroll-behavior: smooth;
        }

        .logo-animation {
            width: 70px;
            height: 70px;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.9; }
        }

        .navbar {
            backdrop-filter: blur(10px);
            background-color: rgba(9, 16, 76, 0.95) !important;
        }

        .nav-link {
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-link:hover {
            color: var(--text-light) !important;
            transform: translateY(-2px);
        }

        .nav-link.active {
            font-weight: 600;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--text-light);
            border-radius: 3px;
        }

        .logo-circle {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .logo-circle:hover {
            transform: rotate(15deg);
        }

        .custom-bg {
            background-color: var(--primary-color);
        }

        .footer {
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }

        @media (prefers-reduced-motion: reduce) {
            .logo-animation, .logo-circle, .nav-link {
                animation: none !important;
                transition: none !important;
            }
        }

        /* Optimisation pour l'impression */
        @media print {
            .navbar, .footer { display: none !important; }
            body { padding: 0 !important; }
        }
    </style>

    <!-- Chargement asynchrone des polices -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-bg shadow-sm fixed-top px-4 py-2">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" aria-label="Retour à l'accueil">
                <img src="{{ asset('images/Logo2.jpg') }}" alt="Logo FUN HIGH DIGITAL" class="logo-circle me-2" loading="lazy">
                <span class="fw-bold fs-4 mb-0 text-logo">FUN HIGH DIGITAL</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-expanded="false" aria-label="Menu navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link fs-5 text-white {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5 text-white {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">À propos</a>
                    </li> 
                    <li class="nav-item">
                        <a class="nav-link fs-5 text-white {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-5 text-white {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENU PRINCIPAL -->
    <main class="container mt-4" id="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer custom-bg text-white py-3 fixed-bottom">
        <div class="container">
            <div class="row justify-content-center g-3">
                <div class="col-md-auto">
                    <p class="mb-0 d-flex align-items-center justify-content-center">
                        <i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>
                        <strong>Adresse :</strong> Fidjrossè, Cotonou, Bénin
                    </p>
                </div>
                <div class="col-md-auto">
                    <p class="mb-0 d-flex align-items-center justify-content-center">
                        <i class="bi bi-telephone-fill me-2" aria-hidden="true"></i>
                        <strong>Téléphone :</strong> <a href="tel:+22997083208" class="text-white text-decoration-none">(+229) 97083208</a>
                    </p>
                </div>
                <div class="col-md-auto">
                    <p class="mb-0 d-flex align-items-center justify-content-center">
                        <i class="bi bi-envelope-fill me-2" aria-hidden="true"></i>
                        <strong>Email :</strong> <a href="mailto:julessogadji789@gmail.com" class="text-white text-decoration-none">julessogadji789@gmail.com</a>
                    </p>
                </div>
            </div>
            <div class="text-center mt-3">
                <small>© <span id="current-year">{{ date('Y') }}</span> FUN HIGH DIGITAL — Tous droits réservés</small>
            </div>
        </div>
    </footer>

    <!-- Scripts optimisés -->
    <script>
        // Chargement différé des scripts non critiques
        document.addEventListener('DOMContentLoaded', function() {
            // Mise à jour dynamique de l'année
            document.getElementById('current-year').textContent = new Date().getFullYear();
            
            // Système de thème (optionnel)
            const storedTheme = localStorage.getItem('theme');
            if (storedTheme) {
                document.documentElement.setAttribute('data-bs-theme', storedTheme);
            }
        });
    </script>
    
    <!-- Bootstrap JS avec fallback -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" 
            crossorigin="anonymous"
            async></script>
</body>
</html>