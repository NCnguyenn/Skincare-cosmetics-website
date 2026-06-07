document.addEventListener('DOMContentLoaded', () => {

    // 1. SCROLL-TRIGGERED REVEAL via Intersection Observer
    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                obs.unobserve(entry.target); 
            }
        });
    }, { rootMargin: '0px', threshold: 0.15 });

    const revealElements = document.querySelectorAll('.animate-on-scroll');
    revealElements.forEach(el => observer.observe(el));

    // 2. 3D MOUSE-TRACKING TILT EFFECT
    const tiltCards = document.querySelectorAll('.tilt-card');
    tiltCards.forEach(card => {
        
        // Inject Glare overlay
        const glare = document.createElement('div');
        glare.className = 'glare-effect';
        card.appendChild(glare);

        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            // Mouse Coordinates relative to card
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            // Normalize (-1 to 1)
            const xPct = (x / rect.width - 0.5) * 2;
            const yPct = (y / rect.height - 0.5) * 2;
            
            // Apply bounds
            const tiltMax = 15;
            const tiltX = -yPct * tiltMax;
            const tiltY = xPct * tiltMax;
            
            // Apply Transform
            card.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale3d(1.03, 1.03, 1.03)`;
            
            // Apply Glare position
            glare.style.transform = `translate(${x - rect.width * 1.5}px, ${y - rect.height * 1.5}px)`;
            glare.style.opacity = '1';
        });

        card.addEventListener('mouseleave', () => {
            card.style.transition = 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)';
            card.style.transform = `rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
            glare.style.opacity = '0';
        });

        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.1s ease-out';
            setTimeout(() => card.style.transition = 'none', 100);
        });
    });

});
