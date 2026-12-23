import { useEffect, useState } from 'react';
import { useLocation } from 'react-router-dom';
import { waLink } from '../config.js';

// Elements that fade/slide in as they scroll into view, on every page.
// Content loads from the API, so a MutationObserver picks up late arrivals too.
const REVEAL = [
  'main section .section-heading',
  'main .package-card',
  'main .card-panel',
  'main .region-card',
  'main .destination-card',
  'main .why-feature',
  'main .stat',
  'main .fact',
  'main .about-visual',
  'main .about-copy',
  'main .faq-item',
  'main .td-reveal',
  'main .why-card',
  'main .why2-feature',
  'main .why2-visual',
  'main .bcard',
  'main .blog-featured',
  'main .bd-author',
  'main .why-photo',
  'main .act-tile',
  'main .act-card',
  'main .blog-feature',
  'main .blog-row',
  'main .cta-card',
  'main .step',
  'main .contact-method',
  'main .contact-form-card',
  'main .contact-side-card',
  'main .inline-cta',
  'main .bp-author-box',
  'main .rel-card',
  'main .top-trek-card',
  'main .trek-card',
  'main .filter-bar',
  'main .region-guide',
  'main .sr-page-group',
  'main .other-destination-card',
].join(',');

function useReveal() {
  const { pathname } = useLocation();
  useEffect(() => {
    if (typeof IntersectionObserver === 'undefined') return undefined;
    const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    const tag = () => {
      document.querySelectorAll(REVEAL).forEach((el) => {
        if (el.dataset.reveal || el.closest('.region-detail-page')) return;
        el.dataset.reveal = '1';
        if (reduce) { el.classList.add('is-visible'); return; }
        // Stagger siblings in a grid row slightly.
        const host = el.parentElement;
        const inCol = /\bcol/.test(host?.className || '');
        const idx = inCol ? [...host.parentElement.children].indexOf(host) : [...(host?.children || [])].indexOf(el);
        el.style.setProperty('--reveal-delay', `${(Math.max(idx, 0) % 4) * 80}ms`);
        el.classList.add('reveal');
        io.observe(el);
      });
    };

    tag();
    const mo = new MutationObserver(tag);
    mo.observe(document.body, { childList: true, subtree: true });
    return () => { io.disconnect(); mo.disconnect(); };
  }, [pathname]);
}

/** Scroll progress bar, navbar "scrolled" state, back-to-top and WhatsApp buttons. */
export default function ScrollEffects() {
  const [progress, setProgress] = useState(0);
  useReveal();

  useEffect(() => {
    let frame = 0;
    const onScroll = () => {
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(() => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        setProgress(max > 0 ? Math.min(1, window.scrollY / max) : 0);
        document.body.classList.toggle('is-scrolled', window.scrollY > 40);
      });
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    return () => { window.removeEventListener('scroll', onScroll); window.removeEventListener('resize', onScroll); cancelAnimationFrame(frame); };
  }, []);

  const r = 20;
  const c = 2 * Math.PI * r;

  return (
    <>
      <div className="scroll-progress" style={{ transform: `scaleX(${progress})` }} aria-hidden="true" />
      <div className="float-actions">
        <a
          href={waLink('Hello Jaunt Nepal, I would like to know more about your treks.')}
          className="float-wa"
          target="_blank"
          rel="noreferrer"
          aria-label="Chat with us on WhatsApp"
        >
          <i className="fa-brands fa-whatsapp" aria-hidden="true" />
          <span>WhatsApp</span>
        </a>
        <button
          type="button"
          className={'float-top' + (progress > 0.08 ? ' show' : '')}
          onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
          aria-label="Back to top"
        >
          <svg viewBox="0 0 48 48" aria-hidden="true">
            <circle cx="24" cy="24" r={r} className="ring-bg" />
            <circle cx="24" cy="24" r={r} className="ring" style={{ strokeDasharray: c, strokeDashoffset: c * (1 - progress) }} />
          </svg>
          <i className="fa-solid fa-arrow-up" aria-hidden="true" />
        </button>
      </div>
    </>
  );
}
