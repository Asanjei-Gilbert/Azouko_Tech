// Azouko Tech About Page - JavaScript

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all features
    initializeLoadingScreen();
    initializeLanguageToggle();
    initializeMobileMenu();
    initializeFloatingBackToTop();
    initializeAnimations();
    initializeScrollProgress();
    initializeIntersectionObserver();
});

// Loading Screen
function initializeLoadingScreen() {
    const loadingScreen = document.getElementById('loadingScreen');
    const loadingBar = document.getElementById('loadingBar');
    
    if (loadingScreen && loadingBar) {
        // Simulate loading progress
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 100) progress = 100;
            
            loadingBar.style.width = progress + '%';
            
            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(() => {
                    gsap.to(loadingScreen, {
                        opacity: 0,
                        duration: 0.5,
                        onComplete: () => {
                            loadingScreen.style.display = 'none';
                        }
                    });
                }, 500);
            }
        }, 100);
    }
}

// Language Toggle
function initializeLanguageToggle() {
    const languageToggle = document.getElementById('languageToggle');
    const enTexts = document.querySelectorAll('.en-text');
    const frTexts = document.querySelectorAll('.fr-text');
    
    if (languageToggle) {
        languageToggle.addEventListener('click', function() {
            const isEnglish = enTexts[0].classList.contains('hidden');
            
            if (isEnglish) {
                // Switch to English
                enTexts.forEach(text => text.classList.remove('hidden'));
                frTexts.forEach(text => text.classList.add('hidden'));
                languageToggle.querySelector('.en-text').textContent = 'EN';
                languageToggle.querySelector('.fr-text').textContent = 'FR';
            } else {
                // Switch to French
                enTexts.forEach(text => text.classList.add('hidden'));
                frTexts.forEach(text => text.classList.remove('hidden'));
                languageToggle.querySelector('.en-text').textContent = 'FR';
                languageToggle.querySelector('.fr-text').textContent = 'EN';
            }
        });
    }
}

// Mobile Menu
function initializeMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            const isOpen = mobileMenu.classList.contains('hidden');
            
            if (isOpen) {
                mobileMenu.classList.remove('hidden');
                gsap.fromTo(mobileMenu, 
                    { opacity: 0, y: -20 },
                    { opacity: 1, y: 0, duration: 0.3 }
                );
            } else {
                gsap.to(mobileMenu, {
                    opacity: 0,
                    y: -20,
                    duration: 0.3,
                    onComplete: () => {
                        mobileMenu.classList.add('hidden');
                    }
                });
            }
        });
    }
}

// Floating Back to Top Button
function initializeFloatingBackToTop() {
    const floatingBtn = document.getElementById('floatingBackToTop');
    
    if (floatingBtn) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                floatingBtn.style.display = 'flex';
                gsap.to(floatingBtn, { opacity: 1, scale: 1, duration: 0.3 });
            } else {
                gsap.to(floatingBtn, { 
                    opacity: 0, 
                    scale: 0.8, 
                    duration: 0.3,
                    onComplete: () => {
                        floatingBtn.style.display = 'none';
                    }
                });
            }
        });
        
        // Scroll to top on click
        floatingBtn.addEventListener('click', function() {
            gsap.to(window, {
                scrollTo: { y: 0 },
                duration: 1,
                ease: 'power2.out'
            });
        });
    }
}

// Scroll Progress Bar
function initializeScrollProgress() {
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    document.body.appendChild(progressBar);
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        
        progressBar.style.width = scrollPercent + '%';
    });
}

// Intersection Observer for animations
function initializeIntersectionObserver() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    const animatedElements = document.querySelectorAll('.fade-in, .slide-in-left, .slide-in-right, .scale-in');
    animatedElements.forEach(el => observer.observe(el));
}

// GSAP Animations
function initializeAnimations() {
    // Hero Section Animations
    gsap.fromTo('.hero-content h1', 
        { y: 50, opacity: 0 },
        { 
            y: 0, 
            opacity: 1, 
            duration: 1, 
            ease: 'power3.out',
            delay: 0.5
        }
    );
    
    gsap.fromTo('.hero-content p', 
        { y: 30, opacity: 0 },
        { 
            y: 0, 
            opacity: 1, 
            duration: 1, 
            ease: 'power3.out',
            delay: 0.8
        }
    );
    
    gsap.fromTo('.hero-content .cta-button, .hero-content .secondary-button', 
        { y: 30, opacity: 0 },
        { 
            y: 0, 
            opacity: 1, 
            duration: 1, 
            ease: 'power3.out',
            delay: 1.1,
            stagger: 0.2
        }
    );
    
    // Animate blobs
    gsap.to('.blob-1', {
        x: 50,
        y: -30,
        rotation: 360,
        duration: 20,
        repeat: -1,
        ease: 'none'
    });
    
    gsap.to('.blob-2', {
        x: -30,
        y: 50,
        rotation: -360,
        duration: 25,
        repeat: -1,
        ease: 'none'
    });
    
    gsap.to('.blob-3', {
        x: 40,
        y: -40,
        rotation: 180,
        duration: 30,
        repeat: -1,
        ease: 'none'
    });
    
    // Initialize scroll-triggered animations after page load
    setTimeout(() => {
        initializeScrollRevealAnimations();
    }, 1000);
}

// Enhanced Scroll Reveal Animations
function initializeScrollRevealAnimations() {
    // Section Headers Animation
    gsap.fromTo('h2', 
        { y: 50, opacity: 0 },
        {
            scrollTrigger: {
                trigger: 'h2',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 0.8,
            y: 0,
            opacity: 1,
            ease: 'power3.out',
            stagger: 0.2
        }
    );
    
    // Glass Cards Animation
    gsap.fromTo('.glass-card', 
        { y: 50, opacity: 0 },
        {
            scrollTrigger: {
                trigger: '.glass-card',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 0.8,
            y: 0,
            opacity: 1,
            ease: 'power3.out',
            stagger: 0.2
        }
    );
    
    // Team Cards Animation
    gsap.fromTo('.team-card', 
        { y: 50, opacity: 0, scale: 0.9 },
        {
            scrollTrigger: {
                trigger: '.team-card',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 0.8,
            y: 0,
            opacity: 1,
            scale: 1,
            ease: 'power3.out',
            stagger: 0.1
        }
    );
    
    // Gallery Items Animation
    gsap.fromTo('.gallery-item', 
        { y: 50, opacity: 0, scale: 0.9 },
        {
            scrollTrigger: {
                trigger: '.gallery-item',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 0.8,
            y: 0,
            opacity: 1,
            scale: 1,
            ease: 'power3.out',
            stagger: 0.15
        }
    );
    
    // Timeline Items Animation
    gsap.fromTo('.timeline-item', 
        { x: -50, opacity: 0 },
        {
            scrollTrigger: {
                trigger: '.timeline-item',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 0.8,
            x: 0,
            opacity: 1,
            ease: 'power3.out',
            stagger: 0.3
        }
    );
    
    // Futuristic Image Animation
    gsap.fromTo('.futuristic-image', 
        { scale: 0.8, opacity: 0 },
        {
            scrollTrigger: {
                trigger: '.futuristic-image',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 1,
            scale: 1,
            opacity: 1,
            ease: 'power3.out'
        }
    );
    
    // CTA Section Animation
    gsap.fromTo('.cta-section', 
        { y: 50, opacity: 0 },
        {
            scrollTrigger: {
                trigger: '.cta-section',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none',
                markers: false
            },
            duration: 0.8,
            y: 0,
            opacity: 1,
            ease: 'power3.out'
        }
    );
    
    // Refresh ScrollTrigger to ensure proper initialization
    ScrollTrigger.refresh();
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            gsap.to(window, {
                scrollTo: { y: target, offsetY: 80 },
                duration: 1,
                ease: 'power2.out'
            });
        }
    });
});

// Parallax effect for background elements
window.addEventListener('scroll', function() {
    const scrolled = window.pageYOffset;
    const parallaxElements = document.querySelectorAll('.blob');
    
    parallaxElements.forEach((element, index) => {
        const speed = 0.5 + (index * 0.1);
        const yPos = -(scrolled * speed);
        element.style.transform = `translateY(${yPos}px)`;
    });
});

// Add hover effects to interactive elements
document.querySelectorAll('.team-card, .gallery-item, .glass-card').forEach(element => {
    element.addEventListener('mouseenter', function() {
        gsap.to(this, {
            scale: 1.02,
            duration: 0.3,
            ease: 'power2.out'
        });
    });
    
    element.addEventListener('mouseleave', function() {
        gsap.to(this, {
            scale: 1,
            duration: 0.3,
            ease: 'power2.out'
        });
    });
});

// Add click ripple effect to buttons
document.querySelectorAll('.cta-button, .secondary-button').forEach(button => {
    button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});

// Add CSS for ripple effect
const style = document.createElement('style');
style.textContent = `
    .cta-button, .secondary-button {
        position: relative;
        overflow: hidden;
    }
    
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Performance optimization: Throttle scroll events
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Apply throttling to scroll events
window.addEventListener('scroll', throttle(function() {
    // Scroll-based animations and effects
}, 16)); // ~60fps

// Initialize particle system for hero background
function initializeParticles() {
    const particlesContainer = document.getElementById('particles');
    if (!particlesContainer) return;
    
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.cssText = `
            position: absolute;
            width: 2px;
            height: 2px;
            background: rgba(22, 209, 219, 0.6);
            border-radius: 50%;
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
            animation: float-particle ${3 + Math.random() * 4}s ease-in-out infinite;
            animation-delay: ${Math.random() * 2}s;
        `;
        particlesContainer.appendChild(particle);
    }
}

// Add particle animation CSS
const particleStyle = document.createElement('style');
particleStyle.textContent = `
    @keyframes float-particle {
        0%, 100% {
            transform: translateY(0px) translateX(0px);
            opacity: 0.6;
        }
        50% {
            transform: translateY(-20px) translateX(10px);
            opacity: 1;
        }
    }
`;
document.head.appendChild(particleStyle);

// Initialize particles after page load
setTimeout(initializeParticles, 2000); 