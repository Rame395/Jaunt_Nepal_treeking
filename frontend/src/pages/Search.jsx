import { useEffect, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';

const ICONS = { treks: 'fa-mountain', regions: 'fa-map-location-dot', categories: 'fa-layer-group', tours: 'fa-map', activities: 'fa-person-hiking', destinations: 'fa-earth-asia', posts: 'fa-newspaper' };

export default function Search() {
  const [params, setParams] = useSearchParams();
  const q = (params.get('q') || '').trim();
  const [draft, setDraft] = useState(q);
  useEffect(() => setDraft(q), [q]);
  const res = useApi(q.length >= 2 ? `/search?q=${encodeURIComponent(q)}&limit=12` : null);

  return (
    <>
      <PageHero eyebrow="SEARCH" title={q ? `Results for “${q}”` : 'Search Jaunt Nepal'} text="Treks, regions, categories, tours, activities and stories — all in one place.">
        <form className="search-page-form" onSubmit={(e) => { e.preventDefault(); setParams(draft.trim() ? { q: draft.trim() } : {}); }}>
          <input type="search" value={draft} onChange={(e) => setDraft(e.target.value)} placeholder="Try “Everest”, “Annapurna”, “rafting”…" aria-label="Search" />
          <button className="btn btn-gold" type="submit">Search</button>
        </form>
      </PageHero>
      <section className="page-section">
        <div className="container">
          {q.length < 2 && <div className="empty-state"><i className="fa-solid fa-magnifying-glass" /><h3>Type at least two letters</h3><p>Search for a trek, a region or anything else on the website.</p></div>}
          {res.loading && !res.data && <Loading text="Searching…" />}
          {res.error && !res.data && <ApiErrorBox error={res.error} onRetry={res.reload} />}
          {res.data && res.data.total === 0 && (
            <div className="empty-state"><i className="fa-solid fa-person-hiking" /><h3>Nothing found for “{q}”</h3><p>Try a shorter word, or let us design a trip for you.</p>
              <div className="d-flex flex-wrap justify-content-center gap-2"><Link to="/trekking" className="btn btn-ghost">Browse all treks</Link><Link to="/customize-trip" className="btn btn-brand">Customize a trip</Link></div></div>
          )}
          <div className="sr-grid">
            {res.data?.groups?.map((group) => (
              <div className="sr-page-group" key={group.key}>
                <h2>{group.label}</h2>
                <div className="sr-page-list">
                  {group.items.map((item) => (
                    <Link key={item.url + item.title} to={item.url} className="sr-item">
                      <span className="sr-thumb">{item.image ? <img src={item.image} alt="" loading="lazy" /> : <i className={`fa-solid ${ICONS[group.key] || 'fa-circle'}`} aria-hidden="true" />}</span>
                      <span className="sr-text"><strong>{item.title}</strong><span>{item.meta}</span></span>
                    </Link>
                  ))}
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>
    </>
  );
}
