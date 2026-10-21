<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-en="Contact Us - Tegelzetter Bedrijf Hozan" data-nl="Neem Contact Op - Tegelzetter Bedrijf Hozan">Contact Us - Tegelzetter Bedrijf Hozan</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="contact-form-mobile.css">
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
        
        /* Custom styling for contact page feature badges - black outline and text */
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
        
        /* Form Message Styles */
        .form-message {
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
        }
        
        .form-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .form-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Loading state for submit button */
        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        /* Spinner animation */
        .fa-spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive Contact Form */
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .form-header h2 {
                font-size: 1.8rem;
            }
            
            .form-header p {
                font-size: 0.95rem;
            }
        }
        
        @media (max-width: 480px) {
            .form-container {
                padding: 1rem;
            }
            
            .form-header h2 {
                font-size: 1.6rem;
            }
            
            .form-header p {
                font-size: 0.9rem;
            }
            
            .form-group input,
            .form-group textarea,
            .form-group select {
                padding: 0.6rem;
                font-size: 0.9rem;
            }
            
            .submit-btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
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
                <a href="work.php" class="nav-link" data-en="Our Work" data-nl="Ons Werk">Our Work</a>
                <a href="debug-formspree.php" class="nav-link active" data-en="Contact" data-nl="Contact">Contact</a>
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
    <section class="contact-hero">
        <div class="hero-background">
            <div class="tile-pattern-overlay"><img src="tegelwerk-2.jpg" alt=""></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title" data-en="Let's Start Your Project" data-nl="Laten We Je Project Starten">Let's Start Your Project</h1>
                <p class="hero-subtitle" data-en="Get in touch with our expert team for a free consultation and quote on your tile installation project" data-nl="Neem contact op met ons expert team voor een gratis consultatie en offerte op je tegel installatie project">Get in touch with our expert team for a free consultation and quote on your tile installation project</p>
                <div class="hero-features">
                    <div class="feature-badge">
                        <i class="fas fa-clock"></i>
                        <span data-en="24/7 Support" data-nl="24/7 Ondersteuning">24/7 Support</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fas fa-comments"></i>
                        <span data-en="Free Consultation" data-nl="Gratis Consultatie">Free Consultation</span>
                    </div>
                    <div class="feature-badge">
                        <i class="fas fa-euro-sign"></i>
                        <span data-en="Free Quote" data-nl="Gratis Offerte">Free Quote</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Overview -->
    <section class="contact-overview-section">
        <div class="container">
            <div class="overview-grid">
                <div class="overview-content">
                    <div class="section-badge" data-en="Get Started" data-nl="Begin">Get Started</div>
                    <h2 class="section-title" data-en="Ready to Transform Your Space?" data-nl="Klaar Om Je Ruimte Te Transformeren?">Ready to Transform Your Space?</h2>
                    <p class="overview-text" data-en="We're here to help you bring your tile installation vision to life. Whether you have a specific project in mind or need expert advice, our team is ready to assist you every step of the way." data-nl="We zijn hier om je te helpen je tegel installatie visie tot leven te brengen. Of je nu een specifiek project in gedachten hebt of deskundig advies nodig hebt, ons team staat klaar om je bij elke stap te helpen.">We're here to help you bring your tile installation vision to life. Whether you have a specific project in mind or need expert advice, our team is ready to assist you every step of the way.</p>
                    <p class="overview-text" data-en="Contact us today for a free consultation, quote, or to discuss your tile installation needs. We serve the greater Amsterdam area and surrounding regions with professional, reliable service." data-nl="Neem vandaag nog contact met ons op voor een gratis consultatie, offerte of om je tegel installatie behoeften te bespreken. We bedienen het grotere Amsterdam gebied en omliggende regio's met professionele, betrouwbare service.">Contact us today for a free consultation, quote, or to discuss your tile installation needs. We serve the greater Amsterdam area and surrounding regions with professional, reliable service.</p>
                </div>
                <div class="overview-visual">
                    <div class="overview-image">
                        <div class="image-placeholder modern">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="image-overlay">
                            <div class="overlay-content">
                                <span class="contact-text" data-en="Get In Touch" data-nl="Neem Contact Op">Get In Touch</span>
                                <span class="contact-subtext" data-en="Today" data-nl="Vandaag">Today</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="contact-info-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Contact Info" data-nl="Contact Info">Contact Info</div>
                <h2 class="section-title" data-en="Multiple Ways to Reach Us" data-nl="Meerdere Manieren Om Ons Te Bereiken">Multiple Ways to Reach Us</h2>
            </div>
            <div class="contact-info-grid">
                <div class="contact-info-card phone">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div class="contact-details">
                        <h3 data-en="Phone" data-nl="Telefoon">Phone</h3>
                        <p class="contact-main">+31 6 87758058</p>
                       
                        <p class="contact-note" data-en="Available for urgent inquiries" data-nl="Beschikbaar voor urgente vragen">Available for urgent inquiries</p>
                    </div>
                </div>
                
                <div class="contact-info-card email">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-details">
                        <h3 data-en="Email" data-nl="E-mail">Email</h3>
                        <p class="contact-main">info@tegelwerk.co</p>
                        <p class="contact-note" data-en="We respond within 24 hours" data-nl="We reageren binnen 24 uur">We respond within 24 hours</p>
                    </div>
                </div>
                
                <div class="contact-info-card location">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="contact-details">
                        <h3 data-en="Location" data-nl="locatie">Location</h3>
                        <p class="contact-main" data-en="Limburg area" data-nl="omgeving Limburg">Limburg area</p>
                        <p class="contact-note" data-en="Free site visits available" data-nl="Gratis locatiebezoeken beschikbaar">Free site visits available</p>
                    </div>
                </div>
                
                <div class="contact-info-card hours">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="contact-details">
                        <h3 data-en="Response Time" data-nl="Reactietijd">Response Time</h3>
                        <p class="contact-main" data-en="Within 24 hours" data-nl="Binnen 24 uur">Within 24 hours</p>
                        <p class="contact-secondary" data-en="Emergency calls available" data-nl="Noodoproepen beschikbaar">Emergency calls available</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Debug Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="form-container">
                <div class="form-header">
                    <div class="section-badge" data-en="Get Started" data-nl="Begin">Get Started</div>
                    <h2 class="section-title" data-en="Ready to Transform Your Space?" data-nl="Klaar Om Je Ruimte Te Transformeren?">Ready to Transform Your Space?</h2>
                    <p data-en="Tell us about your project and we'll get back to you within 24 hours with a personalized quote." data-nl="Vertel ons over je project en we nemen binnen 24 uur contact met je op met een gepersonaliseerde offerte.">Tell us about your project and we'll get back to you within 24 hours with a personalized quote.</p>
                </div>
                
                <!-- AJAX Form that stays on page -->
                <div style="background: #f8f9fa; padding: 30px; border-radius: 10px; margin: 20px 0;">
                    <form id="ajaxForm" action="https://formspree.io/f/mzzalevk" method="POST">
                        <input type="hidden" name="_subject" value="New Contact Form Submission - Tegelwerk">
                        <input type="hidden" name="_captcha" value="false">
                        
                        <div style="margin-bottom: 15px;">
                            <input type="text" name="name" id="formName" placeholder="Your Name" required 
                                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <input type="email" name="email" id="formEmail" placeholder="Your Email" required 
                                   style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <textarea name="message" id="formMessage" placeholder="Your Message" required rows="4"
                                      style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; resize: vertical;"></textarea>
                        </div>
                        
                        <button type="submit" id="submitBtn"
                                style="background: #00CED1; color: white; padding: 12px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; width: 100%; transition: all 0.3s ease;">
                            Send email
                        </button>
                    </form>
                    
                    <!-- Success Message (hidden by default) -->
                    <div id="successMessage" style="display: none; background: linear-gradient(135deg, #00CED1, #00B8B8); color: white; padding: 30px; border-radius: 15px; margin-top: 20px; text-align: center; box-shadow: 0 10px 30px rgba(0, 206, 209, 0.3);">
                        <div style="font-size: 48px; margin-bottom: 20px;">✅</div>
                        <h3 style="color: white; margin-bottom: 15px; font-size: 24px; font-weight: 600;">Email Sent Successfully!</h3>
                        <p style="color: white; font-size: 16px; margin-bottom: 20px; opacity: 0.9;">Thank you for your message. We will get back to you within 24 hours.</p>
                        <button onclick="resetForm()" style="background: white; color: #00CED1; padding: 10px 25px; border: none; border-radius: 25px; font-weight: 600; cursor: pointer;">
                            Send Another Email
                        </button>
                    </div>
                    
                    <!-- Error Message (hidden by default) -->
                    <div id="errorMessage" style="display: none; background: #dc3545; color: white; padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center;">
                        <p style="margin: 0; font-size: 16px;">Sorry, there was an error sending your message. Please try again.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-contact-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="Why Choose Us" data-nl="Waarom Kiezen Voor Ons">Why Choose Us</div>
            </div>
            <div class="advantages-grid">
                <div class="advantage-item">
                    <div class="advantage-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 data-en="Quick Response" data-nl="Snelle Reactie">Quick Response</h3>
                    <p data-en="We respond to all inquiries within 24 hours, ensuring you get the information you need quickly." data-nl="We reageren op alle vragen binnen 24 uur, zodat je snel de informatie krijgt die je nodig hebt.">We respond to all inquiries within 24 hours, ensuring you get the information you need quickly.</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3 data-en="Free Consultation" data-nl="Gratis Consultatie">Free Consultation</h3>
                    <p data-en="Get expert advice on your project without any cost. We're here to help you make informed decisions." data-nl="Krijg expert advies over je project zonder kosten. We zijn hier om je te helpen weloverwogen beslissingen te nemen.">Get expert advice on your project without any cost. We're here to help you make informed decisions.</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <h3 data-en="Free Quote" data-nl="Gratis Offerte">Free Quote</h3>
                    <p data-en="Receive a detailed, no-obligation quote for your project. No hidden fees or surprises." data-nl="Ontvang een gedetailleerde, vrijblijvende offerte voor je project. Geen verborgen kosten of verrassingen.">Receive a detailed, no-obligation quote for your project. No hidden fees or surprises.</p>
                </div>
                <div class="advantage-item">
                    <div class="advantage-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3 data-en="Site Visit" data-nl="Locatiebezoek">Site Visit</h3>
                    <p data-en="We offer free site visits to assess your project and provide accurate estimates." data-nl="We bieden gratis locatiebezoeken aan om je project te beoordelen en nauwkeurige schattingen te geven.">We offer free site visits to assess your project and provide accurate estimates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge" data-en="FAQ" data-nl="FAQ">FAQ</div>
                <h2 class="section-title" data-en="Frequently Asked Questions" data-nl="Veelgestelde Vragen">Frequently Asked Questions</h2>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3 data-en="How quickly can you start my project?" data-nl="Hoe snel kunnen jullie mijn project starten?">How quickly can you start my project?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p data-en="We typically start projects within 1-2 weeks of approval, depending on project size and current schedule. We'll provide you with a detailed timeline during consultation." data-nl="We starten projecten meestal binnen 1-2 weken na goedkeuring, afhankelijk van de projectgrootte en het huidige schema. We geven je een gedetailleerde tijdlijn tijdens de consultatie.">We typically start projects within 1-2 weeks of approval, depending on project size and current schedule. We'll provide you with a detailed timeline during consultation.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3 data-en="Do you provide free estimates?" data-nl="Geven jullie gratis schattingen?">Do you provide free estimates?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p data-en="Yes, we provide free, detailed estimates for all projects. This includes site visits, material recommendations, and comprehensive project planning." data-nl="Ja, we geven gratis, gedetailleerde schattingen voor alle projecten. Dit omvat locatiebezoeken, materiaal aanbevelingen en uitgebreide projectplanning.">Yes, we provide free, detailed estimates for all projects. This includes site visits, material recommendations, and comprehensive project planning.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3 data-en="What areas do you serve?" data-nl="Welke gebieden bedienen jullie?">What areas do you serve?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p data-en="We serve the greater Amsterdam area and surrounding regions including Haarlem, Zaandam, Amstelveen, and nearby cities. Contact us to confirm coverage for your specific location." data-nl="We bedienen het grotere Amsterdam gebied en omliggende regio's inclusief Haarlem, Zaandam, Amstelveen en nabijgelegen steden. Neem contact met ons op om de dekking voor je specifieke locatie te bevestigen.">We serve the greater Amsterdam area and surrounding regions including Haarlem, Zaandam, Amstelveen, and nearby cities. Contact us to confirm coverage for your specific location.</p>
                    </div>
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
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('ajaxForm');
            const submitBtn = document.getElementById('submitBtn');
            const successMessage = document.getElementById('successMessage');
            const errorMessage = document.getElementById('errorMessage');
            
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // Prevent default form submission
                
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.style.background = '#ccc';
                submitBtn.textContent = 'Sending...';
                
                // Hide any previous messages
                successMessage.style.display = 'none';
                errorMessage.style.display = 'none';
                
                // Prepare form data
                const formData = new FormData(form);
                
                // Submit to Formspree via fetch
                fetch('https://formspree.io/f/mzzalevk', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        // Success
                        form.style.display = 'none';
                        successMessage.style.display = 'block';
                        successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        throw new Error('Form submission failed');
                    }
                })
                .catch(error => {
                    // Error
                    console.error('Error:', error);
                    errorMessage.style.display = 'block';
                    submitBtn.disabled = false;
                    submitBtn.style.background = '#00CED1';
                    submitBtn.textContent = 'Send email';
                });
            });
            
            // Reset form function
            window.resetForm = function() {
                form.reset();
                form.style.display = 'block';
                successMessage.style.display = 'none';
                errorMessage.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.style.background = '#00CED1';
                submitBtn.textContent = 'Send email';
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            };
        });
    </script>
</body>
</html>