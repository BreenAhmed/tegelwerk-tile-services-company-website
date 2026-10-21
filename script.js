// Language switching functionality
let currentLanguage = 'en';

// Initialize language from localStorage or default to English
function initializeLanguage() {
    const savedLanguage = localStorage.getItem('tegelwerk-language');
    if (savedLanguage && (savedLanguage === 'en' || savedLanguage === 'nl')) {
        currentLanguage = savedLanguage;
    } else {
        // Default to English if no saved preference
        currentLanguage = 'en';
        localStorage.setItem('tegelwerk-language', 'en');
    }
}

function toggleLanguage() {
    currentLanguage = currentLanguage === 'en' ? 'nl' : 'en';
    // Save language preference to localStorage
    localStorage.setItem('tegelwerk-language', currentLanguage);
    updateLanguage();
}

function updateLanguage() {
    const elements = document.querySelectorAll('[data-en][data-nl]');
    elements.forEach(element => {
        if (currentLanguage === 'en') {
            element.textContent = element.getAttribute('data-en');
        } else {
            element.textContent = element.getAttribute('data-nl');
        }
    });
    
    // Update language switch button
    const langText = document.querySelector('.lang-text');
    if (langText) {
        langText.textContent = currentLanguage === 'en' ? 'NL' : 'EN';
    }
    
    // Update HTML lang attribute
    document.documentElement.lang = currentLanguage;
    
    // Update page title if it has language attributes
    const pageTitle = document.querySelector('title');
    if (pageTitle && pageTitle.getAttribute('data-en') && pageTitle.getAttribute('data-nl')) {
        pageTitle.textContent = currentLanguage === 'en' ? 
            pageTitle.getAttribute('data-en') : 
            pageTitle.getAttribute('data-nl');
    }
    
    // Update meta description if it has language attributes
    const metaDescription = document.querySelector('meta[name="description"]');
    if (metaDescription && metaDescription.getAttribute('data-en') && metaDescription.getAttribute('data-nl')) {
        metaDescription.setAttribute('content', currentLanguage === 'en' ? 
            metaDescription.getAttribute('data-en') : 
            metaDescription.getAttribute('data-nl'));
    }
}

// Mobile navigation
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

if (hamburger && navMenu) {
    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
    });
}

// Close mobile menu when clicking on a link
const navLinks = document.querySelectorAll('.nav-link');
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('active');
        hamburger.classList.remove('active');
    });
});

// Navigation links - allow normal navigation to separate pages
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        // Close mobile menu when clicking on a link
        navMenu.classList.remove('active');
        hamburger.classList.remove('active');
    });
});

// Navbar background and text color change on scroll
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    const navLinks = document.querySelectorAll('.nav-link');
    const hamburgerSpans = document.querySelectorAll('.hamburger span');
    const companyName = document.querySelector('.company-name');
    const companySubtitle = document.querySelector('.company-subtitle');
    
    // Check if we're on mobile (hamburger is visible)
    const isMobile = window.innerWidth <= 768;
    
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(0, 0, 0, 0.95)';
        
        if (isMobile) {
            // On mobile, keep text color black but change hamburger to white when scrolling
            navLinks.forEach(link => link.style.color = '#000000');
            hamburgerSpans.forEach(span => span.style.background = '#FFFFFF');
        } else {
            // On desktop, change text color to white when scrolled
            navLinks.forEach(link => link.style.color = '#FFFFFF');
            hamburgerSpans.forEach(span => span.style.background = '#FFFFFF');
        }
        
        if (companyName) companyName.style.color = '#FFFFFF';
        if (companySubtitle) companySubtitle.style.color = '#FFFFFF';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.9)';
        
        // Always reset to original colors when at top
        navLinks.forEach(link => link.style.color = '#000000');
        hamburgerSpans.forEach(span => span.style.background = '#000000');
        if (companyName) companyName.style.color = 'var(--primary-teal)';
        if (companySubtitle) companySubtitle.style.color = '#666666';
    }
});

// Handle window resize to update mobile detection
window.addEventListener('resize', () => {
    // Re-run scroll handler to update colors based on new screen size
    const scrollEvent = new Event('scroll');
    window.dispatchEvent(scrollEvent);
});

// Form submission handling
const contactForm = document.querySelector('.contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(contactForm);
        const name = formData.get('name');
        const email = formData.get('email');
        const phone = formData.get('phone');
        const message = formData.get('message');
        
        // Basic validation
        if (!name || !email || !message) {
            showNotification('Please fill in all required fields.', 'error');
            return;
        }
        
        if (!isValidEmail(email)) {
            showNotification('Please enter a valid email address.', 'error');
            return;
        }
        
        // Simulate form submission
        showNotification('Thank you for your message! We will get back to you soon.', 'success');
        contactForm.reset();
        
        // In a real application, you would send this data to your server
        console.log('Form submitted:', { name, email, phone, message });
    });
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Notification system
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-message">${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${type === 'success' ? '#00CED1' : type === 'error' ? '#FF6B6B' : '#4A4A4A'};
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        max-width: 400px;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        removeNotification(notification);
    }, 5000);
    
    // Close button functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        removeNotification(notification);
    });
}

function removeNotification(notification) {
    notification.style.transform = 'translateX(100%)';
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.service-card, .work-item, .stat, .contact-item');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// Parallax effect for hero section
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');
    if (hero) {
        const rate = scrolled * -0.5;
        hero.style.transform = `translateY(${rate}px)`;
    }
});

// Initialize language on page load
document.addEventListener('DOMContentLoaded', () => {
    // Initialize language from localStorage first
    initializeLanguage();
    // Then update the UI with the current language
    updateLanguage();
    
    // Ensure the language switch button shows the correct text
    const langText = document.querySelector('.lang-text');
    if (langText) {
        langText.textContent = currentLanguage === 'en' ? 'NL' : 'EN';
    }
    
    // Initialize gallery functionality
    initializeGallery();
    
    // Add loading animation
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);
});

// Gallery filtering functionality
function initializeGallery() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if (filterBtns.length === 0 || galleryItems.length === 0) return;
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            btn.classList.add('active');
            
            const filter = btn.getAttribute('data-filter');
            
            // Filter gallery items
            galleryItems.forEach(item => {
                const categories = item.getAttribute('data-category');
                
                if (filter === 'all' || categories.includes(filter)) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.5s ease';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
}

// Add CSS for notifications
const notificationStyles = document.createElement('style');
notificationStyles.textContent = `
    .notification-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
        padding: 0;
        line-height: 1;
    }
    
    .notification-close:hover {
        opacity: 0.8;
    }
    
    .notification-message {
        flex: 1;
        font-size: 14px;
        line-height: 1.4;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;

document.head.appendChild(notificationStyles);
