import { useEffect } from 'react';
import { useLocation } from 'react-router-dom';

// Scrolls to #hash targets (e.g. /destinations#bhutan) or to top on route change.
// Content now loads from the API, so we wait briefly for the target to appear.
export default function ScrollManager() {
  const { pathname, hash } = useLocation();
  useEffect(() => {
    if (!hash) { window.scrollTo(0, 0); return undefined; }
    let tries = 0;
    const find = () => {
      const el = document.getElementById(decodeURIComponent(hash.slice(1)));
      if (el) { el.scrollIntoView({ behavior: 'smooth' }); return; }
      if (tries++ < 20) timer = setTimeout(find, 100);
    };
    let timer = setTimeout(find, 0);
    return () => clearTimeout(timer);
  }, [pathname, hash]);
  return null;
}
