<?php
require_once 'config/database.php';

// Get all work pictures
$stmt = $pdo->query("SELECT * FROM work_pictures ORDER BY created_at DESC");
$pictures = $stmt->fetchAll();

// Get unique categories for filtering
$categories = $pdo->query("SELECT DISTINCT category FROM work_pictures WHERE category IS NOT NULL AND category != '' ORDER BY category")->fetchAll();
$categories = array_column($categories, 'category');

// Filter by category if selected
$selected_category = $_GET['category'] ?? '';
if ($selected_category) {
    $stmt = $pdo->prepare("SELECT * FROM work_pictures WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$selected_category]);
    $pictures = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-en="Our Work - Tegelzetter Bedrijf Hozan" data-nl="Ons Werk - Tegelzetter Bedrijf Hozan">Our Work - Tegelzetter Bedrijf Hozan</title>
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
        
        /* Custom styling for work page feature badges - black outline and text */
        .hero-features .feature-badge {
            background: transparent;
            border: 2px solid #000000;
            color: #000000;
        }
        
        .hero-features .feature-badge i {
            color: #000000;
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
        
        /* Move Our Process section higher */
        .project-process-section {
            margin-top: -2rem;
        }
        
        /* Move Our Process section even higher on mobile */
        @media (max-width: 768px) {
            .project-process-section {
                margin-top: -6rem;
            }
        }
    </style>
    <style>
        .filter-section {
            background: white;
            padding: 2rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .filter-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .filter-btn {
            padding: 0.75rem 1.5rem;
            border: 2px solid #00CED1;
            background: white;
            color: #00CED1;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            border-color: #00CED1;
            background: #00CED1;
            color: white;
        }
        
        .work-pictures-section {
            padding: 4rem 0;
            background: #f8f9fa;
        }
        
        .work-pictures-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .work-picture-item {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .work-picture-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        /* Responsive Work Pictures */
        @media (max-width: 1200px) {
            .work-pictures-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 1.5rem;
            }
        }
        
        @media (max-width: 768px) {
            .filter-section {
                padding: 1.5rem 0;
            }
            
            .filter-buttons {
                gap: 0.75rem;
            }
            
            .filter-btn {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
            
            .work-pictures-section {
                padding: 3rem 0;
            }
            
            .work-pictures-grid {
                display: flex;
                overflow-x: auto;
                gap: 1.5rem;
                margin-top: 1.5rem;
                padding: 0 1rem;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none; /* Firefox */
                -ms-overflow-style: none; /* IE and Edge */
            }
            
            .work-pictures-grid::-webkit-scrollbar {
                display: none; /* Chrome, Safari, Opera */
            }
            
            .work-picture-item {
                flex: 0 0 280px;
                scroll-snap-align: start;
                margin-right: 0;
            }
        }
        
        @media (max-width: 480px) {
            .filter-section {
                padding: 1rem 0;
            }
            
            .filter-buttons {
                gap: 0.5rem;
                flex-direction: column;
                align-items: center;
            }
            
            .work-pictures-grid {
                padding: 0 0.5rem;
                gap: 1rem;
            }
            
            .work-picture-item {
                flex: 0 0 260px;
            }
            
            .filter-btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
                width: 200px;
                text-align: center;
            }
            
            .work-pictures-section {
                padding: 2rem 0;
            }
            
            .work-pictures-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
                margin-top: 1rem;
            }
        }
        
        .picture-image {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
        }
        
        .picture-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .work-picture-item:hover .picture-image img {
            transform: scale(1.1);
        }
        
        .picture-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.8) 100%);
            display: flex;
            align-items: flex-end;
            padding: 2rem;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .work-picture-item:hover .picture-overlay {
            opacity: 1;
        }
        
        .overlay-content {
            color: white;
            width: 100%;
        }
        
        .picture-category {
            display: inline-block;
            background: #00CED1;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        
        .overlay-content h3 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: white;
        }
        
        .overlay-content p {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #00CED1;
            font-weight: 500;
        }
        
        .empty-gallery {
            text-align: center;
            padding: 4rem 2rem;
            color: #666;
        }
        
        .empty-gallery i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #ddd;
        }
        
        .admin-link {
            text-align: center;
            margin-top: 2rem;
        }
        
        .admin-link a {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .admin-link a:hover {
            background: #5a6fd8;
        }
        
        @media (max-width: 768px) {
            .work-pictures-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .filter-buttons {
                justify-content: flex-start;
                overflow-x: auto;
                padding-bottom: 0.5rem;
            }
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
                <a href="work.php" class="nav-link active" data-en="Our Work" data-nl="Ons Werk">Our Work</a>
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
                <h1 class="hero-title" data-en="Our Portfolio of Excellence" data-nl="Ons Portfolio van Uitmuntendheid">Our Portfolio of Excellence</h1>
                <p class="hero-subtitle" data-en="Discover how we transform spaces with precision craftsmanship and innovative tile solutions" data-nl="Ontdek hoe we ruimtes transformeren met precisie vakmanschap en innovatieve tegel oplossingen">Discover how we transform spaces with precision craftsmanship and innovative tile solutions</p>
                <div class="hero-features">
                    <div class="feature-badge">
                        <i class="fas fa-check-circle"></i>
                        <span data-en="500+ Projects" data-nl="500+ Projecten">500+ Projects</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fas fa-clock"></i>
                        <span data-en="15+ Years" data-nl="15+ Jaren">15+ Years</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span data-en="100% Satisfaction" data-nl="100% Tevredenheid">100% Satisfaction</span>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Portfolio Overview -->
    <section class="portfolio-overview-section">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <div class="section-badge" data-en="Our Work" data-nl="Ons Werk">Our Work</div>
                    <h2 class="section-title" data-en="Crafting Beautiful Spaces" data-nl="Mooie Ruimtes Creëren">Crafting Beautiful Spaces</h2>
                    <p class="overview-text" data-en="Discover our extensive portfolio of completed projects that demonstrate our commitment to quality, craftsmanship, and attention to detail. Each project represents our dedication to transforming spaces through exceptional tile installation." data-nl="Ontdek ons uitgebreide portfolio van voltooide projecten die onze toewijding aan kwaliteit, vakmanschap en aandacht voor detail demonstreren. Elk project vertegenwoordigt onze toewijding aan het transformeren van ruimtes door uitzonderlijke tegel installatie.">Discover our extensive portfolio of completed projects that demonstrate our commitment to quality, craftsmanship, and attention to detail. Each project represents our dedication to transforming spaces through exceptional tile installation.</p>
                    <p class="overview-text" data-en="From modern minimalist designs to classic traditional patterns, our work spans various styles and applications, showcasing our versatility and expertise in the tile installation industry." data-nl="Van moderne minimalistische ontwerpen tot klassieke traditionele patronen, ons werk omvat verschillende stijlen en toepassingen, wat onze veelzijdigheid en expertise in de tegel installatie industrie toont.">From modern minimalist designs to classic traditional patterns, our work spans various styles and applications, showcasing our versatility and expertise in the tile installation industry.</p>
                </div>
                <div class="overview-visual">
                    <div class="overview-image">
                        <div class="image-placeholder modern">
                            <i class="fas fa-images"></i>
                        </div>
                        <div class="image-overlay">
                            <div class="overlay-content">
                                <span class="project-count">500+</span>
                                <span class="project-text" data-en="Projects Completed" data-nl="Projecten Voltooid">Projects Completed</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Filter Section -->
    <?php if (!empty($categories)): ?>
    <section class="filter-section">
        <div class="container">
            <div class="filter-buttons">
                <a href="work.php" class="filter-btn <?php echo !$selected_category ? 'active' : ''; ?>">
                    <i class="fas fa-th"></i> All Projects
                </a>
                <?php foreach ($categories as $category): ?>
                    <a href="work.php?category=<?php echo urlencode($category); ?>" 
                       class="filter-btn <?php echo $selected_category === $category ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($category); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Work Pictures Gallery -->
    <section class="work-pictures-section">
        <div class="container">
            <?php if (empty($pictures)): ?>
                <div class="empty-gallery">
                    <i class="fas fa-images"></i>
                    <h3 data-en="No pictures available yet" data-nl="Nog geen afbeeldingen beschikbaar">No pictures available yet</h3>
                    <p data-en="We haven't added any work pictures yet. Check back soon!" data-nl="We hebben nog geen werkafbeeldingen toegevoegd. Kom binnenkort terug!">We haven't added any work pictures yet. Check back soon!</p>
                    <div class="admin-link">
                        <a href="admin/login.php" data-en="Admin Login" data-nl="Admin Login">Admin Login</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="work-pictures-grid">
                    <?php foreach ($pictures as $picture): ?>
                        <div class="work-picture-item">
                            <div class="picture-image">
                                <img src="<?php echo htmlspecialchars($picture['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($picture['title']); ?>">
                                <div class="picture-overlay">
                                    <div class="overlay-content">
                                        <?php if ($picture['category']): ?>
                                            <span class="picture-category"><?php echo htmlspecialchars($picture['category']); ?></span>
                                        <?php endif; ?>
                                        <h3><?php echo htmlspecialchars($picture['title']); ?></h3>
                                        <p><?php echo htmlspecialchars($picture['description']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

            </div>
        </div>
    </section>

    <!-- Project Process -->
    <section class="project-process-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Our Process" data-nl="Ons Proces">Our Process</div>
                <h2 class="section-title" data-en="How We Bring Projects to Life" data-nl="Hoe We Projecten Tot Leven Brengen">How We Bring Projects to Life</h2>
            </div>
            <div class="process-grid">
                <div class="process-step">
                    <div class="step-number">01</div>
                    <div class="step-content">
                        <h3 data-en="Discovery & Planning" data-nl="Ontdekking & Planning">Discovery & Planning</h3>
                        <p data-en="We start by understanding your vision, requirements, and project scope to create a comprehensive plan." data-nl="We beginnen met het begrijpen van uw visie, vereisten en project scope om een uitgebreid plan te maken.">We start by understanding your vision, requirements, and project scope to create a comprehensive plan.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">02</div>
                    <div class="step-content">
                        <h3 data-en="Design & Material Selection" data-nl="Ontwerp & Materiaal Selectie">Design & Material Selection</h3>
                        <p data-en="Our experts help you choose the perfect tiles, patterns, and materials that match your style and budget." data-nl="Onze experts helpen u bij het kiezen van de perfecte tegels, patronen en materialen die bij uw stijl en budget passen.">Our experts help you choose the perfect tiles, patterns, and materials that match your style and budget.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">03</div>
                    <div class="step-content">
                        <h3 data-en="Professional Installation" data-nl="Professionele Installatie">Professional Installation</h3>
                        <p data-en="Our skilled craftsmen execute the installation with precision, using advanced techniques and tools." data-nl="Onze bekwame vakmensen voeren de installatie uit met precisie, gebruikmakend van geavanceerde technieken en gereedschappen.">Our skilled craftsmen execute the installation with precision, using advanced techniques and tools.</p>
                    </div>
                </div>
                <div class="process-step">
                    <div class="step-number">04</div>
                    <div class="step-content">
                        <h3 data-en="Quality Assurance" data-nl="Kwaliteitsborging">Quality Assurance</h3>
                        <p data-en="Final inspection ensures every detail meets our high standards before project completion." data-nl="Eindinspectie zorgt ervoor dat elk detail voldoet aan onze hoge normen voordat het project wordt voltooid.">Final inspection ensures every detail meets our high standards before project completion.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Client Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Testimonials" data-nl="Getuigenissen">Testimonials</div>
                <h2 class="section-title" data-en="Clients Review" data-nl="klanten reviews">Clients Review</h2>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p data-en="Hozan transformed our bathroom into a stunning space. The attention to detail and quality of work exceeded our expectations. Highly recommended!" data-nl="Hozan heeft onze badkamer getransformeerd tot een adembenemende ruimte. De aandacht voor detail en kwaliteit van het werk overtrof onze verwachtingen. Zeer aanbevolen!">Hozan transformed our bathroom into a stunning space. The attention to detail and quality of work exceeded our expectations. Highly recommended!</p>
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
                        <p data-en="Professional service from start to finish. Our restaurant renovation was completed on time and within budget. The tile work is absolutely beautiful." data-nl="Professionele service van begin tot eind. Onze restaurant renovatie werd op tijd en binnen budget voltooid. Het tegelwerk is absoluut prachtig.">Professional service from start to finish. Our restaurant renovation was completed on time and within budget. The tile work is absolutely beautiful.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="author-info">
                            <h4>Marco Rossi</h4>
                            <span data-en="Restaurant Owner" data-nl="Restaurant Eigenaar">Restaurant Owner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 data-en="Ready to Start Your Project?" data-nl="Klaar Om Je Project Te Starten?">Ready to Start Your Project?</h2>
                <p data-en="Let's discuss your tile installation project and create something beautiful together." data-nl="Laten we je tegel installatie project bespreken en samen iets moois creëren.">Let's discuss your tile installation project and create something beautiful together.</p>
                <a href="debug-formspree.php" class="cta-button" data-en="Get Free Consultation" data-nl="Gratis Consultatie">Get Free Consultation</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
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

