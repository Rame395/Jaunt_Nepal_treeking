import { Link } from 'react-router-dom';
import SectionHeading from '../components/SectionHeading.jsx';
import { imageSrc, money } from '../config.js';

const FALLBACK = ['annapurna.jpg', 'mustang.jpg', 'everest.jpg'];

export default function ActivitiesPreview({ activities }) {
  if (!activities?.length) return null;
  return (
    <section className="page-section home-activities-section">
      <div className="container">
        <SectionHeading eyebrow="MORE WAYS TO EXPLORE" title="Popular Activities" to="/activities" link="All Activities" />
        <div className="row g-3 activities-carousel" role="region" aria-label="Popular activities carousel">
          {activities.slice(0, 4).map((a, i) => (
            <div className="col-sm-6 col-xl-3" key={a.slug}>
              <Link to={`/activities/${a.slug}`} className="act-tile">
                <img src={imageSrc(a, FALLBACK[i % 3])} alt={a.name} loading="lazy" />
                <span className="act-tile-shade" />
                <span className="act-tile-icon"><i className={`fa-solid ${a.icon || 'fa-person-hiking'}`} /></span>
                {(a.category || a.meta) && (
                  <span className="act-tile-tag">{a.category || a.meta}</span>
                )}
                <span className="act-tile-copy">
                  <strong>{a.name}</strong>
                  <small>From {money(a.price)}</small>
                  {a.meta && <span className="act-tile-meta"><i className="fa-regular fa-clock" aria-hidden="true" />{a.meta}</span>}
                </span>
                <span className="act-tile-go"><i className="fa-solid fa-arrow-right" /></span>
              </Link>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
