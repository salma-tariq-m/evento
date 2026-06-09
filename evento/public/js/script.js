document.addEventListener('DOMContentLoaded', () => {
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    // 1. SCROLL REVEAL (Intersection Observer)
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -60px 0px'
    };

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Stagger nested items if any
                if (entry.target.classList.contains('stagger-container')) {
                    const items = entry.target.querySelectorAll('.stagger-item');
                    items.forEach((item, index) => {
                        setTimeout(() => {
                            item.classList.add('visible');
                        }, index * 100);
                    });
                }
            }
        });
    }, observerOptions);

    // Watch for scroll animation triggers
    const animateElements = document.querySelectorAll(
        '.reveal-fade-in, .reveal-slide-up, .reveal-scale-in, .stagger-container'
    );
    animateElements.forEach(el => revealObserver.observe(el));

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    // 2. NAVBAR SCROLL EFFECT
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    const navbar = document.querySelector('.navbar-prestige');
    if (navbar) {
        const checkScroll = () => {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        // Initial run
        checkScroll();
        window.addEventListener('scroll', checkScroll, { passive: true });
    }

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    // 3. STATS COUNT-UP ANIMATION
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    const countUpObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const endValue = parseInt(target.getAttribute('data-count')) || 0;
                let startValue = 0;
                const duration = 2000; // 2 seconds
                const startTime = performance.now();

                const updateCount = (currentTime) => {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    
                    // Out-cubic easing for a smoother end slowdown
                    const easeProgress = 1 - Math.pow(1 - progress, 3);
                    const currentValue = Math.floor(easeProgress * endValue);
                    
                    target.innerText = currentValue;

                    if (progress < 1) {
                        requestAnimationFrame(updateCount);
                    } else {
                        target.innerText = endValue;
                    }
                };

                requestAnimationFrame(updateCount);
                countUpObserver.unobserve(target);
            }
        });
    }, { threshold: 0.2 });

    document.querySelectorAll('.count-up').forEach(el => countUpObserver.observe(el));

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    // 4. BUTTON RIPPLE CLICK EFFECT
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Remove previous ripples if any
            const existingRipples = this.querySelectorAll('.ripple');
            existingRipples.forEach(r => r.remove());

            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            ripple.style.left = `${x}px`;
            ripple.style.top = `${y}px`;

            this.appendChild(ripple);

            // Clean up the ripple element after animation finishes
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });

    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    // 5. MOUSE PARTICLE GLOW EFFECT (Hero Section)
    // ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ 
    const hero = document.querySelector('.hero-prestige');
    if (hero) {
        const canvas = document.createElement('canvas');
        canvas.style.position = 'absolute';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '0';
        hero.appendChild(canvas);

        const ctx = canvas.getContext('2d');
        let width = canvas.width = hero.offsetWidth;
        let height = canvas.height = hero.offsetHeight;

        window.addEventListener('resize', () => {
            width = canvas.width = hero.offsetWidth;
            height = canvas.height = hero.offsetHeight;
        });

        const particles = [];
        const maxParticles = 40;

        class Particle {
            constructor() {
                this.reset();
            }
            reset() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 2 + 1;
                this.speedX = Math.random() * 0.4 - 0.2;
                this.speedY = Math.random() * 0.4 - 0.2;
                this.opacity = Math.random() * 0.5 + 0.1;
                this.fadeSpeed = Math.random() * 0.005 + 0.002;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > width || this.y < 0 || this.y > height) {
                    this.reset();
                }
            }
            draw() {
                ctx.fillStyle = `rgba(0, 242, 254, ${this.opacity})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        for (let i = 0; i < maxParticles; i++) {
            particles.push(new Particle());
        }

        const animate = () => {
            ctx.clearRect(0, 0, width, height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animate);
        };
        animate();
    }
});
