// Azouko Tech Products Page - JavaScript

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeAnimations();
    initialize3DViewers();
    initializeFloatingBackToTop();
    initializeProductCards();
    initializeScrollProgress();
    initializeLanguageToggle();
    initializeMobileMenu();
    initializeBlobAnimations();
    initializeScrollRevealAnimations();
});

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
                // Show FR button when in English (to switch to French)
                languageToggle.querySelector('.en-text').textContent = 'FR';
                languageToggle.querySelector('.fr-text').textContent = 'EN';
            } else {
                // Switch to French
                enTexts.forEach(text => text.classList.add('hidden'));
                frTexts.forEach(text => text.classList.remove('hidden'));
                // Show EN button when in French (to switch to English)
                languageToggle.querySelector('.en-text').textContent = 'EN';
                languageToggle.querySelector('.fr-text').textContent = 'FR';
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

// Blob Animations
function initializeBlobAnimations() {
    // Animate blobs with GSAP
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
}

// Enhanced Scroll Reveal Animations
function initializeScrollRevealAnimations() {
    // Wait for page to load completely
    setTimeout(() => {
        // Product Category Cards Animation
        gsap.fromTo('.product-category-card', 
            { y: 50, opacity: 0, scale: 0.9 },
            {
                scrollTrigger: {
                    trigger: '.product-category-card',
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
                stagger: 0.2
            }
        );
        
        // Product Cards Animation
        gsap.fromTo('.product-card', 
            { y: 50, opacity: 0, scale: 0.9 },
            {
                scrollTrigger: {
                    trigger: '.product-card',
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
        
        // Specifications Animation
        gsap.fromTo('.spec-item', 
            { x: -50, opacity: 0 },
            {
                scrollTrigger: {
                    trigger: '.specifications-grid',
                    start: 'top 85%',
                    end: 'bottom 15%',
                    toggleActions: 'play none none none',
                    markers: false
                },
                duration: 0.8,
                x: 0,
                opacity: 1,
                ease: 'power3.out',
                stagger: 0.1
            }
        );
        
        // 3D Viewer Animation
        gsap.fromTo('.product-viewer-container', 
            { scale: 0.8, opacity: 0 },
            {
                scrollTrigger: {
                    trigger: '.product-viewer-container',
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
        
        // Refresh ScrollTrigger to ensure proper initialization
        ScrollTrigger.refresh();
    }, 1000); // Wait 1 second after page load
}

// Test JavaScript Function
function testJavaScript() {
    // Check current language
    const isEnglish = !document.querySelector('.en-text').classList.contains('hidden');
    
    // Create a notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #16d1db;
        color: white;
        padding: 1rem 2rem;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(22, 209, 219, 0.3);
        z-index: 10000;
        transform: translateX(400px);
        transition: transform 0.3s ease;
    `;
    
    const message = isEnglish 
        ? "JavaScript is working perfectly! 🚀" 
        : "JavaScript fonctionne parfaitement ! 🚀";
    
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Animate out and remove
    setTimeout(() => {
        notification.style.transform = 'translateX(400px)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// GSAP Animations
function initializeAnimations() {
    // Hero Section Animations
    gsap.fromTo('h1', 
        { y: 50, opacity: 0 },
        { 
            y: 0, 
            opacity: 1, 
            duration: 1, 
            ease: 'power3.out',
            delay: 0.5
        }
    );
    
    gsap.fromTo('p', 
        { y: 30, opacity: 0 },
        { 
            y: 0, 
            opacity: 1, 
            duration: 1, 
            ease: 'power3.out',
            delay: 0.8
        }
    );
    
    gsap.fromTo('.cta-button, .secondary-button', 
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
    
    // Product Category Cards Animation
    gsap.fromTo('.product-category-card', 
        { y: 50, opacity: 0, scale: 0.9 },
        {
            scrollTrigger: {
                trigger: '.product-category-card',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none'
            },
            duration: 0.8,
            y: 0,
            opacity: 1,
            scale: 1,
            ease: 'power3.out',
            stagger: 0.2
        }
    );
    
    // Specifications Animation
    gsap.fromTo('.spec-item', 
        { x: -50, opacity: 0 },
        {
            scrollTrigger: {
                trigger: '.specifications-grid',
                start: 'top 85%',
                end: 'bottom 15%',
                toggleActions: 'play none none none'
            },
            duration: 0.8,
            x: 0,
            opacity: 1,
            ease: 'power3.out',
            stagger: 0.1
        }
    );
}

// 3D Viewers
function initialize3DViewers() {
    // Initialize drone 3D viewer
    const droneViewer = document.getElementById('drone3DViewer');
    if (droneViewer && typeof THREE !== 'undefined') {
        createDrone3DViewer(droneViewer);
    }
    
    // Initialize Arduino 3D viewer
    const arduinoViewer = document.getElementById('arduino3DViewer');
    if (arduinoViewer && typeof THREE !== 'undefined') {
        createArduino3DViewer(arduinoViewer);
    }
}

// Create Drone 3D Model
function createDrone3DViewer(container) {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setClearColor(0x000000, 0);
    container.appendChild(renderer.domElement);
    
    // Add lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(10, 10, 5);
    scene.add(directionalLight);
    
    // Create drone body
    const droneBody = new THREE.Group();
    
    // Main body
    const bodyGeometry = new THREE.BoxGeometry(2, 0.3, 2);
    const bodyMaterial = new THREE.MeshPhongMaterial({ 
        color: 0x16d1db,
        transparent: true,
        opacity: 0.8
    });
    const body = new THREE.Mesh(bodyGeometry, bodyMaterial);
    droneBody.add(body);
    
    // Arms
    const armGeometry = new THREE.BoxGeometry(0.1, 0.1, 1.5);
    const armMaterial = new THREE.MeshPhongMaterial({ color: 0x333333 });
    
    const arm1 = new THREE.Mesh(armGeometry, armMaterial);
    arm1.position.set(0, 0, 0.75);
    droneBody.add(arm1);
    
    const arm2 = new THREE.Mesh(armGeometry, armMaterial);
    arm2.position.set(0, 0, -0.75);
    droneBody.add(arm2);
    
    const arm3 = new THREE.Mesh(armGeometry, armMaterial);
    arm3.rotation.z = Math.PI / 2;
    arm3.position.set(0.75, 0, 0);
    droneBody.add(arm3);
    
    const arm4 = new THREE.Mesh(armGeometry, armMaterial);
    arm4.rotation.z = Math.PI / 2;
    arm4.position.set(-0.75, 0, 0);
    droneBody.add(arm4);
    
    // Propellers
    const propGeometry = new THREE.CylinderGeometry(0.3, 0.3, 0.05, 8);
    const propMaterial = new THREE.MeshPhongMaterial({ color: 0x666666 });
    
    for (let i = 0; i < 4; i++) {
        const prop = new THREE.Mesh(propGeometry, propMaterial);
        const angle = (i * Math.PI) / 2;
        prop.position.set(
            Math.cos(angle) * 0.75,
            0.2,
            Math.sin(angle) * 0.75
        );
        droneBody.add(prop);
    }
    
    // Camera
    const cameraGeometry = new THREE.SphereGeometry(0.2, 16, 16);
    const cameraMaterial = new THREE.MeshPhongMaterial({ color: 0x000000 });
    const cameraMesh = new THREE.Mesh(cameraGeometry, cameraMaterial);
    cameraMesh.position.set(0, -0.3, 0.5);
    droneBody.add(cameraMesh);
    
    scene.add(droneBody);
    
    // Position camera
    camera.position.set(5, 3, 5);
    camera.lookAt(0, 0, 0);
    
    // Animation
    function animate() {
        requestAnimationFrame(animate);
        
        // Rotate drone
        droneBody.rotation.y += 0.01;
        
        // Rotate propellers
        droneBody.children.forEach((child, index) => {
            if (index > 4) { // Props start from index 5
                child.rotation.y += 0.1;
            }
        });
        
        renderer.render(scene, camera);
    }
    
    animate();
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Store viewer reference for controls
    container.viewer = {
        scene,
        camera,
        renderer,
        droneBody
    };
}

// Create Arduino 3D Model
function createArduino3DViewer(container) {
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setClearColor(0x000000, 0);
    container.appendChild(renderer.domElement);
    
    // Add lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(10, 10, 5);
    scene.add(directionalLight);
    
    // Create Arduino board
    const arduinoGroup = new THREE.Group();
    
    // Main board
    const boardGeometry = new THREE.BoxGeometry(3, 0.1, 2);
    const boardMaterial = new THREE.MeshPhongMaterial({ color: 0x0066cc });
    const board = new THREE.Mesh(boardGeometry, boardMaterial);
    arduinoGroup.add(board);
    
    // USB port
    const usbGeometry = new THREE.BoxGeometry(0.8, 0.05, 0.3);
    const usbMaterial = new THREE.MeshPhongMaterial({ color: 0x333333 });
    const usb = new THREE.Mesh(usbGeometry, usbMaterial);
    usb.position.set(-1.4, 0.075, 0);
    arduinoGroup.add(usb);
    
    // Power jack
    const jackGeometry = new THREE.CylinderGeometry(0.1, 0.1, 0.2, 8);
    const jackMaterial = new THREE.MeshPhongMaterial({ color: 0x666666 });
    const jack = new THREE.Mesh(jackGeometry, jackMaterial);
    jack.rotation.z = Math.PI / 2;
    jack.position.set(-1.4, 0.075, 0.5);
    arduinoGroup.add(jack);
    
    // Digital pins
    for (let i = 0; i < 14; i++) {
        const pinGeometry = new THREE.BoxGeometry(0.02, 0.3, 0.02);
        const pinMaterial = new THREE.MeshPhongMaterial({ color: 0xcccccc });
        const pin = new THREE.Mesh(pinGeometry, pinMaterial);
        pin.position.set(-1.5, 0.2, -0.6 + i * 0.08);
        arduinoGroup.add(pin);
    }
    
    // Analog pins
    for (let i = 0; i < 6; i++) {
        const pinGeometry = new THREE.BoxGeometry(0.02, 0.3, 0.02);
        const pinMaterial = new THREE.MeshPhongMaterial({ color: 0xcccccc });
        const pin = new THREE.Mesh(pinGeometry, pinMaterial);
        pin.position.set(1.5, 0.2, -0.4 + i * 0.08);
        arduinoGroup.add(pin);
    }
    
    // Microcontroller
    const chipGeometry = new THREE.BoxGeometry(0.8, 0.05, 0.8);
    const chipMaterial = new THREE.MeshPhongMaterial({ color: 0x000000 });
    const chip = new THREE.Mesh(chipGeometry, chipMaterial);
    chip.position.set(0, 0.075, 0);
    arduinoGroup.add(chip);
    
    scene.add(arduinoGroup);
    
    // Position camera
    camera.position.set(5, 3, 5);
    camera.lookAt(0, 0, 0);
    
    // Animation
    function animate() {
        requestAnimationFrame(animate);
        
        // Rotate Arduino
        arduinoGroup.rotation.y += 0.005;
        
        renderer.render(scene, camera);
    }
    
    animate();
    
    // Handle window resize
    window.addEventListener('resize', () => {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
    
    // Store viewer reference for controls
    container.viewer = {
        scene,
        camera,
        renderer,
        arduinoGroup
    };
}

// 3D Viewer Controls
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('control-btn')) {
        const view = e.target.dataset.view;
        const viewerContainer = e.target.closest('.product-viewer-container');
        const viewer = viewerContainer.querySelector('.product-3d-viewer');
        
        if (viewer.viewer) {
            const { camera, droneBody, arduinoGroup } = viewer.viewer;
            const target = droneBody || arduinoGroup;
            
            switch(view) {
                case 'front':
                    gsap.to(camera.position, {
                        x: 0, y: 0, z: 5,
                        duration: 1,
                        ease: 'power2.out'
                    });
                    break;
                case 'side':
                    gsap.to(camera.position, {
                        x: 5, y: 0, z: 0,
                        duration: 1,
                        ease: 'power2.out'
                    });
                    break;
                case 'top':
                    gsap.to(camera.position, {
                        x: 0, y: 5, z: 0,
                        duration: 1,
                        ease: 'power2.out'
                    });
                    break;
                case 'rotate':
                    gsap.to(target.rotation, {
                        y: target.rotation.y + Math.PI * 2,
                        duration: 2,
                        ease: 'power2.out'
                    });
                    break;
            }
            
            camera.lookAt(0, 0, 0);
        }
    }
});

// Product Category Cards
function initializeProductCards() {
    const categoryCards = document.querySelectorAll('.product-category-card');
    
    categoryCards.forEach(card => {
        card.addEventListener('click', function() {
            const category = this.dataset.category;
            scrollToCategory(category);
        });
        
        // Add hover effects
        card.addEventListener('mouseenter', function() {
            gsap.to(this, {
                scale: 1.02,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
        
        card.addEventListener('mouseleave', function() {
            gsap.to(this, {
                scale: 1,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
    });
}

// Scroll to Category
function scrollToCategory(category) {
    const targetSection = document.getElementById(category);
    if (targetSection) {
        gsap.to(window, {
            scrollTo: { y: targetSection, offsetY: 80 },
            duration: 1,
            ease: 'power2.out'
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
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 3px;
        background: linear-gradient(90deg, #16d1db, #00b4d8);
        z-index: 9999;
        transition: width 0.1s ease;
    `;
    document.body.appendChild(progressBar);
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        
        progressBar.style.width = scrollPercent + '%';
    });
}

// Product Comparison Modal
function openComparison() {
    // Create modal HTML
    const modalHTML = `
        <div id="comparisonModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-6xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-3xl font-bold">Product Comparison</h3>
                        <button onclick="closeComparison()" class="text-2xl hover:text-[#16d1db]">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr>
                                    <th class="text-left p-4 border border-gray-200 bg-[#16d1db] text-white">Feature</th>
                                    <th class="text-center p-4 border border-gray-200 bg-[#16d1db] text-white">Pro X1</th>
                                    <th class="text-center p-4 border border-gray-200 bg-[#16d1db] text-white">Mini</th>
                                    <th class="text-center p-4 border border-gray-200 bg-[#16d1db] text-white">Racing</th>
                                    <th class="text-center p-4 border border-gray-200 bg-[#16d1db] text-white">Cargo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="p-4 font-semibold border border-gray-200">Battery Life</td>
                                    <td class="text-center p-4 border border-gray-200">45 min</td>
                                    <td class="text-center p-4 border border-gray-200">20 min</td>
                                    <td class="text-center p-4 border border-gray-200">15 min</td>
                                    <td class="text-center p-4 border border-gray-200">60 min</td>
                                </tr>
                                <tr>
                                    <td class="p-4 font-semibold border border-gray-200">Range</td>
                                    <td class="text-center p-4 border border-gray-200">5 km</td>
                                    <td class="text-center p-4 border border-gray-200">1 km</td>
                                    <td class="text-center p-4 border border-gray-200">2 km</td>
                                    <td class="text-center p-4 border border-gray-200">8 km</td>
                                </tr>
                                <tr>
                                    <td class="p-4 font-semibold border border-gray-200">Payload</td>
                                    <td class="text-center p-4 border border-gray-200">2.5 kg</td>
                                    <td class="text-center p-4 border border-gray-200">0.5 kg</td>
                                    <td class="text-center p-4 border border-gray-200">1 kg</td>
                                    <td class="text-center p-4 border border-gray-200">10 kg</td>
                                </tr>
                                <tr>
                                    <td class="p-4 font-semibold border border-gray-200">Camera</td>
                                    <td class="text-center p-4 border border-gray-200">4K</td>
                                    <td class="text-center p-4 border border-gray-200">1080p</td>
                                    <td class="text-center p-4 border border-gray-200">720p</td>
                                    <td class="text-center p-4 border border-gray-200">4K</td>
                                </tr>
                                <tr>
                                    <td class="p-4 font-semibold border border-gray-200">Price</td>
                                    <td class="text-center p-4 border border-gray-200 font-bold text-[#16d1db]">$899</td>
                                    <td class="text-center p-4 border border-gray-200 font-bold text-[#16d1db]">$299</td>
                                    <td class="text-center p-4 border border-gray-200 font-bold text-[#16d1db]">$599</td>
                                    <td class="text-center p-4 border border-gray-200 font-bold text-[#16d1db]">$1,299</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Animate modal in
    const modal = document.getElementById('comparisonModal');
    gsap.fromTo(modal, 
        { opacity: 0, scale: 0.8 },
        { opacity: 1, scale: 1, duration: 0.3, ease: 'power2.out' }
    );
}

// Close Comparison Modal
function closeComparison() {
    const modal = document.getElementById('comparisonModal');
    if (modal) {
        gsap.to(modal, {
            opacity: 0,
            scale: 0.8,
            duration: 0.3,
            ease: 'power2.out',
            onComplete: () => {
                modal.remove();
            }
        });
    }
}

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
