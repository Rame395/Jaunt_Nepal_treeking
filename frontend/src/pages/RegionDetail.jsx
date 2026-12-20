import { Link, useParams, useSearchParams } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import RichText from '../components/RichText.jsx';
import TripListing, { DURATIONS } from '../components/TripListing.jsx';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import { imageSrc } from '../config.js';
import useApi from '../hooks/useApi.js';

export default function RegionDetail() {
  const { slug } = useParams();
  const [params, setParams] = useSearchParams();
  const raw = params.get('duration') || '';
  const duration = DURATIONS.some(([v]) => v === raw) ? raw : '';
  const res = useApi(slug ? `/regions/${encodeURIComponent(slug)}${duration ? `?duration=${encodeURIComponent(duration)}` : ''}` : null);
  const all = useApi('/regions');

  const region = res.data;
  const trips = region?.treks;
  const onDuration = (value) => {
    const next = new URLSearchParams(params);
    value ? next.set('duration', value) : next.delete('duration');
    setParams(next, { replace: true, preventScrollReset: true });
  };
  const others = (all.data || []).filter((r) => r.slug !== slug);
  const maxAlt = Math.max(0, ...(trips || []).map((t) => Number(t.altitude) || 0));

  if (res.loading && !region) return <div className="container page-section"><Loading text="Loading region…" /></div>;
  if (res.error && !region) return <div className="container page-section"><ApiErrorBox error={res.error} onRetry={res.reload} /></div>;

  return (
    <>
      <PageHero
        eyebrow="TREKKING REGION"
        title={`${region?.name || 'Region'} Region`}
        text={region?.description || 'Trails, villages and mountain views in this part of the Himalaya.'}
        bg={region?.image_url}
        crumbs={<><Link to="/">Home</Link><span>/</span><Link to="/trekking">Trekking</Link><span>/</span><span>{region?.name}</span></>}
      >
        <div className="hero-mini-stats">
          <span><strong>{trips?.length ?? '—'}</strong> treks</span>
          {maxAlt > 0 && <span><strong>{maxAlt.toLocaleString('en-US')} m</strong> highest point</span>}
          <span><strong>100%</strong> local guides</span>
        </div>
      </PageHero>

      <section className="page-section trek-list-page">
        <div className="container">
          <TripListing
            trips={trips} loading={res.loading} error={res.error} reload={res.reload}
            noun="treks" placeholder={`Search ${region?.name || ''} treks…`}
            showRegionChips={false} showCategoryChips duration={duration} onDuration={onDuration}
          />

          {region?.content && (
            <section className="region-guide" aria-labelledby="region-guide-title">
              <div className="region-guide-body">
                <h2 id="region-guide-title" className="mb-3">{region.name} region guide</h2>
                <RichText html={region.content} className="region-guide-content" />
              </div>
            </section>
          )}

          {others.length > 0 && (
            <div className="region-chips-section mt-5">
              <div className="section-heading"><div><span className="section-eyebrow">KEEP EXPLORING</span><h2>Other trekking regions</h2></div><Link className="section-more-link" to="/trekking">All treks <i className="fa-solid fa-arrow-right ms-1" /></Link></div>
              <div className="rel-grid">
                {others.map((r) => (
                  <Link className="rel-card" to={`/regions/${r.slug}`} key={r.slug}>
                    <img src={imageSrc(r)} alt="" loading="lazy" />
                    <span><em>{r.name} Region<small>{r.treks_count ?? 0} {r.treks_count === 1 ? 'trek' : 'treks'}</small></em><i className="fa-solid fa-arrow-right" aria-hidden="true" /></span>
                  </Link>
                ))}
              </div>
            </div>
          )}

          <div className="inline-cta">
            <div><h3>Want a private {region?.name} trek?</h3><p>Tell us your dates, fitness and budget — we’ll build an itinerary in 24 hours.</p></div>
            <Link to="/customize-trip" className="btn btn-gold">Plan a custom trek <i className="fa-solid fa-arrow-right ms-1" /></Link>
          </div>
        </div>
      </section>
    </>
  );
}
