import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import GuideCard from '../components/GuideCard.jsx';
import SectionHeading from '../components/SectionHeading.jsx';
import { Async } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';
import { waLink } from '../config.js';

const PROMISES = [
  {
    icon: 'fa-shield-halved',
    title: 'Licensed & First-Aid Certified',
    text: 'Every guide holds an official Nepal trekking license and wilderness & altitude first-aid training.',
  },
  {
    icon: 'fa-mountain-city',
    title: 'Local-Born Trail Insight',
    text: 'Raised in the valleys we walk through, sharing authentic village culture, dialects, and hidden viewpoints.',
  },
  {
    icon: 'fa-hand-holding-heart',
    title: 'Fair Pay, Insured & Equipped',
    text: 'Full medical & evacuation insurance, fair living wages, and proper cold-weather gear for every crew member.',
  },
  {
    icon: 'fa-heart-pulse',
    title: 'Daily Altitude & Safety Checks',
    text: 'Morning and evening pulse-oximeter checks plus flexible pacing on every high-altitude itinerary.',
  },
];

export default function Guides() {
  const guides = useApi('/guides');
  const [role, setRole] = useState('');
  const [query, setQuery] = useState('');

  const list = guides.data || [];
  const roles = useMemo(() => [...new Set(list.map((g) => g.role).filter(Boolean))], [list]);
  const avgYears = useMemo(() => {
    const nums = list.map((g) => Number(g.years)).filter((n) => n > 0);
    return nums.length ? Math.round(nums.reduce((a, b) => a + b, 0) / nums.length) : 8;
  }, [list]);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    return list.filter((g) => {
      if (role && g.role !== role) return false;
      if (!q) return true;
      return [g.name, g.role, g.focus, g.langs].some((v) => String(v || '').toLowerCase().includes(q));
    });
  }, [list, role, query]);

  return (
    <>
      <PageHero
        eyebrow="OUR TEAM"
        title="Our Guides"
        text="The people who will walk beside you, read the weather, and share their Himalayan home."
        image="annapurna.jpg"
      >
        <div className="hero-mini-stats">
          <span><i className="fa-solid fa-users" /> <strong>{list.length || '12+'}</strong> Local Guides</span>
          <span><i className="fa-solid fa-award" /> <strong>{avgYears}+ yrs</strong> Avg. Experience</span>
          <span><i className="fa-solid fa-kit-medical" /> <strong>100%</strong> First-Aid Certified</span>
        </div>
      </PageHero>

      <section className="page-section gd-page-section">
        <div className="container">
          <SectionHeading
            eyebrow="MEET THE TEAM"
            title="Local knowledge. A familiar face."
          />

          {list.length > 0 && (
            <div className="gd-toolbar">
              {roles.length > 1 && (
                <div className="chip-row mb-0" role="group" aria-label="Filter by role">
                  <button
                    type="button"
                    className={`filter-chip ${!role ? 'on' : ''}`}
                    onClick={() => setRole('')}
                  >
                    All Team ({list.length})
                  </button>
                  {roles.map((r) => (
                    <button
                      type="button"
                      key={r}
                      className={`filter-chip ${role === r ? 'on' : ''}`}
                      onClick={() => setRole(r)}
                    >
                      <i className="fa-solid fa-compass" /> {r}
                    </button>
                  ))}
                </div>
              )}

              <div className="gd-search">
                <i className="fa-solid fa-magnifying-glass" aria-hidden="true" />
                <input
                  type="search"
                  className="form-control"
                  value={query}
                  onChange={(e) => setQuery(e.target.value)}
                  placeholder="Search by name, region or language…"
                  aria-label="Search guides"
                />
              </div>
            </div>
          )}

          {list.length > 0 && (
            <p className="gd-results-note" aria-live="polite">
              Showing <strong>{filtered.length}</strong> of {list.length} guides
            </p>
          )}

          <Async state={guides}>
            {() => (
              filtered.length > 0 ? (
                <div className="row g-4">
                  {filtered.map((g) => (
                    <div className="col-sm-6 col-lg-4" key={g.id}>
                      <GuideCard g={g} showAction />
                    </div>
                  ))}
                </div>
              ) : (
                <div className="empty-state">
                  <i className="fa-solid fa-user-slash" />
                  <h3>No guides match your filter</h3>
                  <p>Try clearing the role filter or searching for another region or language.</p>
                  <button
                    type="button"
                    className="btn btn-brand mt-2"
                    onClick={() => { setRole(''); setQuery(''); }}
                  >
                    Show all guides
                  </button>
                </div>
              )
            )}
          </Async>
        </div>
      </section>

      <section className="page-section gd-promise-section mountain-bg">
        <div className="container">
          <div className="gd-promise-layout">
            <div className="gd-promise-hero">
              <span className="gd-promise-eyebrow">Our Guarantee</span>
              <h2>Walk with people who know every ridge</h2>
              <p>
                A great trek isn’t just about the mountains — it’s about feeling safe, heard, and welcomed every step of the way.
              </p>
              <div className="gd-promise-actions">
                <Link to="/customize-trip" className="btn btn-gold">
                  Plan a trip with us <i className="fa-solid fa-arrow-right ms-1" />
                </Link>
                <a
                  href={waLink('Hi Jaunt Nepal, I would like to ask about booking a trek with one of your guides.')}
                  target="_blank"
                  rel="noreferrer"
                  className="btn btn-glass"
                >
                  <i className="fa-brands fa-whatsapp me-1" /> Chat on WhatsApp
                </a>
              </div>
            </div>

            <div className="gd-promise-grid">
              {PROMISES.map((item) => (
                <div className="card-panel gd-promise-card" key={item.title}>
                  <span className="gd-promise-icon">
                    <i className={`fa-solid ${item.icon}`} />
                  </span>
                  <h3>{item.title}</h3>
                  <p>{item.text}</p>
                </div>
              ))}
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
