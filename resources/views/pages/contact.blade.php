@extends('layouts.app')

@section('title', 'Contact - FUN HIGH DIGITAL')

@section('styles')
<style>
    :root {
        --primary-color: #4e54c8;
        --secondary-color: #8f94fb;
        --accent-color: #ff6b6b;
        --dark-color: #2c3e50;
        --light-color: #f8f9fa;
        --transition-base: all 0.3s ease-in-out;
        --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.1);
    }

    /* Hero Section Animations */
    .hero-section {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.5;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        transform: translateY(20px);
        opacity: 0;
        transition: var(--transition-base);
    }

    .hero-content.animate {
        transform: translateY(0);
        opacity: 1;
    }

    .hero-img {
        transform: scale(0.9) rotate(-5deg);
        opacity: 0;
        transition: var(--transition-base);
        transition-delay: 0.2s;
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.2));
    }

    .hero-img.animate {
        transform: scale(1) rotate(0);
        opacity: 1;
    }

    /* Contact Cards Hover Effects */
    .contact-card {
        transition: var(--transition-base);
        border: none !important;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        overflow: hidden;
        position: relative;
    }

    .contact-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-color);
        transform: scaleX(0);
        transform-origin: right;
        transition: transform 0.5s ease-in-out;
    }

    .contact-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .contact-card:hover::after {
        transform: scaleX(1);
        transform-origin: left;
    }

    .contact-card .icon-square {
        transition: var(--transition-base);
    }

    .contact-card:hover .icon-square {
        transform: rotate(15deg) scale(1.1);
        background: var(--primary-color) !important;
        color: white !important;
    }

    /* Form Animations */
    .contact-form-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: none;
        transform: perspective(1000px) rotateX(5deg);
        transition: var(--transition-base);
    }

    .contact-form-card:hover {
        transform: perspective(1000px) rotateX(0);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .form-floating label {
        transition: var(--transition-base);
    }

    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(78, 84, 200, 0.25);
        border-color: var(--primary-color);
    }

    /* Map Section */
    .map-container {
        border-radius: 16px;
        overflow: hidden;
        transform: translateZ(0);
        box-shadow: var(--shadow-md);
        transition: var(--transition-base);
    }

    .map-container:hover {
        box-shadow: var(--shadow-lg);
    }

    /* CTA Section */
    .cta-section {
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        animation: pulse 8s infinite linear;
    }

    @keyframes pulse {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Floating Elements */
    .floating {
        animation: floating 6s ease-in-out infinite;
    }

    @keyframes floating {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
        100% { transform: translateY(0px); }
    }

    /* Typing Effect */
    .typing-text {
        border-right: 3px solid var(--primary-color);
        white-space: nowrap;
        overflow: hidden;
        display: inline-block;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .hero-section {
            text-align: center;
        }
        
        .hero-img {
            max-width: 80%;
            margin: 0 auto;
        }
        
        .contact-form-card {
            transform: none !important;
        }
    }

    /* Scroll Animations */
    [data-animate] {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }

    [data-animate].animate {
        opacity: 1;
        transform: translateY(0);
    }

    /* Button Effects */
    .btn-hover-effect {
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-hover-effect::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.2);
        transition: width 0.3s ease;
        z-index: -1;
    }

    .btn-hover-effect:hover::before {
        width: 100%;
    }

    /* Alert Animation */
    .alert {
        transition: var(--transition-base);
    }

    /* Gradient Text */
    .gradient-text {
        background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="hero-content" data-animate>
                    <h1 class="display-4 fw-bold text-white mb-4">Contactez-nous</h1>
                    <p class="lead text-white-80 mb-4 typing-text" id="typing-text"></p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#contact-form" class="btn btn-light btn-lg px-4 py-2 rounded-pill fw-bold btn-hover-effect">
                            Écrire un message
                        </a>
                        <a href="tel:+22997083208" class="btn btn-outline-light btn-lg px-4 py-2 rounded-pill fw-bold btn-hover-effect">
                            <i class="bi bi-telephone me-2"></i> Appeler
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/CC.jpg') }}" alt="Contactez-nous" class="img-fluid rounded-4 shadow-lg hero-img floating" loading="lazy" data-animate>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-md-4" data-animate>
                <div class="card contact-card h-100 rounded-4 overflow-hidden">
                    <div class="card-body p-4 text-center">
                        <div class="icon-square bg-primary bg-opacity-10 text-primary rounded-3 mx-auto mb-4 p-3 d-inline-flex align-items-center justify-content-center">
                            <i class="bi bi-geo-alt fs-2"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Notre adresse</h3>
                        <address class="mb-0">
                            Fidjrossè, Cotonou<br>
                            Bénin
                        </address>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-animate>
                <div class="card contact-card h-100 rounded-4 overflow-hidden">
                    <div class="card-body p-4 text-center">
                        <div class="icon-square bg-primary bg-opacity-10 text-primary rounded-3 mx-auto mb-4 p-3 d-inline-flex align-items-center justify-content-center">
                            <i class="bi bi-envelope fs-2"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Email</h3>
                        <p class="mb-0">
                            <a href="mailto:julessogadji789@gmail.com" class="text-decoration-none">julessogadji789@gmail.com</a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-animate>
                <div class="card contact-card h-100 rounded-4 overflow-hidden">
                    <div class="card-body p-4 text-center">
                        <div class="icon-square bg-primary bg-opacity-10 text-primary rounded-3 mx-auto mb-4 p-3 d-inline-flex align-items-center justify-content-center">
                            <i class="bi bi-telephone fs-2"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-3">Téléphone</h3>
                        <p class="mb-0">
                            <a href="tel:+22997083208" class="text-decoration-none">(+229) 97083208</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-5 bg-white" id="contact-form">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5" data-animate>
                    <h2 class="fw-bold text-uppercase mb-3 gradient-text">Envoyez-nous un message</h2>
                    <div class="mx-auto" style="max-width: 600px;">
                        <p class="lead">Remplissez le formulaire ci-dessous et nous vous répondrons dans les plus brefs délais.</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 mb-5" role="alert" data-animate>
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card contact-form-card border-0 shadow-sm rounded-4 overflow-hidden" data-animate>
                    <div class="card-body p-4 p-md-5">
                        <form action="{{-- {{ route('contact.store') }} --}}" method="POST" id="contactForm">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" placeholder="Votre nom" 
                                               value="{{ old('name') }}" required>
                                        <label for="name">Nom complet</label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" placeholder="Votre email" 
                                               value="{{ old('email') }}" required>
                                        <label for="email">Adresse email</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" placeholder="Votre téléphone" 
                                       value="{{ old('phone') }}">
                                <label for="phone">Numéro de téléphone (optionnel)</label>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-3">
                                <select class="form-select @error('service_interest') is-invalid @enderror" 
                                        id="service_interest" name="service_interest">
                                    <option value="">Sélectionnez un service</option>
                                    <option value="Développement Web" {{ old('service_interest') == 'Développement Web' ? 'selected' : '' }}>Développement Web</option>
                                    <option value="Applications Mobile" {{ old('service_interest') == 'Applications Mobile' ? 'selected' : '' }}>Applications Mobile</option>
                                    <option value="Marketing Digital" {{ old('service_interest') == 'Marketing Digital' ? 'selected' : '' }}>Marketing Digital</option>
                                    <option value="Autre" {{ old('service_interest') == 'Autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                <label for="service_interest">Service concerné</label>
                                @error('service_interest')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-floating mb-4">
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" name="message" placeholder="Votre message" 
                                          style="height: 150px" required>{{ old('message') }}</textarea>
                                <label for="message">Votre message</label>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold rounded-pill btn-hover-effect" id="submitBtn">
                                    <span id="submitText">
                                        <i class="bi bi-send-fill me-2"></i> Envoyer le message
                                    </span>
                                    <span id="submitSpinner" class="d-none">
                                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                        Envoi en cours...
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="row justify-content-center" data-animate>
            <div class="col-lg-10">
                <div class="map-container">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3970.023583999157!2d2.4390973153262924!3d6.441764326150671!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1023556d8545c27f%3A0x1b8e5a9a0a7a3a5d!2sFidjross%C3%A8%2C%20Cotonou%2C%20B%C3%A9nin!5e0!3m2!1sfr!2sfr!4v1620000000000!5m2!1sfr!2sfr" 
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 cta-section">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0" data-animate>
                <h2 class="h1 fw-bold text-white mb-3">Vous avez un projet digital ?</h2>
                <p class="lead text-white-80 mb-0">Discutons-en pour trouver la meilleure solution pour votre entreprise.</p>
            </div>
            <div class="col-lg-4 text-lg-end" data-animate>
                <a href="{{ route('services') }}" class="btn btn-light btn-lg px-4 py-3 rounded-pill fw-bold btn-hover-effect floating">
                    <i class="bi bi-lightbulb me-2"></i> Découvrir nos services
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Typing effect for hero text
        const phrases = [
            "Une question, un projet ou besoin d'un devis ?",
            "Notre équipe est à votre écoute.",
            "Contactez-nous pour des solutions digitales sur mesure."
        ];
        let currentPhrase = 0;
        let currentChar = 0;
        let isDeleting = false;
        const typingElement = document.getElementById('typing-text');
        let typingTimeout;

        function typeWriter() {
            const fullTxt = phrases[currentPhrase];
            
            if (isDeleting) {
                typingElement.textContent = fullTxt.substring(0, currentChar - 1);
                currentChar--;
            } else {
                typingElement.textContent = fullTxt.substring(0, currentChar + 1);
                currentChar++;
            }

            if (!isDeleting && currentChar === fullTxt.length) {
                isDeleting = true;
                typingTimeout = setTimeout(typeWriter, 2000);
            } else if (isDeleting && currentChar === 0) {
                isDeleting = false;
                currentPhrase = (currentPhrase + 1) % phrases.length;
                typingTimeout = setTimeout(typeWriter, 500);
            } else {
                const speed = isDeleting ? 50 : 100;
                typingTimeout = setTimeout(typeWriter, speed);
            }
        }

        // Start typing effect after hero section animation
        setTimeout(typeWriter, 1500);

        // Scroll animation observer
        const animateElements = document.querySelectorAll('[data-animate]');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animateElements.forEach(el => observer.observe(el));

        // Form submission handling
        const contactForm = document.getElementById('contactForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitSpinner = document.getElementById('submitSpinner');

        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                submitText.classList.add('d-none');
                submitSpinner.classList.remove('d-none');
                submitBtn.disabled = true;
                
                // Simulate form submission (remove this in production)
                setTimeout(() => {
                    submitText.classList.remove('d-none');
                    submitSpinner.classList.add('d-none');
                    submitBtn.disabled = false;
                    
                    // Show success message (in production, this would be handled by the server response)
                    const successAlert = `
                        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-5" role="alert" data-animate>
                            <i class="bi bi-check-circle-fill me-2"></i>
                            Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                    
                    const formContainer = document.querySelector('#contact-form .container');
                    const existingAlert = document.querySelector('#contact-form .alert');
                    
                    if (existingAlert) {
                        existingAlert.remove();
                    }
                    
                    formContainer.insertAdjacentHTML('afterbegin', successAlert);
                    contactForm.reset();
                    
                    // Animate the new alert
                    const newAlert = document.querySelector('#contact-form .alert');
                    observer.observe(newAlert);
                }, 2000);
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Clean up typing effect when leaving page
        window.addEventListener('beforeunload', function() {
            clearTimeout(typingTimeout);
        });
    });
</script>
@endsection