import { useMemo, useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import TrekCard from './TrekCard.jsx';
import { Loading, ApiErrorBox } from './Status.jsx';

export const DURATIONS = [['', 'Any length'], ['1-5', '1–5 days'], ['6-10', '6–10 days'], ['11-15', '11–15 days'], ['16+', '16+ days']];
const SORTS = [['popular', 'Most popular'], ['price-asc', 'Price: low to high'], ['price-desc', 'Price: high to low'], ['days-asc', 'Shortest first'], ['days-desc', 'Longest first'], ['alt-desc', 'Highest altitude']];
const slugify = (v) => String(v || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
export const trekRegionSlug = (t) => t.trek_region?.slug || slugify(t.trek_region?.name || t.region);

/** Filter bar + trek grid shared by category pages and region pages. */
export default function TripListing({ trips, loading, error, reload, noun = 'trips', placeholder, showRegionChips = true, showCategoryChips = false, duration, onDuration }) {
  const [params, setParams] = useSearchParams();
  const [q, setQ] = useState('');
  const [level, setLevel] = useState('');
  const [sort, setSort] = useState('popular');
  const region = params.get('region') || '';
  const categoryFilter = params.get('category') || '';

  const setParam = (key, value) => {
    const next = new URLSearchParams(params);
    value ? next.set(key, value) : next.delete(key);
    setParams(next, { replace: true, preventScrollReset: true });
  };

  const all = trips || [];
  const regions = useMemo(() => {
    const map = new Map();
    all.forEach((t) => {
      const name = String(t.trek_region?.name || t.region || '').trim();
      const slug = trekRegionSlug(t);
      if (name && slug && !map.has(slug)) map.set(slug, { name, slug });
    });
    return [...map.values()];
  }, [all]);
  const cats = useMemo(() => {
    const map = new Map();
    all.forEach((t) => { if (t.category?.slug && !map.has(t.category.slug)) map.set(t.category.slug, t.category); });
    return [...map.values()];
  }, [all]);
  const levels = useMemo(() => [...new Set(all.map((t) => t.difficulty).filter(Boolean))], [all]);

  const shown = useMemo(() => {
    const term = q.trim().toLowerCase();
    const out = all.filter((t) =>
      (!region || trekRegionSlug(t) === region)
      && (!categoryFilter || t.category?.slug === categoryFilter)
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
  }, [all, q, region, categoryFilter, level, sort]);

  const active = [duration, q, region, categoryFilter, level].filter(Boolean).length;
  const clearAll = () => { setQ(''); setLevel(''); setSort('popular'); onDuration?.(''); setParams({}, { replace: true, preventScrollReset: true }); };
  const singular = noun.replace(/s$/, '');

  return (
    <>
      <div className="filter-bar">
        <label className="filter-search">
          <i className="fa-solid fa-magnifying-glass" />
          <input type="search" placeholder={placeholder || `Search ${noun}…`} value={q} onChange={(e) => setQ(e.target.value)} aria-label={`Search ${noun}`} />
        </label>
        <select className="form-select" value={duration || ''} onChange={(e) => onDuration?.(e.target.value)} aria-label="Duration">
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

      {showRegionChips && regions.length > 1 && (
        <div className="chip-row" role="group" aria-label="Region">
          <button type="button" className={'filter-chip' + (!region ? ' on' : '')} onClick={() => setParam('region', '')}>All regions</button>
          {regions.map((r) => (
            <button type="button" key={r.slug} className={'filter-chip' + (region === r.slug ? ' on' : '')} onClick={() => setParam('region', r.slug === region ? '' : r.slug)}>
              <i className="fa-solid fa-mountain" />{r.name}
            </button>
          ))}
        </div>
      )}
      {showCategoryChips && cats.length > 1 && (
        <div className="chip-row" role="group" aria-label="Category">
          <button type="button" className={'filter-chip' + (!categoryFilter ? ' on' : '')} onClick={() => setParam('category', '')}>All categories</button>
          {cats.map((c) => (
            <button type="button" key={c.slug} className={'filter-chip' + (categoryFilter === c.slug ? ' on' : '')} onClick={() => setParam('category', c.slug === categoryFilter ? '' : c.slug)}>
              <i className="fa-solid fa-layer-group" />{c.name}
            </button>
          ))}
        </div>
      )}

      <div className="result-line">
        <span><strong>{shown.length}</strong> {shown.length === 1 ? singular : noun} found</span>
        {active > 0 && <button type="button" className="td-link-btn" onClick={clearAll}><i className="fa-solid fa-rotate-left me-1" />Clear filters</button>}
      </div>

      {loading && !trips && <Loading text={`Loading ${noun}…`} />}
      {error && !trips && <ApiErrorBox error={error} onRetry={reload} />}

      {trips && (shown.length ? (
        <div className="row g-4">
          {shown.map((t) => <div className="col-sm-6 col-xl-4" key={t.slug}><TrekCard t={t} showSummary /></div>)}
        </div>
      ) : (
        <div className="empty-state">
          <i className="fa-solid fa-person-hiking" />
          <h3>No {noun} match those filters</h3>
          <p>Try a different search, or let us design a custom itinerary just for you.</p>
          <div className="d-flex flex-wrap justify-content-center gap-2">
            {active > 0 && <button type="button" className="btn btn-ghost" onClick={clearAll}>Clear filters</button>}
            <Link to="/customize-trip" className="btn btn-brand">Customize a trip</Link>
          </div>
        </div>
      ))}
    </>
  );
}
