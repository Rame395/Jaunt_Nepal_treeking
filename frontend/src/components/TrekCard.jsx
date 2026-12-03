import { Link } from 'react-router-dom';
import { imageSrc, money } from '../config.js';

const LEVEL = { easy: 'lvl-easy', moderate: 'lvl-mod', challenging: 'lvl-hard', strenuous: 'lvl-hard', difficult: 'lvl-hard' };
const levelClass = (d = '') => LEVEL[Object.keys(LEVEL).find((k) => d.toLowerCase().includes(k))] || 'lvl-mod';

export default function TrekCard({ t, showSummary = false }) {
  return (
    <article className="package-card trek-card h-100">
      <Link to={`/trekking/${t.slug}`} className="package-image-wrap" tabIndex={-1} aria-hidden="true">
        <img src={imageSrc(t)} alt="" className="package-image" loading="lazy" />
        {/* <span className="package-price">From {money(t.price)}</span> */}
        {t.difficulty && <span className={`trek-level ${levelClass(t.difficulty)}`}>{t.difficulty}</span>}
        <span className="trek-card-view">View details <i className="fa-solid fa-arrow-right ms-1" /></span>
      </Link>
      <div className="package-content">
        <span className="trek-card-region"><i className="fa-solid fa-location-dot" />{t.region} Region</span>
        <h3><Link to={`/trekking/${t.slug}`} className="stretched-title">{t.name}</Link></h3>
        <div className="package-meta">
          <span><i className="fa-regular fa-calendar" aria-hidden="true" /> {t.days} Days</span>
          {t.altitude ? <span><i className="fa-solid fa-mountain" aria-hidden="true" /> {Number(t.altitude).toLocaleString('en-US')} m</span> : null}
          {t.season && <span className="d-none d-md-inline"><i className="fa-solid fa-sun" aria-hidden="true" /> {t.season}</span>}
        </div>
        {showSummary && t.summary && <p className="trek-card-summary">{t.summary}</p>}
        <div className="package-footer">
          <span className="trek-card-price"><small>per person</small>{money(t.price)}</span>
          <Link to={`/trekking/${t.slug}`} className="package-link" aria-label={`View ${t.name}`}>
            <i className="fa-solid fa-arrow-right" aria-hidden="true" />
          </Link>
        </div>
      </div>
    </article>
  );
}
