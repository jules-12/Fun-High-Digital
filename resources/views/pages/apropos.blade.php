@extends('layouts.app')

@section('title', 'À Propos - FUN HIGH DIGITAL')

@section('content')
<!-- Hero Section À Propos -->
<section class="about-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title" id="typed-title"></h1>
            <p class="hero-subtitle">Notre histoire, notre passion, votre succès numérique</p>
        </div>
    </div>
    <div class="scrolling-arrow">
        <i class="bi bi-chevron-down"></i>
    </div>
</section>

<!-- Timeline Interactive -->
<section class="timeline-section">
    <div class="timeline-container">
        <div class="timeline-progress"></div>
        
        <!-- Étape 1 -->
        <div class="timeline-item">
            <div class="timeline-marker">
                <div class="marker-dot"></div>
                <div class="marker-line"></div>
            </div>
            <div class="timeline-content animate__animated">
                <div class="timeline-year">2020-2021</div>
                <h3 class="timeline-title">Les Germes d'une Passion</h3>
                <div class="timeline-text">
                    <p>Tout a commencé après l'obtention de mon BAC, alors que je nourrissais déjà des rêves d'entrepreneuriat dans le domaine du numérique. Entouré de mentors exceptionnels – des cadres expérimentés, des docteurs en informatique et des entrepreneurs aguerris – j'ai passé huit mois intenses, de janvier à août 2021, à peaufiner mon projet.</p>
                    <div class="timeline-highlight">
                        <i class="bi bi-lightbulb"></i>
                        <span>Leur credo ? « Le digital est le langage du futur, et tu dois l'écrire dès aujourd'hui. »</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Étape 2 -->
        <div class="timeline-item">
            <div class="timeline-marker">
                <div class="marker-dot"></div>
                <div class="marker-line"></div>
            </div>
            <div class="timeline-content animate__animated">
                <div class="timeline-year">2021-2023</div>
                <h3 class="timeline-title">Période de Transformation</h3>
                <div class="timeline-text">
                    <p>En parallèle de la création de FUN HIGH DIGITAL, j'ai poursuivi mes études en Master d'Ingénierie Logicielle, une formation exigeante qui m'a permis d'acquérir des compétences techniques pointues :</p>
                    <ul class="timeline-skills">
                        <li><i class="bi bi-check-circle"></i> Développement full-stack (Laravel, Vue.js, Docker)</li>
                        <li><i class="bi bi-check-circle"></i> Cybersécurité (Audit, protection des données)</li>
                        <li><i class="bi bi-check-circle"></i> Gestion de projet agile</li>
                    </ul>
                    <p>Mon entreprise est ainsi devenue le laboratoire où j'appliquais mes connaissances académiques à des cas concrets.</p>
                </div>
            </div>
        </div>
        
        <!-- Étape 3 -->
        <div class="timeline-item">
            <div class="timeline-marker">
                <div class="marker-dot"></div>
                <div class="marker-line"></div>
            </div>
            <div class="timeline-content animate__animated">
                <div class="timeline-year">2023</div>
                <h3 class="timeline-title">Lancement Officiel & Premiers Défis</h3>
                <div class="timeline-text">
                    <p>Avec une équipe de 5 passionnés, nous avons officiellement lancé FUN HIGH DIGITAL en 2023. Nos premiers chantiers :</p>
                    <div class="timeline-stats">
                        <div class="stat-item">
                            <div class="stat-number" data-count="10">0</div>
                            <div class="stat-label">PME digitalisées en 6 mois</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" data-count="3">0</div>
                            <div class="stat-label">Contrats avec banques locales</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" data-count="50">0+</div>
                            <div class="stat-label">Particuliers certifiés</div>
                        </div>
                    </div>
                    <div class="timeline-quote">
                        <i class="bi bi-quote"></i>
                        <p>« L'excellence n'attend pas le diplôme. »</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Étape 4 -->
        <div class="timeline-item">
            <div class="timeline-marker">
                <div class="marker-dot"></div>
                <div class="marker-line"></div>
            </div>
            <div class="timeline-content animate__animated">
                <div class="timeline-year">2024-2025</div>
                <h3 class="timeline-title">Vision & Ambitions</h3>
                <div class="timeline-text">
                    <p>Aujourd'hui, FUN HIGH DIGITAL vise plus haut :</p>
                    <div class="vision-grid">
                        <div class="vision-card">
                            <i class="bi bi-cpu"></i>
                            <h4>Lab d'innovation</h4>
                            <p>Incuber des startups tech au Bénin</p>
                        </div>
                        <div class="vision-card">
                            <i class="bi bi-handshake"></i>
                            <h4>Partenariats</h4>
                            <p>Collaborer avec des universités</p>
                        </div>
                        <div class="vision-card">
                            <i class="bi bi-globe2"></i>
                            <h4>Impact social</h4>
                            <p>Digitaliser 100 petites entreprises d'ici 2025</p>
                        </div>
                    </div>
                    <div class="founder-quote">
                        <p>« Le code que nous écrivons aujourd'hui bâtit le Bénin de demain. »</p>
                        <p class="founder-name">— Jules SOGADJI, Fondateur</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Pourquoi -->
<section class="why-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">✨ Pourquoi Cette Histoire Compte</h2>
            <p class="section-subtitle">Elle prouve qu'avec :</p>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon">
                    <i class="bi bi-activity"></i>
                </div>
                <h3>Persévérance</h3>
                <p>Même entre les cours et les examens</p>
            </div>
            <div class="why-card">
                <div class="why-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3>Mentorat</h3>
                <p>Guidage par des experts bienveillants</p>
            </div>
            <div class="why-card">
                <div class="why-icon">
                    <i class="bi bi-lightbulb-fill"></i>
                </div>
                <h3>Curiosité</h3>
                <p>Étudiant ET entrepreneur simultanément</p>
            </div>
        </div>
        <div class="why-conclusion">
            <p>... on peut transformer une idée en empire technologique.</p>
        </div>
    </div>
</section>

<!-- Section Offres -->
<section class="offers-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">🚀 NOS OFFRES</h2>
            <p class="section-subtitle">Pour entreprises, banques et particuliers</p>
        </div>
        
        <div class="offers-accordion">
            <!-- Offre 1 -->
            <div class="offer-card">
                <div class="offer-header">
                    <div class="offer-icon">
                        <i class="bi bi-laptop"></i>
                    </div>
                    <h3>Vente de Matériel Informatique</h3>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="offer-content">
                    <ul>
                        <li>Ordinateurs portables et de bureau (neufs et reconditionnés)</li>
                        <li>Imprimantes, onduleurs, routeurs, accessoires, pièces détachées</li>
                        <li>Livraison et installation sur site</li>
                    </ul>
                </div>
            </div>
            
            <!-- Offre 2 -->
            <div class="offer-card">
                <div class="offer-header">
                    <div class="offer-icon">
                        <i class="bi bi-tools"></i>
                    </div>
                    <h3>Maintenance Informatique Professionnelle</h3>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <div class="offer-content">
                    <ul>
                        <li>Contrats mensuels ou annuels pour entreprises</li>
                        <li>Maintenance préventive et curative</li>
                        <li>Dépannage rapide, assistance technique 6j/7</li>
                    </ul>
                </div>
            </div>
            
            <!-- Offre 3 à 6 (même structure) -->
            <!-- ... -->
        </div>
    </div>
</section>

<!-- Section Technique -->
<section class="tech-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">🛠 Structure Technique</h2>
            <p class="section-subtitle">Fondations solides pour performances optimales</p>
        </div>
        
        <div class="tech-grid">
            <div class="tech-card">
                <div class="tech-icon">
                    <i class="fab fa-laravel"></i>
                </div>
                <h3>Laravel</h3>
                <p>Backend robuste et sécurisé</p>
            </div>
            <div class="tech-card">
                <div class="tech-icon">
                    <i class="fab fa-js"></i>
                </div>
                <h3>Node js</h3>
                <p>Interactivité avancée</p>
            </div>
            <div class="tech-card">
                <div class="tech-icon">
                    <i class="fab fa-css3-alt"></i>
                </div>
                <h3>Vus js</h3>
                <p>Design moderne et responsive</p>
            </div>
            <div class="tech-card">
                <div class="tech-icon">
                    <i class="fab fa-bootstrap"></i>
                </div>
                <h3>REACT</h3>
                <p>Structure cohérente</p>
            </div>
        </div>
        
        <div class="document-card">
            <h3><i class="bi bi-file-text"></i> Référence Technique</h3>
            <ul>
                <li><strong>CCD/N°</strong> 001/2025/FHD</li>
                <li><strong>Date</strong> 16 juillet 2025</li>
                <li><strong>Émetteur</strong> Jules SOGADJI</li>
                <li><strong>Entreprise</strong> FUN HIGH DIGITAL</li>
            </ul>
        </div>
    </div>
</section>

<style>
    /* Variables CSS */
    :root {
        --primary-color: #4e54c8;
        --secondary-color: #8f94fb;
        --accent-color: #ff6b6b;
        --dark-color: #2c3e50;
        --light-color: #f8f9fa;
        --text-dark: #333;
        --text-light: #fff;
        --transition: all 0.5s cubic-bezier(0.65, 0, 0.35, 1);
    }
    
    /* Hero Section */
    .about-hero {
        position: relative;
        height: 80vh;
        display: flex;
        align-items: center;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    url('{{ asset("images/01.jpg") }}') center/cover no-repeat;
        color: white;
        overflow: hidden;
    }
    
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        opacity: 0.6;
        z-index: 0;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .hero-title {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        font-weight: 700;
    }
    
    .hero-subtitle {
        font-size: 1.5rem;
        opacity: 0.9;
    }
    
    .scrolling-arrow {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        font-size: 2rem;
        animation: bounce 2s infinite;
        cursor: pointer;
        z-index: 3;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0) translateX(-50%); }
        40% { transform: translateY(-20px) translateX(-50%); }
        60% { transform: translateY(-10px) translateX(-50%); }
    }
    
    /* Timeline Section */
    .timeline-section {
        padding: 5rem 0;
        background-color: var(--light-color);
        position: relative;
    }
    
    .timeline-container {
        position: relative;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .timeline-progress {
        position: absolute;
        left: 50px;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        transform: translateX(-50%);
        z-index: 1;
    }
    
    .timeline-item {
        display: flex;
        margin-bottom: 4rem;
        position: relative;
        z-index: 2;
    }
    
    .timeline-marker {
        position: relative;
        flex-shrink: 0;
        width: 100px;
        display: flex;
        justify-content: center;
    }
    
    .marker-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border: 4px solid white;
        box-shadow: 0 0 0 4px var(--primary-color);
    }
    
    .marker-line {
        position: absolute;
        top: 20px;
        bottom: -4rem;
        width: 2px;
        background-color: rgba(0, 0, 0, 0.1);
    }
    
    .timeline-content {
        flex-grow: 1;
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
        transform: translateY(20px);
        opacity: 0;
        transition: var(--transition);
    }
    
    .timeline-item.active .timeline-content {
        transform: translateY(0);
        opacity: 1;
    }
    
    .timeline-year {
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.5rem;
    }
    
    .timeline-title {
        font-size: 1.8rem;
        margin-bottom: 1rem;
        color: var(--dark-color);
    }
    
    .timeline-highlight {
        background-color: rgba(78, 84, 200, 0.1);
        border-left: 4px solid var(--primary-color);
        padding: 1rem;
        margin: 1rem 0;
        display: flex;
        align-items: center;
    }
    
    .timeline-highlight i {
        font-size: 1.5rem;
        margin-right: 1rem;
        color: var(--primary-color);
    }
    
    .timeline-stats {
        display: flex;
        justify-content: space-around;
        margin: 2rem 0;
    }
    
    .stat-item {
        text-align: center;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-color);
    }
    
    .stat-label {
        font-size: 0.9rem;
        color: var(--text-dark);
    }
    
    .timeline-quote {
        font-style: italic;
        padding: 1rem;
        border-left: 3px solid var(--accent-color);
        background-color: rgba(255, 107, 107, 0.05);
        margin: 1rem 0;
    }
    
    .vision-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin: 2rem 0;
    }
    
    .vision-card {
        background: white;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
    }
    
    .vision-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .vision-card i {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }
    
    .vision-card h4 {
        margin-bottom: 0.5rem;
        color: var(--dark-color);
    }
    
    .founder-quote {
        text-align: center;
        margin-top: 2rem;
        font-style: italic;
    }
    
    .founder-name {
        font-weight: 700;
        color: var(--primary-color);
    }
    
    /* Why Section */
    .why-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
    }
    
    .why-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }
    
    .why-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        transition: var(--transition);
    }
    
    .why-card:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.2);
    }
    
    .why-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }
    
    .why-icon i {
        font-size: 2rem;
    }
    
    .why-card h3 {
        margin-bottom: 0.5rem;
        font-size: 1.5rem;
    }
    
    .why-conclusion {
        text-align: center;
        margin-top: 3rem;
        font-size: 1.2rem;
        font-weight: 500;
    }
    
    /* Offers Section */
    .offers-section {
        padding: 5rem 0;
        background-color: var(--light-color);
    }
    
    .offers-accordion {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .offer-card {
        background: white;
        border-radius: 10px;
        margin-bottom: 1rem;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    
    .offer-header {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        cursor: pointer;
        transition: var(--transition);
    }
    
    .offer-header:hover {
        background-color: rgba(78, 84, 200, 0.05);
    }
    
    .offer-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        color: white;
        font-size: 1.5rem;
    }
    
    .offer-header h3 {
        flex-grow: 1;
        margin: 0;
        color: var(--dark-color);
    }
    
    .offer-header i {
        font-size: 1.2rem;
        transition: var(--transition);
    }
    
    .offer-card.active .offer-header i {
        transform: rotate(180deg);
    }
    
    .offer-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.5s ease;
    }
    
    .offer-card.active .offer-content {
        max-height: 500px;
    }
    
    .offer-content ul {
        padding: 0 1.5rem 1.5rem;
        margin: 0;
        list-style-type: none;
    }
    
    .offer-content li {
        padding: 0.5rem 0;
        position: relative;
        padding-left: 1.5rem;
    }
    
    .offer-content li:before {
        content: "•";
        color: var(--primary-color);
        font-weight: bold;
        position: absolute;
        left: 0;
    }
    
    /* Tech Section */
    .tech-section {
        padding: 5rem 0;
        background-color: white;
    }
    
    .tech-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 2rem;
        max-width: 800px;
        margin: 3rem auto;
    }
    
    .tech-card {
        text-align: center;
        padding: 2rem 1rem;
        background: var(--light-color);
        border-radius: 10px;
        transition: var(--transition);
    }
    
    .tech-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }
    
    .tech-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: var(--primary-color);
    }
    
    .tech-card h3 {
        margin-bottom: 0.5rem;
    }
    
    .document-card {
        max-width: 600px;
        margin: 3rem auto 0;
        background: var(--light-color);
        border-radius: 10px;
        padding: 2rem;
        border-left: 5px solid var(--primary-color);
    }
    
    .document-card h3 {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        color: var(--dark-color);
    }
    
    .document-card h3 i {
        margin-right: 1rem;
        color: var(--primary-color);
    }
    
    .document-card ul {
        list-style-type: none;
        padding: 0;
    }
    
    .document-card li {
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .document-card li:last-child {
        border-bottom: none;
    }
    
    .document-card strong {
        display: inline-block;
        width: 120px;
        color: var(--dark-color);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
        }
        
        .timeline-item {
            flex-direction: column;
        }
        
        .timeline-marker {
            width: 100%;
            justify-content: flex-start;
            margin-bottom: 1rem;
        }
        
        .marker-dot {
            margin-left: 50px;
        }
        
        .marker-line {
            display: none;
        }
        
        .timeline-progress {
            left: 60px;
        }
        
        .timeline-stats {
            flex-direction: column;
        }
        
        .stat-item {
            margin-bottom: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Typing Effect
        const titleElement = document.getElementById('typed-title');
        const titleText = "Notre Histoire";
        let i = 0;
        
        function typeWriter() {
            if (i < titleText.length) {
                titleElement.innerHTML += titleText.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        }
        
        typeWriter();
        
        // Timeline Animation
        const timelineItems = document.querySelectorAll('.timeline-item');
        
        function checkTimeline() {
            timelineItems.forEach(item => {
                const itemTop = item.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (itemTop < windowHeight * 0.75) {
                    item.classList.add('active');
                }
            });
        }
        
        window.addEventListener('scroll', checkTimeline);
        checkTimeline(); // Initial check
        
        // Counter Animation
        const counters = document.querySelectorAll('.stat-number');
        const speed = 200;
        
        function animateCounters() {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-count');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }
        
        // Start counters when stats are visible
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        document.querySelectorAll('.timeline-stats').forEach(stat => {
            statsObserver.observe(stat);
        });
        
        // Accordion for Offers
        const offerHeaders = document.querySelectorAll('.offer-header');
        
        offerHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const card = header.parentElement;
                card.classList.toggle('active');
                
                // Close other open cards
                document.querySelectorAll('.offer-card').forEach(otherCard => {
                    if (otherCard !== card && otherCard.classList.contains('active')) {
                        otherCard.classList.remove('active');
                    }
                });
            });
        });
        
        // Smooth scrolling for arrow
        document.querySelector('.scrolling-arrow').addEventListener('click', () => {
            window.scrollTo({
                top: document.querySelector('.timeline-section').offsetTop - 50,
                behavior: 'smooth'
            });
        });
    });
</script>
@endsection