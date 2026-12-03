import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import { Async } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';
import { imageSrc, money } from '../config.js';
import DOMPurify from 'dompurify';

export default function Tours() {
  const tours = useApi('/tours');
  return (
    <>
      <PageHero eyebrow="CULTURE & NATURE" title="Tours" text="Cultural, wildlife and scenic journeys without the long walking days." image="annapurna.jpg" />
      <section className="page-section">
        <div className="container">
          <Async state={tours} empty={<p className="alert alert-info">No tours listed right now.</p>}>
            {(list) => (
              <div className="row g-3">
                {list.map((t) => (
                  <div className="col-sm-6 col-xl-4" key={t.id}>
                    <article className="package-card h-100">
                      <div className="package-image-wrap">
                        <img src={imageSrc(t)} alt={t.name} className="package-image" loading="lazy" />
                        <span className="package-price">From {money(t.price)}</span>
                      </div>
                      <div className="package-content">
                        <h3>{t.name}</h3>
                        <div className="package-meta">
                          <span><i className="fa-regular fa-calendar" /> {t.days} Days</span>
                          <span><i className="fa-solid fa-person-hiking" /> {t.level}</span>
                        </div>
                        {t.description && (
                          <div
                            className="muted small mt-2 mb-0"
                            dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(t.description) }}
                          />
                        )}
                        <div className="package-footer">
                          <span className="package-region">{t.place}</span>
                          <Link to="/customize-trip" className="package-link" aria-label={`Enquire about ${t.name}`}>
                            <i className="fa-solid fa-arrow-right" />
                          </Link>
                        </div>
                      </div>
                    </article>
                  </div>
                ))}
              </div>
            )}
          </Async>
        </div>
      </section>
    </>
  );
}
