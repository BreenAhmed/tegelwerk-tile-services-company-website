<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-en="About Us - Tegelzetter Bedrijf Hozan" data-nl="Over Ons - Tegelzetter Bedrijf Hozan">About Us - Tegelzetter Bedrijf Hozan</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Logo Image Styles */
        .logo-image {
            width: 140px;
            height: 140px;
            object-fit: contain;
            display: block;
            margin-top: -40px;
        }
        
        /* Ensure navbar can accommodate larger logo */
        .nav-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }
        
        .logo-graphic {
            flex-shrink: 0;
        }
        
        /* Responsive About Hero Section */
        @media (max-width: 768px) {
            .about-hero {
                min-height: 70vh !important;
                padding-bottom: 8rem !important;
                align-items: flex-start !important;
                justify-content: flex-end !important;
            }
            
            .hero-content {
                padding: 0 1rem !important;
                margin-bottom: 8rem !important;
            }
            
            .hero-title {
                font-size: 2.5rem !important;
                margin-bottom: 1rem !important;
                line-height: 1.2 !important;
            }
            
            .hero-subtitle {
                font-size: 1.1rem !important;
                margin-bottom: 1.5rem !important;
                line-height: 1.5 !important;
            }
            
            .hero-stats {
                flex-direction: column !important;
                gap: 1rem !important;
                margin-top: 1.5rem !important;
            }
            
            .stat-badge {
                min-width: auto !important;
                padding: 0.75rem 1rem !important;
            }
            
            .stat-number {
                font-size: 1.5rem !important;
            }
            
            .stat-label {
                font-size: 0.85rem !important;
            }
        }
        
        /* Reduce hero background opacity - override main CSS */
        .services-hero .ceramic-bg-photo {
            opacity: 0.2 !important;
        }
        
        /* Change hero background image for about us page */
        .services-hero .ceramic-bg-photo {
            background-image: url('hero-about.jpg') !important;
        }
        
        /* Make hero background even more transparent on mobile */
        @media (max-width: 768px) {
            .services-hero .ceramic-bg-photo {
                opacity: 0.05 !important;
            }
        }
        
        /* Mobile-specific logo styles - bigger logo on mobile only */
        @media (max-width: 768px) {
            .logo-image {
                width: 180px;
                height: 180px;
                margin-top: -60px;
            }
        }
        
        /* Center footer social media icons */
        .footer-social {
            justify-content: center;
        }
        
        /* Mobile Navigation Styles */
        @media (max-width: 768px) {
            .hamburger {
                display: flex !important;
            }
            
            .nav-menu {
                position: fixed !important;
                top: 0 !important;
                right: -100% !important;
                width: 100% !important;
                height: 100vh !important;
                background: rgba(255, 255, 255, 0.95) !important;
                backdrop-filter: blur(10px) !important;
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 40px !important;
                transition: right 0.3s ease !important;
                z-index: 1000 !important;
            }
            
            .nav-menu.active {
                right: 0 !important;
            }
            
            .nav-link {
                font-size: 1.2rem !important;
                font-weight: 600 !important;
                color: #000000 !important;
            }
            
            .language-switch {
                margin-top: 20px !important;
                padding: 12px 24px !important;
                font-size: 1rem !important;
            }
            
            /* Hamburger Animation */
            .hamburger.active span:nth-child(1) {
                transform: rotate(-45deg) translate(-5px, 6px) !important;
            }
            
            .hamburger.active span:nth-child(2) {
                opacity: 0 !important;
            }
            
            .hamburger.active span:nth-child(3) {
                transform: rotate(45deg) translate(-5px, -6px) !important;
            }
        }
        
        @media (max-width: 480px) {
            .nav-container {
                padding: 0 15px !important;
            }
            
            .nav-logo {
                flex-shrink: 0 !important;
            }
            
            .nav-menu {
                gap: 30px !important;
            }
            
            .nav-link {
                font-size: 1.1rem !important;
                color: #000000 !important;
            }
        }
        
        @media (max-width: 480px) {
            .about-hero {
                min-height: 60vh !important;
                padding-bottom: 7rem !important;
                align-items: flex-start !important;
                justify-content: flex-end !important;
            }
            
            .hero-content {
                padding: 0 0.75rem !important;
                margin-bottom: 7rem !important;
            }
            
            .hero-title {
                font-size: 2rem !important;
                margin-bottom: 0.75rem !important;
            }
            
            .hero-subtitle {
                font-size: 1rem !important;
                margin-bottom: 1.25rem !important;
            }
            
            .hero-stats {
                gap: 0.75rem !important;
                margin-top: 1.25rem !important;
            }
            
            .stat-badge {
                padding: 0.6rem 0.8rem !important;
            }
            
            .stat-number {
                font-size: 1.25rem !important;
            }
            
            .stat-label {
                font-size: 0.8rem !important;
            }
        }
        
        /* Responsive Achievements Section */
        @media (max-width: 768px) {
            .achievements-section {
                padding: 4rem 0 !important;
            }
            
            .achievements-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 1.5rem !important;
                padding: 0 1rem !important;
            }
            
            .achievement-item {
                padding: 2rem 1.5rem !important;
            }
            
            .achievement-number {
                font-size: 2.5rem !important;
                margin-bottom: 0.75rem !important;
            }
            
            .achievement-label {
                font-size: 1rem !important;
                margin-bottom: 1.25rem !important;
            }
            
            .achievement-icon {
                width: 50px !important;
                height: 50px !important;
                top: -15px !important;
                right: -15px !important;
                font-size: 1.25rem !important;
            }
        }
        
        @media (max-width: 480px) {
            .achievements-section {
                padding: 3rem 0 !important;
            }
            
            .achievements-grid {
                grid-template-columns: 1fr !important;
                gap: 1.25rem !important;
                padding: 0 0.75rem !important;
            }
            
            .achievement-item {
                padding: 1.75rem 1.25rem !important;
            }
            
            .achievement-number {
                font-size: 2.25rem !important;
                margin-bottom: 0.5rem !important;
            }
            
            .achievement-label {
                font-size: 0.95rem !important;
                margin-bottom: 1rem !important;
            }
            
            .achievement-icon {
                width: 45px !important;
                height: 45px !important;
                top: -12px !important;
                right: -12px !important;
                font-size: 1.1rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="index.php" class="logo-link">
                    <div class="logo-graphic">
                        <img src="hozan-logo.png" alt="Tegelzetter Bedrijf Hozan Logo" class="logo-image">
                    </div>
                </a>
            </div>
            
            <div class="nav-menu">
                <a href="index.php" class="nav-link" data-en="Home" data-nl="Home">Home</a>
                <a href="about.php" class="nav-link active" data-en="About Us" data-nl="Over Ons">About Us</a>
                <a href="services.php" class="nav-link" data-en="Services" data-nl="Diensten">Services</a>
                <a href="work.php" class="nav-link" data-en="Our Work" data-nl="Ons Werk">Our Work</a>
                <a href="debug-formspree.php" class="nav-link" data-en="Contact" data-nl="Contact">Contact</a>
                <button class="language-switch" onclick="toggleLanguage()">
                    <span class="lang-text" data-en="NL" data-nl="EN">NL</span>
                </button>
            </div>
            
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="services-hero">
        <div class="hero-background">
        <div class="hero-bg-image">
                <div class="ceramic-bg-photo"><img src="" alt=""></div>
            </div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title" data-en="Crafting Excellence Since 2009" data-nl="Uitmuntendheid Sinds 2009">Crafting Excellence Since 2009</h1>
                <p class="hero-subtitle" data-en="Discover the story behind the Netherlands' most trusted tile installation company" data-nl="Ontdek het verhaal achter het meest vertrouwde tegel installatie bedrijf van Nederland">Discover the story behind the Netherlands' most trusted tile installation company</p>
                <div class="hero-features">
                    <div class="feature-badge" style="border: 2px solid black; background: transparent;">
                        <i class="fas fa-check-circle" style="color: black;"></i>
                        <span data-en="500+ Projects" data-nl="500+ Projecten" style="color: black;">500+ Projects</span>
                    </div>
                    <div class="feature-badge" style="border: 2px solid black; background: transparent;">
                        <i class="fas fa-clock" style="color: black;"></i>
                        <span data-en="15+ Years" data-nl="15+ Jaren" style="color: black;">15+ Years</span>
                    </div>
                    <div class="feature-badge" style="border: 2px solid black; background: transparent;">
                        <i class="fas fa-shield-alt" style="color: black;"></i>
                        <span data-en="100% Satisfaction" data-nl="100% Tevredenheid" style="color: black;">100% Satisfaction</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-grid">
                <div class="story-content" style="text-align: left; padding-left: 0;">
                    <h2 class="section-title" data-en="From Vision to Reality" data-nl="Van Visie naar Realiteit" style="text-align: left;">From Vision to Reality</h2>
                    <p class="story-text" data-en="Founded by master craftsman Hozan Mohammed, our company began with a simple yet powerful vision: to transform spaces through exceptional tile craftsmanship. What started as a one-man operation has grown into a team of dedicated professionals, each committed to delivering excellence in every project." data-nl="Opgericht door meestervakman Hozan Mohammed, begon ons bedrijf met een eenvoudige maar krachtige visie: ruimtes transformeren door uitzonderlijk tegel vakmanschap. Wat begon als een eenmansbedrijf is uitgegroeid tot een team van toegewijde professionals, elk toegewijd aan het leveren van uitmuntendheid in elk project." style="text-align: left;">Founded by master craftsman Hozan Mohammed, our company began with a simple yet powerful vision: to transform spaces through exceptional tile craftsmanship. What started as a one-man operation has grown into a team of dedicated professionals, each committed to delivering excellence in every project.</p>
                    <p class="story-text" data-en="Over the years, we've evolved from traditional tile installation to embracing cutting-edge technologies and sustainable practices. Our commitment to quality has never wavered, and today we stand as a testament to what dedication, skill, and passion can achieve." data-nl="Door de jaren heen zijn we geëvolueerd van traditionele tegel installatie naar het omarmen van geavanceerde technologieën en duurzame praktijken. Onze toewijding aan kwaliteit is nooit wankel geweest, en vandaag staan we als een bewijs van wat toewijding, vaardigheid en passie kunnen bereiken." style="text-align: left;">Over the years, we've evolved from traditional tile installation to embracing cutting-edge technologies and sustainable practices. Our commitment to quality has never wavered, and today we stand as a testament to what dedication, skill, and passion can achieve.</p>
                </div>
                <div class="story-visual">
                    <div class="story-image">
                        <div class="image-placeholder modern">
                            <i class="fas fa-history"></i>
                        </div>
                        <div class="image-overlay">
                            <div class="overlay-content">
                                <span class="year">2009</span>
                                <span class="milestone" data-en="Company Founded" data-nl="Bedrijf Opgericht">Company Founded</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="mission-vision-section">
        <div class="container">
            <div class="mv-grid">
                <div class="mv-card mission">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3 data-en="Our Mission" data-nl="Onze Missie">Our Mission</h3>
                    </div>
                    <p data-en="To deliver exceptional tile installation services that transform spaces and exceed expectations, while maintaining the highest standards of craftsmanship and customer service in every project we undertake." data-nl="Uitzonderlijke tegel installatie diensten leveren die ruimtes transformeren en verwachtingen overtreffen, terwijl we de hoogste normen van vakmanschap en klantenservice handhaven in elk project dat we ondernemen.">To deliver exceptional tile installation services that transform spaces and exceed expectations, while maintaining the highest standards of craftsmanship and customer service in every project we undertake.</p>
                </div>
                <div class="mv-card vision">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3 data-en="Our Vision" data-nl="Onze Visie">Our Vision</h3>
                    </div>
                    <p data-en="To be the leading tile installation company in the Netherlands, recognized for innovation, sustainability, and the highest quality standards, while building lasting relationships with our clients and community." data-nl="De toonaangevende tegel installatie onderneming in Nederland te zijn, erkend voor innovatie, duurzaamheid en de hoogste kwaliteitsnormen, terwijl we blijvende relaties opbouwen met onze klanten en gemeenschap.">To be the leading tile installation company in the Netherlands, recognized for innovation, sustainability, and the highest quality standards, while building lasting relationships with our clients and community.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Core Values" data-nl="Kernwaarden">Core Values</div>
                <h2 class="section-title" data-en="What Drives Us Forward" data-nl="Wat Ons Vooruit Drijft">What Drives Us Forward</h2>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 data-en="Quality First" data-nl="Kwaliteit Eerst">Quality First</h3>
                    <p data-en="We never compromise on quality. Every tile, every cut, every installation is executed with precision and attention to detail that sets industry standards." data-nl="We compromitteren nooit op kwaliteit. Elke tegel, elke snede, elke installatie wordt uitgevoerd met precisie en aandacht voor detail die industrienormen stelt.">We never compromise on quality. Every tile, every cut, every installation is executed with precision and attention to detail that sets industry standards.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 data-en="Integrity" data-nl="Integriteit">Integrity</h3>
                    <p data-en="Honest communication, transparent pricing, and reliable service. We build trust through consistent actions and honest relationships with our clients." data-nl="Eerlijke communicatie, transparante prijzen en betrouwbare service. We bouwen vertrouwen op door consistente acties en eerlijke relaties met onze klanten.">Honest communication, transparent pricing, and reliable service. We build trust through consistent actions and honest relationships with our clients.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 data-en="Innovation" data-nl="Innovatie">Innovation</h3>
                    <p data-en="We embrace new technologies, materials, and techniques to deliver cutting-edge solutions that meet modern design demands and sustainability requirements." data-nl="We omarmen nieuwe technologieën, materialen en technieken om geavanceerde oplossingen te leveren die voldoen aan moderne ontwerpeisen en duurzaamheidsvereisten.">We embrace new technologies, materials, and techniques to deliver cutting-edge solutions that meet modern design demands and sustainability requirements.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 data-en="Teamwork" data-nl="Teamwerk">Teamwork</h3>
                    <p data-en="Our success is built on collaboration. We work together, support each other, and share knowledge to achieve the best possible results for our clients." data-nl="Onze succes is gebouwd op samenwerking. We werken samen, ondersteunen elkaar en delen kennis om de best mogelijke resultaten voor onze klanten te bereiken.">Our success is built on collaboration. We work together, support each other, and share knowledge to achieve the best possible results for our clients.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements Section -->
    <section class="achievements-section" style="margin-top: -6rem;">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Our Achievements" data-nl="Onze Prestaties">Our Achievements</div>
            </div>
            <div class="achievements-grid">
                <div class="achievement-item">
                    <div class="achievement-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="achievement-content">
                        <div class="achievement-number">500+</div>
                        <div class="achievement-label" data-en="Projects Completed" data-nl="Projecten Voltooid">Projects Completed</div>
                    </div>
                </div>
                <div class="achievement-item">
                    <div class="achievement-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="achievement-content">
                        <div class="achievement-number">15+</div>
                        <div class="achievement-label" data-en="Years Experience" data-nl="Jaar Ervaring">Years Experience</div>
                    </div>
                </div>
                <div class="achievement-item">
                    <div class="achievement-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="achievement-content">
                        <div class="achievement-number">100%</div>
                        <div class="achievement-label" data-en="Customer Satisfaction" data-nl="Klanttevredenheid">Customer Satisfaction</div>
                    </div>
                </div>
                <div class="achievement-item">
                    <div class="achievement-icon">
                        <i class="fas fa-smile"></i>
                    </div>
                    <div class="achievement-content">
                        <div class="achievement-number">50+</div>
                        <div class="achievement-label" data-en="Happy Clients" data-nl="Tevreden Klanten">Happy Clients</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" style="margin-top: -2rem;">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <a href="index.php">
                        <img src="hozan-logo.png" alt="Hozan Logo" class="footer-logo-image" style="max-width: 200px; height: auto;">
                    </a>
                </div>
                <div class="footer-links">
                    <a href="index.php" data-en="Home" data-nl="Home">Home</a>
                    <a href="about.php" data-en="About" data-nl="Over Ons">About</a>
                    <a href="services.php" data-en="Services" data-nl="Diensten">Services</a>
                    <a href="work.php" data-en="Work" data-nl="Werk">Work</a>
                    <a href="debug-formspree.php" data-en="Contact" data-nl="Contact">Contact</a>
                </div>
                <div class="footer-social">
                                    <a href="https://www.tiktok.com/@tegelzetterhozan?_t=ZG-8zI9T6mMu3s&_r=1" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                <a href="https://www.instagram.com/tegelzetterhozan?igsh=aTRydnBwYnN4ZXE1" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 <a href="https://www.brezzo.co" target="_blank" rel="noopener noreferrer">Brezzo</a>. <span data-en="All rights reserved." data-nl="Alle rechten voorbehouden.">All rights reserved.</span></p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
