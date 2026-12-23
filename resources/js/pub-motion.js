import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * Refined Editorial Motion System (GSAP + ScrollTrigger).
 * Never hijacks scrolling, never blocks initial paint, respects RTL/LTR and intensity settings.
 */
export function initEditorialMotion(intensity = 'refined') {
    const isSubtle = intensity === 'subtle';
    const yDist = isSubtle ? 18 : 34;
    const dur = isSubtle ? 0.65 : 0.85;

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
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });

    // 2. Staggered editorial groups (rows, timeline milestones, discipline index)
    document.querySelectorAll('[data-pub-stagger]').forEach((group) => {
        const items = group.querySelectorAll('[data-pub-stagger-item]');
        if (!items.length) return;
        gsap.fromTo(
            items,
            { y: yDist * 0.75, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: dur * 0.85,
                stagger: isSubtle ? 0.06 : 0.09,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 86%',
                    once: true,
                },
            }
        );
    });

    // 3. Cinematic Clip-Path Image Reveals + Subtle Parallax
    document.querySelectorAll('[data-pub-img-reveal]').forEach((wrap) => {
        const img = wrap.querySelector('img');
        gsap.fromTo(
            wrap,
            { clipPath: 'inset(10% 0% 10% 0% round 18px)', opacity: 0.75 },
            {
                clipPath: 'inset(0% 0% 0% 0% round 18px)',
                opacity: 1,
                duration: 0.95,
                ease: 'power3.out',
                clearProps: 'clipPath',
                scrollTrigger: {
                    trigger: wrap,
                    start: 'top 85%',
                    once: true,
                },
            }
        );

        if (img && !isSubtle) {
            gsap.fromTo(
                img,
                { scale: 1.09, yPercent: -3 },
                {
                    scale: 1.01,
                    yPercent: 3,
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

    // 4. Interactive Curriculum Timeline Active Step Highlighting
    const timelineSteps = document.querySelectorAll('[data-pub-timeline-step]');
    timelineSteps.forEach((step) => {
        ScrollTrigger.create({
            trigger: step,
            start: 'top 62%',
            end: 'bottom 38%',
            onEnter: () => step.classList.add('is-active'),
            onEnterBack: () => step.classList.add('is-active'),
            onLeave: () => step.classList.remove('is-active'),
            onLeaveBack: () => step.classList.remove('is-active'),
        });
    });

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
            start: 'top 88%',
            once: true,
            onEnter: () => {
                gsap.to(obj, {
                    val: target,
                    duration: 1.05,
                    ease: 'power2.out',
                    onUpdate: () => {
                        el.textContent = Math.round(obj.val) + suffix;
                    },
                });
            },
        });
    });
}
