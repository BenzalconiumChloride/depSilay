<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Create floating particles
    const particlesContainer = document.querySelector('.particles');
    for (let i = 0; i < 15; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.width = Math.random() * 50 + 20 + 'px';
        particle.style.height = particle.style.width;
        particle.style.left = Math.random() * 100 + '%';
        particle.style.top = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 5 + 's';
        particle.style.animationDuration = Math.random() * 10 + 15 + 's';
        particlesContainer.appendChild(particle);
    }

    // Parallax mouse effect
    document.addEventListener('mousemove', (e) => {
        const layers = document.querySelectorAll('.parallax-layer');
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;

        layers.forEach((layer, index) => {
            const speed = (index + 1) * 5;
            const x = (mouseX - 0.5) * speed;
            const y = (mouseY - 0.5) * speed;
            layer.style.transform = `translate(${x}px, ${y}px)`;
        });
    });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Reveal on scroll
    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        revealElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            if (elementTop < windowHeight - 100) {
                element.classList.add('active');
            }
        });
    };

    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();

    // Smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Close mobile menu when clicking on a link
    const navLinks = document.querySelectorAll('.nav-link');
    const navbarCollapse = document.querySelector('.navbar-collapse');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const navToggler = document.getElementById('navToggler');

    // Toggle overlay when menu opens/closes
    navToggler.addEventListener('click', () => {
        setTimeout(() => {
            if (navbarCollapse.classList.contains('show')) {
                sidebarOverlay.classList.add('active');
            } else {
                sidebarOverlay.classList.remove('active');
            }
        }, 10);
    });

    // Close menu when clicking overlay
    sidebarOverlay.addEventListener('click', () => {
        navbarCollapse.classList.remove('show');
        sidebarOverlay.classList.remove('active');
    });

    // Close menu when clicking nav links
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                navbarCollapse.classList.remove('show');
                sidebarOverlay.classList.remove('active');
            }
        });
    });

    // Add parallax effect to hero shapes
    document.addEventListener('mousemove', (e) => {
        const shapes = document.querySelectorAll('.shape');
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;

        shapes.forEach((shape, index) => {
            const speed = (index + 1) * 30;
            const x = (mouseX - 0.5) * speed;
            const y = (mouseY - 0.5) * speed;
            shape.style.transform = `translate(${x}px, ${y}px)`;
        });
    });

   
// parallax
document.addEventListener('DOMContentLoaded', function() {
    const featuresSection = document.getElementById('featuresSection');
    const parallaxBg = document.getElementById('parallaxBg');
    const parallaxShapes = document.querySelectorAll('.parallax-shape');
    const carouselParallax = document.getElementById('carouselParallax');
    const featuresContent = document.getElementById('featuresContent');
    
    let ticking = false;
    
    // Parallax effect on scroll
    function updateParallax() {
        if (!featuresSection) return;
        
        const rect = featuresSection.getBoundingClientRect();
        const scrollPercent = (window.innerHeight - rect.top) / (window.innerHeight + rect.height);
        
        // Only apply parallax when section is in viewport
        if (rect.top < window.innerHeight && rect.bottom > 0) {
            // Background layer parallax
            const bgOffset = (scrollPercent - 0.5) * 100;
            parallaxBg.style.transform = `translateY(${bgOffset}px)`;
            
            // Individual shapes parallax with different speeds
            parallaxShapes.forEach((shape, index) => {
                const speed = parseFloat(shape.getAttribute('data-speed')) || 0.5;
                const offset = (scrollPercent - 0.5) * 150 * speed;
                const rotation = (scrollPercent - 0.5) * 20 * speed;
                shape.style.transform = `translateY(${offset}px) rotate(${rotation}deg)`;
            });
            
            // Carousel parallax - subtle movement
            const carouselOffset = (scrollPercent - 0.5) * 30;
            carouselParallax.style.transform = `translateY(${carouselOffset}px)`;
            
            // Content layer - opposite direction for depth
            const contentOffset = (scrollPercent - 0.5) * -20;
            featuresContent.style.transform = `translateY(${contentOffset}px)`;
        }
        
        ticking = false;
    }
    
    // Smooth scroll handler with requestAnimationFrame
    function onScroll() {
        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }
    }
    
    // Add scroll event listener
    window.addEventListener('scroll', onScroll, { passive: true });
    
    // Initial parallax update
    updateParallax();
    
    // Mouse move parallax effect (optional - adds interactivity)
    featuresSection.addEventListener('mousemove', function(e) {
        const rect = featuresSection.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width;
        const y = (e.clientY - rect.top) / rect.height;
        
        parallaxShapes.forEach((shape, index) => {
            const moveX = (x - 0.5) * (20 + index * 10);
            const moveY = (y - 0.5) * (20 + index * 10);
            
            shape.style.transition = 'transform 0.3s ease';
            shape.style.transform = `translate(${moveX}px, ${moveY}px)`;
        });
    });
    
    // Reset on mouse leave
    featuresSection.addEventListener('mouseleave', function() {
        parallaxShapes.forEach(shape => {
            shape.style.transition = 'transform 0.5s ease';
            shape.style.transform = 'translate(0, 0)';
        });
    });
    
    // Intersection Observer for fade-in animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe the carousel for fade-in effect
    if (carouselParallax) {
        carouselParallax.style.opacity = '0';
        carouselParallax.style.transform = 'translateY(50px)';
        carouselParallax.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        observer.observe(carouselParallax);
    }
});

</script>

