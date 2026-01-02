@extends('layouts.app')

@section('title', 'Accueil - FUN HIGH DIGITAL')

@section('content')
<!-- Hero Section - Version Premium Ultra Moderne -->
<section class="hero-section">
    <!-- Effet de particules 3D amélioré -->
    <div id="particles-js"></div>
    
    <!-- Carrousel Parallaxe -->
    <div class="hero-carousel">
        <!-- Slide 1 - Personnalisée -->
        <div class="hero-slide active" data-slide="1" style="background-image: url('{{ asset('images/01.jpg') }}');">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.8) 0%, rgba(var(--secondary-rgb), 0.6) 100%);"></div>
            <div class="slide-content">
                <div class="content-wrapper">
                    <h1 class="hero-title" id="typing-title"></h1>
                    <p class="hero-text" id="typing-text"></p>
                    <div class="hero-cta">
                        <a href="#contact" class="cta-btn primary">Commencer un projet</a>
                        <a href="#services" class="cta-btn secondary">Nos services <i class="bi bi-arrow-down"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="hero-slide" data-slide="2" style="background-image: url('https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(41, 128, 185, 0.8) 0%, rgba(109, 213, 250, 0.6) 100%);"></div>
            <div class="slide-content">
                <div class="content-wrapper">
                    <h1 class="hero-title">Transformez vos idées en réalité</h1>
                    <p class="hero-text">Solutions digitales sur mesure pour propulser votre entreprise</p>
                    <div class="hero-cta">
                        <a href="#portfolio" class="cta-btn primary">Voir nos réalisations</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="hero-slide" data-slide="3" style="background-image: url('https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80')">
            <div class="slide-overlay" style="background: linear-gradient(135deg, rgba(142, 68, 173, 0.8) 0%, rgba(241, 148, 138, 0.6) 100%);"></div>
            <div class="slide-content">
                <div class="content-wrapper">
                    <h1 class="hero-title">L'excellence digitale</h1>
                    <p class="hero-text">Votre succès, notre passion</p>
                    <div class="hero-cta">
                        <a href="#about" class="cta-btn primary">Découvrir notre approche</a>
                    </div>
                </div>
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

    <!-- Indicateurs de slide modernes -->
    <div class="slide-indicators">
        <span class="indicator active" data-slide="1"></span>
        <span class="indicator" data-slide="2"></span>
        <span class="indicator" data-slide="3"></span>
    </div>

    <!-- Scroll hint amélioré -->
    <div class="scroll-hint">
        <div class="scroll-circle">
            <div class="scroll-arrow"></div>
        </div>
        <span>Explorer</span>
    </div>
    
    <!-- Effet de vague animé en SVG -->
    <div class="wave-divider">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 150">
            <path fill="currentColor" fill-opacity="1" d="M0,96L48,90.7C96,85,192,75,288,80C384,85,480,107,576,106.7C672,107,768,85,864,85.3C960,85,1056,107,1152,117.3C1248,128,1344,128,1392,128L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
        </svg>
    </div>
</section>

<style>
    /* Variables CSS modernes */
    :root {
        --primary-color: #6c63ff;
        --primary-rgb: 108, 99, 255;
        --secondary-color: #4d44db;
        --secondary-rgb: 77, 68, 219;
        --accent-color: #ff6584;
        --dark-color: #1a1a2e;
        --light-color: #f8f9ff;
        --transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        --text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    
    /* Reset et styles de base */
    body {
        overflow-x: hidden;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }
    
    /* Hero Section - Styles Ultra Modernes */
    .hero-section {
        width: 100%;
        height: 100vh;
        min-height: 700px;
        position: relative;
        overflow: hidden;
        background-color: var(--dark-color);
        isolation: isolate;
    }
    
    /* Particules de fond améliorées */
    #particles-js {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 1;
        opacity: 0.6;
    }
    
    /* Carrousel Parallaxe */
    .hero-carousel {
        width: 100%;
        height: 100vh;
        min-height: 700px;
        position: relative;
        perspective: 1000px;
    }
    
    .hero-slide {
        position: absolute;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        opacity: 0;
        transition: var(--transition);
        transform: translateZ(-100px) scale(1.2);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        z-index: 2;
        will-change: transform, opacity;
    }
    
    .hero-slide.active {
        opacity: 1;
        transform: translateZ(0) scale(1);
        z-index: 3;
    }
    
    .slide-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 2;
        mix-blend-mode: multiply;
    }
    
    .slide-content {
        position: relative;
        z-index: 4;
        width: 100%;
        max-width: 1200px;
        padding: 0 5%;
        transform: translateY(50px);
        opacity: 0;
        transition: transform 1.2s cubic-bezier(0.22, 1, 0.36, 1), opacity 1s ease;
    }
    
    .hero-slide.active .slide-content {
        transform: translateY(0);
        opacity: 1;
    }
    
    .content-wrapper {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .hero-title {
        font-size: clamp(2.5rem, 6vw, 4.5rem);
        font-weight: 800;
        line-height: 1.2;
        color: white;
        margin-bottom: 1.5rem;
        text-shadow: var(--text-shadow);
        letter-spacing: -0.03em;
    }
    
    .hero-text {
        font-size: clamp(1.1rem, 2vw, 1.5rem);
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 2.5rem;
        text-shadow: var(--text-shadow);
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .hero-cta {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.8rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        will-change: transform;
        position: relative;
        overflow: hidden;
        border: none;
        cursor: pointer;
    }
    
    .cta-btn.primary {
        background-color: var(--primary-color);
        color: white;
        box-shadow: 0 10px 30px rgba(var(--primary-rgb), 0.4);
    }
    
    .cta-btn.secondary {
        background-color: transparent;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
    }
    
    .cta-btn:hover {
        transform: translateY(-3px);
    }
    
    .cta-btn.primary:hover {
        box-shadow: 0 15px 40px rgba(var(--primary-rgb), 0.5);
    }
    
    .cta-btn.secondary:hover {
        border-color: white;
        background-color: rgba(255, 255, 255, 0.1);
    }
    
    .cta-btn i {
        margin-left: 0.5rem;
        transition: transform 0.3s ease;
    }
    
    .cta-btn:hover i {
        transform: translateX(3px);
    }
    
    /* Effet de vague animé */
    .wave-divider {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 150px;
        z-index: 5;
        color: white;
    }
    
    .wave-divider svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        animation: waveAnimation 15s linear infinite;
    }
    
    @keyframes waveAnimation {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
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
        padding: 0 2%;
        z-index: 10;
        pointer-events: none;
    }
    
    .control-prev, .control-next {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.15);
        border: none;
        color: white;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
        backdrop-filter: blur(5px);
        pointer-events: all;
    }
    
    .control-prev:hover, .control-next:hover {
        background-color: rgba(255, 255, 255, 0.25);
        transform: scale(1.1);
    }
    
    /* Indicateurs modernes */
    .slide-indicators {
        position: absolute;
        bottom: 100px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        gap: 12px;
    }
    
    .indicator {
        width: 14px;
        height: 14px;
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
        background: linear-gradient(to right, var(--primary-color), var(--accent-color));
        transition: var(--transition);
    }
    
    .indicator.active::after {
        left: 0;
    }
    
    .indicator.active {
        transform: scale(1.3);
    }
    
    /* Scroll hint moderne */
    .scroll-hint {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        flex-direction: column;
        align-items: center;
        color: white;
        opacity: 0.8;
        transition: opacity 0.3s ease;
        cursor: pointer;
    }
    
    .scroll-hint:hover {
        opacity: 1;
    }
    
    .scroll-circle {
        width: 40px;
        height: 60px;
        border: 2px solid white;
        border-radius: 20px;
        display: flex;
        justify-content: center;
        padding-top: 10px;
        margin-bottom: 10px;
    }
    
    .scroll-arrow {
        width: 6px;
        height: 10px;
        background-color: white;
        border-radius: 3px;
        animation: scrollBounce 2s infinite;
    }
    
    .scroll-hint span {
        font-size: 0.9rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    
    /* Animations */
    @keyframes scrollBounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(10px);
        }
        60% {
            transform: translateY(5px);
        }
    }
    
    /* Typing effect */
    #typing-title, #typing-text {
        min-height: 1em;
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
    
    /* Responsive */
    @media (max-width: 992px) {
        .hero-title {
            font-size: 3.5rem;
        }
        
        .hero-text {
            font-size: 1.2rem;
        }
        
        .hero-cta {
            flex-direction: column;
            align-items: center;
        }
        
        .cta-btn {
            width: 100%;
            max-width: 250px;
        }
    }
    
    @media (max-width: 768px) {
        .hero-section, .hero-carousel {
            min-height: 600px;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .slide-controls {
            display: none;
        }
        
        .slide-indicators {
            bottom: 80px;
        }
        
        .wave-divider {
            height: 100px;
        }
    }
    
    @media (max-width: 576px) {
        .hero-title {
            font-size: 2rem;
        }
        
        .hero-text {
            font-size: 1rem;
        }
        
        .slide-indicators {
            bottom: 70px;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialisation des particules améliorée
        particlesJS('particles-js', {
            "particles": {
                "number": {
                    "value": 100,
                    "density": {
                        "enable": true,
                        "value_area": 1000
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
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 2,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.2,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 1.5,
                    "direction": "none",
                    "random": true,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": false,
                    "attract": {
                        "enable": true,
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
                        "distance": 200,
                        "line_linked": {
                            "opacity": 0.5
                        }
                    },
                    "bubble": {
                        "distance": 400,
                        "size": 40,
                        "duration": 2,
                        "opacity": 0.8,
                        "speed": 3
                    },
                    "repulse": {
                        "distance": 200,
                        "duration": 0.4
                    },
                    "push": {
                        "particles_nb": 6
                    },
                    "remove": {
                        "particles_nb": 2
                    }
                }
            },
            "retina_detect": true
        });
        
        // Effet de dactylographie amélioré
        function typeWriter(element, text, speed, callback) {
            let i = 0;
            element.innerHTML = '';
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
                    cursor.style.animation = 'none';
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
                setTimeout(() => {
                    typeWriter(textElement, subtitleText, 50);
                }, 500);
            });
        }
        
        // Carrousel automatique amélioré avec effet parallaxe
        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.indicator');
        const prevBtn = document.querySelector('.control-prev');
        const nextBtn = document.querySelector('.control-next');
        let currentSlide = 0;
        const slideCount = slides.length;
        let slideInterval;
        let isPaused = false;
        
        function goToSlide(n) {
            slides[currentSlide].classList.remove('active');
            indicators[currentSlide].classList.remove('active');
            
            currentSlide = (n + slideCount) % slideCount;
            
            slides[currentSlide].classList.add('active');
            indicators[currentSlide].classList.add('active');
            
            // Réinitialiser le timer
            resetTimer();
        }
        
        function nextSlide() {
            goToSlide(currentSlide + 1);
        }
        
        function resetTimer() {
            clearInterval(slideInterval);
            if (!isPaused) {
                slideInterval = setInterval(nextSlide, 5000);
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
            hero.style.transform = `translateY(${scrollPosition * 0.4}px)`;
            
            // Effet de fondu sur le contenu
            const opacity = 1 - Math.min(scrollPosition / 300, 1);
            document.querySelector('.hero-slide.active .slide-content').style.opacity = opacity;
        });
        
        // Animation de la flèche de défilement
        const scrollHint = document.querySelector('.scroll-hint');
        scrollHint.addEventListener('click', () => {
            window.scrollTo({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    });
</script>

<!-- Le reste de votre contenu (services, stats, témoignages, etc.) -->


<!-- Services Section avec cards flottantes -->
<section class="services-section">
    <div class="section-bg">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
    
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <span>🎯 Nos Services</span>
            </div>
            <h2 class="section-title">
                Solutions <span class="gradient-text">Digitales</span> Innovantes
            </h2>
            <p class="section-subtitle">
                Propulsez votre entreprise vers le succès avec nos technologies de pointe
            </p>
        </div>

        <div class="services-grid">
            <div class="service-card" data-tilt>
                <div class="service-glow"></div>
                <div class="service-icon">
                    <i class="bi bi-code-slash"></i>
                </div>
                <h3>Développement Web</h3>
                <p>Applications web modernes avec React, Vue.js et Laravel. Performance et UX exceptionnelles.</p>
                <div class="service-features">
                    <span>• PWA</span>
                    <span>• E-commerce</span>
                    <span>• CMS</span>
                </div>
                <a href="{{ route('services') }}#web-development" class="service-cta">
                    <span>Explorer</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="service-card" data-tilt>
                <div class="service-glow"></div>
                <div class="service-icon">
                    <i class="bi bi-phone"></i>
                </div>
                <h3>Apps Mobile</h3>
                <p>Applications natives et cross-platform avec Flutter et React Native. Interface intuitive garantie.</p>
                <div class="service-features">
                    <span>• iOS & Android</span>
                    <span>• Cross-platform</span>
                    <span>• API</span>
                </div>
                <a href="{{ route('services') }}#mobile-apps" class="service-cta">
                    <span>Explorer</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="service-card" data-tilt>
                <div class="service-glow"></div>
                <div class="service-icon">
                    <i class="bi bi-lightning-charge"></i>
                </div>
                <h3>Marketing Digital</h3>
                <p>Stratégies data-driven pour maximiser votre ROI. SEO, SEM, et social media optimisés.</p>
                <div class="service-features">
                    <span>• SEO/SEM</span>
                    <span>• Analytics</span>
                    <span>• Social Media</span>
                </div>
                <a href="{{ route('services') }}#digital-marketing" class="service-cta">
                    <span>Explorer</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="service-card" data-tilt>
                <div class="service-glow"></div>
                <div class="service-icon">
                    <i class="bi bi-palette"></i>
                </div>
                <h3>UI/UX Design</h3>
                <p>Designs modernes et interfaces utilisateur exceptionnelles. Expérience utilisateur optimisée.</p>
                <div class="service-features">
                    <span>• Prototyping</span>
                    <span>• User Research</span>
                    <span>• Design System</span>
                </div>
                <a href="{{ route('services') }}#ui-ux-design" class="service-cta">
                    <span>Explorer</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="service-card" data-tilt>
                <div class="service-glow"></div>
                <div class="service-icon">
                    <i class="bi bi-cloud-arrow-up"></i>
                </div>
                <h3>Cloud & DevOps</h3>
                <p>Infrastructure cloud scalable et déploiement automatisé. Performance et sécurité garanties.</p>
                <div class="service-features">
                    <span>• AWS/Azure</span>
                    <span>• CI/CD</span>
                    <span>• Monitoring</span>
                </div>
                <a href="{{ route('services') }}#cloud-devops" class="service-cta">
                    <span>Explorer</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="service-card" data-tilt>
                <div class="service-glow"></div>
                <div class="service-icon">
                    <i class="bi bi-robot"></i>
                </div>
                <h3>IA & Automation</h3>
                <p>Intelligence artificielle et automatisation pour optimiser vos processus métier.</p>
                <div class="service-features">
                    <span>• Chatbots</span>
                    <span>• ML Models</span>
                    <span>• RPA</span>
                </div>
                <a href="{{ route('services') }}#ai-automation" class="service-cta">
                    <span>Explorer</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section avec animations liquides -->
<section class="stats-section">
    <div class="stats-bg">
        <div class="liquid-shape"></div>
        <div class="stats-particles"></div>
    </div>
    
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-circle">
                    <div class="stat-progress" data-percent="95"></div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="50">0</div>
                        <div class="stat-plus">+</div>
                    </div>
                </div>
                <div class="stat-label">Projets Réalisés</div>
                <div class="stat-description">Chaque projet unique</div>
            </div>

            <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-circle">
                    <div class="stat-progress" data-percent="100"></div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="15">0</div>
                        <div class="stat-plus">+</div>
                    </div>
                </div>
                <div class="stat-label">Clients Heureux</div>
                <div class="stat-description">Satisfaction garantie</div>
            </div>

            <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-circle">
                    <div class="stat-progress" data-percent="85"></div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="5">0</div>
                        <div class="stat-plus">+</div>
                    </div>
                </div>
                <div class="stat-label">Mois d'Expérience</div>
                <div class="stat-description">Croissance continue</div>
            </div>

            <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-circle">
                    <div class="stat-progress" data-percent="100"></div>
                    <div class="stat-content">
                        <div class="stat-number" data-count="100">0</div>
                        <div class="stat-percent">%</div>
                    </div>
                </div>
                <div class="stat-label">Engagement Qualité</div>
                <div class="stat-description">Excellence assurée</div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section avec effet parallaxe -->
<section class="portfolio-section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <span>🎨 Portfolio</span>
            </div>
            <h2 class="section-title">
                Nos <span class="gradient-text">Créations</span> Remarquables
            </h2>
            <p class="section-subtitle">
                Découvrez nos réalisations qui repoussent les limites du possible
            </p>
        </div>

        <div class="portfolio-gallery">
            <div class="portfolio-item" data-category="web">
                <div class="portfolio-image">
                    <img src="{{ asset('images/Plateforme.jpg') }}" alt="Plateforme E-commerce" loading="lazy">
                    <div class="portfolio-overlay">
                        <div class="portfolio-content">
                            <h3>Plateforme E-commerce Avancée</h3>
                            <p>Solution complète avec IA et analytics</p>
                            <div class="portfolio-tags">
                                <span>Laravel</span>
                                <span>Vue.js</span>
                                <span>AI</span>
                            </div>
                            <a href="#" class="portfolio-link">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="mobile">
                <div class="portfolio-image">
                    <img src="{{ asset('images/App livraison.webp') }}" alt="App de Livraison" loading="lazy">
                    <div class="portfolio-overlay">
                        <div class="portfolio-content">
                            <h3>App de Livraison Intelligente</h3>
                            <p>Géolocalisation temps réel et tracking</p>
                            <div class="portfolio-tags">
                                <span>React Native</span>
                                <span>Maps API</span>
                                <span>Real-time</span>
                            </div>
                            <a href="#" class="portfolio-link">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="portfolio-item" data-category="design">
                <div class="portfolio-image">
                    <img src="{{ asset('images/portail.avif') }}" alt="Portail Corporatif" loading="lazy">
                    <div class="portfolio-overlay">
                        <div class="portfolio-content">
                            <h3>Portail Corporatif Premium</h3>
                            <p>Design moderne et dashboard analytics</p>
                            <div class="portfolio-tags">
                                <span>Design System</span>
                                <span>Dashboard</span>
                                <span>Analytics</span>
                            </div>
                            <a href="#" class="portfolio-link">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="portfolio-cta">
            <a href="{{ route('about') }}#portfolio" class="btn-modern btn-outline">
                <span>Voir tout le portfolio</span>
                <i class="bi bi-grid-3x3-gap"></i>
            </a>
        </div>
    </div>
</section>

<!-- Testimonials avec carousel moderne -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">
                <span>💬 Témoignages</span>
            </div>
            <h2 class="section-title">
                Ce que disent nos <span class="gradient-text">Clients</span>
            </h2>
            <p class="section-subtitle">
                Leurs succès sont notre plus belle récompense
            </p>
        </div>

        <div class="testimonials-container">
            @forelse($featuredTestimonials as $index => $testimonial)
            <div class="testimonial-card {{ $index === 0 ? 'active' : '' }}">
                <div class="testimonial-bg-glow"></div>
                <div class="testimonial-header">
                    @if($testimonial->photo)
                    <div class="testimonial-avatar">
                        <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="{{ $testimonial->client_name }}">
                        <div class="avatar-ring"></div>
                    </div>
                    @else
                    <div class="testimonial-avatar">
                        <div class="avatar-placeholder">
                            {{ substr($testimonial->client_name, 0, 1) }}
                        </div>
                        <div class="avatar-ring"></div>
                    </div>
                    @endif
                    <div class="testimonial-info">
                        <h4>{{ $testimonial->client_name }}</h4>
                        @if($testimonial->client_position)
                        <p>{{ $testimonial->client_position }}</p>
                        @endif
                        <div class="testimonial-rating">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <i class="bi bi-star-fill"></i>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="testimonial-content">
                    <div class="quote-icon">
                        <i class="bi bi-quote"></i>
                    </div>
                    <p>"{{ $testimonial->content }}"</p>
                </div>
            </div>
            @empty
            <div class="no-testimonials">
                <div class="empty-state">
                    <i class="bi bi-chat-quote"></i>
                    <p>Aucun témoignage disponible</p>
                </div>
            </div>
            @endforelse
        </div>

        @if($testimonials->count() > 3)
        <div class="testimonials-cta">
            <a href="{{ route('about') }}#testimonials" class="btn-modern btn-ghost">
                <span>Plus de témoignages</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section avec effet holographique -->
<section class="cta-section">
    <div class="cta-bg">
        <div class="holographic-bg"></div>
        <div class="cta-particles"></div>
    </div>
    
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <div class="cta-badge">
                    <span>🚀 Prêt à décoller ?</span>
                </div>
                <h2>Transformons votre <span class="gradient-text">Vision</span> en Réalité</h2>
                <p>Rejoignez nos clients satisfaits et donnez vie à vos projets les plus ambitieux</p>
                
                <div class="cta-features">
                    <div class="feature-item">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>Consultation gratuite</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-clock-fill"></i>
                        <span>Devis sous 24h</span>
                    </div>
                    <div class="feature-item">
                        <i class="bi bi-shield-check-fill"></i>
                        <span>Garantie qualité</span>
                    </div>
                </div>
            </div>
            
            <div class="cta-actions">
                <a href="{{ route('contact') }}" class="btn-modern btn-primary btn-glow">
                    <span>Démarrer maintenant</span>
                    <i class="bi bi-rocket-takeoff"></i>
                </a>
                
                <div class="contact-alternative">
                    <p>Ou contactez-nous directement</p>
                    <a href="tel:+22997083208" class="phone-link">
                        <i class="bi bi-telephone-fill"></i>
                        <span>(+229) 97 08 32 08</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Variables CSS modernes */
    :root {
        --primary: #6366f1;
        --primary-light: #a5b4fc;
        --primary-dark: #4338ca;
        --secondary: #06b6d4;
        --accent: #f59e0b;
        --success: #10b981;
        --danger: #ef4444;
        --dark: #0f172a;
        --light: #f8fafc;
        --glass: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --blur: blur(20px);
        --shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --bounce: cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    /* Reset moderne */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        line-height: 1.6;
        color: var(--dark);
        overflow-x: hidden;
    }

    /* Hero Section Ultra-Moderne */
    .hero-section {
        height: 100vh;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* Mesh gradient animé */
    .mesh-gradient {
        position: absolute;
        inset: 0;
        background: linear-gradient(45deg, 
            #667eea 0%, 
            #764ba2 25%, 
            #f093fb 50%, 
            #f5576c 75%, 
            #4facfe 100%);
        background-size: 400% 400%;
        animation: meshMove 15s ease infinite;
        z-index: -3;
    }

    @keyframes meshMove {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Grid cyber avec effet néon */
    .cyber-grid {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(255,255,255,0.1) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: gridPulse 4s ease-in-out infinite;
        z-index: -2;
    }

    @keyframes gridPulse {
        0%, 100% { opacity: 0.3; }
        50% { opacity: 0.6; }
    }

    /* Carrousel moderne */
    .hero-carousel {
        position: relative;
        width: 100%;
        height: 100%;
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: scale(0.9) rotateY(15deg);
        transition: all 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        perspective: 1000px;
    }

    .hero-slide.active {
        opacity: 1;
        transform: scale(1) rotateY(0deg);
        z-index: 2;
    }

    .slide-bg {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        filter: blur(1px);
        transform: scale(1.1);
        transition: var(--transition);
    }

    .hero-slide.active .slide-bg {
        transform: scale(1);
        filter: blur(0px);
    }

    /* Glassmorphism overlay */
    .glassmorphism-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, 
            rgba(255, 255, 255, 0.1) 0%, 
            rgba(255, 255, 255, 0.05) 100%);
        backdrop-filter: var(--blur);
        z-index: 1;
    }

    .slide-content {
        position: relative;
        z-index: 3;
        text-align: center;
        max-width: 800px;
        padding: 0 2rem;
        transform: translateY(50px);
        opacity: 0;
        transition: all 1s var(--bounce);
    }

    .hero-slide.active .slide-content {
        transform: translateY(0);
        opacity: 1;
    }

    /* Hero badge moderne */
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: var(--blur);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        color: white;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 2rem;
        animation: pulse 2s infinite;
    }

    .badge-icon {
        font-size: 1.2rem;
        animation: rotate 3s linear infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Titre avec gradient animé */
    .hero-title {
        font-size: clamp(3rem, 8vw, 6rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        color: white;
    }

    .gradient-text {
        background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57);
        background-size: 300% 300%;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: gradientShift 3s ease infinite;
    }

    @keyframes gradientShift {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    .hero-subtitle {
        font-size: 1.5rem;
        color: rgba(255, 255, 255, 0.9);
        margin-bottom: 3rem;
        font-weight: 400;
    }

    /* Boutons modernes avec effet néon */
    .hero-actions {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-modern {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 1rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        overflow: hidden;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(99, 102, 241, 0.6);
    }

    .btn-ghost {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: var(--blur);
    }

    .btn-ghost:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }

    .btn-outline {
        background: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
    }

    .btn-outline:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .btn-glow {
        position: relative;
        overflow: visible;
    }

    .btn-glow::before {
        content: '';
        position: absolute;
        inset: -2px;
        background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
        border-radius: 50px;
        z-index: -1;
        filter: blur(10px);
        opacity: 0;
        transition: var(--transition);
    }

    .btn-glow:hover::before {
        opacity: 0.7;
    }

    /* Contrôles modernes */
    .slide-controls {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        transform: translateY(-50%);
        display: flex;
        justify-content: space-between;
        padding: 0 2rem;
        z-index: 10;
        pointer-events: none;
    }

    .control-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: var(--blur);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        transition: var(--transition);
        pointer-events: auto;
        position: relative;
        overflow: hidden;
    }

    .control-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.1);
    }

    .btn-ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    /* Indicateurs modernes */
    .slide-indicators {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 1rem;
        z-index: 10;
    }

    .indicator {
        width: 60px;
        height: 4px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 2px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .indicator-progress {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        border-radius: 2px;
        width: 0;
        transition: width 3s linear;
    }

    .indicator.active .indicator-progress {
        width: 100%;
    }

    /* Scroll indicator */
    .scroll-indicator {
        position: absolute;
        bottom: 2rem;
        right: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        color: white;
        cursor: pointer;
        animation: bounce 2s infinite;
    }

    .scroll-wheel {
        width: 30px;
        height: 50px;
        border: 2px solid rgba(255, 255, 255, 0.6);
        border-radius: 15px;
        position: relative;
    }

    .scroll-dot {
        width: 6px;
        height: 6px;
        background: white;
        border-radius: 50%;
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        animation: scrollDot 2s infinite;
    }

    @keyframes scrollDot {
        0%, 100% { top: 10px; opacity: 1; }
        50% { top: 30px; opacity: 0.3; }
    }

    .scroll-text {
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }

    /* Services Section */
    .services-section {
        padding: 8rem 0;
        position: relative;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .section-bg {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .floating-shapes {
        position: absolute;
        inset: 0;
    }

    .shape {
        position: absolute;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        opacity: 0.1;
        animation: float 6s ease-in-out infinite;
    }

    .shape-1 {
        width: 200px;
        height: 200px;
        top: 10%;
        right: 10%;
        animation-delay: 0s;
    }

    .shape-2 {
        width: 150px;
        height: 150px;
        bottom: 20%;
        left: 5%;
        animation-delay: 2s;
    }

    .shape-3 {
        width: 100px;
        height: 100px;
        top: 60%;
        right: 20%;
        animation-delay: 4s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
        position: relative;
        z-index: 2;
    }

    /* Section Headers */
    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-badge {
        display: inline-block;
        padding: 0.5rem 1.5rem;
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary);
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .section-title {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        color: var(--dark);
    }

    .section-subtitle {
        font-size: 1.25rem;
        color: #64748b;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Services Grid */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .service-card {
        position: relative;
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        transition: all 0.5s var(--bounce);
        border: 1px solid rgba(0, 0, 0, 0.05);
        overflow: hidden;
        cursor: pointer;
    }

    .service-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .service-card:hover {
        transform: translateY(-10px) rotateX(5deg);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
    }

    .service-card:hover::before {
        opacity: 0.05;
    }

    .service-glow {
        position: absolute;
        inset: -2px;
        background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
        border-radius: 22px;
        z-index: -2;
        filter: blur(20px);
        opacity: 0;
        transition: var(--transition);
    }

    .service-card:hover .service-glow {
        opacity: 0.3;
    }

    .service-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }

    .service-icon::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transform: translateX(-100%);
        transition: var(--transition);
    }

    .service-card:hover .service-icon::before {
        transform: translateX(100%);
    }

    .service-card h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--dark);
    }

    .service-card p {
        color: #64748b;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .service-features {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }

    .service-features span {
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary);
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .service-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary);
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
    }

    .service-cta:hover {
        gap: 1rem;
        color: var(--secondary);
    }

    /* Stats Section */
    .stats-section {
        padding: 6rem 0;
        position: relative;
        background: var(--dark);
        color: white;
    }

    .stats-bg {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .liquid-shape {
        position: absolute;
        inset: 0;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        opacity: 0.1;
        filter: blur(100px);
        border-radius: 50%;
        animation: liquidMove 8s ease-in-out infinite;
    }

    @keyframes liquidMove {
        0%, 100% { transform: scale(1) translate(0, 0); }
        25% { transform: scale(1.2) translate(10%, -5%); }
        50% { transform: scale(0.8) translate(-5%, 10%); }
        75% { transform: scale(1.1) translate(-10%, -10%); }
    }

    .stats-particles {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 50px 50px;
        animation: particlesMove 20s linear infinite;
    }

    @keyframes particlesMove {
        from { background-position: 0 0; }
        to { background-position: 50px 50px; }
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 3rem;
        position: relative;
        z-index: 2;
    }

    .stat-item {
        text-align: center;
    }

    .stat-circle {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto 1.5rem;
    }

    .stat-progress {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: conic-gradient(var(--primary) 0deg, var(--secondary) 180deg, transparent 180deg);
        padding: 10px;
        transition: all 2s ease-out;
        transform: rotate(-90deg);
    }

    .stat-progress::before {
        content: '';
        position: absolute;
        inset: 10px;
        border-radius: 50%;
        background: var(--dark);
    }

    .stat-content {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        line-height: 1;
    }

    .stat-plus, .stat-percent {
        font-size: 1.5rem;
        color: var(--primary);
        font-weight: 700;
    }

    .stat-label {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .stat-description {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.7);
    }

    /* Portfolio Section */
    .portfolio-section {
        padding: 8rem 0;
        background: white;
    }

    .portfolio-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .portfolio-item {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        aspect-ratio: 4/3;
        cursor: pointer;
        transition: var(--transition);
    }

    .portfolio-item:hover {
        transform: translateY(-10px);
    }

    .portfolio-image {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .portfolio-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .portfolio-item:hover .portfolio-image img {
        transform: scale(1.1);
    }

    .portfolio-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.9), rgba(6, 182, 212, 0.9));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition);
    }

    .portfolio-item:hover .portfolio-overlay {
        opacity: 1;
    }

    .portfolio-content {
        text-align: center;
        color: white;
        padding: 2rem;
        transform: translateY(20px);
        transition: var(--transition);
    }

    .portfolio-item:hover .portfolio-content {
        transform: translateY(0);
    }

    .portfolio-content h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .portfolio-content p {
        margin-bottom: 1.5rem;
        opacity: 0.9;
    }

    .portfolio-tags {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .portfolio-tags span {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .portfolio-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 50%;
        font-size: 1.2rem;
        transition: var(--transition);
    }

    .portfolio-link:hover {
        background: white;
        color: var(--primary);
        transform: rotate(45deg);
    }

    .portfolio-cta {
        text-align: center;
        margin-top: 3rem;
    }

    /* Testimonials Section */
    .testimonials-section {
        padding: 8rem 0;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .testimonials-container {
        position: relative;
        max-width: 800px;
        margin: 3rem auto 0;
        min-height: 400px;
    }

    .testimonial-card {
        position: absolute;
        inset: 0;
        background: white;
        border-radius: 20px;
        padding: 3rem;
        opacity: 0;
        transform: translateX(100px);
        transition: all 0.8s var(--bounce);
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .testimonial-card.active {
        opacity: 1;
        transform: translateX(0);
    }

    .testimonial-bg-glow {
        position: absolute;
        inset: -2px;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        border-radius: 22px;
        z-index: -1;
        filter: blur(20px);
        opacity: 0.1;
    }

    .testimonial-header {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
    }

    .testimonial-avatar {
        position: relative;
        width: 80px;
        height: 80px;
        margin-right: 1.5rem;
        flex-shrink: 0;
    }

    .testimonial-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .avatar-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .avatar-ring {
        position: absolute;
        inset: -3px;
        border: 2px solid var(--primary);
        border-radius: 50%;
        opacity: 0.3;
        animation: pulse 2s infinite;
    }

    .testimonial-info h4 {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .testimonial-info p {
        color: #64748b;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }

    .testimonial-rating {
        color: #fbbf24;
        font-size: 1.2rem;
    }

    .testimonial-content {
        position: relative;
    }

    .quote-icon {
        position: absolute;
        top: -1rem;
        right: 0;
        font-size: 3rem;
        color: rgba(99, 102, 241, 0.1);
    }

    .testimonial-content p {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #374151;
        font-style: italic;
        position: relative;
        z-index: 2;
    }

    .testimonials-cta {
        text-align: center;
        margin-top: 3rem;
    }

    .no-testimonials {
        text-align: center;
        padding: 4rem 0;
    }

    .empty-state i {
        font-size: 3rem;
        color: #d1d5db;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: #9ca3af;
        font-size: 1.1rem;
    }

    /* CTA Section */
    .cta-section {
        padding: 8rem 0;
        position: relative;
        overflow: hidden;
    }

    .cta-bg {
        position: absolute;
        inset: 0;
    }

    .holographic-bg {
        position: absolute;
        inset: 0;
        background: linear-gradient(45deg, 
            #667eea 0%, 
            #764ba2 25%, 
            #f093fb 50%, 
            #f5576c 75%, 
            #4facfe 100%);
        background-size: 400% 400%;
        animation: holographicShift 8s ease infinite;
    }

    @keyframes holographicShift {
        0%, 100% { background-position: 0% 50%; }
        25% { background-position: 100% 50%; }
        50% { background-position: 50% 100%; }
        75% { background-position: 50% 0%; }
    }

    .cta-particles {
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle, rgba(255,255,255,0.3) 1px, transparent 1px);
        background-size: 30px 30px;
        animation: particlesFloat 15s linear infinite;
    }

    @keyframes particlesFloat {
        from { transform: translateY(0); }
        to { transform: translateY(-30px); }
    }

    .cta-content {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 4rem;
        align-items: center;
        position: relative;
        z-index: 2;
        color: white;
    }

    .cta-badge {
        display: inline-block;
        padding: 0.5rem 1.5rem;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50px;
        font-weight: 600;
        margin-bottom: 1.5rem;
        backdrop-filter: var(--blur);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .cta-text h2 {
        font-size: clamp(2.5rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
    }

    .cta-text p {
        font-size: 1.25rem;
        opacity: 0.9;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .cta-features {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .feature-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .feature-item i {
        font-size: 1.2rem;
        color: var(--accent);
    }

    .cta-actions {
        text-align: center;
    }

    .contact-alternative {
        margin-top: 2rem;
        opacity: 0.8;
    }

    .contact-alternative p {
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .phone-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: white;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
    }

    .phone-link:hover {
        color: var(--accent);
        transform: translateY(-2px);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .services-grid {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .portfolio-gallery {
            grid-template-columns: 1fr;
        }
        
        .cta-content {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 3rem;
        }
    }

    @media (max-width: 768px) {
        .hero-actions {
            flex-direction: column;
            align-items: center;
        }
        
        .slide-controls {
            display: none;
        }
        
        .services-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .service-card {
            padding: 2rem;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }
        
        .testimonial-card {
            padding: 2rem;
        }
        
        .section-title {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
        }
        
        .scroll-indicator {
            bottom: 1rem;
            right: 1rem;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialisation des particules modernes
        particlesJS('particles-js', {
            "particles": {
                "number": {
                    "value": 100,
                    "density": {
                        "enable": true,
                        "value_area": 1000
                    }
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": ["circle", "triangle"],
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    },
                    "polygon": {
                        "nb_sides": 6
                    }
                },
                "opacity": {
                    "value": 0.3,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 2,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.2,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 1,
                    "direction": "none",
                    "random": true,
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
                        "distance": 200,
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

        // Effet de dactylographie moderne
        function modernTypeWriter(element, text, speed, callback) {
            let i = 0;
            element.innerHTML = '';
            
            function typing() {
                if (i < text.length) {
                    element.innerHTML = text.substring(0, i + 1) + '<span class="typing-cursor">|</span>';
                    i++;
                    setTimeout(typing, speed + Math.random() * 50);
                } else {
                    element.innerHTML = text;
                    if (callback) callback();
                }
            }
            typing();
        }

        // Messages pour l'effet de dactylographie
        const titleText = "Bonjour cher visiteur";
        const subtitleText = "Créons ensemble l'avenir numérique de votre entreprise";

        // Démarrer l'effet de dactylographie
        const titleElement = document.getElementById('typing-title');
        const textElement = document.getElementById('typing-text');

        if (titleElement && textElement) {
            setTimeout(() => {
                modernTypeWriter(titleElement, titleText, 80, function() {
                    setTimeout(() => {
                        modernTypeWriter(textElement, subtitleText, 40);
                    }, 500);
                });
            }, 1000);
        }

        // Carrousel moderne amélioré
        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.indicator');
        const prevBtn = document.querySelector('.control-prev');
        const nextBtn = document.querySelector('.control-next');
        let currentSlide = 0;
        const slideCount = slides.length;
        let slideInterval;
        let isPaused = false;

        // Fonction pour changer de slide avec animations fluides
        function goToSlide(n) {
            // Arrêter l'animation de progression actuelle
            indicators[currentSlide].classList.remove('active');
            slides[currentSlide].classList.remove('active');

            currentSlide = (n + slideCount) % slideCount;

            // Démarrer la nouvelle slide avec animations
            slides[currentSlide].classList.add('active');
            indicators[currentSlide].classList.add('active');

            resetTimer();
        }

        function nextSlide() {
            goToSlide(currentSlide + 1);
        }

        function resetTimer() {
            clearInterval(slideInterval);
            if (!isPaused) {
                slideInterval = setInterval(nextSlide, 5000);
            }
        }

        // Démarrer le carrousel
        resetTimer();

        // Contrôles avec effet ripple
        function createRipple(e) {
            const button = e.currentTarget;
            const ripple = button.querySelector('.btn-ripple');
            const rect = button.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.transform = 'scale(0)';
            
            requestAnimationFrame(() => {
                ripple.style.transform = 'scale(1)';
            });
        }

        nextBtn.addEventListener('click', (e) => {
            createRipple(e);
            nextSlide();
        });

        prevBtn.addEventListener('click', (e) => {
            createRipple(e);
            goToSlide(currentSlide - 1);
        });

        // Indicateurs interactifs
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                goToSlide(index);
            });
        });

        // Pause/reprise au survol
        const heroCarousel = document.querySelector('.hero-carousel');
        heroCarousel.addEventListener('mouseenter', () => {
            isPaused = true;
            clearInterval(slideInterval);
        });

        heroCarousel.addEventListener('mouseleave', () => {
            isPaused = false;
            resetTimer();
        });

        // Navigation clavier améliorée
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight' || e.key === ' ') {
                e.preventDefault();
                nextSlide();
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                goToSlide(currentSlide - 1);
            }
        });

        // Animation des stats avec intersection observer
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateStats();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, observerOptions);

        const statsSection = document.querySelector('.stats-section');
        if (statsSection) {
            statsObserver.observe(statsSection);
        }

        function animateStats() {
            const statNumbers = document.querySelectorAll('.stat-number');
            const statProgresses = document.querySelectorAll('.stat-progress');

            statNumbers.forEach((stat, index) => {
                const target = parseInt(stat.getAttribute('data-count'));
                const duration = 2000;
                const increment = target / (duration / 16);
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

                // Démarrer l'animation avec un délai
                setTimeout(updateNumber, index * 200);
            });

            // Animer les cercles de progression
            statProgresses.forEach((progress, index) => {
                const percent = parseInt(progress.getAttribute('data-percent'));
                setTimeout(() => {
                    progress.style.background = `conic-gradient(#6366f1 ${percent * 3.6}deg, transparent ${percent * 3.6}deg)`;
                }, index * 200);
            });
        }

        // Effet tilt sur les cartes de service
        const serviceCards = document.querySelectorAll('[data-tilt]');
        
        serviceCards.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 10;
                const rotateY = (centerX - x) / 10;
                
                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)';
            });
        });

        // Parallaxe fluide au scroll
        let ticking = false;
        
        function updateParallax() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            // Effet parallaxe sur le hero
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.style.transform = `translateY(${rate}px)`;
            }
            
            // Effet sur les formes flottantes
            const shapes = document.querySelectorAll('.shape');
            shapes.forEach((shape, index) => {
                const speed = 0.2 + (index * 0.1);
                shape.style.transform = `translateY(${scrolled * speed}px)`;
            });
            
            ticking = false;
        }
        
        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }
        
        window.addEventListener('scroll', requestTick);

        // Animation des éléments au scroll
        const animateOnScroll = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observer tous les éléments avec data-aos
        document.querySelectorAll('[data-aos]').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(50px)';
            el.style.transition = 'all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            animateOnScroll.observe(el);
        });

        // Smooth scroll pour les liens internes
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Scroll indicator animé
        const scrollIndicator = document.querySelector('.scroll-indicator');
        if (scrollIndicator) {
            scrollIndicator.addEventListener('click', () => {
                window.scrollTo({
                    top: window.innerHeight,
                    behavior: 'smooth'
                });
            });
        }

        // Gestion du carousel de témoignages
        const testimonialCards = document.querySelectorAll('.testimonial-card');
        let currentTestimonial = 0;

        function showTestimonial(index) {
            testimonialCards.forEach((card, i) => {
                card.classList.toggle('active', i === index);
            });
        }

        function nextTestimonial() {
            currentTestimonial = (currentTestimonial + 1) % testimonialCards.length;
            showTestimonial(currentTestimonial);
        }

        // Auto-rotation des témoignages
        if (testimonialCards.length > 1) {
            setInterval(nextTestimonial, 6000);
        }

        // Validation moderne du formulaire de contact
        const form = document.querySelector('.needs-validation');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            });

            // Validation en temps réel
            const inputs = form.querySelectorAll('input, textarea, select');
            inputs.forEach(input => {
                input.addEventListener('blur', () => {
                    if (input.checkValidity()) {
                        input.classList.remove('is-invalid');
                        input.classList.add('is-valid');
                    } else {
                        input.classList.remove('is-valid');
                        input.classList.add('is-invalid');
                    }
                });
            });
        }

        // Preloader moderne (optionnel)
        const preloader = document.createElement('div');
        preloader.className = 'preloader';
        preloader.innerHTML = `
            <div class="preloader-content">
                <div class="preloader-logo">
                    <span class="gradient-text">FUN HIGH DIGITAL</span>
                </div>
                <div class="preloader-spinner">
                    <div class="spinner-ring"></div>
                    <div class="spinner-ring"></div>
                    <div class="spinner-ring"></div>
                </div>
            </div>
        `;
        
        // Styles du preloader
        const preloaderStyles = `
            .preloader {
                position: fixed;
                inset: 0;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                transition: opacity 0.5s ease;
            }
            
            .preloader-content {
                text-align: center;
                color: white;
            }
            
            .preloader-logo {
                font-size: 2rem;
                font-weight: 800;
                margin-bottom: 2rem;
            }
            
            .preloader-spinner {
                position: relative;
                width: 80px;
                height: 80px;
                margin: 0 auto;
            }
            
            .spinner-ring {
                position: absolute;
                border: 2px solid transparent;
                border-top: 2px solid white;
                border-radius: 50%;
                animation: spin 1s linear infinite;
            }
            
            .spinner-ring:nth-child(1) {
                width: 60px;
                height: 60px;
                top: 10px;
                left: 10px;
                animation-delay: 0s;
            }
            
            .spinner-ring:nth-child(2) {
                width: 40px;
                height: 40px;
                top: 20px;
                left: 20px;
                animation-delay: 0.2s;
            }
            
            .spinner-ring:nth-child(3) {
                width: 20px;
                height: 20px;
                top: 30px;
                left: 30px;
                animation-delay: 0.4s;
            }
            
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        `;
        
        const style = document.createElement('style');
        style.textContent = preloaderStyles;
        document.head.appendChild(style);
        document.body.appendChild(preloader);

        // Masquer le preloader après chargement
        window.addEventListener('load', () => {
            setTimeout(() => {
                preloader.style.opacity = '0';
                setTimeout(() => {
                    preloader.remove();
                    style.remove();
                }, 500);
            }, 1500);
        });

        // Optimisation des performances - Lazy loading des images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.remove('lazy');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[loading="lazy"]').forEach(img => {
                imageObserver.observe(img);
            });
        }

        // Easter egg - Konami code
        let konamiCode = [];
        const konamiSequence = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65]; // ↑↑↓↓←→←→BA

        document.addEventListener('keydown', (e) => {
            konamiCode.push(e.keyCode);
            if (konamiCode.length > konamiSequence.length) {
                konamiCode.shift();
            }
            
            if (JSON.stringify(konamiCode) === JSON.stringify(konamiSequence)) {
                // Activer l'effet rainbow
                document.body.style.background = 'linear-gradient(45deg, #ff0000, #ff8000, #ffff00, #80ff00, #00ff00, #00ff80, #00ffff, #0080ff, #0000ff, #8000ff, #ff00ff, #ff0080)';
                document.body.style.backgroundSize = '400% 400%';
                document.body.style.animation = 'rainbow 2s linear infinite';
                
                setTimeout(() => {
                    document.body.style.background = '';
                    document.body.style.animation = '';
                }, 5000);
                
                konamiCode = [];
            }
        });

        // Ajouter l'animation rainbow
        const rainbowStyles = `
            @keyframes rainbow {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }
        `;
        
        const rainbowStyle = document.createElement('style');
        rainbowStyle.textContent = rainbowStyles;
        document.head.appendChild(rainbowStyle);

        console.log('🎉 FUN HIGH DIGITAL - Site moderne chargé avec succès!');
        console.log('💡 Astuce: Essayez le code Konami pour une surprise!');
    });
</script>

<!-- Contact Form Section avec design moderne -->
<section class="contact-section">
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-info">
                <div class="section-badge">
                    <span>📞 Contact</span>
                </div>
                <h2 class="section-title">
                    Parlons de votre <span class="gradient-text">Projet</span>
                </h2>
                <p class="section-subtitle">
                    Transformons votre vision en réalité digitale exceptionnelle
                </p>
                
                <div class="contact-items">
                    <div class="contact-item" data-aos="fade-right" data-aos-delay="0">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Notre Bureau</h4>
                            <p>Fidjrossè, Cotonou<br>République du Bénin</p>
                        </div>
                    </div>

                    <div class="contact-item" data-aos="fade-right" data-aos-delay="100">
                        <div class="contact-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p>julessogadji789@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-item" data-aos="fade-right" data-aos-delay="200">
                        <div class="contact-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Téléphone</h4>
                            <p>(+229) 97 08 32 08</p>
                        </div>
                    </div>
                </div>
                
                <div class="social-section" data-aos="fade-right" data-aos-delay="300">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="contact-form" data-aos="fade-left">
                <form action="#" method="POST" class="modern-form needs-validation" novalidate>
                    @csrf
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" id="name" name="name" required>
                            <label for="name">Nom complet</label>
                            <div class="input-highlight"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <input type="email" id="email" name="email" required>
                            <label for="email">Adresse email</label>
                            <div class="input-highlight"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <input type="tel" id="phone" name="phone">
                            <label for="phone">Téléphone</label>
                            <div class="input-highlight"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <select id="service" name="service_interest">
                                <option value="">Sélectionnez un service</option>
                                <option value="web">Développement Web</option>
                                <option value="mobile">Applications Mobile</option>
                                <option value="marketing">Marketing Digital</option>
                                <option value="uiux">UI/UX Design</option>
                                <option value="cloud">Cloud & DevOps</option>
                                <option value="ai">IA & Automation</option>
                                <option value="other">Autre</option>
                            </select>
                            <label for="service">Service d'intérêt</label>
                            <div class="input-highlight"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <textarea id="message" name="message" rows="5" required></textarea>
                            <label for="message">Votre message</label>
                            <div class="input-highlight"></div>
                        </div>
                    </div>

                    <button type="submit" class="btn-modern btn-primary btn-glow submit-btn">
                        <span>Envoyer le message</span>
                        <i class="bi bi-send-fill"></i>
                        <div class="btn-loader">
                            <div class="loader-ring"></div>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Styles additionnels pour le formulaire de contact -->
<style>
    .contact-section {
        padding: 8rem 0;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        position: relative;
    }

    .contact-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: start;
    }

    .contact-items {
        margin: 3rem 0;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
    }

    .contact-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .contact-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary), var(--secondary));
        color: white;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .contact-details h4 {
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .contact-details p {
        color: #64748b;
        margin: 0;
        line-height: 1.6;
    }

    .social-section h4 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--dark);
    }

    .social-links {
        display: flex;
        gap: 1rem;
    }

    .social-link {
        width: 50px;
        height: 50px;
        background: white;
        color: var(--primary);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: var(--transition);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }

    .social-link:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
    }

    /* Formulaire moderne */
    .contact-form {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
    }

    .contact-form::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
    }

    .modern-form .form-group {
        margin-bottom: 2rem;
    }

    .input-group {
        position: relative;
    }

    .input-group input,
    .input-group select,
    .input-group textarea {
        width: 100%;
        padding: 1.2rem 1rem 0.8rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: var(--transition);
        background: #f8fafc;
        resize: vertical;
    }

    .input-group label {
        position: absolute;
        top: 1.2rem;
        left: 1rem;
        font-size: 0.9rem;
        color: #64748b;
        transition: var(--transition);
        pointer-events: none;
        background: transparent;
        padding: 0 0.5rem;
    }

    .input-group input:focus,
    .input-group select:focus,
    .input-group textarea:focus {
        outline: none;
        border-color: var(--primary);
        background: white;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .input-group input:focus + label,
    .input-group input:valid + label,
    .input-group select:focus + label,
    .input-group select:valid + label,
    .input-group textarea:focus + label,
    .input-group textarea:valid + label {
        top: -0.5rem;
        font-size: 0.8rem;
        color: var(--primary);
        background: white;
        font-weight: 600;
    }

    .input-highlight {
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        transition: var(--transition);
        transform: translateX(-50%);
    }

    .input-group input:focus ~ .input-highlight,
    .input-group select:focus ~ .input-highlight,
    .input-group textarea:focus ~ .input-highlight {
        width: 100%;
    }

    .submit-btn {
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    .btn-loader {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        opacity: 0;
        transition: var(--transition);
    }

    .loader-ring {
        width: 20px;
        height: 20px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .submit-btn.loading .btn-loader {
        opacity: 1;
    }

    .submit-btn.loading span,
    .submit-btn.loading i {
        opacity: 0;
    }

    @media (max-width: 1024px) {
        .contact-wrapper {
            grid-template-columns: 1fr;
            gap: 3rem;
        }
    }

    @media (max-width: 768px) {
        .contact-section {
            padding: 6rem 0;
        }
        
        .contact-form {
            padding: 2rem;
        }
        
        .contact-item {
            padding: 1rem;
        }
        
        .contact-icon {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }
    }
</style>


@endsection