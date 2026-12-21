import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const reducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Header + Top Reading Progress Bar
    const header = document.getElementById('pubHeader');
    const progressBar = document.getElementById('pubScrollProgress');

    const onScroll = () => {
        if (header) header.classList.toggle('is-scrolled', window.scrollY > 12);
        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (window.scrollY / docHeight) * 100) : 0;
            progressBar.style.width = `${pct}%`;
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // 2. Fullscreen Multilevel Navigation Overlay
    const fsMenu = document.getElementById('pubFullscreenMenu');
    const toggleFsMenu = (open) => {
        if (!fsMenu) return;
        fsMenu.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
    };
    document.querySelectorAll('[data-pub-menu-open]').forEach((b) => b.addEventListener('click', () => toggleFsMenu(true)));
    document.querySelectorAll('[data-pub-menu-close]').forEach((b) => b.addEventListener('click', () => toggleFsMenu(false)));
    fsMenu?.querySelectorAll('a[href^="#"]').forEach((link) => link.addEventListener('click', () => toggleFsMenu(false)));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') toggleFsMenu(false);
    });

    // 3. Interactive 3D Tilt + Cursor Spotlight Glow
    if (!reducedMotion()) {
        document.querySelectorAll('[data-tilt-card]').forEach((card) => {
            const maxTilt = Number(card.getAttribute('data-tilt-max')) || 6;

            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rx = ((y / rect.height) - 0.5) * -maxTilt * 2;
                const ry = ((x / rect.width) - 0.5) * maxTilt * 2;

                card.style.setProperty('--mx', `${x}px`);
                card.style.setProperty('--my', `${y}px`);
                card.style.transform = `perspective(1000px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) translateY(-2px)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
    }

    // 4. Scroll-Reveal Choreography + Animated Counters on Viewport Entry
    const revealEls = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && !reducedMotion()) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const delay = Number(entry.target.getAttribute('data-reveal-delay')) || 0;
                        setTimeout(() => entry.target.classList.add('is-visible'), delay);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
        );
        revealEls.forEach((el) => observer.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // Animated Numeric Telemetry Counters
    const counterEls = document.querySelectorAll('[data-count-up]');
    const runCounter = (el) => {
        const raw = el.getAttribute('data-count-up') || '';
        const match = raw.match(/^(\d+)(.*)$/);
        if (!match || reducedMotion()) return;
        const target = Number(match[1]);
        const suffix = match[2] || '';
        const start = performance.now();
        const dur = 800;
        const tick = (now) => {
            const p = Math.min((now - start) / dur, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased) + suffix;
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    if ('IntersectionObserver' in window && !reducedMotion()) {
        const cObs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    runCounter(entry.target);
                    cObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        counterEls.forEach((el) => cObs.observe(el));
    }

    // 5. Interactive Programs Filter Pills
    const filterButtons = document.querySelectorAll('[data-program-filter]');
    const programCards = document.querySelectorAll('[data-program-code]');
    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-program-filter');
            filterButtons.forEach((b) => b.classList.toggle('active', b === btn));
            programCards.forEach((card) => {
                const code = card.getAttribute('data-program-code');
                card.classList.toggle('d-none', target !== 'all' && code !== target);
            });
        });
    });

    // 6. Consent-Aware Tracking Banner
    const consentBar = document.getElementById('pubConsentBar');
    if (consentBar && !localStorage.getItem('msa_public_consent')) {
        consentBar.classList.remove('d-none');
        consentBar.querySelector('[data-consent-accept]')?.addEventListener('click', () => {
            localStorage.setItem('msa_public_consent', 'accepted');
            consentBar.classList.add('d-none');
        });
        consentBar.querySelector('[data-consent-decline]')?.addEventListener('click', () => {
            localStorage.setItem('msa_public_consent', 'essential_only');
            consentBar.classList.add('d-none');
        });
    }
});
