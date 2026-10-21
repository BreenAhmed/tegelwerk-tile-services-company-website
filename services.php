<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-en="Services - Tegelzetter Bedrijf Hozan" data-nl="Diensten - Tegelzetter Bedrijf Hozan">Services - Tegelzetter Bedrijf Hozan</title>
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
        
        /* New Core Services Section Styles */
        .core-services-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 6rem 0;
        }
        
        .core-services-section .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .core-services-section .section-badge {
            background: #00CED1;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 25px rgba(0, 206, 209, 0.3);
        }
        
        .core-services-section .section-title {
            font-size: 3rem;
            color: #2C3E50;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .core-services-section .section-description {
            font-size: 1.2rem;
            color: #6c757d;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .core-services-section .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .core-services-section .service-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .core-services-section .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 206, 209, 0.2);
            border-color: #00CED1;
        }
        
        .core-services-section .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #00CED1;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        
        .core-services-section .service-card:hover::before {
            transform: scaleX(1);
        }
        
        .core-services-section .service-icon {
            width: 70px;
            height: 70px;
            background: #00CED1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 206, 209, 0.3);
            transition: transform 0.3s ease;
        }
        
        .core-services-section .service-card:hover .service-icon {
            transform: scale(1.1);
        }
        
        .core-services-section .service-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .core-services-section .service-card h3 {
            font-size: 1.5rem;
            color: #2C3E50;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .core-services-section .service-card p {
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.95rem;
        }
        
        .core-services-section .service-features {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .core-services-section .service-features li {
            color: #495057;
            margin-bottom: 0.8rem;
            padding-left: 1.5rem;
            position: relative;
            font-size: 0.9rem;
        }
        
        .core-services-section .service-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            top: 0;
            color: #00CED1;
            font-weight: bold;
            font-size: 1rem;
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .core-services-section .services-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                margin: 0 1rem;
            }
            
            .core-services-section .service-card {
                padding: 2rem;
            }
            
            .core-services-section .section-title {
                font-size: 2.5rem;
            }
        }
    </style>
    <style>

        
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
                color: #000000 !important; /* Force black color on mobile */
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
                color: #000000 !important; /* Force black color on small mobile */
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
        
        /* Change hero background image for services page */
        .services-hero .ceramic-bg-photo {
            background-image: url('hero-services.jpg') !important;
        }
        
        /* Center footer social media icons */
        .footer-social {
            justify-content: center;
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
                <a href="about.php" class="nav-link" data-en="About Us" data-nl="Over Ons">About Us</a>
                <a href="services.php" class="nav-link active" data-en="Services" data-nl="Diensten">Services</a>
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
                <h1 class="hero-title" data-en="Professional Tile Installation Services" data-nl="Professionele Tegel Installatie Diensten">Professional Tile Installation Services</h1>
                <p class="hero-subtitle" data-en="From concept to completion, we transform spaces with precision craftsmanship and innovative solutions" data-nl="Van concept tot voltooiing transformeren we ruimtes met precisie vakmanschap en innovatieve oplossingen">From concept to completion, we transform spaces with precision craftsmanship and innovative solutions</p>
                <div class="hero-features">
                    <div class="feature-badge" style="border: 2px solid black; background: transparent;">
                        <i class="fas fa-check-circle" style="color: black;"></i>
                        <span data-en="Expert Craftsmanship" data-nl="Expert Vakmanschap" style="color: black;">Expert Craftsmanship</span>
                    </div>
                    <div class="feature-badge" style="border: 2px solid black; background: transparent;">
                        <i class="fas fa-clock" style="color: black;"></i>
                        <span data-en="Timely Delivery" data-nl="Tijdige Levering" style="color: black;">Timely Delivery</span>
                    </div>
                    <div class="feature-badge" style="border: 2px solid black; background: transparent;">
                        <i class="fas fa-shield-alt" style="color: black;"></i>
                        <span data-en="Quality Guaranteed" data-nl="Kwaliteit Gegarandeerd" style="color: black;">Quality Guaranteed</span>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Core Services -->
    <section class="core-services-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Our Services" data-nl="Onze Diensten">Our Services</div>
                <h2 class="section-title" data-en="Professional Tile Installation Solutions" data-nl="Professionele Tegel Installatie Oplossingen">Professional Tile Installation Solutions</h2>
                <p class="section-description" data-en="From residential renovations to commercial projects, we deliver exceptional tile work with precision craftsmanship and innovative design solutions." data-nl="Van woningrenovaties tot commerciële projecten leveren we uitzonderlijk tegelwerk met precisie vakmanschap en innovatieve ontwerp oplossingen.">From residential renovations to commercial projects, we deliver exceptional tile work with precision craftsmanship and innovative design solutions.</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bath"></i>
                    </div>
                    <h3 data-en="Bathroom Renovation" data-nl="Badkamer Renovatie">Bathroom Renovation</h3>
                    <p data-en="Complete bathroom transformations with premium tiles, modern fixtures, and expert craftsmanship for a stunning new space." data-nl="Complete badkamer transformaties met premium tegels, moderne armaturen en expert vakmanschap voor een prachtige nieuwe ruimte.">Complete bathroom transformations with premium tiles, modern fixtures, and expert craftsmanship for a stunning new space.</p>
                    <ul class="service-features">
                        <li data-en="Full bathroom remodeling" data-nl="Volledige badkamer renovatie">Full bathroom remodeling</li>
                        <li data-en="Premium tile installation" data-nl="Premium tegel installatie">Premium tile installation</li>
                        <li data-en="Modern fixture integration" data-nl="Moderne armatuur integratie">Modern fixture integration</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <h3 data-en="Floor Tile Installation" data-nl="Vloer Tegel Installatie">Floor Tile Installation</h3>
                    <p data-en="Professional floor tile installation for all areas including living rooms, kitchens, hallways, and outdoor spaces with durable materials." data-nl="Professionele vloer tegel installatie voor alle gebieden inclusief woonkamers, keukens, gangen en buitenruimtes met duurzame materialen.">Professional floor tile installation for all areas including living rooms, kitchens, hallways, and outdoor spaces with durable materials.</p>
                    <ul class="service-features">
                        <li data-en="Indoor & outdoor floors" data-nl="Binnen- en buitenvloeren">Indoor & outdoor floors</li>
                        <li data-en="Durable materials" data-nl="Duurzame materialen">Durable materials</li>
                        <li data-en="Professional installation" data-nl="Professionele installatie">Professional installation</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-mountain"></i>
                    </div>
                    <h3 data-en="Natural Stone Work" data-nl="Natuurlijk Steen Werk">Natural Stone Work</h3>
                    <p data-en="Beautiful natural stone installations including granite, limestone, and slate for unique, elegant surfaces that add character to any space." data-nl="Prachtige natuurlijke steen installaties inclusief graniet, kalksteen en leisteen voor unieke, elegante oppervlakken die karakter toevoegen aan elke ruimte.">Beautiful natural stone installations including granite, limestone, and slate for unique, elegant surfaces that add character to any space.</p>
                    <ul class="service-features">
                        <li data-en="Granite & limestone" data-nl="Graniet & kalksteen">Granite & limestone</li>
                        <li data-en="Slate & travertine" data-nl="Leisteen & travertin">Slate & travertine</li>
                        <li data-en="Custom stone patterns" data-nl="Aangepaste steen patronen">Custom stone patterns</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 data-en="Marble Installation" data-nl="Marmer Installatie">Marble Installation</h3>
                    <p data-en="Luxurious marble installations for countertops, floors, walls, and decorative features with premium quality and timeless elegance." data-nl="Luxe marmer installaties voor aanrechten, vloeren, muren en decoratieve elementen met premium kwaliteit en tijdloze elegantie.">Luxurious marble installations for countertops, floors, walls, and decorative features with premium quality and timeless elegance.</p>
                    <ul class="service-features">
                        <li data-en="Countertops & floors" data-nl="Aanrechten & vloeren">Countertops & floors</li>
                        <li data-en="Wall cladding" data-nl="Wandbekleding">Wall cladding</li>
                        <li data-en="Decorative features" data-nl="Decoratieve elementen">Decorative features</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 data-en="Kitchen Renovation" data-nl="Keuken Renovatie">Kitchen Renovation</h3>
                    <p data-en="Transform your kitchen with beautiful tile backsplashes, countertops, and flooring that combine functionality with stunning aesthetics." data-nl="Transformeer je keuken met prachtige tegel achterwanden, aanrechten en vloeren die functionaliteit combineren met verbluffende esthetiek.">Transform your kitchen with beautiful tile backsplashes, countertops, and flooring that combine functionality with stunning aesthetics.</p>
                    <ul class="service-features">
                        <li data-en="Tile backsplashes" data-nl="Tegel achterwanden">Tile backsplashes</li>
                        <li data-en="Countertop installation" data-nl="Aanrecht installatie">Countertop installation</li>
                        <li data-en="Kitchen flooring" data-nl="Keuken vloeren">Kitchen flooring</li>
                    </ul>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3 data-en="Repair & Maintenance" data-nl="Reparatie & Onderhoud">Repair & Maintenance</h3>
                    <p data-en="Professional tile repair and maintenance services to keep your installations looking beautiful and functioning perfectly for years to come." data-nl="Professionele tegel reparatie en onderhoud diensten om je installaties mooi te houden en perfect te laten functioneren voor de komende jaren.">Professional tile repair and maintenance services to keep your installations looking beautiful and functioning perfectly for years to come.</p>
                    <ul class="service-features">
                        <li data-en="Tile repair" data-nl="Tegel reparatie">Tile repair</li>
                        <li data-en="Grout maintenance" data-nl="Voeg onderhoud">Grout maintenance</li>
                        <li data-en="Preventive care" data-nl="Preventieve zorg">Preventive care</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Our Process" data-nl="Ons Proces">Our Process</div>
              
            </div>
            <div class="process-grid">
                <div class="process-step">
                    <div class="step-number">01</div>
                    <div class="step-content">
                        <h3 data-en="Consultation" data-nl="Consultatie">Consultation</h3>
                        <p data-en="We begin with a thorough consultation to understand your vision, requirements, and project scope." data-nl="We beginnen met een grondige consultatie om uw visie, vereisten en project scope te begrijpen.">We begin with a thorough consultation to understand your vision, requirements, and project scope.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">02</div>
                    <div class="step-content">
                        <h3 data-en="Planning" data-nl="Planning">Planning</h3>
                        <p data-en="Our team creates detailed plans, material selections, and project timelines tailored to your needs." data-nl="Ons team creëert gedetailleerde plannen, materiaal selecties en project tijdlijnen op maat voor uw behoeften.">Our team creates detailed plans, material selections, and project timelines tailored to your needs.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">03</div>
                    <div class="step-content">
                        <h3 data-en="Installation" data-nl="Installatie">Installation</h3>
                        <p data-en="Expert craftsmen execute the installation with precision, using the latest techniques and tools." data-nl="Expert vakmensen voeren de installatie uit met precisie, gebruikmakend van de nieuwste technieken en gereedschappen.">Expert craftsmen execute the installation with precision, using the latest techniques and tools.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">04</div>
                    <div class="step-content">
                        <h3 data-en="Quality Check" data-nl="Kwaliteitscontrole">Quality Check</h3>
                        <p data-en="Final inspection ensures every detail meets our high standards before project completion." data-nl="Eindinspectie zorgt ervoor dat elk detail voldoet aan onze hoge normen voordat het project wordt voltooid.">Final inspection ensures every detail meets our high standards before project completion.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Why Choose Us" data-nl="Waarom Kiezen Voor Ons">Why Choose Us</div>
            </div>
            <div class="benefits-grid">
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h3 data-en="Expert Craftsmanship" data-nl="Expert Vakmanschap">Expert Craftsmanship</h3>
                    <p data-en="Our team of skilled professionals brings years of experience and specialized training to every project." data-nl="Ons team van bekwame professionals brengt jaren ervaring en gespecialiseerde training naar elk project.">Our team of skilled professionals brings years of experience and specialized training to every project.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 data-en="Timely Delivery" data-nl="Tijdige Levering">Timely Delivery</h3>
                    <p data-en="We respect your time and ensure projects are completed on schedule without compromising quality." data-nl="We respecteren uw tijd en zorgen ervoor dat projecten op tijd worden voltooid zonder compromissen op kwaliteit.">We respect your time and ensure projects are completed on schedule without compromising quality.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 data-en="Quality Guarantee" data-nl="Kwaliteitsgarantie">Quality Guarantee</h3>
                    <p data-en="We stand behind our work with comprehensive warranties and ongoing support for all installations." data-nl="We staan achter ons werk met uitgebreide garanties en doorlopende ondersteuning voor alle installaties.">We stand behind our work with comprehensive warranties and ongoing support for all installations.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 data-en="Ready to Start Your Project?" data-nl="Klaar Om Je Project Te Starten?">Ready to Start Your Project?</h2>
                <p data-en="Let's discuss your tile installation needs and create a plan that brings your vision to life." data-nl="Laten we je tegel installatie behoeften bespreken en een plan maken dat je visie tot leven brengt.">Let's discuss your tile installation needs and create a plan that brings your vision to life.</p>
                <a href="debug-formspree.php" class="cta-button" data-en="Get Free Quote" data-nl="Gratis Offerte">Get Free Quote</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <a href="index.php">
                        <img src="hozan-logo.png" alt="Hozan Logo" class="footer-logo-image">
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
