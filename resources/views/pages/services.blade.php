@extends('layouts.app')

@section('title', 'Nos Services - FUN HIGH DIGITAL')

@section('content')
<!-- Hero Section - Version Premium -->
<section class="services-hero">
    <!-- Particules de fond animées -->
    <div id="particles-js"></div>
    
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-3 fw-bold text-white mb-4 animate__animated animate__fadeInDown">Nos Solutions Digitales</h1>
                <p class="lead text-white-80 mb-4 animate__animated animate__fadeIn animate__delay-1s">Des services sur mesure pour propulser votre entreprise à l'ère numérique.</p>
                <div class="d-flex flex-wrap gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="#services-grid" class="btn btn-light btn-lg px-4 py-3 rounded-pill fw-bold hero-btn">
                        <i class="bi bi-search me-2"></i> Découvrir nos services
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill fw-bold hero-btn">
                        <i class="bi bi-chat-left-text me-2"></i> Demander un devis
                    </a>
                </div>
            </div>
            <div class="col-lg-6 animate__animated animate__fadeInRight animate__delay-1s">
                <div class="hero-image-container">
                    <img src="{{ asset('images/dd.jpg') }}" alt="Solutions digitales" class="img-fluid" loading="lazy">
                    <div class="hero-image-glow"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Flèche de défilement animée -->
    <div class="scroll-down">
        <div class="scroll-arrow"></div>
        <div class="scroll-text">Explorer nos services</div>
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

<!-- Services Grid Section - Version Premium -->
<section class="services-grid-section py-6 position-relative" id="services-grid">
    <!-- Fond décoratif -->
    <div class="services-grid-bg-shape"></div>
    
    <div class="container py-5 position-relative">
        <div class="text-center mb-6">
            <h2 class="fw-bold text-uppercase mb-3 section-title">
                <span class="section-title-main" style="color: var(--primary-color);">Nos Offres Complètes</span>
                <span class="section-title-sub">Solutions professionnelles</span>
            </h2>
            <div class="mx-auto" style="max-width: 700px;">
                <p class="lead section-subtitle">Des services adaptés aux entreprises, institutions et particuliers</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Vente de Matériel Informatique -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h3>Vente de Matériel Informatique</h3>
                    </div>
                    <div class="service-card-body">
                        <ul class="service-features">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Ordinateurs portables et de bureau (neufs et reconditionnés)</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Imprimantes, onduleurs, routeurs, accessoires</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Livraison et installation sur site</span>
                            </li>
                        </ul>
                    </div>
                    <div class="service-card-footer">
                        <a href="{{ route('contact') }}?service=Vente+Matériel" class="service-cta-btn">
                            <span>Demander un devis</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-card-hover"></div>
                </div>
            </div>

            <!-- Maintenance Informatique -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <i class="bi bi-tools"></i>
                        </div>
                        <h3>Maintenance Professionnelle</h3>
                    </div>
                    <div class="service-card-body">
                        <ul class="service-features">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Contrats mensuels ou annuels pour entreprises</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Maintenance préventive et curative</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Dépannage rapide, assistance technique 6j/7</span>
                            </li>
                        </ul>
                    </div>
                    <div class="service-card-footer">
                        <a href="{{ route('contact') }}?service=Maintenance" class="service-cta-btn">
                            <span>Nous contacter</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-card-hover"></div>
                </div>
            </div>

            <!-- Cybersécurité -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h3>Cybersécurité</h3>
                    </div>
                    <div class="service-card-body">
                        <ul class="service-features">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Audit de sécurité des réseaux et postes</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Pare-feux, antivirus, systèmes de sauvegarde</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Formation du personnel à la sécurité numérique</span>
                            </li>
                        </ul>
                    </div>
                    <div class="service-card-footer">
                        <a href="{{ route('contact') }}?service=Cybersécurité" class="service-cta-btn">
                            <span>Protéger mon entreprise</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-card-hover"></div>
                </div>
            </div>

            <!-- Création de Sites Web -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <i class="bi bi-globe2"></i>
                        </div>
                        <h3>Création de Sites Web</h3>
                    </div>
                    <div class="service-card-body">
                        <ul class="service-features">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Sites vitrines, e-commerce, blogs, plateformes</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Solutions sur mesure pour institutions</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Design responsive, sécurité SSL, hébergement</span>
                            </li>
                        </ul>
                    </div>
                    <div class="service-card-footer">
                        <a href="{{ route('contact') }}?service=Création+Site" class="service-cta-btn">
                            <span>Demander un projet</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-card-hover"></div>
                </div>
            </div>

            <!-- Développement Logiciel -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <i class="bi bi-code-square"></i>
                        </div>
                        <h3>Développement Logiciel</h3>
                    </div>
                    <div class="service-card-body">
                        <ul class="service-features">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Logiciels personnalisés : gestion, RH, stock</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Applications internes ou en ligne</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Intégration de bases de données</span>
                            </li>
                        </ul>
                    </div>
                    <div class="service-card-footer">
                        <a href="{{ route('contact') }}?service=Développement" class="service-cta-btn">
                            <span>Automatiser mes processus</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-card-hover"></div>
                </div>
            </div>

            <!-- Conseil Digital -->
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="service-card-header">
                        <div class="service-icon">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h3>Conseil Digital</h3>
                    </div>
                    <div class="service-card-body">
                        <ul class="service-features">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Évaluation des besoins numériques</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Propositions de solutions adaptées</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Accompagnement vers la digitalisation</span>
                            </li>
                        </ul>
                    </div>
                    <div class="service-card-footer">
                        <a href="{{ route('contact') }}?service=Conseil" class="service-cta-btn">
                            <span>Optimiser ma stratégie</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-card-hover"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Section - Version Premium -->
<section class="process-section py-6 bg-white position-relative">
    <!-- Fond décoratif -->
    <div class="process-bg-shape"></div>
    
    <div class="container py-5">
        <div class="text-center mb-6">
            <h2 class="fw-bold text-uppercase mb-3 section-title">
                <span class="section-title-main" style="color: var(--primary-color);">Notre Méthodologie</span>
                <span class="section-title-sub">Approche structurée</span>
            </h2>
            <div class="mx-auto" style="max-width: 700px;">
                <p class="lead section-subtitle">Un processus éprouvé pour des résultats optimaux</p>
            </div>
        </div>

        <div class="process-steps">
            <div class="process-step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Analyse des Besoins</h3>
                    <p>Évaluation approfondie de vos objectifs et contraintes pour proposer la solution la plus adaptée.</p>
                </div>
                <div class="step-connector"></div>
            </div>
            
            <div class="process-step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Proposition Technique</h3>
                    <p>Élaboration d'une solution détaillée avec planning et budget transparent.</p>
                </div>
                <div class="step-connector"></div>
            </div>
            
            <div class="process-step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Mise en Œuvre & Suivi</h3>
                    <p>Déploiement avec tests rigoureux et formation pour une transition fluide.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section - Version Premium -->
<section class="cta-section py-6 position-relative overflow-hidden">
    <!-- Effets de fond -->
    <div class="cta-bg-shape-1"></div>
    <div class="cta-bg-shape-2"></div>
    <div class="cta-bg-pattern"></div>
    
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-5 mb-lg-0">
                <h2 class="h1 fw-bold text-white mb-3">Prêt à transformer votre entreprise ?</h2>
                <p class="lead text-white-80 mb-0">Contactez-nous pour une consultation gratuite et sans engagement.</p>
                
                <!-- Avantages en points -->
                <ul class="cta-features list-unstyled mt-4">
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Réponse sous 24h</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Devis personnalisé</span>
                    </li>
                    <li class="d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <span>Approche sur mesure</span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold cta-button">
                    <i class="bi bi-chat-left-text me-2"></i> Discutons-en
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
</section>

<!-- Values Section - Version Premium -->
<section class="values-section py-6 bg-light position-relative">
    <!-- Fond décoratif -->
    <div class="values-bg-shape"></div>
    
    <div class="container py-5">
        <div class="text-center mb-6">
            <h2 class="fw-bold text-uppercase mb-3 section-title">
                <span class="section-title-main" style="color: var(--primary-color);">Nos Valeurs</span>
                <span class="section-title-sub">Ce qui nous guide</span>
            </h2>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-award"></i>
                    </div>
                    <h3>Professionnalisme</h3>
                    <p>Une équipe qualifiée et des solutions éprouvées pour des résultats à la hauteur de vos attentes.</p>
                </div>
            </div>

            <div class="col-md-5 col-lg-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h3>Confidentialité</h3>
                    <p>Protection absolue de vos données et respect strict des clauses de non-divulgation.</p>
                </div>
            </div>

            <div class="col-md-5 col-lg-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <h3>Résultats Mesurables</h3>
                    <p>Des indicateurs clairs pour évaluer l'impact de nos solutions sur votre productivité.</p>
                </div>
            </div>
        </div>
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
    
    /* Hero Section - Services */
    .services-hero {
        width: 100%;
        height: 100vh;
        min-height: 800px;
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        display: flex;
        align-items: center;
        padding-top: 80px;
    }
    
    #particles-js {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 0;
        opacity: 0.5;
    }
    
    .hero-image-container {
        position: relative;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .hero-image-glow {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        z-index: -1;
        animation: pulse 4s infinite;
    }
    
    .hero-btn {
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }
    
    .hero-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: var(--transition);
    }
    
    .hero-btn:hover::before {
        left: 100%;
    }
    
    /* Flèche de défilement */
    .scroll-down {
        position: absolute;
        bottom: 40px;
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
    
    /* Services Grid Section */
    .services-grid-section {
        background-color: var(--light-color);
        z-index: 1;
    }
    
    .services-grid-bg-shape {
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        background-color: rgba(var(--primary-rgb), 0.05);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
        z-index: -1;
        animation: float 8s ease-in-out infinite;
    }
    
    .service-card {
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
        height: 100%;
        position: relative;
        z-index: 1;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }
    
    .service-card-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 25px;
        position: relative;
        overflow: hidden;
    }
    
    .service-card-header::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 100px;
        height: 100px;
        background-color: rgba(255,255,255,0.1);
        border-radius: 50%;
    }
    
    .service-icon {
        width: 60px;
        height: 60px;
        background-color: rgba(255,255,255,0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
    }
    
    .service-card-header h3 {
        font-size: 1.5rem;
        margin-bottom: 0;
    }
    
    .service-card-body {
        padding: 25px;
    }
    
    .service-features {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .service-features li {
        padding: 8px 0;
        display: flex;
        align-items: flex-start;
    }
    
    .service-features i {
        color: var(--primary-color);
        margin-right: 10px;
        font-size: 1.1rem;
        margin-top: 3px;
        flex-shrink: 0;
    }
    
    .service-features span {
        color: var(--dark-color);
    }
    
    .service-card-footer {
        padding: 0 25px 25px;
    }
    
    .service-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: var(--primary-color);
        color: white;
        padding: 12px 25px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        width: 100%;
    }
    
    .service-cta-btn i {
        margin-left: 8px;
        transition: var(--transition);
    }
    
    .service-cta-btn:hover {
        background-color: var(--secondary-color);
    }
    
    .service-cta-btn:hover i {
        transform: translateX(5px);
    }
    
    .service-card-hover {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        z-index: -1;
        opacity: 0;
        transition: var(--transition);
    }
    
    .service-card:hover .service-card-hover {
        opacity: 0.05;
        top: -5px;
        left: -5px;
        width: calc(100% + 10px);
        height: calc(100% + 10px);
    }
    
    /* Process Section */
    .process-section {
        z-index: 1;
    }
    
    .process-bg-shape {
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
    
    .process-steps {
        display: flex;
        flex-direction: column;
        gap: 40px;
        max-width: 800px;
        margin: 0 auto;
        position: relative;
    }
    
    .process-step {
        display: flex;
        align-items: flex-start;
        gap: 25px;
        position: relative;
    }
    
    .step-number {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: bold;
        flex-shrink: 0;
        box-shadow: 0 10px 20px rgba(78, 84, 200, 0.2);
    }
    
    .step-content {
        background-color: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        flex-grow: 1;
    }
    
    .step-content h3 {
        color: var(--primary-color);
        margin-bottom: 10px;
    }
    
    .step-connector {
        position: absolute;
        left: 30px;
        top: 60px;
        bottom: -40px;
        width: 2px;
        background-color: rgba(var(--primary-rgb), 0.2);
    }
    
    /* CTA Section */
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
    
    /* Values Section */
    .values-section {
        z-index: 1;
    }
    
    .values-bg-shape {
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background-color: rgba(var(--primary-rgb), 0.05);
        clip-path: polygon(0 0, 100% 0, 100% 100%);
        z-index: -1;
    }
    
    .value-card {
        background-color: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: var(--transition);
        text-align: center;
    }
    
    .value-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }
    
    .value-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1) 0%, rgba(var(--secondary-rgb), 0.1) 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--primary-color);
        margin: 0 auto 20px;
        transition: var(--transition);
    }
    
    .value-card:hover .value-icon {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
    }
    
    .value-card h3 {
        color: var(--primary-color);
        margin-bottom: 15px;
    }
    
    /* Section Titles */
    .section-title {
        position: relative;
        display: inline-block;
        margin-bottom: 20px;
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
    
    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
        100% {
            transform: scale(1);
        }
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
    
    /* Responsive */
    @media (max-width: 992px) {
        .services-hero {
            min-height: auto;
            padding: 100px 0;
            height: auto;
        }
        
        .section-title-main {
            font-size: 2rem;
        }
        
        .section-title-sub {
            font-size: 2.8rem;
        }
    }
    
    @media (max-width: 768px) {
        .process-steps {
            gap: 30px;
        }
        
        .process-step {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .step-connector {
            left: 50%;
            top: 60px;
            bottom: -30px;
            height: 30px;
            width: 2px;
            transform: translateX(-50%);
        }
        
        .step-content {
            margin-top: 15px;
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
        
        // Animation de la flèche de défilement
        const scrollDown = document.querySelector('.scroll-down');
        scrollDown.addEventListener('click', () => {
            window.scrollTo({
                top: document.getElementById('services-grid').offsetTop - 80,
                behavior: 'smooth'
            });
        });
        
        // Animation des cartes de service au scroll
        const serviceCards = document.querySelectorAll('.service-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "1";
                    entry.target.style.transform = "translateY(0)";
                }
            });
        }, { threshold: 0.1 });
        
        serviceCards.forEach(card => {
            card.style.opacity = "0";
            card.style.transform = "translateY(30px)";
            card.style.transition = "opacity 0.6s ease-out, transform 0.6s ease-out";
            observer.observe(card);
        });
    });
</script>
@endsection