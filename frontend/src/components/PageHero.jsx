import { useEffect } from 'react';
import { img } from '../config.js';

// imageUrl (from the API) wins over image (a file name in public/images/hero).
export default function PageHero({ eyebrow, title, text, image = 'everest.jpg', imageUrl, children }) {
  useEffect(() => { document.title = `${title} | Jaunt Nepal`; }, [title]);
  const bg = imageUrl || img(image || 'everest.jpg');
  return (
    <section
      className="about-page-hero"
      style={{ backgroundImage: `linear-gradient(90deg, rgb(5 24 48 / 82%), rgb(5 24 48 / 45%)), url('${bg}')` }}
    >
      <div className="container">
        <span className="section-eyebrow">{eyebrow}</span>
        <h1>{title}</h1>
        {text && <p>{text}</p>}
        {children}
      </div>
    </section>
  );
}
