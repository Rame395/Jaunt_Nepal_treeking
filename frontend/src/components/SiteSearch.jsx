import { useEffect, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { api } from '../api.js';

const ICONS = { treks: 'fa-mountain', regions: 'fa-map-location-dot', categories: 'fa-layer-group', tours: 'fa-map', activities: 'fa-person-hiking', destinations: 'fa-earth-asia', posts: 'fa-newspaper' };

/** Site-wide search box with live suggestions (treks, regions, categories, tours, activities, blog…). */
export default function SiteSearch({ onDone }) {
  const [term, setTerm] = useState('');
  const [result, setResult] = useState(null);
  const [loading, setLoading] = useState(false);
  const [focus, setFocus] = useState(-1);
  const navigate = useNavigate();
  const box = useRef(null);
  const query = term.trim();

  useEffect(() => {
    if (query.length < 2) { setResult(null); setLoading(false); return undefined; }
    const ctrl = new AbortController();
    setLoading(true);
    const timer = setTimeout(() => {
      api(`/search?q=${encodeURIComponent(query)}&limit=4`, { signal: ctrl.signal })
        .then((data) => { setResult(data); setLoading(false); setFocus(-1); })
        .catch((e) => { if (e.name !== 'AbortError') { setResult({ total: 0, groups: [] }); setLoading(false); } });
    }, 220);
    return () => { clearTimeout(timer); ctrl.abort(); };
  }, [query]);

  const flat = (result?.groups || []).flatMap((g) => g.items);

  const submit = (e) => {
    e.preventDefault();
    if (focus >= 0 && flat[focus]) { navigate(flat[focus].url); onDone?.(); return; }
    if (query) navigate(`/search?q=${encodeURIComponent(query)}`);
    onDone?.();
  };

  const onKey = (e) => {
    if (e.key === 'ArrowDown') { e.preventDefault(); setFocus((f) => Math.min(flat.length - 1, f + 1)); }
    if (e.key === 'ArrowUp') { e.preventDefault(); setFocus((f) => Math.max(-1, f - 1)); }
  };

  let index = -1;
  return (
    <div className="site-search" ref={box}>
      <form className="nav-search-form" role="search" onSubmit={submit}>
        <i className="fa-solid fa-magnifying-glass" aria-hidden="true" />
        <input
          type="search" value={term} onChange={(e) => setTerm(e.target.value)} onKeyDown={onKey} autoFocus
          placeholder="Search treks, regions, tours, blog…" aria-label="Search the website" autoComplete="off"
        />
        <button type="button" className="nav-search-close" onClick={onDone} aria-label="Close search"><i className="fa-solid fa-xmark" aria-hidden="true" /></button>
      </form>

      {query.length >= 2 && (
        <div className="site-search-panel" role="listbox">
          {loading && !result && <div className="sr-loading">Searching…</div>}
          {result && result.total === 0 && <div className="sr-empty">No results for “{query}”. Try another word, or <Link to="/customize-trip" onClick={onDone}>plan a custom trip</Link>.</div>}
          {result?.groups?.map((group) => (
            <div key={group.key}>
              <div className="sr-group-title">{group.label}</div>
              {group.items.map((item) => {
                index += 1;
                return (
                  <Link key={item.url + item.title} to={item.url} className={'sr-item' + (index === focus ? ' is-focus' : '')} onClick={onDone}>
                    <span className="sr-thumb">{item.image ? <img src={item.image} alt="" loading="lazy" /> : <i className={`fa-solid ${ICONS[group.key] || 'fa-circle'}`} aria-hidden="true" />}</span>
                    <span className="sr-text"><strong>{item.title}</strong><span>{item.meta}</span></span>
                  </Link>
                );
              })}
            </div>
          ))}
          {result?.total > 0 && (
            <Link to={`/search?q=${encodeURIComponent(query)}`} className="sr-all" onClick={onDone}>
              See all results <i className="fa-solid fa-arrow-right" aria-hidden="true" />
            </Link>
          )}
        </div>
      )}
    </div>
  );
}
