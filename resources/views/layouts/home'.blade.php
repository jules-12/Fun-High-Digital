@extends('layouts.app')

@section('title', 'Accueil - FUN HIGH DIGITAL')

@section('content')
<!-- Hero Section - Version Premium -->
<section class="hero-section">
    <!-- Particules de fond animées -->
    <div id="particles-js"></div>
    
    <!-- Carrousel 3D amélioré -->
    <div class="hero-carousel">
        <!-- Slide 1 - Personnalisée -->
        <div class="hero-slide active" data-slide="1" style="background-image: url('{{ asset('images/01.jpg') }}');">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.8) 0%, rgba(var(--secondary-rgb), 0.6) 100%);"></div>
            <div class="slide-content">
                <h1 class="display-3 fw-bold text-white mb-4" id="typing-title"></h1>
                <p class="hero-text lead text-white" id="typing-text"></p>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="hero-slide" data-slide="2" style="background-image: url('https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(41, 128, 185, 0.8) 0%, rgba(109, 213, 250, 0.6) 100%);"></div>
            <div class="slide-content">
                <h1 class="display-3 fw-bold text-white mb-4">Transformez vos idées en réalité</h1>
                <p class="hero-text lead text-white">Des solutions sur mesure pour votre croissance</p>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="hero-slide" data-slide="3" style="background-image: url('https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80')">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(142, 68, 173, 0.8) 0%, rgba(241, 148, 138, 0.6) 100%);"></div>
            <div class="slide-content">
                <h1 class="display-3 fw-bold text-white mb-4">L'excellence digitale</h1>
                <p class="hero-text lead text-white">Votre succès, notre passion</p>
            </div>
        </div>
        
        <!-- Slide 4 -->
        <div class="hero-slide" data-slide="4" style="background-image: url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(230, 126, 34, 0.8) 0%, rgba(241, 196, 15, 0.6) 100%);"></div>
            <div class="slide-content">
                <h1 class="display-3 fw-bold text-white mb-4">L'avenir commence ici</h1>
                <p class="hero-text lead text-white">Ensemble, bâtissons votre succès numérique</p>
            </div>
        </div>
    </div>

    <!-- Contrôles du carrousel -->
    <div class="slide-controls">
        <button class="control-prev" aria-label="Précédent">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button class="control-next" aria-label="Suivant">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>

    <!-- Indicateurs de slide améliorés -->
    <div class="slide-indicators">
        <span class="indicator active" data-slide="1"></span>
        <span class="indicator" data-slide="2"></span>
        <span class="indicator" data-slide="3"></span>
        <span class="indicator" data-slide="4"></span>
    </div>

    <!-- Flèche de défilement animée -->
    <div class="scroll-down">
        <div class="scroll-arrow"></div>
        <div class="scroll-text">Explorer</div>
    </div>
    
    <!-- Effet de vague animé -->
    <div class="wave-divider">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="currentColor"></path>
            <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" fill="currentColor"></path>
            <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" fill="currentColor"></path>
        </svg>
    </div>
</section>

<style>
    /* Variables CSS étendues */
    :root {
        --primary-color: #4e54c8;
        --primary-rgb: 78, 84, 200;
        --secondary-color: #8f94fb;
        --secondary-rgb: 143, 148, 251;
        --accent-color: #ff6b6b;
        --dark-color: #2c3e50;
        --light-color: #f8f9fa;
        --transition: all 0.5s cubic-bezier(0.65, 0, 0.35, 1);
    }
    
    /* Reset et styles de base */
    body {
        overflow-x: hidden;
    }
    
    /* Hero Section - Styles Premium */
    .hero-section {
        width: 100%;
        height: 100vh;
        position: relative;
        overflow: hidden;
        background-color: var(--dark-color);
    }
    
    /* Particules de fond */
    #particles-js {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 0;
        opacity: 0.5;
    }
    
    /* Carrousel */
    .hero-carousel {
        width: 100%;
        height: 100vh;
        position: relative;
    }
    
    .hero-slide {
        position: absolute;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        opacity: 0;
        transition: var(--transition);
        transform: scale(1.1);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        z-index: 1;
    }
    
    .hero-slide::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.7) 100%);
        z-index: 1;
    }
    
    .hero-slide.active {
        opacity: 1;
        transform: scale(1);
        z-index: 2;
    }
    
    .slide-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        mix-blend-mode: multiply;
    }
    
    .slide-content {
        position: relative;
        z-index: 3;
        max-width: 800px;
        padding: 0 20px;
        transform: translateY(30px);
        transition: transform 1s cubic-bezier(0.22, 1, 0.36, 1);
    }
    
    .hero-slide.active .slide-content {
        transform: translateY(0);
    }
    
    .hero-text {
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
        font-size: 1.5rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    /* Typing effect */
    #typing-title, #typing-text {
        min-height: 1em; /* Garde l'espace pendant le chargement */
    }
    
    .typing-cursor {
        display: inline-block;
        width: 8px;
        height: 1em;
        background-color: white;
        animation: blink 1s infinite;
        vertical-align: middle;
        margin-left: 3px;
    }
    
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }
    
    /* Indicateurs */
    .slide-indicators {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 15px;
    }
    
    .indicator {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.3);
        cursor: pointer;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }
    
    .indicator::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background-color: white;
        transition: var(--transition);
    }
    
    .indicator.active::after {
        left: 0;
    }
    
    .indicator.active {
        transform: scale(1.2);
    }
    
    /* Flèche de défilement améliorée */
    .scroll-down {
        position: absolute;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
    }
    
    .scroll-arrow {
        width: 30px;
        height: 50px;
        border: 2px solid white;
        border-radius: 15px;
        position: relative;
    }
    
    .scroll-arrow::after {
        content: '';
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        background-color: white;
        border-radius: 50%;
        animation: scrollBounce 2s infinite;
    }
    
    .scroll-text {
        color: white;
        margin-top: 10px;
        font-size: 0.9rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        opacity: 0.8;
        animation: fadeInOut 2s infinite;
    }
    
    /* Effet de vague animé */
    .wave-divider {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 150px;
        z-index: 3;
        color: white;
    }
    
    .wave-divider svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
    
    /* Contrôles du carrousel */
    .slide-controls {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        transform: translateY(-50%);
        display: flex;
        justify-content: space-between;
        padding: 0 20px;
        z-index: 10;
    }
    
    .control-prev, .control-next {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        backdrop-filter: blur(5px);
    }
    
    .control-prev:hover, .control-next:hover {
        background-color: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }
    
    /* Animations */
    @keyframes scrollBounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0) translateX(-50%);
        }
        40% {
            transform: translateY(10px) translateX(-50%);
        }
        60% {
            transform: translateY(5px) translateX(-50%);
        }
    }
    
    @keyframes fadeInOut {
        0%, 100% {
            opacity: 0.6;
        }
        50% {
            opacity: 1;
        }
    }
    
    /* Effets de texte */
    h1 {
        font-size: 4rem;
        margin-bottom: 1.5rem !important;
        line-height: 1.2;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        h1 {
            font-size: 3rem;
        }
        
        .hero-text {
            font-size: 1.2rem;
        }
    }
    
    @media (max-width: 768px) {
        h1 {
            font-size: 2.5rem;
        }
        
        .slide-controls {
            display: none;
        }
        
        .slide-indicators {
            bottom: 20px;
        }
        
        .wave-divider {
            height: 100px;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialisation des particules
        particlesJS('particles-js', {
            "particles": {
                "number": {
                    "value": 80,
                    "density": {
                        "enable": true,
                        "value_area": 800
                    }
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    },
                    "polygon": {
                        "nb_sides": 5
                    }
                },
                "opacity": {
                    "value": 0.5,
                    "random": false,
                    "anim": {
                        "enable": false,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": false,
                        "speed": 40,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.4,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 2,
                    "direction": "none",
                    "random": false,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false,
                    "attract": {
                        "enable": false,
                        "rotateX": 600,
                        "rotateY": 1200
                    }
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    },
                    "resize": true
                },
                "modes": {
                    "grab": {
                        "distance": 140,
                        "line_linked": {
                            "opacity": 1
                        }
                    },
                    "bubble": {
                        "distance": 400,
                        "size": 40,
                        "duration": 2,
                        "opacity": 8,
                        "speed": 3
                    },
                    "repulse": {
                        "distance": 200,
                        "duration": 0.4
                    },
                    "push": {
                        "particles_nb": 4
                    },
                    "remove": {
                        "particles_nb": 2
                    }
                }
            },
            "retina_detect": true
        });
        
        // Effet de dactylographie pour la première slide
        function typeWriter(element, text, speed, callback) {
            let i = 0;
            element.innerHTML = ''; // Efface le contenu initial
            const cursor = document.createElement('span');
            cursor.className = 'typing-cursor';
            element.appendChild(cursor);
            
            function typing() {
                if (i < text.length) {
                    if (element.innerHTML.includes('</span>')) {
                        element.innerHTML = element.innerHTML.replace('<span class="typing-cursor"></span>', '');
                    }
                    element.innerHTML = text.substring(0, i + 1) + '<span class="typing-cursor"></span>';
                    i++;
                    setTimeout(typing, speed);
                } else {
                    cursor.style.animation = 'none'; // Arrête le clignotement
                    if (callback) callback();
                }
            }
            
            typing();
        }
        
        // Messages à afficher avec effet de dactylographie
        const titleText = "Bonjour cher visiteur, client, partenaire";
        const subtitleText = "Bienvenue chez FUN HIGH DIGITAL - Votre succès commence ici avec nos solutions digitales innovantes.";
        
        // Démarrer l'effet de dactylographie quand la première slide est active
        const firstSlide = document.querySelector('.hero-slide.active');
        if (firstSlide) {
            const titleElement = document.getElementById('typing-title');
            const textElement = document.getElementById('typing-text');
            
            typeWriter(titleElement, titleText, 100, function() {
                // Une fois le titre terminé, commencer le sous-titre
                setTimeout(() => {
                    typeWriter(textElement, subtitleText, 50);
                }, 500);
            });
        }
        
        // Carrousel automatique amélioré
        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.indicator');
        const prevBtn = document.querySelector('.control-prev');
        const nextBtn = document.querySelector('.control-next');
        let currentSlide = 0;
        const slideCount = slides.length;
        let slideInterval;
        let isPaused = false;
        
        // Fonction pour changer de slide
        function goToSlide(n) {
            slides[currentSlide].classList.remove('active');
            indicators[currentSlide].classList.remove('active');
            
            currentSlide = (n + slideCount) % slideCount;
            
            slides[currentSlide].classList.add('active');
            indicators[currentSlide].classList.add('active');
            
            // Réinitialiser le timer
            resetTimer();
        }
        
        // Défilement automatique
        function nextSlide() {
            goToSlide(currentSlide + 1);
        }
        
        function resetTimer() {
            clearInterval(slideInterval);
            if (!isPaused) {
                slideInterval = setInterval(nextSlide, 3000);
            }
        }
        
        // Démarrer le carrousel automatique
        resetTimer();
        
        // Contrôles manuels
        nextBtn.addEventListener('click', () => {
            nextSlide();
        });
        
        prevBtn.addEventListener('click', () => {
            goToSlide(currentSlide - 1);
        });
        
        // Gestion des indicateurs
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                goToSlide(index);
            });
        });
        
        // Pause au survol
        const heroCarousel = document.querySelector('.hero-carousel');
        heroCarousel.addEventListener('mouseenter', () => {
            isPaused = true;
            clearInterval(slideInterval);
        });
        
        heroCarousel.addEventListener('mouseleave', () => {
            isPaused = false;
            resetTimer();
        });
        
        // Navigation au clavier
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                nextSlide();
            } else if (e.key === 'ArrowLeft') {
                goToSlide(currentSlide - 1);
            }
        });
        
        // Effet parallaxe amélioré au scroll
        window.addEventListener('scroll', function() {
            const scrollPosition = window.scrollY;
            const hero = document.querySelector('.hero-section');
            hero.style.transform = `translateY(${scrollPosition * 0.5}px)`;
            
            // Effet de fondu sur le contenu
            const opacity = 1 - Math.min(scrollPosition / 300, 1);
            hero.querySelector('.slide-content').style.opacity = opacity;
        });
        
        // Animation de la flèche de défilement
        const scrollDown = document.querySelector('.scroll-down');
        scrollDown.addEventListener('click', () => {
            window.scrollTo({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    });
</script>

<!-- Services Preview -->
<section class="services-section py-6 bg-light position-relative overflow-hidden">
    <!-- Effet de fond décoratif -->
    <div class="service-bg-shape"></div>
    <div class="service-bg-pattern"></div>
    
    <div class="container py-5 position-relative">
        <div class="text-center mb-6">
            <h2 class="fw-bold text-uppercase mb-3 section-title">
                <span class="section-title-main" style="color: var(--primary-color);">Nos Solutions Digitales</span>
                <span class="section-title-sub">Ce que nous offrons</span>
            </h2>
            <div class="mx-auto" style="max-width: 700px;">
                <p class="lead section-subtitle">Découvrez nos services conçus pour propulser votre entreprise à l'ère numérique.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden service-card">
                    <div class="card-body p-4">
                        <div class="service-icon">
                            <i class="bi bi-globe"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Développement Web</h3>
                        <p class="mb-0">Sites vitrines, e-commerce et applications web sur mesure pour une présence en ligne optimale.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
                        <a href="{{ route('services') }}#web-development" class="service-link">
                            En savoir plus <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="service-hover-effect"></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden service-card">
                    <div class="card-body p-4">
                        <div class="service-icon">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Applications Mobile</h3>
                        <p class="mb-0">Solutions mobiles cross-platform performantes pour iOS et Android.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
                        <a href="{{ route('services') }}#mobile-apps" class="service-link">
                            En savoir plus <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="service-hover-effect"></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden service-card">
                    <div class="card-body p-4">
                        <div class="service-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Marketing Digital</h3>
                        <p class="mb-0">Stratégies digitales personnalisées pour accroître votre visibilité en ligne.</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pt-0 pb-4 px-4">
                        <a href="{{ route('services') }}#digital-marketing" class="service-link">
                            En savoir plus <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="service-hover-effect"></div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('services') }}" class="btn btn-primary btn-lg px-4 py-3 rounded-pill fw-bold btn-hover-effect">
                <span>Voir tous nos services</span>
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-6 position-relative">
    <div class="container py-5">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Projets réalisés</div>
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-count="15">0</div>
                    <div class="stat-label">Clients satisfaits</div>
                    <div class="stat-icon">
                        <i class="bi bi-emoji-smile"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-count="5">0</div>
                    <div class="stat-label">Mois d'expérience</div>
                    <div class="stat-icon">
                        <i class="bi bi-award"></i>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="stat-number" data-count="100">0</div>
                    <div class="stat-label">Engagement qualité</div>
                    <div class="stat-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Fond animé -->
    <div class="stats-bg-shape"></div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-6 bg-white position-relative">
    <div class="container py-5">
        <div class="text-center mb-6">
            <h2 class="fw-bold text-uppercase mb-3 section-title">
                <span class="section-title-main" style="color: var(--primary-color);">Ils nous font confiance</span>
                <span class="section-title-sub">Témoignages</span>
            </h2>
            <div class="mx-auto" style="max-width: 700px;">
                <p class="lead section-subtitle">Découvrez ce que nos clients disent de notre collaboration.</p>
            </div>
        </div>

        <div class="testimonials-carousel">
            @forelse($featuredTestimonials as $testimonial)
            <div class="testimonial-card">
                <div class="testimonial-header">
                    @if($testimonial->photo)
                    <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->client_name }}" loading="lazy">
                    @else
                    <div class="testimonial-avatar">
                        <i class="bi bi-person"></i>
                    </div>
                    @endif
                    <div class="testimonial-client">
                        <h5>{{ $testimonial->client_name }}</h5>
                        @if($testimonial->client_position)
                        <small>{{ $testimonial->client_position }}</small>
                        @endif
                    </div>
                </div>
                <div class="testimonial-rating">
                    @for($i = 0; $i < $testimonial->rating; $i++)
                        <i class="bi bi-star-fill"></i>
                        @endfor
                        @for($i = $testimonial->rating; $i < 5; $i++)
                            <i class="bi bi-star"></i>
                            @endfor
                </div>
                <div class="testimonial-content">
                    <p>"{{ $testimonial->content }}"</p>
                </div>
                <div class="testimonial-quote">
                    <i class="bi bi-quote"></i>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted">Aucun témoignage à afficher pour le moment.</p>
            </div>
            @endforelse
        </div>

        @if($testimonials->count() > 3)
        <div class="text-center mt-5">
            <a href="{{ route('about') }}#testimonials" class="btn btn-outline-primary btn-lg px-4 py-3 rounded-pill fw-bold">
                Voir plus de témoignages
            </a>
        </div>
        @endif
    </div>
    
    <!-- Fond décoratif -->
    <div class="testimonials-bg-shape"></div>
</section>

<!-- CTA Section -->
<section class="cta-section py-6 position-relative overflow-hidden">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <h2 class="h1 fw-bold text-white mb-3">Prêt à transformer votre projet digital ?</h2>
                <p class="lead text-white-80 mb-0">Contactez-nous dès aujourd'hui pour discuter de vos besoins.</p>
                
                <!-- Avantages en points -->
                <ul class="cta-features list-unstyled mt-4">
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Consultation gratuite et sans engagement</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Devis personnalisé sous 24h</span>
                    </li>
                    <li class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Approche sur mesure adaptée à vos besoins</span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold cta-button">
                    <i class="bi bi-chat-left-text me-2"></i> Demander un devis
                </a>
                <div class="cta-alternative mt-3">
                    <small class="text-white-80">Ou appelez-nous directement</small>
                    <div class="d-flex align-items-center justify-content-lg-end mt-1">
                        <i class="bi bi-telephone me-2"></i>
                        <a href="tel:+22997083208" class="text-white fw-bold">(+229) 97083208</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Effets de fond -->
    <div class="cta-bg-shape-1"></div>
    <div class="cta-bg-shape-2"></div>
    <div class="cta-bg-pattern"></div>
</section>

<!-- Recent Projects -->
<section class="projects-section py-6 bg-light position-relative">
    <div class="container py-5">
        <div class="text-center mb-6">
            <h2 class="fw-bold text-uppercase mb-3 section-title">
                <span class="section-title-main" style="color: var(--primary-color);">Nos Réalisations</span>
                <span class="section-title-sub">Portfolio</span>
            </h2>
            <div class="mx-auto" style="max-width: 700px;">
                <p class="lead section-subtitle">Découvrez une sélection de nos projets récents.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="project-card">
                    <div class="project-image">
                        <img src="{{ asset('images/Plateforme.jpg') }}" alt="Projet E-commerce" loading="lazy">
                        <div class="project-overlay">
                            <a href="#" class="project-view-btn">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Plateforme E-commerce</h3>
                        <p>Solution complète avec gestion de stocks et paiements sécurisés.</p>
                        <div class="project-tags">
                            <span>Développement Web</span>
                            <span>E-commerce</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="project-card">
                    <div class="project-image">
                        <img src=" {{ asset('images/App livraison.webp') }} " alt="Application Mobile" loading="lazy">
                        <div class="project-overlay">
                            <a href="#" class="project-view-btn">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Application de Livraison</h3>
                        <p>Solution mobile cross-platform pour livreurs et clients.</p>
                        <div class="project-tags">
                            <span>Mobile</span>
                            <span>React Native</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="project-card">
                    <div class="project-image">
                        <img src=" {{ asset('images/portail.avif') }} " alt="Site Corporatif" loading="lazy">
                        <div class="project-overlay">
                            <a href="#" class="project-view-btn">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                        </div>
                    </div>
                    <div class="project-info">
                        <h3>Portail Corporatif</h3>
                        <p>Site vitrine moderne avec espace administrateur complet.</p>
                        <div class="project-tags">
                            <span>Web Design</span>
                            <span>Laravel</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('about') }}#portfolio" class="btn btn-primary btn-lg px-4 py-3 rounded-pill fw-bold">
                Voir notre portfolio complet
            </a>
        </div>
    </div>
    
    <!-- Fond décoratif -->
    <div class="projects-bg-shape"></div>
</section>

<!-- Contact Form Section -->
<section class="contact-section py-6 bg-white position-relative">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <h2 class="fw-bold text-uppercase mb-4 section-title">
                    <span class="section-title-main" style="color: var(--primary-color);">Contactez-nous</span>
                    <span class="section-title-sub">Restons en contact</span>
                </h2>
                <p class="lead mb-4">Vous avez un projet ou une question ? Remplissez le formulaire et nous vous répondrons dans les plus brefs délais.</p>
                
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Notre adresse</h3>
                            <p class="mb-0">Fidjrossè, Cotonou, Bénin</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Email</h3>
                            <p class="mb-0">julessogadji789@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div>
                            <h3 class="h5 fw-bold mb-1">Téléphone</h3>
                            <p class="mb-0">(+229) 97083208</p>
                        </div>
                    </div>
                </div>
                
                <!-- Réseaux sociaux -->
                <div class="social-links mt-5">
                    <h4 class="h6 fw-bold mb-3">Suivez-nous</h4>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-link">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="social-link">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-card">
                    <form action="{{-- {{ route('contact.store') }} --}}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Nom complet" required>
                                    <label for="name">Nom complet</label>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre nom.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                                    <label for="email">Email</label>
                                    <div class="invalid-feedback">
                                        Veuillez entrer une adresse email valide.
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Téléphone">
                                    <label for="phone">Téléphone</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <select class="form-select" id="service_interest" name="service_interest">
                                        <option value="">Sélectionnez un service</option>
                                        <option value="Développement Web">Développement Web</option>
                                        <option value="Applications Mobile">Applications Mobile</option>
                                        <option value="Marketing Digital">Marketing Digital</option>
                                        <option value="Autre">Autre</option>
                                    </select>
                                    <label for="service_interest">Service concerné</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="message" name="message" placeholder="Message" style="height: 150px" required></textarea>
                                    <label for="message">Message</label>
                                    <div class="invalid-feedback">
                                        Veuillez entrer votre message.
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill">
                                    Envoyer le message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Fond décoratif -->
    <div class="contact-bg-shape"></div>
</section>

<!-- Styles supplémentaires pour les autres sections -->
<style>
    /* Styles pour la section Services */
    .services-section {
        position: relative;
        z-index: 1;
    }
    
    .service-bg-shape {
        position: absolute;
        top: -150px;
        right: -100px;
        width: 400px;
        height: 400px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        opacity: 0.1;
        z-index: -1;
        animation: float 8s ease-in-out infinite;
    }
    
    .service-bg-pattern {
        position: absolute;
        bottom: -50px;
        left: -50px;
        width: 300px;
        height: 300px;
        background-image: radial-gradient(circle, var(--primary-color) 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.05;
        z-index: -1;
    }
    
    .section-title {
        position: relative;
        display: inline-block;
    }
    
    .section-title-main {
        font-size: 2.5rem;
        display: block;
        position: relative;
        z-index: 2;
    }
    
    .section-title-sub {
        position: absolute;
        bottom: -10px;
        left: 0;
        right: 0;
        font-size: 3.5rem;
        font-weight: 800;
        color: rgba(0, 0, 0, 0.03) !important;
        z-index: 1;
        line-height: 1;
    }
    
    .section-subtitle {
        position: relative;
        z-index: 2;
    }
    
    .service-card {
        transition: var(--transition);
        border: none !important;
        position: relative;
        overflow: visible !important;
        background-color: white;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
    }
    
    .service-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 20px;
        transition: var(--transition);
    }
    
    .service-card:hover .service-icon {
        transform: rotateY(180deg);
    }
    
    .service-link {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        transition: var(--transition);
    }
    
    .service-link:hover {
        color: var(--secondary-color);
        transform: translateX(5px);
    }
    
    .service-hover-effect {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        z-index: -1;
        border-radius: 0.5rem;
        opacity: 0;
        transition: var(--transition);
    }
    
    .service-card:hover .service-hover-effect {
        opacity: 0.1;
        top: -5px;
        left: -5px;
        width: calc(100% + 10px);
        height: calc(100% + 10px);
    }
    
    .btn-hover-effect {
        position: relative;
        overflow: hidden;
        border: none;
        transition: var(--transition);
    }
    
    .btn-hover-effect span {
        position: relative;
        z-index: 2;
    }
    
    .btn-hover-effect::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: var(--transition);
    }
    
    .btn-hover-effect:hover::before {
        left: 100%;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        }
        50% {
            transform: translateY(-20px) rotate(5deg);
            border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
        }
    }
    
    /* Styles pour la section Stats */
    .stats-section {
        background-color: var(--light-color);
        z-index: 1;
    }
    
    .stat-card {
        background-color: white;
        border-radius: 15px;
        padding: 30px 20px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }
    
    .stat-number::after {
        content: '+';
        position: absolute;
        right: -15px;
        top: 10px;
        font-size: 1.5rem;
    }
    
    .stat-card:last-child .stat-number::after {
        content: '';
    }
    
    .stat-label {
        color: var(--dark-color);
        font-weight: 600;
        font-size: 1.1rem;
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1) 0%, rgba(var(--secondary-rgb), 0.1) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 15px auto 0;
        font-size: 1.5rem;
        color: var(--primary-color);
    }
    
    .stats-bg-shape {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%234e54c8' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        z-index: -1;
        opacity: 0.3;
    }
    
    /* Styles pour la section Témoignages */
    .testimonials-section {
        z-index: 1;
    }
    
    .testimonials-carousel {
        display: flex;
        gap: 30px;
        overflow-x: auto;
        padding: 20px 0;
        scroll-snap-type: x mandatory;
        scrollbar-width: none;
    }
    
    .testimonials-carousel::-webkit-scrollbar {
        display: none;
    }
    
    .testimonial-card {
        min-width: 300px;
        max-width: 350px;
        background-color: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        position: relative;
        scroll-snap-align: start;
        transition: var(--transition);
        border: 1px solid rgba(0, 0, 0, 0.03);
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }
    
    .testimonial-header {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .testimonial-header img {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
    }
    
    .testimonial-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 15px;
    }
    
    .testimonial-client h5 {
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .testimonial-client small {
        color: #6c757d;
        font-size: 0.85rem;
    }
    
    .testimonial-rating {
        color: #ffc107;
        margin-bottom: 15px;
        font-size: 1.2rem;
    }
    
    .testimonial-content p {
        font-style: italic;
        color: #495057;
        position: relative;
        padding-left: 20px;
    }
    
    .testimonial-quote {
        position: absolute;
        top: 30px;
        right: 30px;
        font-size: 3rem;
        color: rgba(var(--primary-rgb), 0.1);
        line-height: 1;
    }
    
    .testimonials-bg-shape {
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        clip-path: polygon(0 0, 100% 0, 100% 100%);
        opacity: 0.03;
        z-index: -1;
    }
    
    /* Styles pour la section CTA */
    .cta-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        position: relative;
        z-index: 1;
    }
    
    .cta-features li {
        padding: 8px 0;
    }
    
    .cta-features i {
        color: var(--accent-color);
    }
    
    .cta-button {
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    
    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }
    
    .cta-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: var(--transition);
    }
    
    .cta-button:hover::before {
        left: 100%;
    }
    
    .cta-alternative a {
        text-decoration: none;
        transition: var(--transition);
    }
    
    .cta-alternative a:hover {
        color: var(--accent-color) !important;
    }
    
    /* Effets de fond */
    .cta-bg-shape-1 {
        position: absolute;
        top: -50px;
        left: -50px;
        width: 200px;
        height: 200px;
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        z-index: -1;
        animation: float 6s ease-in-out infinite;
    }
    
    .cta-bg-shape-2 {
        position: absolute;
        bottom: -30px;
        right: -30px;
        width: 150px;
        height: 150px;
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
        z-index: -1;
        animation: float 8s ease-in-out infinite reverse;
    }
    
    .cta-bg-pattern {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 30px 30px;
        z-index: -1;
        opacity: 0.3;
    }
    
    /* Styles pour la section Projets */
    .project-card {
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
        height: 100%;
    }
    
    .project-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }
    
    .project-image {
        position: relative;
        overflow: hidden;
        height: 250px;
    }
    
    .project-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }
    
    .project-card:hover .project-image img {
        transform: scale(1.05);
    }
    
    .project-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(var(--primary-rgb), 0.7) 0%, rgba(var(--secondary-rgb), 0.7) 100%);
        opacity: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }
    
    .project-card:hover .project-overlay {
        opacity: 1;
    }
    
    .project-view-btn {
        width: 60px;
        height: 60px;
        background-color: white;
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        transition: var(--transition);
    }
    
    .project-view-btn:hover {
        transform: rotate(90deg);
    }
    
    .project-info {
        padding: 20px;
    }
    
    .project-info h3 {
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .project-info p {
        color: #6c757d;
        margin-bottom: 15px;
    }
    
    .project-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .project-tags span {
        background-color: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-color);
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .projects-bg-shape {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 300px;
        height: 300px;
        background-image: radial-gradient(circle, var(--primary-color) 1px, transparent 1px);
        background-size: 20px 20px;
        opacity: 0.05;
        z-index: -1;
    }
    
    /* Styles pour la section Contact */
    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }
    
    .contact-icon {
        width: 50px;
        height: 50px;
        background-color: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-color);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    
    .social-links {
        padding-left: 65px;
    }
    
    .social-link {
        width: 40px;
        height: 40px;
        background-color: rgba(var(--primary-rgb), 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: var(--transition);
    }
    
    .social-link:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-3px);
    }
    
    .contact-form-card {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        padding: 40px;
        position: relative;
        overflow: hidden;
    }
    
    .contact-form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--primary-color) 0%, var(--secondary-color) 100%);
    }
    
    .form-floating {
        position: relative;
        margin-bottom: 1rem;
    }
    
    .form-floating label {
        color: #6c757d;
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        padding: 16px;
        border: 1px solid #e9ecef;
        transition: var(--transition);
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(var(--primary-rgb), 0.1);
    }
    
    .contact-bg-shape {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background-color: rgba(var(--primary-rgb), 0.03);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        z-index: -1;
    }
</style>

<script>
    // Animation des chiffres
    document.addEventListener('DOMContentLoaded', function() {
        const statNumbers = document.querySelectorAll('.stat-number');
        const statsSection = document.querySelector('.stats-section');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    statNumbers.forEach(stat => {
                        const target = +stat.getAttribute('data-count');
                        const speed = 2000; // Durée de l'animation en ms
                        const increment = target / (speed / 16);
                        let current = 0;
                        
                        const updateNumber = () => {
                            current += increment;
                            if (current < target) {
                                stat.textContent = Math.floor(current);
                                requestAnimationFrame(updateNumber);
                            } else {
                                stat.textContent = target;
                            }
                        };
                        
                        updateNumber();
                    });
                    
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(statsSection);
    });
</script>
@endsection