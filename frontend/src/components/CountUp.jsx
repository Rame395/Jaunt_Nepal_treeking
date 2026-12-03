import { useEffect, useRef, useState } from 'react';

/** Counts up to a value like "5,000+" or "100%" when it scrolls into view. */
export default function CountUp({ value, duration = 1600 }) {
  const ref = useRef(null);
  const match = String(value).match(/^([^\d]*)([\d,.]+)(.*)$/);
  const target = match ? Number(match[2].replace(/,/g, '')) : 0;
  const [n, setN] = useState(0);

  useEffect(() => {
    if (!match || typeof IntersectionObserver === 'undefined') { setN(target); return undefined; }
    let raf = 0;
    const io = new IntersectionObserver(([e]) => {
      if (!e.isIntersecting) return;
      io.disconnect();
      const start = performance.now();
      const tick = (t) => {
        const p = Math.min(1, (t - start) / duration);
        setN(Math.round(target * (1 - (1 - p) ** 3)));
        if (p < 1) raf = requestAnimationFrame(tick);
      };
      raf = requestAnimationFrame(tick);
    }, { threshold: 0.4 });
    if (ref.current) io.observe(ref.current);
    return () => { io.disconnect(); cancelAnimationFrame(raf); };
  }, [target, duration]); // eslint-disable-line react-hooks/exhaustive-deps

  if (!match) return <span ref={ref}>{value}</span>;
  return <span ref={ref}>{match[1]}{n.toLocaleString('en-US')}{match[3]}</span>;
}
