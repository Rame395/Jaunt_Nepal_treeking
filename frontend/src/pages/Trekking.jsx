import { useEffect, useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import RichText from '../components/RichText.jsx';
import TrekCard from '../components/TrekCard.jsx';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';

const DESTINATIONS = ['', 'nepal', 'bhutan', 'tibet'];
const ACTIVITIES = ['', 'trekking', 'tour', 'hiking', 'safari'];
const DURATIONS = [['', 'Any length'], ['1-5', '1–5 days'], ['6-10', '6–10 days'], ['11-15', '11–15 days'], ['16+', '16+ days']];
const SORTS = [['popular', 'Most popular'], ['price-asc', 'Price: low to high'], ['price-desc', 'Price: high to low'], ['days-asc', 'Shortest first'], ['days-desc', 'Longest first'], ['alt-desc', 'Highest altitude']];
const clean = (value, allowed) => (allowed.includes(value) ? value : '');
const slugify = (value) => String(value || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
const trekRegionSlug = (trek) => trek.trek_region?.slug || slugify(trek.trek_region?.name || trek.region);

export default function Trekking() {
  const [params, setParams] = useSearchParams();
  const destination = clean(params.get('destination') ?? '', DESTINATIONS);
  const activity = clean(params.get('activity') ?? '', ACTIVITIES);
  const duration = clean(params.get('duration') ?? '', DURATIONS.map(([v]) => v));

  // Server-side filters stay in the URL (GET /api/treks?destination=nepal&duration=6-10)
  const filters = new URLSearchParams();
  if (destination) filters.set('destination', destination);
  if (activity) filters.set('activity', activity);
  if (duration) filters.set('duration', duration);
  const query = filters.toString();
  const treks = useApi('/treks' + (query ? `?${query}` : ''));

  // Instant client-side refinements
  const [q, setQ] = useState(params.get('q') || '');
  const region = params.get('region') || '';
  const [level, setLevel] = useState('');
  const [sort, setSort] = useState('popular');

  useEffect(() => {
    setQ(params.get('q') || '');
  }, [params]);

  const setParam = (key, value) => {
    const next = new URLSearchParams(params);
    value ? next.set(key, value) : next.delete(key);
    setParams(next, { replace: true });
  };

  const all = treks.data || [];
  const regions = useMemo(() => {
    const regionMap = new Map();
    all.forEach((trek) => {
      const name = String(trek.trek_region?.name || trek.region || '').trim();
      const slug = trekRegionSlug(trek);
      if (name && slug && !regionMap.has(slug)) regionMap.set(slug, { name, slug });
    });
    return [...regionMap.values()];
  }, [all]);
  const levels = useMemo(() => [...new Set(all.map((t) => t.difficulty).filter(Boolean))], [all]);
  const selectedRegionName = regions.find((item) => item.slug === region)?.name || region;
  const regionContent = useApi(region ? `/regions/${encodeURIComponent(region)}` : null);

  const shown = useMemo(() => {
    const term = q.trim().toLowerCase();
    const out = all.filter((t) =>
      (!region || trekRegionSlug(t) === region)
      && (!level || t.difficulty === level)
      && (!term || [t.name, t.region, t.summary].join(' ').toLowerCase().includes(term)));
    const by = {
      'price-asc': (a, b) => a.price - b.price,
      'price-desc': (a, b) => b.price - a.price,
      'days-asc': (a, b) => a.days - b.days,
      'days-desc': (a, b) => b.days - a.days,
      'alt-desc': (a, b) => (b.altitude || 0) - (a.altitude || 0),
    }[sort];
    return by ? [...out].sort(by) : out;
  }, [all, q, region, level, sort]);

  const active = [destination, activity, duration, q, region, level].filter(Boolean).length;
  const clearAll = () => { setQ(''); setLevel(''); setSort('popular'); setParams({}, { replace: true }); };
  const selectedRegionTrekCount = region ? all.filter((trek) => trekRegionSlug(trek) === region).length : 0;

  return (
    <>
      <PageHero eyebrow="TREKKING ADVENTURES" title="Find your trek" text="From short valley walks to high Himalayan passes — filter by region, length and difficulty.">
        <div className="hero-mini-stats">
          <span><strong>{all.length || '—'}</strong> treks</span>
          <span><strong>{regions.length || '—'}</strong> regions</span>
          <span><strong>100%</strong> local guides</span>
        </div>
      </PageHero>

      <section className="page-section trek-list-page">
        <div className="container">
          <div className="filter-bar">
            <label className="filter-search">
              <i className="fa-solid fa-magnifying-glass" />
              <input
                type="search"
                placeholder="Search treks, e.g. Everest, Mardi…"
                value={q}
                onChange={(e) => {
                  const value = e.target.value;
                  setQ(value);
                  setParam('q', value);
                }}
                aria-label="Search treks"
              />
            </label>
            <select className="form-select" value={duration} onChange={(e) => setParam('duration', e.target.value)} aria-label="Duration">
              {DURATIONS.map(([v, l]) => <option key={v} value={v}>{l}</option>)}
            </select>
            <select className="form-select" value={level} onChange={(e) => setLevel(e.target.value)} aria-label="Difficulty">
              <option value="">Any difficulty</option>
              {levels.map((l) => <option key={l} value={l}>{l}</option>)}
            </select>
            <select className="form-select" value={sort} onChange={(e) => setSort(e.target.value)} aria-label="Sort by">
              {SORTS.map(([v, l]) => <option key={v} value={v}>{l}</option>)}
            </select>
          </div>

          {regions.length > 1 && (
            <div className="chip-row" role="group" aria-label="Region">
              <button type="button" className={'filter-chip' + (!region ? ' on' : '')} onClick={() => setParam('region', '')}>All regions</button>
              {regions.map((item) => (
                <button type="button" key={item.slug} className={'filter-chip' + (region === item.slug ? ' on' : '')} onClick={() => setParam('region', item.slug === region ? '' : item.slug)}>
                  <i className="fa-solid fa-mountain" />{item.name}
                </button>
              ))}
            </div>
          )}

          <div className="result-line">
            <span><strong>{shown.length}</strong> {shown.length === 1 ? 'trek' : 'treks'} found</span>
            {active > 0 && <button type="button" className="td-link-btn" onClick={clearAll}><i className="fa-solid fa-rotate-left me-1" />Clear filters</button>}
          </div>

          {treks.loading && !treks.data && <Loading text="Loading treks…" />}
          {treks.error && !treks.data && <ApiErrorBox error={treks.error} onRetry={treks.reload} />}

          {treks.data && (shown.length ? (
            <div className="row g-4">
              {shown.map((t) => (
                <div className="col-sm-6 col-xl-4" key={t.slug} id={`region-${trekRegionSlug(t)}`}>
                  <TrekCard t={t} showSummary />
                </div>
              ))}
            </div>
          ) : (
            <div className="empty-state">
              <i className="fa-solid fa-person-hiking" />
              <h3>No treks match those filters</h3>
              <p>Try a different search, or let us design a trek just for you.</p>
              <div className="d-flex flex-wrap justify-content-center gap-2">
                <button type="button" className="btn btn-ghost" onClick={clearAll}>Clear filters</button>
                <Link to="/customize-trip" className="btn btn-brand">Customize a trip</Link>
              </div>
            </div>
          ))}

          {region && (
            <section className="region-guide" aria-labelledby="region-guide-title" aria-busy={regionContent.loading}>
              <header
                className={'region-guide-header' + (regionContent.data?.image_url ? ' has-background' : '')}
                style={regionContent.data?.image_url ? {
                  backgroundImage: `linear-gradient(90deg, rgb(8 29 53 / 88%), rgb(8 29 53 / 50%) 64%, rgb(8 29 53 / 20%)), url("${regionContent.data.image_url}")`,
                } : undefined}
              >
                <div className="region-guide-header-inner">
                  <span className="region-guide-eyebrow"><i className="fa-solid fa-compass me-2" />DESTINATION GUIDE</span>
                  <h2 id="region-guide-title">{regionContent.data?.name || selectedRegionName} Region</h2>
                  {regionContent.data?.description && <p className="region-guide-intro">{regionContent.data.description}</p>}
                  <span className="region-guide-count">
                    <i className="fa-solid fa-route me-2" />
                    {selectedRegionTrekCount} {selectedRegionTrekCount === 1 ? 'trek' : 'treks'} in this region
                  </span>
                </div>
              </header>
              <div className="region-guide-body">
                {regionContent.loading && <Loading text="Loading region guide…" />}
                {regionContent.error && <ApiErrorBox error={regionContent.error} onRetry={regionContent.reload} />}
                {regionContent.data && (
                  regionContent.data.content
                    ? <RichText html={regionContent.data.content} className="region-guide-content" />
                    : <p className="region-guide-empty">A detailed guide for this region is coming soon.</p>
                )}
              </div>
            </section>
          )}

          <div className="inline-cta">
            <div>
              <h3>Can’t find the perfect trek?</h3>
              <p>Tell us your dates, fitness and budget — we’ll build a private itinerary in 24 hours.</p>
            </div>
            <Link to="/customize-trip" className="btn btn-gold">Plan a custom trek <i className="fa-solid fa-arrow-right ms-1" /></Link>
          </div>
        </div>
      </section>
    </>
  );
}
