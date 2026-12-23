import { Link, useParams, useSearchParams } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import RichText from '../components/RichText.jsx';
import TripListing, { DURATIONS } from '../components/TripListing.jsx';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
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
  const regions = all.data || [];
  const maxAlt = Math.max(0, ...(trips || []).map((trek) => Number(trek.altitude) || 0));
  const onDuration = (value) => {
    const next = new URLSearchParams(params);
    value ? next.set('duration', value) : next.delete('duration');
    setParams(next, { replace: true, preventScrollReset: true });
  };
  const regionPhotos = [
    ...(region?.image_url ? [{ src: region.image_url, alt: `${region.name} Region`, caption: `${region.name} Region` }] : []),
    ...(trips || [])
      .filter((trek) => trek.image_url)
      .map((trek) => ({ src: trek.image_url, alt: `${trek.name} trekking photo`, caption: trek.name })),
  ].filter((photo, index, photos) => photos.findIndex((item) => item.src === photo.src) === index);

  if (res.loading && !region) return <div className="container page-section"><Loading text="Loading region…" /></div>;
  if (res.error && !region) return <div className="container page-section"><ApiErrorBox error={res.error} onRetry={res.reload} /></div>;

  return (
    <div className="region-detail-page">
      <PageHero
        eyebrow="TREKKING REGION"
        title={`${region?.name || 'Region'} Region`}
        text={region?.description || (slug === 'everest'
          ? "Walk from green Sherpa valleys to the foot of the world's highest mountain."
          : 'Trails, villages and mountain views in this part of the Himalaya.')}
        bg={region?.image_url}
      >
        <div className="hero-mini-stats">
          <span><strong>{trips?.length ?? '—'}</strong> treks</span>
          {maxAlt > 0 && <span><strong>{maxAlt.toLocaleString('en-US')} m</strong> highest point</span>}
          <span><strong>100%</strong> local guides</span>
        </div>
      </PageHero>

      <section className="region-picker-section">
        <div className="container">
          <div className="region-picker-heading">
            <span className="section-eyebrow">NEPAL TREKKING</span>
            <h1>Pick a region</h1>
            <p>Each region has its own scenery, culture and character.</p>
          </div>
          {all.error && <ApiErrorBox error={all.error} onRetry={all.reload} />}
          <nav className="region-picker" aria-label="Pick a trekking region">
            {regions.map((item, index) => (
              <Link
                className={'region-picker-link' + (item.slug === slug ? ' is-active' : '')}
                to={`/regions/${item.slug}`}
                key={item.slug}
                aria-current={item.slug === slug ? 'page' : undefined}
              >
                <span className="region-picker-number">{String(index + 1).padStart(2, '0')}</span>
                <span className="region-picker-label">
                  {item.name}
                  <small>{item.treks_count ?? 0} {item.treks_count === 1 ? 'trek' : 'treks'}</small>
                </span>
              </Link>
            ))}
          </nav>
          {all.loading && !all.data && <Loading text="Loading regions…" />}
        </div>
      </section>

      <section className="region-overview-section">
        <div className="container">
          <article className="region-guide" aria-labelledby="region-guide-title">
            <div className="region-guide-body">
              <span className="region-guide-eyebrow">REGIONAL TRAIL GUIDE</span>
              <h2 id="region-guide-title">Complete {region?.name || 'Region'} Region Overview</h2>
              {region?.description && region?.content && <p className="region-guide-intro">{region.description}</p>}
              {(region?.content || region?.description)
                ? <RichText html={region.content || region.description} className="region-guide-content" />
                : <p className="region-guide-empty">An overview for this region has not been added yet.</p>}
            </div>
          </article>
        </div>
      </section>

      <section className="region-treks-section" aria-labelledby="region-treks-title">
        <div className="container">
          <div className="section-heading">
            <div>
              <span className="section-eyebrow">MUST-SEE TREKS</span>
              <h2 id="region-treks-title">Treks in the {region?.name || 'region'}</h2>
            </div>
            <Link className="section-more-link" to="/trekking">All treks <i className="fa-solid fa-arrow-right ms-1" /></Link>
          </div>
          <TripListing
            trips={trips} loading={res.loading} error={res.error} reload={res.reload}
            noun="treks" placeholder={`Search ${region?.name || ''} treks…`}
            showRegionChips={false} showCategoryChips duration={duration} onDuration={onDuration}
          />
        </div>
      </section>

      {regionPhotos.length > 0 && (
        <section className="region-photos-section" aria-labelledby="region-photos-title">
          <div className="container">
            <div className="section-heading">
              <div>
                <span className="section-eyebrow">PHOTOS</span>
                <h2 id="region-photos-title">{region?.name} in pictures</h2>
              </div>
            </div>
            <div className="region-photos-grid">
              {regionPhotos.map((photo) => (
                <figure className="region-photo" key={photo.src}>
                  <img src={photo.src} alt={photo.alt} loading="lazy" />
                  <figcaption>{photo.caption}</figcaption>
                </figure>
              ))}
            </div>
          </div>
        </section>
      )}

      <section className="region-cta-section">
        <div className="container">
          <div className="inline-cta">
            <div><h3>Want a private {region?.name} trek?</h3><p>Tell us your dates, fitness and budget — we’ll build an itinerary in 24 hours.</p></div>
            <Link to="/customize-trip" className="btn btn-gold">Plan a custom trek <i className="fa-solid fa-arrow-right ms-1" /></Link>
          </div>
        </div>
      </section>
    </div>
  );
}
