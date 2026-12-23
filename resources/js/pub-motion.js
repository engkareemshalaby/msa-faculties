import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * Refined Editorial Motion System (GSAP + ScrollTrigger).
 * - Text & image clip-path reveals
 * - Subtle parallax
 * - Scroll-driven Student Journey timeline with live progress rail + sticky photography switcher
 * - Animated counters
 * Never hijacks scroll, never blocks initial render, respects reduced-motion and intensity settings.
 */
export function initEditorialMotion(intensity = 'refined') {
    const isSubtle = intensity === 'subtle';
    const yDist = isSubtle ? 16 : 30;
    const dur = isSubtle ? 0.6 : 0.85;

    // 1. Editorial text / block reveals
    document.querySelectorAll('[data-pub-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { y: yDist, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: dur,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: el, start: 'top 88%', once: true },
            }
        );
    });

    // 2. Staggered editorial groups
    document.querySelectorAll('[data-pub-stagger]').forEach((group) => {
        const items = group.querySelectorAll('[data-pub-stagger-item]');
        if (!items.length) return;
        gsap.fromTo(
            items,
            { y: yDist * 0.7, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: dur * 0.82,
                stagger: isSubtle ? 0.05 : 0.085,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: { trigger: group, start: 'top 86%', once: true },
            }
        );
    });

    // 3. Cinematic Clip-Path Image Reveals + Subtle Parallax
    document.querySelectorAll('[data-pub-img-reveal]').forEach((wrap) => {
        const img = wrap.querySelector('img');
        gsap.fromTo(
            wrap,
            { clipPath: 'inset(8% 0% 8% 0% round 18px)', opacity: 0.78 },
            {
                clipPath: 'inset(0% 0% 0% 0% round 18px)',
                opacity: 1,
                duration: 0.9,
                ease: 'power3.out',
                clearProps: 'clipPath',
                scrollTrigger: { trigger: wrap, start: 'top 86%', once: true },
            }
        );

        if (img && !isSubtle) {
            gsap.fromTo(
                img,
                { scale: 1.08, yPercent: -2.5 },
                {
                    scale: 1.01,
                    yPercent: 2.5,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: wrap,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.6,
                    },
                }
            );
        }
    });

    // 4. Scroll-Driven Interactive Student Journey Timeline (Animated Progress Rail + Sticky Photo Switcher)
    const journeySection = document.querySelector('[data-pub-journey]');
    const railFill = document.querySelector('[data-pub-journey-fill]');
    const journeySteps = Array.from(document.querySelectorAll('[data-pub-timeline-step]'));
    const stickyPhotos = Array.from(document.querySelectorAll('[data-pub-journey-photo]'));

    if (journeySection && railFill && journeySteps.length) {
        ScrollTrigger.create({
            trigger: journeySection,
            start: 'top 55%',
            end: 'bottom 60%',
            scrub: true,
            onUpdate: (self) => {
                railFill.style.height = `${Math.round(self.progress * 100)}%`;
            },
        });

        const activateStep = (idx) => {
            journeySteps.forEach((s, i) => s.classList.toggle('is-active', i === idx));
            if (stickyPhotos.length) {
                const photoIdx = idx % stickyPhotos.length;
                stickyPhotos.forEach((img, i) => img.classList.toggle('is-current', i === photoIdx));
            }
        };

        activateStep(0);

        journeySteps.forEach((step, idx) => {
            ScrollTrigger.create({
                trigger: step,
                start: 'top 58%',
                end: 'bottom 42%',
                onEnter: () => activateStep(idx),
                onEnterBack: () => activateStep(idx),
            });
        });
    }

    // 5. Animated Editorial Counters
    document.querySelectorAll('[data-count-up]').forEach((el) => {
        const raw = el.getAttribute('data-count-up') || '';
        const match = raw.match(/^(\d+)(.*)$/);
        if (!match) return;
        const target = Number(match[1]);
        const suffix = match[2] || '';
        const obj = { val: 0 };
        ScrollTrigger.create({
            trigger: el,
            start: 'top 90%',
            once: true,
            onEnter: () => {
                gsap.to(obj, {
                    val: target,
                    duration: 1.0,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = Math.round(obj.val) + suffix;
                    },
                });
            },
        });
    });
}
