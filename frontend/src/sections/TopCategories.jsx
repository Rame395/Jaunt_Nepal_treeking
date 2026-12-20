import { Link } from 'react-router-dom';
import { imageSrc, img } from '../config.js';
import useApi from '../hooks/useApi.js';

const FALLBACK_IMAGES = ['everest.jpg', 'annapurna.jpg', 'mustang.jpg', 'annapurna.jpg'];

export default function TopCategories({ categories: propCategories, treks = [] }) {
  const shouldFetch = propCategories === undefined;
  const fetched = useApi(shouldFetch ? '/categories' : null);
  const categories = propCategories ?? fetched.data ?? [];

  if (!categories.length) return null;

  return (
    <section className="top-categories-section" aria-labelledby="top-categories-title">
      <div className="container">
        <div className="top-cat-head">
          <span className="top-cat-eyebrow">EXPLORE BY CATEGORY</span>
          <h2 id="top-categories-title">Top Adventure Categories</h2>
        </div>

        <div className="top-trek-grid" role="region" aria-label="Adventure categories carousel">
          {categories.map((cat, index) => {
            const fallback = FALLBACK_IMAGES[index % FALLBACK_IMAGES.length];
            const image = cat.image_url || (treks[index] ? imageSrc(treks[index], fallback) : img(fallback));
            const badge = cat.badge || (cat.treks_count ? `${cat.treks_count}+ Routes` : 'Explore');

            return (
              <Link to={`/categories/${cat.slug}`} className="top-trek-card" key={cat.slug || cat.id}>
                <img src={image} alt={cat.name} loading="lazy" />
                <span className="top-trek-shade" />
                {badge && <span className="top-trek-badge">{badge}</span>}
                <div className="top-trek-overlay">
                  {cat.duration_label && <span className="top-trek-meta">{cat.duration_label}</span>}
                  <h3>{cat.name}</h3>
                  <span className="top-trek-rule" aria-hidden="true" />
                  <div className="top-trek-reveal">
                    {cat.summary_line && <p>{cat.summary_line}</p>}
                    <span className="top-trek-cta">
                      {cat.cta_label || `Explore ${cat.name}`} 
                      {/* <i className="fa-solid fa-chevron-right" aria-hidden="true" /> */}
                    </span>
                  </div>
                </div>
              </Link>
            );
          })}
        </div>
      </div>
    </section>
  );
}
