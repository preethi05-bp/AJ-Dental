import { useEffect } from 'react';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { useBooking } from '../context/BookingContext';

gsap.registerPlugin(ScrollTrigger);

export function useRevealMotion(scopeRef, dependencyKey = '') {
  const { calmMode } = useBooking();

  useEffect(() => {
    if (!scopeRef.current || calmMode) return undefined;

    const ctx = gsap.context(() => {
      const items = gsap.utils.toArray('[data-reveal]');
      items.forEach((el, idx) => {
        gsap.fromTo(
          el,
          { y: 26, opacity: 0 },
          {
            y: 0,
            opacity: 1,
            duration: 0.72,
            delay: Math.min((idx % 4) * 0.06, 0.24),
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
              trigger: el,
              start: 'top 88%',
              once: true,
            },
          }
        );
      });
    }, scopeRef);

    return () => ctx.revert();
  }, [scopeRef, calmMode, dependencyKey]);
}
