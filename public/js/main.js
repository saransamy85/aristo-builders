/**
 * ARISTO BUILDERS - MOTION GRAPHICS & INTERACTION ENGINE
 * Powered by GSAP 3, ScrollTrigger, Lenis & HTML5 Canvas
 */

document.addEventListener('DOMContentLoaded', () => {

    // 1. REGISTER GSAP PLUGINS
    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
    }

    // 2. LENIS SMOOTH SCROLL INITIALIZATION
    let lenis = null;
    if (typeof Lenis !== 'undefined') {
        lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 0.9,
            touchMultiplier: 1.8
        });

        if (typeof ScrollTrigger !== 'undefined') {
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add((time) => {
                lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        } else {
            function raf(time) {
                lenis.raf(time);
                requestAnimationFrame(raf);
            }
            requestAnimationFrame(raf);
        }
    }

    // 3. ARCHITECTURAL BLUEPRINT CANVAS (HERO SECTION)
    const initBlueprintCanvas = () => {
        const canvas = document.getElementById('heroBlueprintCanvas');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        let width = canvas.width = canvas.offsetWidth;
        let height = canvas.height = canvas.offsetHeight;
        let animationFrameId;
        let isVisible = true;

        // IntersectionObserver to pause canvas animation when not visible
        const heroSection = document.getElementById('hero');
        if (heroSection && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                isVisible = entries[0].isIntersecting;
            }, { threshold: 0.1 });
            observer.observe(heroSection);
        }

        // Mouse Parallax Influence
        let mouseX = width / 2;
        let mouseY = height / 2;
        let targetMouseX = mouseX;
        let targetMouseY = mouseY;

        window.addEventListener('mousemove', (e) => {
            targetMouseX = e.clientX;
            targetMouseY = e.clientY;
        }, { passive: true });

        // Generate Architectural Nodes & Crosshairs
        const nodeCount = Math.floor(Math.min(width, 1400) / 45);
        const nodes = [];

        for (let i = 0; i < nodeCount; i++) {
            nodes.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.45,
                vy: (Math.random() - 0.5) * 0.45,
                radius: Math.random() * 2 + 1,
                alpha: Math.random() * 0.45 + 0.15,
                isCrosshair: Math.random() > 0.75,
                size: Math.random() * 6 + 4
            });
        }

        const handleResize = () => {
            width = canvas.width = canvas.offsetWidth;
            height = canvas.height = canvas.offsetHeight;
        };
        window.addEventListener('resize', handleResize);

        const draw = () => {
            if (isVisible) {
                // Eased mouse movement
                mouseX += (targetMouseX - mouseX) * 0.05;
                mouseY += (targetMouseY - mouseY) * 0.05;

                ctx.clearRect(0, 0, width, height);

                // Draw Connecting Architectural Grid Lines
                const maxDist = 135;
                for (let i = 0; i < nodes.length; i++) {
                    const n1 = nodes[i];

                    // Movement
                    n1.x += n1.vx;
                    n1.y += n1.vy;

                    if (n1.x < 0) n1.x = width;
                    if (n1.x > width) n1.x = 0;
                    if (n1.y < 0) n1.y = height;
                    if (n1.y > height) n1.y = 0;

                    // Mouse repulse/attract subtle shift
                    const dxm = mouseX - n1.x;
                    const dym = mouseY - n1.y;
                    const distMouse = Math.sqrt(dxm * dxm + dym * dym);
                    if (distMouse < 180) {
                        n1.x -= (dxm / distMouse) * 0.3;
                        n1.y -= (dym / distMouse) * 0.3;
                    }

                    // Draw Crosshairs or Nodes
                    ctx.save();
                    if (n1.isCrosshair) {
                        ctx.strokeStyle = `rgba(217, 173, 72, ${n1.alpha * 0.8})`;
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(n1.x - n1.size, n1.y);
                        ctx.lineTo(n1.x + n1.size, n1.y);
                        ctx.moveTo(n1.x, n1.y - n1.size);
                        ctx.lineTo(n1.x, n1.y + n1.size);
                        ctx.stroke();
                    } else {
                        ctx.fillStyle = `rgba(217, 173, 72, ${n1.alpha})`;
                        ctx.beginPath();
                        ctx.arc(n1.x, n1.y, n1.radius, 0, Math.PI * 2);
                        ctx.fill();
                    }
                    ctx.restore();

                    // Connect neighboring nodes with thin blueprint lines
                    for (let j = i + 1; j < nodes.length; j++) {
                        const n2 = nodes[j];
                        const dx = n1.x - n2.x;
                        const dy = n1.y - n2.y;
                        const dist = Math.sqrt(dx * dx + dy * dy);

                        if (dist < maxDist) {
                            const lineAlpha = (1 - dist / maxDist) * 0.18;
                            ctx.strokeStyle = `rgba(217, 173, 72, ${lineAlpha})`;
                            ctx.lineWidth = 0.8;
                            ctx.beginPath();
                            ctx.moveTo(n1.x, n1.y);
                            ctx.lineTo(n2.x, n2.y);
                            ctx.stroke();
                        }
                    }
                }
            }
            animationFrameId = requestAnimationFrame(draw);
        };

        draw();
    };
    initBlueprintCanvas();


    // 4. CUSTOM LUXURY CURSOR
    const initCustomCursor = () => {
        const dot = document.getElementById('customCursorDot');
        const ring = document.getElementById('customCursorRing');
        if (!dot || !ring) return;

        // Check for mouse/touch capability
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
            dot.style.display = 'none';
            ring.style.display = 'none';
            return;
        }

        let mouseX = window.innerWidth / 2;
        let mouseY = window.innerHeight / 2;
        let ringX = mouseX;
        let ringY = mouseY;

        window.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            dot.style.left = `${mouseX}px`;
            dot.style.top = `${mouseY}px`;
        }, { passive: true });

        const animateRing = () => {
            ringX += (mouseX - ringX) * 0.16;
            ringY += (mouseY - ringY) * 0.16;
            ring.style.left = `${ringX}px`;
            ring.style.top = `${ringY}px`;
            requestAnimationFrame(animateRing);
        };
        animateRing();

        // Hover effect on clickable elements
        const hoverTargets = document.querySelectorAll('a, button, .service-card-motion, .project-card-motion, .feature-item-motion, input, select');
        hoverTargets.forEach((target) => {
            target.addEventListener('mouseenter', () => ring.classList.add('cursor-hover'));
            target.addEventListener('mouseleave', () => ring.classList.remove('cursor-hover'));
        });
    };
    initCustomCursor();


    // 5. GLOBAL SCROLL PROGRESS & HEADER FROSTING & BACK TO TOP
    const initScrollInteractions = () => {
        const progressBar = document.getElementById('scrollProgressBar');
        const mainHeader = document.querySelector('.main-header');
        const backToTop = document.getElementById('backToTop');
        const progressRing = document.querySelector('.progress-ring-circle');
        const circumference = 2 * Math.PI * 21; // r=21 -> ~132px

        if (progressRing) {
            progressRing.style.strokeDasharray = `${circumference}`;
            progressRing.style.strokeDashoffset = `${circumference}`;
        }

        const handleScroll = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollRatio = docHeight > 0 ? scrollTop / docHeight : 0;

            // 1. Progress Bar
            if (progressBar) {
                progressBar.style.width = `${Math.min(100, Math.max(0, scrollRatio * 100))}%`;
            }

            // 2. Header State
            if (mainHeader) {
                if (scrollTop > 60) {
                    mainHeader.classList.add('scrolled');
                } else {
                    mainHeader.classList.remove('scrolled');
                }
            }

            // 3. Back to Top Button
            if (backToTop) {
                if (scrollTop > 350) {
                    backToTop.classList.add('active');
                } else {
                    backToTop.classList.remove('active');
                }

                if (progressRing) {
                    const offset = circumference - (scrollRatio * circumference);
                    progressRing.style.strokeDashoffset = `${offset}`;
                }
            }
        };

        window.addEventListener('scroll', handleScroll, { passive: true });
        handleScroll();

        if (backToTop) {
            backToTop.addEventListener('click', (e) => {
                e.preventDefault();
                if (lenis) {
                    lenis.scrollTo(0, { duration: 1.2 });
                } else {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            });
        }
    };
    initScrollInteractions();


    // 6. HERO SWIPER WITH KINETIC TYPOGRAPHY & COUNTDOWN INDICATOR
    const initHeroSwiper = () => {
        const heroPieBar = document.getElementById('heroPieBar');
        const heroSlideNum = document.getElementById('heroSlideNum');
        const AUTOPLAY_DELAY = 6500;
        const CIRCUMFERENCE = 2 * Math.PI * 17; // r=17 -> ~107px

        if (heroPieBar) {
            heroPieBar.style.strokeDasharray = `${CIRCUMFERENCE}`;
            heroPieBar.style.strokeDashoffset = `${CIRCUMFERENCE}`;
        }

        let progressInterval = null;
        let progressStart = Date.now();

        const resetCountdown = () => {
            if (!heroPieBar) return;
            clearInterval(progressInterval);
            progressStart = Date.now();

            progressInterval = setInterval(() => {
                const elapsed = Date.now() - progressStart;
                const ratio = Math.min(1, elapsed / AUTOPLAY_DELAY);
                const offset = CIRCUMFERENCE - (ratio * CIRCUMFERENCE);
                heroPieBar.style.strokeDashoffset = `${offset}`;

                if (ratio >= 1) {
                    clearInterval(progressInterval);
                }
            }, 50);
        };

        const swiper = new Swiper('.heroSwiper', {
            loop: true,
            effect: 'fade',
            speed: 1200,
            fadeEffect: {
                crossFade: true
            },
            autoplay: {
                delay: AUTOPLAY_DELAY,
                disableOnInteraction: false
            },
            pagination: {
                el: '.hero-controls-bar .swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.hero-next',
                prevEl: '.hero-prev'
            },
            on: {
                init: function () {
                    resetCountdown();
                    if (heroSlideNum) {
                        heroSlideNum.textContent = '01';
                    }
                },
                slideChange: function () {
                    resetCountdown();
                    if (heroSlideNum) {
                        const current = (this.realIndex + 1);
                        heroSlideNum.textContent = current < 10 ? `0${current}` : current;
                    }
                }
            }
        });
    };
    initHeroSwiper();


    // 7. 3D INTERACTIVE TILT (CARDS & VISUAL CONTAINERS)
    const init3DTilt = () => {
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

        const tiltCards = document.querySelectorAll('[data-tilt]');
        tiltCards.forEach((card) => {
            const maxTilt = 8; // degrees

            const handleMouseMove = (e) => {
                const rect = card.getBoundingClientRect();
                const cardX = e.clientX - rect.left;
                const cardY = e.clientY - rect.top;

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;

                const rotateX = ((cardY - centerY) / centerY) * -maxTilt;
                const rotateY = ((cardX - centerX) / centerX) * maxTilt;

                card.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) translateZ(6px)`;
            };

            const handleMouseLeave = () => {
                card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0px)`;
                card.style.transition = 'transform 0.5s ease-out';
            };

            const handleMouseEnter = () => {
                card.style.transition = 'transform 0.1s ease-out';
            };

            card.addEventListener('mousemove', handleMouseMove, { passive: true });
            card.addEventListener('mouseleave', handleMouseLeave);
            card.addEventListener('mouseenter', handleMouseEnter);
        });
    };
    init3DTilt();


    // 8. ARCHITECTURAL PROCESS TIMELINE (LASER DRAW ANIMATION)
    const initProcessTimeline = () => {
        const laserLine = document.getElementById('timelineLaserLine');
        const processSection = document.getElementById('process');

        if (!laserLine || !processSection || typeof ScrollTrigger === 'undefined') return;

        ScrollTrigger.create({
            trigger: processSection,
            start: 'top 70%',
            end: 'bottom 80%',
            onEnter: () => {
                laserLine.style.width = '84%';
            },
            onLeaveBack: () => {
                laserLine.style.width = '0%';
            }
        });
    };
    initProcessTimeline();


    // 9. LIVE GSAP NUMBER COUNTERS WITH SCROLLTRIGGER
    const initCounters = () => {
        const counters = document.querySelectorAll('.counter[data-target]');
        if (counters.length === 0) return;

        counters.forEach((counter) => {
            const targetVal = parseFloat(counter.getAttribute('data-target')) || 0;

            if (typeof ScrollTrigger !== 'undefined' && typeof gsap !== 'undefined') {
                gsap.fromTo(counter, 
                    { innerHTML: 0 },
                    {
                        innerHTML: targetVal,
                        duration: 2.2,
                        ease: 'power3.out',
                        snap: { innerHTML: 1 },
                        scrollTrigger: {
                            trigger: counter,
                            start: 'top 88%',
                            once: true
                        },
                        onUpdate: function () {
                            counter.innerHTML = Math.round(counter.innerHTML);
                        }
                    }
                );
            } else {
                counter.innerHTML = targetVal;
            }
        });
    };
    initCounters();


    // 10. PROJECT CATEGORY FILTERING WITH SMOOTH FADE
    const initProjectFilters = () => {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectItems = document.querySelectorAll('.project-item-col');

        if (filterBtns.length === 0 || projectItems.length === 0) return;

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                projectItems.forEach((item) => {
                    const category = item.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        item.classList.remove('hidden');
                        if (typeof gsap !== 'undefined') {
                            gsap.fromTo(item, 
                                { opacity: 0, scale: 0.95 },
                                { opacity: 1, scale: 1, duration: 0.45, ease: 'power2.out' }
                            );
                        }
                    } else {
                        item.classList.add('hidden');
                    }
                });

                if (typeof ScrollTrigger !== 'undefined') {
                    ScrollTrigger.refresh();
                }
            });
        });
    };
    initProjectFilters();


    // 11. GENERAL SCROLL REVEAL WITH GSAP
    const initScrollReveals = () => {
        if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
            document.querySelectorAll('.reveal').forEach(el => el.classList.add('active'));
            return;
        }

        const revealElements = gsap.utils.toArray('.reveal');
        revealElements.forEach((el) => {
            gsap.fromTo(el,
                { y: 40, opacity: 0 },
                {
                    y: 0,
                    opacity: 1,
                    duration: 0.95,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true
                    }
                }
            );
        });

        // Line expansion animations
        const animLines = gsap.utils.toArray('.blueprint-line-anim');
        animLines.forEach((line) => {
            gsap.fromTo(line,
                { width: 0 },
                {
                    width: 55,
                    duration: 0.8,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: line,
                        start: 'top 88%',
                        once: true
                    }
                }
            );
        });
    };
    initScrollReveals();

});
