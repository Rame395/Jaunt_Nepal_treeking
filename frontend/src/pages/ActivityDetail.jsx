import { Link, Navigate, useParams } from 'react-router-dom';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import RichText from '../components/RichText.jsx';
import useApi from '../hooks/useApi.js';
import { imageSrc, money, waLink } from '../config.js';
import { usePageSeo } from '../context/SiteSettingsContext.jsx';

const FALLBACK = ['annapurna.jpg', 'mustang.jpg', 'everest.jpg'];

const INCLUDED_HIGHLIGHTS = [
  ['fa-user-tie', 'Certified Local Guide', 'Led by experienced, licensed Nepal adventure specialists.'],
  ['fa-shield-halved', 'Safety & Gear Check', 'Briefing, safety equipment, and support arranged before you start.'],
  ['fa-van-shuttle', 'Transfers & Logistics', 'Convenient pick-up, permits, and on-ground coordination handled for you.'],
  ['fa-clock', 'Flexible Scheduling', 'Tailored around your trekking itinerary or Kathmandu/Pokhara stay.'],
];

export default function ActivityDetail() {
  const { slug } = useParams();
  const { data, loading, error, reload } = useApi('/activities');
  const list = Array.isArray(data) ? data : [];
  const idx = list.findIndex((item) => item.slug === slug);
  const a = idx >= 0 ? list[idx] : null;

  usePageSeo(a ? {
    title: `${a.name} | Activities | Jaunt Nepal`,
    description: a.meta || `Book ${a.name} in Nepal with Jaunt Nepal.`,
    image: a.image_url,
  } : {});

  if (data && !loading && !a) return <Navigate to="/activities" replace />;
  if (!a) {
    return (
      <div className="container page-section" style={{ paddingTop: 140 }}>
        {loading ? <Loading text="Loading activity…" /> : <ApiErrorBox error={error} onRetry={reload} />}
      </div>
    );
  }

  const heroImg = imageSrc(a, FALLBACK[(idx >= 0 ? idx : 0) % 3]);
  const others = list.filter((item) => item.slug !== a.slug).slice(0, 3);

  return (
    <div className="act-detail">
      <section
        className="td-hero"
        style={{ backgroundImage: `url('${heroImg}')` }}
      >
        <div className="td-hero-shade" />
        <div className="container td-hero-inner act-detail-hero-inner">
          <div className="td-hero-copy">
            <nav aria-label="breadcrumb">
              <ol className="td-crumbs td-crumbs--hero">
                <li><Link to="/"><i className="fa-solid fa-house" /> Home</Link></li>
                <li><Link to="/activities">Activities</Link></li>
                <li aria-current="page">{a.name}</li>
              </ol>
            </nav>
            <span className="td-hero-badge">
              <i className={`fa-solid ${a.icon || 'fa-person-hiking'}`} aria-hidden="true" />
              {a.category || 'Nepal Adventure'}
            </span>
            <h1>{a.name}</h1>
            <div className="td-head-meta td-hero-meta">
              {a.meta && <span><i className="fa-regular fa-clock" />{a.meta}</span>}
              <span><i className="fa-solid fa-location-dot" />Nepal</span>
              <span className="td-chip td-chip--hero">From {money(a.price)}</span>
            </div>
            <div className="td-hero-cta">
              <Link to="/customize-trip" state={{ activity: a.name }} className="btn btn-gold">
                Enquire Now <i className="fa-solid fa-arrow-right ms-1" />
              </Link>
              <a
                href={waLink(`Hi Jaunt Nepal, I'm interested in ${a.name}.`)}
                target="_blank"
                rel="noreferrer"
                className="btn btn-glass"
              >
                <i className="fa-brands fa-whatsapp me-1" />WhatsApp Us
              </a>
            </div>
          </div>
        </div>
      </section>

      <section className="page-section">
        <div className="container">
          <div className="row g-4 g-lg-5 align-items-start">
            <div className="col-lg-8">
              <div className="act-detail-card">
                <span className="section-eyebrow">ACTIVITY OVERVIEW</span>
                <h2>About {a.name}</h2>
                <div className="act-detail-richtext">
                  <RichText html={a.text} />
                </div>

                <h3 className="act-detail-subhead">What’s Included &amp; Highlights</h3>
                <div className="act-detail-features">
                  {INCLUDED_HIGHLIGHTS.map(([icon, title, copy]) => (
                    <div className="act-detail-feature" key={title}>
                      <span className="act-detail-feature-icon"><i className={`fa-solid ${icon}`} aria-hidden="true" /></span>
                      <div>
                        <strong>{title}</strong>
                        <p>{copy}</p>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            <div className="col-lg-4">
              <aside className="act-detail-sidebar">
                <div className="act-detail-price">
                  <small>Starting from</small>
                  <strong>{money(a.price)}</strong>
                  <span>per person</span>
                </div>
                <ul className="act-detail-facts">
                  {a.category && (
                    <li>
                      <i className="fa-solid fa-tag" aria-hidden="true" />
                      <span>Category</span>
                      <b>{a.category}</b>
                    </li>
                  )}
                  {a.meta && (
                    <li>
                      <i className="fa-regular fa-clock" aria-hidden="true" />
                      <span>Duration / Timing</span>
                      <b>{a.meta}</b>
                    </li>
                  )}
                  <li>
                    <i className="fa-solid fa-location-dot" aria-hidden="true" />
                    <span>Location</span>
                    <b>Nepal</b>
                  </li>
                </ul>
                <div className="d-grid gap-2">
                  <Link to="/customize-trip" state={{ activity: a.name }} className="btn btn-brand">
                    Book / Enquire Now <i className="fa-solid fa-arrow-right ms-1" />
                  </Link>
                  <a
                    href={waLink(`Hi Jaunt Nepal, I'd like to book ${a.name}.`)}
                    target="_blank"
                    rel="noreferrer"
                    className="btn btn-wa"
                  >
                    <i className="fa-brands fa-whatsapp me-1" />Chat on WhatsApp
                  </a>
                </div>
              </aside>
            </div>
          </div>
        </div>
      </section>

      {others.length > 0 && (
        <section className="page-section alt">
          <div className="container">
            <div className="section-heading">
              <div>
                <span className="section-eyebrow">MORE ADVENTURES</span>
                <h2>Other Popular Activities</h2>
              </div>
              <Link className="section-more-link" to="/activities">
                All Activities <i className="fa-solid fa-arrow-right ms-1" aria-hidden="true" />
              </Link>
            </div>
            <div className="row g-3">
              {others.map((other, i) => (
                <div className="col-md-4" key={other.slug}>
                  <Link to={`/activities/${other.slug}`} className="act-tile">
                    <img src={imageSrc(other, FALLBACK[i % 3])} alt={other.name} loading="lazy" />
                    <span className="act-tile-shade" />
                    <span className="act-tile-icon"><i className={`fa-solid ${other.icon || 'fa-person-hiking'}`} /></span>
                    <span className="act-tile-copy">
                      <strong>{other.name}</strong>
                      <small>From {money(other.price)}</small>
                    </span>
                    <span className="act-tile-go"><i className="fa-solid fa-arrow-right" /></span>
                  </Link>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}
    </div>
  );
}
