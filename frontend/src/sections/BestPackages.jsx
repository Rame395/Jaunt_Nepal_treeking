import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { Loading } from '../components/Status.jsx';
import { imageSrc, money } from '../config.js';

export default function BestPackages({ treks, loading }) {
  const carouselRef = useRef(null);
  const scrollCarousel = (direction) => {
    const carousel = carouselRef.current;
    if (!carousel) return;
    const card = carousel.querySelector('.best-trek-card');
    const step = card ? card.getBoundingClientRect().width + 20 : carousel.clientWidth;
    carousel.scrollBy({ left: direction * step, behavior: 'smooth' });
  };

  return (
    <section className="best-packages-section" id="packages">
      <div className="container">
        <div className="section-heading">
          <div>
            <span className="section-eyebrow">POPULAR TREKKING PACKAGES</span>
            <h2>Top Treks in Nepal</h2>
          </div>
          <div className="best-trek-controls" aria-label="Featured trek navigation">
            <button type="button" aria-label="Previous treks" onClick={() => scrollCarousel(-1)}>
              <i className="fa-solid fa-chevron-left" aria-hidden="true" />
            </button>
            <button type="button" aria-label="Next treks" onClick={() => scrollCarousel(1)}>
              <i className="fa-solid fa-chevron-right" aria-hidden="true" />
            </button>
          </div>
        </div>

        {loading && !treks && <Loading />}
        <div className="best-trek-carousel" aria-label="Featured treks" ref={carouselRef}>
          {(treks || []).map((t) => {
            return (
              <article className="best-trek-card" key={t.slug}>
                <Link to={`/trekking/${t.slug}`} className="best-trek-media">
                  <img src={imageSrc(t)} alt={t.name} loading="lazy" />
                  <span className="best-trek-price">
                    {t.price ? `From ${money(t.price)}` : `${t.region || 'Nepal'} Region`}
                  </span>
                </Link>
                {/* <span className="best-trek-wishlist" aria-hidden="true">
                  <i className="fa-regular fa-heart" aria-hidden="true" />
                </span> */}

                <div className="best-trek-body">
                  <span className="best-trek-region">
                    {t.region || 'Nepal'} Region{t.difficulty ? ` • ${t.difficulty}` : ''}
                  </span>
                  <h3><Link to={`/trekking/${t.slug}`}>{t.name}</Link></h3>
                  <p className="best-trek-summary">{t.summary || 'Explore Nepal with experienced local guides on a memorable Himalayan trek.'}</p>
                  <div className="best-trek-specs">
                    <div className="best-trek-spec">
                      <span><i className="fa-solid fa-mountain" aria-hidden="true" />Altitude</span>
                      <strong>{t.altitude ? `${Number(t.altitude).toLocaleString('en-US')}m` : '—'}</strong>
                    </div>
                    <div className="best-trek-spec">
                      <span><i className="fa-regular fa-clock" aria-hidden="true" />Duration</span>
                      <strong>{t.days ? `${t.days} Days` : 'Flexible'}</strong>
                    </div>
                    <div className="best-trek-spec">
                      <span><i className="fa-solid fa-users" aria-hidden="true" />Group</span>
                      <strong>{t.details?.group_size || 'Small Groups'}</strong>
                    </div>
                  </div>
                  <div className="best-trek-actions">
                    <Link to={`/trekking/${t.slug}`} className="best-trek-btn best-trek-btn--outline">View Details</Link>
                    <Link to="/customize-trip" className="best-trek-btn best-trek-btn--solid">Book Now</Link>
                  </div>
                </div>
              </article>
            );
          })}
        </div>
        <div className="best-trek-more">
          <Link to="/trekking">
            View all routes <span>{(treks || []).length}</span>
            <i className="fa-solid fa-arrow-right" aria-hidden="true" />
          </Link>
        </div>
      </div>
    </section>
  );
}
