import { useEffect } from 'react';
import { img } from '../config.js';

// imageUrl / bg (a full URL from the API) wins over image (a file name in public/images/hero).
export default function PageHero({ eyebrow, title, text, image = 'everest.jpg', imageUrl, bg, crumbs, setTitle = true, children }) {
  useEffect(() => { if (setTitle && title) document.title = `${title} | Jaunt Nepal`; }, [title, setTitle]);
  const photo = imageUrl || bg || img(image || 'everest.jpg');
  return (
    <section
      className="about-page-hero"
      style={{ backgroundImage: `linear-gradient(90deg, rgb(5 18 10 / 82%), rgb(5 18 10 / 42%)), url('${photo}')` }}
    >
      <div className="container">
        {crumbs && <nav className="breadcrumb-lite" aria-label="Breadcrumb">{crumbs}</nav>}
        <span className="section-eyebrow">{eyebrow}</span>
        <h1>{title}</h1>
        {text && <p>{text}</p>}
        {children}
      </div>
    </section>
  );
}
