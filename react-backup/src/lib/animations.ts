/**
 * Vanilla JS implementation of advanced animations using IntersectionObserver 
 * and mouse-tracking mathematics.
 */

// 1. Scroll-Triggered Reveal Animations
export function initScrollReveal() {
  const options = {
    root: null, // Viewport
    rootMargin: '0px 0px -50px 0px', // Trigger slightly before crossing
    threshold: 0.1 // Percentage of div visible before triggering
  };

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // Add the class that triggers the CSS transition
        entry.target.classList.add('is-revealed');
        // Unobserve after revealing to prevent repeated animations
        obs.unobserve(entry.target);
      }
    });
  }, options);

  // Grab all elements with the animation class
  const revealElements = document.querySelectorAll('.animate-on-scroll:not(.is-revealed)');
  revealElements.forEach(el => observer.observe(el));
  
  return () => {
    revealElements.forEach(el => observer.unobserve(el));
    observer.disconnect();
  };
}

// 2. 3D Mouse-Tracking Tilt Effect
export function initTiltEffect() {
  const tiltCards = document.querySelectorAll('.tilt-card');

  tiltCards.forEach(card => {
    const el = card as HTMLElement;
    
    // Create glare effect element dynamically if missing
    let glare = el.querySelector('.glare-effect') as HTMLElement;
    if (!glare) {
      glare = document.createElement('div');
      glare.classList.add('glare-effect');
      el.appendChild(glare);
    }

    const handleMouseMove = (e: MouseEvent) => {
      const rect = el.getBoundingClientRect();
      // Mouse position over the element
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      
      // Normalize coordinates to -1 to +1 relative to the center
      const xPct = (x / rect.width - 0.5) * 2;
      const yPct = (y / rect.height - 0.5) * 2;
      
      // Calculate tilt degrees (Max 12 degrees)
      const maxTilt = 12;
      const tiltX = -yPct * maxTilt;
      const tiltY = xPct * maxTilt;
      
      // Apply 3D transform via perspective
      el.style.transform = `rotateX(${tiltX}deg) rotateY(${tiltY}deg) scale3d(1.02, 1.02, 1.02)`;
      
      // Move and fade in glare
      if (glare) {
        // Center the glare circle on the mouse position
        glare.style.transform = `translate(${x - rect.width * 1.5}px, ${y - rect.height * 1.5}px)`;
        glare.style.opacity = '1';
      }
    };

    const handleMouseLeave = () => {
      // Restore transition for smooth return
      el.style.transition = 'transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)';
      el.style.transform = `rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
      
      if (glare) {
        glare.style.opacity = '0';
      }
    };

    const handleMouseEnter = () => {
      // Remove transition on entry for instant mouse tracking
      el.style.transition = 'transform 0.1s ease-out';
      setTimeout(() => {
        el.style.transition = 'none';
      }, 100);
    };

    // Attach listeners
    el.addEventListener('mousemove', handleMouseMove as EventListener);
    el.addEventListener('mouseleave', handleMouseLeave);
    el.addEventListener('mouseenter', handleMouseEnter);
  });
}
