// Custom Scroll & Animation Logic
document.addEventListener('DOMContentLoaded', function() {
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Navbar transparency change on scroll
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-sm');
                navbar.style.background = 'rgba(0, 0, 0, 0.9)';
            } else {
                navbar.classList.remove('shadow-sm');
                navbar.style.background = '#000';
            }
        });
    }

    // Animated counter logic (simple simulation for stats if needed)
    const stats = document.querySelectorAll('.counter');
    if (stats.length > 0) {
        // Implementation for counters if added to UI
    }

    // GSAP animations for hero section
    if (typeof gsap !== 'undefined') {
        gsap.from(".hero-section h1", {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: "power3.out",
            delay: 0.2
        });
        
        gsap.from(".hero-section p", {
            duration: 1.2,
            y: 30,
            opacity: 0,
            ease: "power3.out",
            delay: 0.5
        });
        
        gsap.from(".hero-section .btn", {
            duration: 1,
            scale: 0.8,
            opacity: 0,
            stagger: 0.2,
            ease: "back.out(1.7)",
            delay: 0.8
        });
    }
});
