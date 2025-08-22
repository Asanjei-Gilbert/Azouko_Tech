// Azouko Tech Landing Page - Main JavaScript

// Initialize GSAP Plugins
gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeLoadingScreen();
    initializeAnimations();
    initializeLanguageToggle();
    initializeMobileMenu();
    initializeParticleSystem();
    initializeScrollProgress();
    initializeContactForm();
    initializeSmoothScrolling();
    initializeFloatingBackToTop();
    initializeCounters();
});

// Initialize GSAP Animations
function initializeAnimations() {
    // Hero Section Animations
    gsap.from('#hero h1', {
        duration: 1.2,
        y: 100,
        opacity: 0,
        ease: 'power3.out',
        delay: 0.5
    });

    gsap.from('#hero p', {
        duration: 1,
        y: 50,
        opacity: 0,
        ease: 'power3.out',
        delay: 0.8
    });

    gsap.fromTo('#hero .cta-button, #hero .secondary-button', 
        { y: 30, opacity: 0 },
        {
            duration: 0.8,
            y: 0,
            opacity: 1,
            ease: 'power3.out',
            delay: 1.2,
            stagger: 0.2
        }
    );

    // Enhanced Blob Animations with Parallax and Scale Effects
    gsap.to('.blob-1', {
        duration: 12,
        x: 150,
        y: -80,
        rotation: 360,
        scale: 1.2,
        ease: 'power2.inOut',
        repeat: -1,
        yoyo: true
    });

    gsap.to('.blob-2', {
        duration: 15,
        x: -120,
        y: 100,
        rotation: -360,
        scale: 0.8,
        ease: 'power2.inOut',
        repeat: -1,
        yoyo: true
    });

    gsap.to('.blob-3', {
        duration: 18,
        x: 80,
        y: -60,
        rotation: 180,
        scale: 1.1,
        ease: 'power2.inOut',
        repeat: -1,
        yoyo: true
    });

    // Add parallax effect to blobs on scroll
    gsap.to('.blob-1', {
        yPercent: -50,
        ease: 'none',
        scrollTrigger: {
            trigger: 'body',
            start: 'top bottom',
            end: 'bottom top',
            scrub: 1
        }
    });

    gsap.to('.blob-2', {
        yPercent: 30,
        ease: 'none',
        scrollTrigger: {
            trigger: 'body',
            start: 'top bottom',
            end: 'bottom top',
            scrub: 1.5
        }
    });

    gsap.to('.blob-3', {
        yPercent: -20,
        ease: 'none',
        scrollTrigger: {
            trigger: 'body',
            start: 'top bottom',
            end: 'bottom top',
            scrub: 2
        }
    });



    // Enhanced Scroll Reveal Animations with improved timing and effects
    setTimeout(() => {
        initializeScrollRevealAnimations();
    }, 1000);
}

// Language Toggle Functionality
function initializeLanguageToggle() {
    const languageToggle = document.getElementById('languageToggle');
    const enTexts = document.querySelectorAll('.en-text');
    const frTexts = document.querySelectorAll('.fr-text');
    
    let currentLanguage = 'en';

    languageToggle.addEventListener('click', function() {
        if (currentLanguage === 'en') {
            // Switch to French
            enTexts.forEach(text => text.classList.add('hidden'));
            frTexts.forEach(text => text.classList.remove('hidden'));
            currentLanguage = 'fr';
            languageToggle.querySelector('.en-text').classList.add('hidden');
            languageToggle.querySelector('.fr-text').classList.remove('hidden');
        } else {
            // Switch to English
            frTexts.forEach(text => text.classList.add('hidden'));
            enTexts.forEach(text => text.classList.remove('hidden'));
            currentLanguage = 'en';
            languageToggle.querySelector('.fr-text').classList.add('hidden');
            languageToggle.querySelector('.en-text').classList.remove('hidden');
        }

        // Animate the toggle button
        gsap.to(languageToggle, {
            duration: 0.3,
            scale: 1.1,
            yoyo: true,
            repeat: 1
        });
    });
}

// Mobile Menu Functionality
function initializeMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileMenuLinks = mobileMenu.querySelectorAll('a');

    mobileMenuBtn.addEventListener('click', function() {
        const isOpen = mobileMenu.classList.contains('hidden');
        
        if (isOpen) {
            mobileMenu.classList.remove('hidden');
            gsap.fromTo(mobileMenu, 
                { height: 0, opacity: 0 },
                { height: 'auto', opacity: 1, duration: 0.3, ease: 'power3.out' }
            );
        } else {
            gsap.to(mobileMenu, {
                height: 0,
                opacity: 0,
                duration: 0.3,
                ease: 'power3.in',
                onComplete: () => mobileMenu.classList.add('hidden')
            });
        }

        // Animate menu icon
        const icon = mobileMenuBtn.querySelector('i');
        if (isOpen) {
            icon.className = 'fas fa-times';
        } else {
            icon.className = 'fas fa-bars';
        }
    });

    // Close mobile menu when clicking on links
    mobileMenuLinks.forEach(link => {
        link.addEventListener('click', function() {
            mobileMenu.classList.add('hidden');
            const icon = mobileMenuBtn.querySelector('i');
            icon.className = 'fas fa-bars';
        });
    });
}

// Particle System
function initializeParticleSystem() {
    const particlesContainer = document.getElementById('particles');
    const particleCount = 50;

    for (let i = 0; i < particleCount; i++) {
        createParticle(particlesContainer);
    }
}

function createParticle(container) {
    const particle = document.createElement('div');
    particle.className = 'particle';
    
    // Random position
    particle.style.left = Math.random() * 100 + '%';
    particle.style.animationDelay = Math.random() * 8 + 's';
    particle.style.animationDuration = (Math.random() * 4 + 6) + 's';
    
    container.appendChild(particle);

    // Remove and recreate particle after animation
    setTimeout(() => {
        if (particle.parentNode) {
            particle.parentNode.removeChild(particle);
            createParticle(container);
        }
    }, 10000);
}

// Scroll Progress Bar
function initializeScrollProgress() {
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    document.body.appendChild(progressBar);

    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.offsetHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        
        gsap.to(progressBar, {
            width: scrollPercent + '%',
            duration: 0.1
        });
    });
}

// Contact Form Handling
function initializeContactForm() {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(contactForm);
            const data = Object.fromEntries(formData);
            
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading"></span> Sending...';
            submitBtn.disabled = true;
            
            // Simulate form submission (replace with actual API call)
            setTimeout(() => {
                // Reset form
                contactForm.reset();
                
                // Show success message
                showNotification('Message sent successfully!', 'success');
                
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    }
}

// Smooth Scrolling for Navigation Links
function initializeSmoothScrolling() {
    const navLinks = document.querySelectorAll('a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const headerHeight = document.querySelector('header').offsetHeight;
                const targetPosition = targetSection.offsetTop - headerHeight;
                
                gsap.to(window, {
                    duration: 1,
                    scrollTo: { y: targetPosition, autoKill: false },
                    ease: 'power3.inOut'
                });
            }
        });
    });
}

// Notification System
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <span>${message}</span>
            <button class="notification-close">&times;</button>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : '#3b82f6'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    gsap.to(notification, {
        duration: 0.3,
        x: 0,
        ease: 'power3.out'
    });
    
    // Close button functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        gsap.to(notification, {
            duration: 0.3,
            x: '100%',
            ease: 'power3.in',
            onComplete: () => notification.remove()
        });
    });
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            gsap.to(notification, {
                duration: 0.3,
                x: '100%',
                ease: 'power3.in',
                onComplete: () => notification.remove()
            });
        }
    }, 5000);
}

// Intersection Observer for Scroll Animations
function initializeScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    // Observe elements with animation classes
    const animatedElements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right, .scale-in');
    animatedElements.forEach(el => observer.observe(el));
}

// Performance Optimization
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Resize handler
window.addEventListener('resize', debounce(() => {
    // Refresh ScrollTrigger on resize
    ScrollTrigger.refresh();
}, 250));

// Initialize scroll animations
initializeScrollAnimations();

// Enhanced Scroll Reveal Animations with Improved Performance and Effects
function initializeScrollRevealAnimations() {
    // Wait for page to load completely
    setTimeout(() => {
        // Section Headers Animation - Enhanced with better timing
        gsap.fromTo('h2', 
            { y: 60, opacity: 0, scale: 0.95 },
            {
                scrollTrigger: {
                    trigger: 'h2',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                y: 0,
                opacity: 1,
                scale: 1,
                ease: 'power3.out',
                stagger: 0.3
            }
        );

        // Section Descriptions Animation - Improved with rotation
        gsap.fromTo('p', 
            { y: 40, opacity: 0, rotationX: 15 },
            {
                scrollTrigger: {
                    trigger: 'p',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.8,
                y: 0,
                opacity: 1,
                rotationX: 0,
                ease: 'power3.out',
                stagger: 0.15
            }
        );

        // Product Cards Animation - Enhanced with 3D effects
        gsap.fromTo('.product-card', 
            { y: 80, opacity: 0, scale: 0.8, rotationY: 15 },
            {
                scrollTrigger: {
                    trigger: '#products',
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                y: 0,
                opacity: 1,
                scale: 1,
                rotationY: 0,
                ease: 'power3.out',
                stagger: 0.3
            }
        );

        // About Section Animation - Enhanced with depth
        gsap.fromTo('#about .grid > div:first-child', 
            { x: -120, opacity: 0, scale: 0.9, rotationY: -10 },
            {
                scrollTrigger: {
                    trigger: '#about',
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1.2,
                x: 0,
                opacity: 1,
                scale: 1,
                rotationY: 0,
                ease: 'power3.out'
            }
        );

        gsap.fromTo('#about .grid > div:last-child', 
            { x: 120, opacity: 0, scale: 0.9, rotationY: 10, rotation: 8 },
            {
                scrollTrigger: {
                    trigger: '#about',
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1.2,
                x: 0,
                opacity: 1,
                scale: 1,
                rotationY: 0,
                rotation: 0,
                ease: 'power3.out',
                delay: 0.4
            }
        );

        // Stats Animation - Enhanced with bounce effect
        gsap.fromTo('.stat-item', 
            { y: 50, opacity: 0, scale: 0.7, rotation: 5 },
            {
                scrollTrigger: {
                    trigger: '.stat-item',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.8,
                y: 0,
                opacity: 1,
                scale: 1,
                rotation: 0,
                ease: 'back.out(1.7)',
                stagger: 0.2
            }
        );

        // Support Cards Animation - Enhanced with slide effects
        gsap.fromTo('.support-card', 
            { y: 70, opacity: 0, scale: 0.85, rotationX: 10 },
            {
                scrollTrigger: {
                    trigger: '#invest',
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                y: 0,
                opacity: 1,
                scale: 1,
                rotationX: 0,
                ease: 'power3.out',
                stagger: 0.3
            }
        );

        // Contact Items Animation - Enhanced with slide and scale
        gsap.fromTo('.contact-item', 
            { x: -60, opacity: 0, scale: 0.85, rotationY: -5 },
            {
                scrollTrigger: {
                    trigger: '#contact',
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.8,
                x: 0,
                opacity: 1,
                scale: 1,
                rotationY: 0,
                ease: 'power3.out',
                stagger: 0.2
            }
        );

        // Contact Form Animation - Enhanced with slide and bounce
        gsap.fromTo('#contactForm', 
            { x: 60, opacity: 0, scale: 0.9, rotationY: 5 },
            {
                scrollTrigger: {
                    trigger: '#contact',
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                x: 0,
                opacity: 1,
                scale: 1,
                rotationY: 0,
                ease: 'back.out(1.7)',
                delay: 0.4
            }
        );

        // Footer Animation - Enhanced with slide up
        gsap.fromTo('footer', 
            { y: 80, opacity: 0, scale: 0.95 },
            {
                scrollTrigger: {
                    trigger: 'footer',
                    start: 'top 90%',
                    end: 'bottom 10%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                y: 0,
                opacity: 1,
                scale: 1,
                ease: 'power3.out'
            }
        );

        // Product Icons Animation - Enhanced with bounce and rotation
        gsap.fromTo('.product-icon', 
            { scale: 0, rotation: -180, y: 30 },
            {
                scrollTrigger: {
                    trigger: '.product-icon',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                scale: 1,
                rotation: 0,
                y: 0,
                ease: 'back.out(1.7)',
                stagger: 0.3
            }
        );

        // Support Icons Animation - Enhanced with bounce and rotation
        gsap.fromTo('.support-icon', 
            { scale: 0, rotation: 180, y: 20 },
            {
                scrollTrigger: {
                    trigger: '.support-icon',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.8,
                scale: 1,
                rotation: 0,
                y: 0,
                ease: 'back.out(1.7)',
                stagger: 0.2
            }
        );

        // Contact Icons Animation - Enhanced with bounce and rotation
        gsap.fromTo('.contact-icon', 
            { scale: 0, rotation: -90, y: 15 },
            {
                scrollTrigger: {
                    trigger: '.contact-icon',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.7,
                scale: 1,
                rotation: 0,
                y: 0,
                ease: 'back.out(1.7)',
                stagger: 0.15
            }
        );

        // NEW: CTA Buttons Animation - Enhanced with pulse effect
        gsap.fromTo('.cta-button, .secondary-button', 
            { y: 40, opacity: 0, scale: 0.9, rotation: 2 },
            {
                scrollTrigger: {
                    trigger: '.cta-button, .secondary-button',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.8,
                y: 0,
                opacity: 1,
                scale: 1,
                rotation: 0,
                ease: 'back.out(1.7)',
                stagger: 0.2
            }
        );

        // NEW: Glass Cards Animation - Enhanced with blur effect
        gsap.fromTo('.glass-card', 
            { y: 60, opacity: 0, scale: 0.9, blur: 10 },
            {
                scrollTrigger: {
                    trigger: '.glass-card',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 1,
                y: 0,
                opacity: 1,
                scale: 1,
                blur: 0,
                ease: 'power3.out',
                stagger: 0.3
            }
        );

        // NEW: Navigation Links Animation - Subtle entrance
        gsap.fromTo('.nav-link', 
            { y: -20, opacity: 0 },
            {
                scrollTrigger: {
                    trigger: 'header',
                    start: 'top 90%',
                    end: 'bottom 10%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.6,
                y: 0,
                opacity: 1,
                ease: 'power3.out',
                stagger: 0.1
            }
        );

        // NEW: Hover Effects for Interactive Elements
        initializeHoverEffects();

        // NEW: Micro-interactions for buttons and cards
        initializeMicroInteractions();

        // Refresh ScrollTrigger to ensure proper initialization
        ScrollTrigger.refresh();
    }, 1000); // Wait 1 second after page load
}

// Enhanced Hover Effects
function initializeHoverEffects() {
    // Product cards hover effect
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            gsap.to(this, {
                duration: 0.3,
                scale: 1.05,
                y: -10,
                rotationY: 5,
                ease: 'power2.out'
            });
        });

        card.addEventListener('mouseleave', function() {
            gsap.to(this, {
                duration: 0.3,
                scale: 1,
                y: 0,
                rotationY: 0,
                ease: 'power2.out'
            });
        });
    });

    // Support cards hover effect
    const supportCards = document.querySelectorAll('.support-card');
    supportCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            gsap.to(this, {
                duration: 0.3,
                scale: 1.03,
                y: -5,
                ease: 'power2.out'
            });
        });

        card.addEventListener('mouseleave', function() {
            gsap.to(this, {
                duration: 0.3,
                scale: 1,
                y: 0,
                ease: 'power2.out'
            });
        });
    });

    // CTA buttons hover effect
    const ctaButtons = document.querySelectorAll('.cta-button, .secondary-button');
    ctaButtons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            gsap.to(this, {
                duration: 0.2,
                scale: 1.05,
                ease: 'power2.out'
            });
        });

        button.addEventListener('mouseleave', function() {
            gsap.to(this, {
                duration: 0.2,
                scale: 1,
                ease: 'power2.out'
            });
        });
    });
}

// Micro-interactions for enhanced UX
function initializeMicroInteractions() {
    // Ripple effect for buttons
    const buttons = document.querySelectorAll('button, .cta-button, .secondary-button');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                left: ${x}px;
                top: ${y}px;
                background: rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            `;

            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // Add ripple animation to CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // Smooth scroll with enhanced easing
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const headerHeight = document.querySelector('header').offsetHeight;
                const targetPosition = targetSection.offsetTop - headerHeight;
                
                gsap.to(window, {
                    duration: 1.2,
                    scrollTo: { y: targetPosition, autoKill: false },
                    ease: 'power3.inOut'
                });
            }
        });
    });
}

// Loading Screen
function initializeLoadingScreen() {
    const loadingScreen = document.getElementById('loadingScreen');
    const loadingBar = document.getElementById('loadingBar');
    
    // Animate loading bar
    gsap.to(loadingBar, {
        width: '100%',
        duration: 2,
        ease: 'power2.out'
    });
    
    // Hide loading screen after animation
    setTimeout(() => {
        gsap.to(loadingScreen, {
            opacity: 0,
            duration: 0.5,
            ease: 'power2.out',
            onComplete: () => {
                loadingScreen.style.display = 'none';
            }
        });
    }, 2000);
}

// Counter Animation
function initializeCounters() {
    const counters = document.querySelectorAll('.counter');
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current) + '+';
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target + '+';
            }
        };
        
        updateCounter();
    };
    
    // Intersection Observer for counters
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
}

// Floating Back to Top Button
function initializeFloatingBackToTop() {
    const floatingBackToTop = document.getElementById('floatingBackToTop');
    
    if (floatingBackToTop) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                floatingBackToTop.style.display = 'flex';
                gsap.to(floatingBackToTop, {
                    opacity: 1,
                    scale: 1,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            } else {
                gsap.to(floatingBackToTop, {
                    opacity: 0,
                    scale: 0.8,
                    duration: 0.3,
                    ease: 'power2.out',
                    onComplete: () => {
                        floatingBackToTop.style.display = 'none';
                    }
                });
            }
        });
        
        // Initially hide the button
        floatingBackToTop.style.display = 'none';
        floatingBackToTop.style.opacity = '0';
        
        floatingBackToTop.addEventListener('click', function() {
            // Scroll to top (hero section)
            gsap.to(window, {
                duration: 1.2,
                scrollTo: { y: 0, autoKill: false },
                ease: 'power3.inOut'
            });
        });
        
        // Add hover animation
        floatingBackToTop.addEventListener('mouseenter', function() {
            gsap.to(floatingBackToTop, {
                scale: 1.1,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
        
        floatingBackToTop.addEventListener('mouseleave', function() {
            gsap.to(floatingBackToTop, {
                scale: 1,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
    }
} 