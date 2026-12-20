import { useMemo } from 'react';
import { Link, useParams, useSearchParams } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import RichText from '../components/RichText.jsx';
import TripListing, { DURATIONS, trekRegionSlug } from '../components/TripListing.jsx';
import { imageSrc } from '../config.js';
import useApi from '../hooks/useApi.js';

export default function CategoryDetail() {
  const { slug } = useParams();
  const [params, setParams] = useSearchParams();
  const raw = params.get('duration') || '';
  const duration = DURATIONS.some(([v]) => v === raw) ? raw : '';
  const res = useApi(slug ? `/categories/${encodeURIComponent(slug)}${duration ? `?duration=${encodeURIComponent(duration)}` : ''}` : null);
  const regionsRes = useApi('/regions');

  const category = res.data?.category;
  const trips = res.data?.treks;
  const onDuration = (value) => {
    const next = new URLSearchParams(params);
    value ? next.set('duration', value) : next.delete('duration');
    setParams(next, { replace: true, preventScrollReset: true });
  };

  // Regions that have trips in this category -> each one links to its own region page.
  const regions = useMemo(() => {
    const seen = new Map();
    (trips || []).forEach((t) => {
      const s = trekRegionSlug(t);
      if (!s) return;
      const entry = seen.get(s) || { slug: s, name: t.trek_region?.name || t.region, count: 0 };
      entry.count += 1;
      seen.set(s, entry);
    });
    const info = new Map((regionsRes.data || []).map((r) => [r.slug, r]));
    return [...seen.values()].map((r) => ({ ...r, image_url: info.get(r.slug)?.image_url, name: info.get(r.slug)?.name || r.name }));
  }, [trips, regionsRes.data]);

  return (
    <>
      <PageHero
        eyebrow={category?.eyebrow || 'EXPLORE BY CATEGORY'}
        title={category?.name || 'Adventure Category'}
        text={category?.description || 'Explore curated Himalayan trips, routes, and tailor-made itineraries.'}
        bg={category?.image_url}
        setTitle={false}
        crumbs={<><Link to="/">Home</Link><span>/</span><span>Categories</span></>}
      >
        <div className="hero-mini-stats">
          <span><strong>{trips?.length ?? '—'}</strong> trips</span>
          <span><strong>{regions.length || '—'}</strong> regions</span>
          <span><strong>100%</strong> local guides</span>
        </div>
      </PageHero>

      <section className="page-section trek-list-page">
        <div className="container">
          {regions.length > 0 && (
            <div className="region-chips-section">
              <div className="section-heading"><div><span className="section-eyebrow">REGIONS</span><h2>Explore {category?.name} by region</h2></div></div>
              <div className="rel-grid">
                {regions.map((r) => (
                  <Link className="rel-card" to={`/regions/${r.slug}`} key={r.slug}>
                    <img src={imageSrc(r)} alt="" loading="lazy" />
                    <span><em>{r.name} Region<small>{r.count} {r.count === 1 ? 'trip' : 'trips'}</small></em><i className="fa-solid fa-arrow-right" aria-hidden="true" /></span>
                  </Link>
                ))}
              </div>
            </div>
          )}

          <TripListing
            trips={trips} loading={res.loading} error={res.error} reload={res.reload}
            noun="trips" placeholder={`Search ${category?.name ? category.name.toLowerCase() : 'trips'}…`}
            duration={duration} onDuration={onDuration}
          />

          {category?.content && (
            <section className="region-guide" aria-labelledby="category-guide-title">
              <div className="region-guide-body">
                <h2 id="category-guide-title" className="mb-3">About {category.name}</h2>
                <RichText html={category.content} className="region-guide-content" />
              </div>
            </section>
          )}

          <div className="inline-cta">
            <div><h3>Can’t find the perfect trip?</h3><p>Tell us your dates, fitness and budget — we’ll build a private itinerary in 24 hours.</p></div>
            <Link to="/customize-trip" className="btn btn-gold">Plan a custom trip <i className="fa-solid fa-arrow-right ms-1" /></Link>
          </div>
        </div>
      </section>
    </>
  );
}
