import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const prefersReducedMotion = () =>
    window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const isLowPowerOrMobile = () =>
    window.innerWidth < 992 || (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2);

document.addEventListener('DOMContentLoaded', () => {
    const animationIntensity = document.body.getAttribute('data-animation-intensity') || 'refined';
    const motionAllowed = !prefersReducedMotion() && animationIntensity !== 'off';

    // 1. Sticky Header + Top Reading Progress Bar
    const header = document.getElementById('pubHeader');
    const progressBar = document.getElementById('pubScrollProgress');

    const onScroll = () => {
        if (header) header.classList.toggle('is-scrolled', window.scrollY > 14);
        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? Math.min(100, (window.scrollY / docHeight) * 100) : 0;
            progressBar.style.width = `${pct}%`;
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // 2. Fullscreen Multilevel Navigation Overlay (Keyboard accessible)
    const fsMenu = document.getElementById('pubFullscreenMenu');
    const toggleFsMenu = (open) => {
        if (!fsMenu) return;
        fsMenu.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
        if (open) {
            fsMenu.querySelector('[data-pub-menu-close]')?.focus();
        }
    };
    document.querySelectorAll('[data-pub-menu-open]').forEach((b) => b.addEventListener('click', () => toggleFsMenu(true)));
    document.querySelectorAll('[data-pub-menu-close]').forEach((b) => b.addEventListener('click', () => toggleFsMenu(false)));
    fsMenu?.querySelectorAll('a[href^="#"]').forEach((link) => link.addEventListener('click', () => toggleFsMenu(false)));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') toggleFsMenu(false);
    });

    // Multilevel Fullscreen Menu Category Switcher
    const fsTabs = document.querySelectorAll('[data-fs-tab]');
    const fsPanels = document.querySelectorAll('[data-fs-panel]');
    fsTabs.forEach((tab) => {
        const activateTab = () => {
            const target = tab.getAttribute('data-fs-tab');
            fsTabs.forEach((t) => {
                const isActive = t === tab;
                t.classList.toggle('is-active', isActive);
                t.setAttribute('aria-selected', isActive ? 'true' : 'false');
            });
            fsPanels.forEach((panel) => {
                panel.classList.toggle('d-none', panel.getAttribute('data-fs-panel') !== target);
            });
        };
        tab.addEventListener('click', activateTab);
        tab.addEventListener('mouseenter', activateTab);
    });

    // 3. Interactive Programs Filter Pills & Editorial Index Hover Preview
    const filterButtons = document.querySelectorAll('[data-program-filter]');
    const programRows = document.querySelectorAll('[data-program-code]');
    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-program-filter');
            filterButtons.forEach((b) => b.classList.toggle('active', b === btn));
            programRows.forEach((row) => {
                const code = row.getAttribute('data-program-code');
                row.classList.toggle('d-none', target !== 'all' && code !== target);
            });
        });
    });

    // Editorial Discipline Preview Switcher (Interactive click/hover/focus updates BOTH photo and description!)
    const spotlightTitle = document.querySelector('[data-program-spotlight-title]');
    const spotlightSummary = document.querySelector('[data-program-spotlight-summary]');
    const spotlightCode = document.querySelector('[data-program-spotlight-code]');
    const spotlightMeta = document.querySelector('[data-program-spotlight-meta]');
    const spotlightLink = document.querySelector('[data-program-spotlight-link]');
    const spotlightImg = document.querySelector('[data-program-spotlight-img]');
    const spotlightMediaWrap = document.querySelector('[data-program-spotlight-media]');

    document.querySelectorAll('[data-program-row]').forEach((row) => {
        const activate = () => {
            if (row.classList.contains('is-active')) return;
            document.querySelectorAll('[data-program-row]').forEach((r) => r.classList.remove('is-active'));
            row.classList.add('is-active');
            if (spotlightTitle) spotlightTitle.textContent = row.getAttribute('data-prog-name') || '';
            if (spotlightSummary) spotlightSummary.textContent = row.getAttribute('data-prog-summary') || '';
            if (spotlightCode) spotlightCode.textContent = row.getAttribute('data-prog-code') || '';
            if (spotlightMeta) spotlightMeta.textContent = row.getAttribute('data-prog-meta') || '';
            if (spotlightLink && row.getAttribute('data-prog-url')) {
                spotlightLink.setAttribute('href', row.getAttribute('data-prog-url'));
            }
            const nextImg = row.getAttribute('data-prog-img');
            if (spotlightImg && nextImg && spotlightImg.getAttribute('src') !== nextImg) {
                spotlightMediaWrap?.classList.add('is-switching');
                setTimeout(() => {
                    spotlightImg.setAttribute('src', nextImg);
                    spotlightImg.setAttribute('alt', row.getAttribute('data-prog-name') || '');
                    spotlightMediaWrap?.classList.remove('is-switching');
                }, 150);
            }
        };
        row.addEventListener('mouseenter', activate);
        row.addEventListener('focusin', activate);
        row.addEventListener('click', (e) => {
            // On touch/mobile or first tap, select & update preview; clicking direct CTA opens full page
            if (e.target.closest('[data-prog-direct-link]')) return;
            e.preventDefault();
            activate();
        });
    });

    // 4. Legacy [data-reveal] fallback visibility
    const legacyReveals = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window && motionAllowed) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        legacyReveals.forEach((el) => obs.observe(el));
    } else {
        legacyReveals.forEach((el) => el.classList.add('is-visible'));
    }

    // 5. Lazy-Load GSAP + ScrollTrigger Motion Engine ONLY when motion is enabled
    if (motionAllowed && document.querySelector('[data-pub-reveal], [data-pub-stagger], [data-pub-img-reveal], [data-pub-timeline-step], [data-count-up]')) {
        import('./pub-motion.js')
            .then(({ initEditorialMotion }) => initEditorialMotion(animationIntensity))
            .catch(() => {});
    }

    // 6. Lazy-Load Three.js 3D Engine ONLY when a 3D scene exists, on capable desktop viewports, and on viewport entry
    const sceneContainers = document.querySelectorAll('[data-pub-3d-scene]');
    if (sceneContainers.length && motionAllowed && !isLowPowerOrMobile() && 'IntersectionObserver' in window) {
        const sceneObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                sceneObserver.unobserve(el);
                import('./pub-3d-scenes.js')
                    .then(({ mountFacultyScene }) => mountFacultyScene(el))
                    .catch(() => {});
            });
        }, { rootMargin: '140px 0px', threshold: 0.05 });

        sceneContainers.forEach((el) => {
            if (el.getAttribute('data-pub-3d-scene') !== 'none') {
                sceneObserver.observe(el);
            }
        });
    }

    // 7. Consent-Aware Tracking Banner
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
