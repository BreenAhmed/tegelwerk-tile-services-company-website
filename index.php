<?php
// Database connection for Recent Projects section
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-en="Tegelzetter Bedrijf Hozan - Professional Tile Installation" data-nl="Tegelzetter Bedrijf Hozan - Professionele Tegelzetter">Tegelzetter Bedrijf Hozan - Professional Tile Installation</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Force horizontal services layout */
        .services-overview .services-grid {
            display: flex !important;
            flex-direction: row !important;
            justify-content: center !important;
            align-items: stretch !important;
            gap: 1.5rem !important;
            margin-top: 3rem !important;
            flex-wrap: nowrap !important;
            overflow-x: visible !important;
            padding: 0 !important;
            width: 100% !important;
        }
        
        .services-overview .service-card {
            flex: 0 0 280px !important;
            width: 280px !important;
            min-width: 280px !important;
            max-width: 280px !important;
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(10px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 20px !important;
            padding: 2rem !important;
            text-align: center !important;
            transition: transform 0.3s ease, box-shadow 0.3s ease !important;
            margin: 0 !important;
            box-sizing: border-box !important;
        }
        
        /* Ensure container doesn't overflow */
        .services-overview .container {
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 1rem !important;
            overflow: hidden !important;
        }
        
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
        
        /* Mobile-specific logo styles - bigger logo on mobile only */
        @media (max-width: 768px) {
            .logo-image {
                width: 180px;
                height: 180px;
                margin-top: -60px;
            }
        }
        
        /* Fix Recent Projects Image Layout */
        .project-item .project-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }
        
        .project-item .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.3s ease;
        }
        
        .project-item:hover .project-image img {
            transform: scale(1.05);
        }
        
        /* Mobile responsive project images */
        @media (max-width: 768px) {
            .project-item .project-image {
                height: 200px;
            }
            
            .projects-showcase {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 0 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .project-item .project-image {
                height: 180px;
            }
            
            .projects-showcase {
                gap: 1rem;
                padding: 0 0.5rem;
            }
        }
        
        /* Responsive styles */
        @media (max-width: 1200px) {
            .services-overview .services-grid {
                gap: 1rem !important;
                justify-content: center !important;
                padding: 0 1rem !important;
            }
            
            .services-overview .service-card {
                flex: 0 0 260px !important;
                width: 260px !important;
                min-width: 260px !important;
                max-width: 260px !important;
                padding: 1.5rem !important;
            }
        }
        
        @media (max-width: 900px) {
            .services-overview .services-grid {
                gap: 0.75rem !important;
                padding: 0 0.75rem !important;
            }
            
            .services-overview .service-card {
                flex: 0 0 240px !important;
                width: 240px !important;
                min-width: 240px !important;
                max-width: 240px !important;
                padding: 1.25rem !important;
            }
        }
        
        @media (max-width: 768px) {
            .services-overview .services-grid {
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 1.5rem !important;
                padding: 0 1rem !important;
                overflow-x: visible !important;
            }
            
            .services-overview .service-card {
                flex: 1 1 auto !important;
                width: 100% !important;
                min-width: auto !important;
                max-width: 400px !important;
                padding: 2rem !important;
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
    <section class="hero">
    <div class="hero-background">
            <div class="tile-pattern-overlay"><img src="ww.jpg" alt=""></div>
        </div>
        <div class="hero-content">
            <h1 class="hero-title" data-en="Professional Tile Installation Services" data-nl="Professionele Tegelzetter Diensten">Professional Tile Installation Services</h1>
            <p class="hero-subtitle" data-en="Expert ceramic tile installation for residential and commercial projects" data-nl="Expert keramische tegel installatie voor woningen en commerciële projecten">Expert ceramic tile installation for residential and commercial projects</p>
            <a href="debug-formspree.php" class="cta-button" data-en="Get Free Quote" data-nl="Gratis Offerte">Get Free Quote</a>
        </div>
        <div class="hero-visual">
            <div class="tile-pattern">
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
                <div class="tile"></div>
            </div>
        </div>
    </section>

    <!-- Services Overview Section -->
    <section class="services-overview">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Our Services" data-nl="Onze Diensten">Our Services</div>
                <h2 class="section-title" data-en="Comprehensive Tile Solutions" data-nl="Uitgebreide Tegel Oplossingen">Comprehensive Tile Solutions</h2>
                <p class="section-subtitle" data-en="From residential renovations to large commercial projects, we deliver excellence in every tile installation" data-nl="Van woning renovaties tot grote commerciële projecten, leveren we uitmuntendheid in elke tegel installatie">From residential renovations to large commercial projects, we deliver excellence in every tile installation</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-bath"></i>
                    </div>
                    <h3 data-en="Complete Bathroom Renovation" data-nl="Complete Badkamer Renovatie">Complete Bathroom Renovation</h3>
                    <p data-en="Full bathroom transformations with premium tiles, modern fixtures, and expert craftsmanship for a stunning new space." data-nl="Volledige badkamer transformaties met premium tegels, moderne armaturen en expert vakmanschap voor een adembenemende nieuwe ruimte.">Full bathroom transformations with premium tiles, modern fixtures, and expert craftsmanship for a stunning new space.</p>
                    <a href="services.php" class="service-link" data-en="Learn More" data-nl="Meer Info">Learn More →</a>
                </div>
                
                <div class="service-card featured">
                    <div class="service-icon">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <h3 data-en="Floor Tile Installation" data-nl="Vloer Tegel Installatie">Floor Tile Installation</h3>
                    <p data-en="Professional floor tile installation for all areas including living rooms, kitchens, hallways, and outdoor spaces with durable materials." data-nl="Professionele vloer tegel installatie voor alle ruimtes inclusief woonkamers, keukens, gangen en buitenruimtes met duurzame materialen.">Professional floor tile installation for all areas including living rooms, kitchens, hallways, and outdoor spaces with durable materials.</p>
                    <a href="services.php" class="service-link" data-en="Learn More" data-nl="Meer Info">Learn More →</a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-mountain"></i>
                    </div>
                    <h3 data-en="Natural Stone Work" data-nl="Natuurlijk Steen Werk">Natural Stone Work</h3>
                    <p data-en="Beautiful natural stone installations including granite, limestone, and slate for unique, elegant surfaces that add character to any space." data-nl="Mooie natuurlijke steen installaties inclusief graniet, kalksteen en leisteen voor unieke, elegante oppervlakken die karakter toevoegen aan elke ruimte.">Beautiful natural stone installations including granite, limestone, and slate for unique, elegant surfaces that add character to any space.</p>
                    <a href="services.php" class="service-link" data-en="Learn More" data-nl="Meer Info">Learn More →</a>
                </div>
                
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3 data-en="Marble Work" data-nl="Marmer Werk">Marble Work</h3>
                    <p data-en="Luxurious marble installations for countertops, floors, walls, and decorative features with premium quality and timeless elegance." data-nl="Luxe marmer installaties voor aanrechten, vloeren, muren en decoratieve elementen met premium kwaliteit en tijdloze elegantie.">Luxurious marble installations for countertops, floors, walls, and decorative features with premium quality and timeless elegance.</p>
                    <a href="services.php" class="service-link" data-en="Learn More" data-nl="Meer Info">Learn More →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <div class="why-choose-grid">
                <div class="why-choose-content">
                    <div class="section-badge" data-en="Why Choose Us" data-nl="Waarom Kiezen Voor Ons">Why Choose Us</div>
                    <p class="section-text" data-en="With over 15 years of experience, we've built our reputation on quality, reliability, and exceptional craftsmanship. Our team combines traditional techniques with modern innovation to deliver results that exceed expectations." data-nl="Met meer dan 15 jaar ervaring hebben we onze reputatie opgebouwd op kwaliteit, betrouwbaarheid en uitzonderlijk vakmanschap. Ons team combineert traditionele technieken met moderne innovatie om resultaten te leveren die verwachtingen overtreffen.">With over 15 years of experience, we've built our reputation on quality, reliability, and exceptional craftsmanship. Our team combines traditional techniques with modern innovation to deliver results that exceed expectations.</p>
                    
                    <div class="benefits-list">
                        <div class="benefit-item">
                            <div class="benefit-check">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="benefit-text">
                                <h4 data-en="Expert Craftsmanship" data-nl="Expert Vakmanschap">Expert Craftsmanship</h4>
                                <p data-en="Skilled professionals with years of specialized training" data-nl="Bekwame professionals met jaren gespecialiseerde training">Skilled professionals with years of specialized training</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-check">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="benefit-text">
                                <h4 data-en="Quality Guarantee" data-nl="Kwaliteitsgarantie">Quality Guarantee</h4>
                                <p data-en="Comprehensive warranties on all our installations" data-nl="Uitgebreide garanties op al onze installaties">Comprehensive warranties on all our installations</p>
                            </div>
                        </div>
                        
                        <div class="benefit-item">
                            <div class="benefit-check">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="benefit-text">
                                <h4 data-en="Timely Delivery" data-nl="Tijdige Levering">Timely Delivery</h4>
                                <p data-en="Projects completed on schedule without compromising quality" data-nl="Projecten op tijd voltooid zonder compromissen op kwaliteit">Projects completed on schedule without compromising quality</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="why-choose-visual">
                    <div class="image-placeholder modern">
                        <i class="fas fa-medal"></i>
                    </div>
                    <div class="experience-badge">
                        <span class="years">15+</span>
                        <span class="text" data-en="Years Experience" data-nl="Jaar Ervaring">Years Experience</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Projects Section -->
    <section class="recent-projects">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title" data-en="Recent Projects" data-nl="Recente Projecten">Recent Projects</h2>
                <p class="section-subtitle" data-en="Discover how we transform spaces with precision and creativity" data-nl="Ontdek hoe we ruimtes transformeren met precisie en creativiteit">Discover how we transform spaces with precision and creativity</p>
            </div>
            
            <div class="projects-showcase">
                <?php
                try {
                    // Use the existing database connection from config/database.php
                    global $pdo;
                    
                    // Fetch recent work pictures (limit to 3 for homepage)
                    $stmt = $pdo->query("SELECT * FROM work_pictures ORDER BY id DESC LIMIT 3");
                    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($projects) > 0) {
                        foreach ($projects as $index => $project) {
                            $isFeatured = $index === 0; // First project is featured
                            ?>
                            <div class="project-item<?php echo $isFeatured ? ' featured' : ''; ?>">
                                <div class="project-image">
                                    <img src="<?php echo htmlspecialchars($project['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($project['title']); ?>" 
                                         class="project-img">
                                    <div class="project-overlay">
                                        <span class="project-category"><?php echo htmlspecialchars($project['category']); ?></span>
                                    </div>
                                </div>
                                <div class="project-info">
                                    <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($project['description']); ?></p>
                                    <div class="project-meta">
                                        <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($project['category']); ?></span>
                                        <span><i class="fas fa-calendar"></i> <?php echo date('Y'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        // Fallback if no projects in database
                        ?>
                        <div class="project-item featured">
                            <div class="project-image">
                                <div class="image-placeholder modern">
                                    <i class="fas fa-bath"></i>
                                </div>
                                <div class="project-overlay">
                                    <span class="project-category" data-en="Bathroom" data-nl="Badkamer">Bathroom</span>
                                </div>
                            </div>
                            <div class="project-info">
                                <h3 data-en="Modern Luxury Bathroom" data-nl="Moderne Luxe Badkamer">Modern Luxury Bathroom</h3>
                                <p data-en="Contemporary design with premium tiles and custom patterns" data-nl="Hedendaags ontwerp met premium tegels en aangepaste patronen">Contemporary design with premium tiles and custom patterns</p>
                                <div class="project-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> Amsterdam</span>
                                    <span><i class="fas fa-calendar"></i> 2024</span>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } catch (PDOException $e) {
                    // Fallback if database connection fails
                    ?>
                    <div class="project-item featured">
                        <div class="project-image">
                            <div class="image-placeholder modern">
                                <i class="fas fa-bath"></i>
                            </div>
                            <div class="project-overlay">
                                <span class="project-category" data-en="Bathroom" data-nl="Badkamer">Bathroom</span>
                            </div>
                        </div>
                        <div class="project-info">
                            <h3 data-en="Modern Luxury Bathroom" data-nl="Moderne Luxe Badkamer">Modern Luxury Bathroom</h3>
                            <p data-en="Contemporary design with premium tiles and custom patterns" data-nl="Hedendaags ontwerp met premium tegels en aangepaste patronen">Contemporary design with premium tiles and custom patterns</p>
                            <div class="project-meta">
                                <span><i class="fas fa-map-marker-alt"></i> Amsterdam</span>
                                <span><i class="fas fa-calendar"></i> 2024</span>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <div class="projects-cta">
                <a href="work.php" class="cta-button" data-en="View More Projects" data-nl="Bekijk Meer Projecten">View More Projects</a>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="statistics-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-number">500+</div>
                    <div class="stat-label" data-en="Projects Completed" data-nl="Projecten Voltooid">Projects Completed</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number">15+</div>
                    <div class="stat-label" data-en="Years Experience" data-nl="Jaar Ervaring">Years Experience</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-number">100%</div>
                    <div class="stat-label" data-en="Customer Satisfaction" data-nl="Klanttevredenheid">Customer Satisfaction</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">50+</div>
                    <div class="stat-label" data-en="Happy Clients" data-nl="Tevreden Klanten">Happy Clients</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Testimonials" data-nl="Getuigenissen">Testimonials</div>
                <h2 class="section-title" data-en="Our customers’ reviews" data-nl="Onze klanten reviews">Our customers’ reviews</h2>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p data-en="Hozan and his team transformed our bathroom beyond our expectations. The attention to detail and quality of work is exceptional. Highly recommended!" data-nl="Hozan en zijn team hebben onze badkamer getransformeerd boven onze verwachtingen. De aandacht voor detail en kwaliteit van het werk is uitzonderlijk. Zeer aanbevolen!">Hozan and his team transformed our bathroom beyond our expectations. The attention to detail and quality of work is exceptional. Highly recommended!</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Sarah van der Berg</h4>
                            <span data-en="Residential Client" data-nl="Particuliere Klant">Residential Client</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p data-en="Professional service from start to finish. Our restaurant renovation was completed on time and within budget. The tile work is absolutely stunning!" data-nl="Professionele service van begin tot eind. Onze restaurant renovatie werd op tijd en binnen budget voltooid. Het tegelwerk is absoluut verbluffend!">Professional service from start to finish. Our restaurant renovation was completed on time and within budget. The tile work is absolutely stunning!</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Jan de Vries</h4>
                            <span data-en="Residential Client" data-nl="Particuliere Klant">Residential Client</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA Section -->
    <section class="contact-cta" style="background: #00CED1;">
        <div class="container">
            <div class="cta-content">
                <h2 data-en="Ready to Transform Your Space?" data-nl="Klaar Om Je Ruimte Te Transformeren?">Ready to Transform Your Space?</h2>
                <p data-en="Let's discuss your project and bring your vision to life with our expert tile installation services." data-nl="Laten we je project bespreken en je visie tot leven brengen met onze expert tegel installatie diensten.">Let's discuss your project and bring your vision to life with our expert tile installation services.</p>
                <div class="cta-buttons">
                    <a href="debug-formspree.php" class="cta-button primary" data-en="Get Free Quote" data-nl="Gratis Offerte">Get Free Quote</a>
                    <a href="debug-formspree.php" class="cta-button secondary" data-en="Schedule Consultation" data-nl="Plan Consultatie">Schedule Consultation</a>
                </div>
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
                <p>&copy;2025 <a href="https://www.brezzo.co" target="_blank" rel="noopener noreferrer">Brezzo</a>. <span data-en="All rights reserved." data-nl="Alle rechten voorbehouden.">All rights reserved.</span></p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
