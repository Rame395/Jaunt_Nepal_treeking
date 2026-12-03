import { Link } from 'react-router-dom';
import { imageSrc } from '../config.js';

export default function Destinations({ destinations }) {
  if (!destinations?.length) return null;
  return (
    <section className="destinations-section" id="destinations">
      <div className="container">
        <div className="section-heading">
          <div>
            <span className="section-eyebrow">EXPLORE DESTINATIONS</span>
            <h2>Discover Amazing Destinations</h2>
          </div>
          <Link className="section-more-link" to="/destinations">
            View All Destinations <i className="fa-solid fa-arrow-right ms-1" aria-hidden="true" />
          </Link>
        </div>

        <div className="row g-3">
          {destinations.slice(0, 3).map((d) => (
            <div className="col-md-4" key={d.slug}>
              <Link
                className="destination-card"
                to={`/trekking?destination=${d.slug}`}
                style={{ backgroundImage: `url('${imageSrc(d)}')` }}
              >
                <span className="destination-shade" />
                <span className="destination-copy">
                  <strong>{d.name}</strong>
                  <small>{d.tagline}</small>
                </span>
                <span className="destination-arrow" aria-hidden="true">
                  <i className="fa-solid fa-arrow-right" />
                </span>
              </Link>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
