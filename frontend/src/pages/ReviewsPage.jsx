import { useMemo, useState } from 'react';
import { api } from '../api.js';
import useApi from '../hooks/useApi.js';
import useForm from '../components/useForm.js';
import { Loading } from '../components/Status.jsx';
import { CmsHero, SpHead, MiniCards, CtaBand } from '../components/CmsBlocks.jsx';

const PAGE_SIZE = 9;

function Stars({ value, size = '' }) {
  const rating = Math.min(5, Math.max(0, Math.round(Number(value) || 0)));
  return (
    <span className={`rvp-stars ${size}`} role="img" aria-label={`${rating} out of 5 stars`}>
      {Array.from({ length: 5 }, (_, i) => (
        <i key={i} className={`fa-${i < rating ? 'solid' : 'regular'} fa-star`} aria-hidden="true" />
      ))}
    </span>
  );
}

const initials = (name = '') => name.split(/\s+/).filter(Boolean).slice(0, 2).map((p) => p[0]).join('').toUpperCase() || '?';

const formatDate = (value) => {
  const d = value ? new Date(value) : null;
  return d && !Number.isNaN(d.getTime()) ? d.toLocaleDateString('en-GB', { month: 'short', year: 'numeric' }) : '';
};

function ReviewCard({ review }) {
  const [open, setOpen] = useState(false);
  const long = (review.text || '').length > 280;
  return (
    <article className="rvp-card">
      <div className="rvp-card-top">
        <Stars value={review.rating || 5} />
        {formatDate(review.created_at) && <span className="rvp-date">{formatDate(review.created_at)}</span>}
      </div>
      {review.trip && (
        <span className="rvp-trip"><i className="fa-solid fa-mountain" aria-hidden="true" /> {review.trip}</span>
      )}
      <blockquote className={long && !open ? 'is-clamped' : ''}>{review.text}</blockquote>
      {long && (
        <button type="button" className="rvp-more" onClick={() => setOpen((o) => !o)}>
          {open ? 'Show less' : 'Read more'}
        </button>
      )}
      <div className="rvp-reviewer">
        <span className="rvp-avatar" aria-hidden="true">{initials(review.name)}</span>
        <span>
          <strong>{review.name}</strong>
          <small>{review.country || 'Jaunt Nepal traveller'}</small>
        </span>
        <i className="fa-solid fa-quote-right rvp-mark" aria-hidden="true" />
      </div>
    </article>
  );
}

function StarPicker({ value, onChange }) {
  const [hover, setHover] = useState(0);
  const labels = ['', 'Poor', 'Fair', 'Good', 'Very good', 'Excellent'];
  const shown = hover || value;
  return (
    <div className="rvp-picker" role="radiogroup" aria-label="Your rating" onMouseLeave={() => setHover(0)}>
      {[1, 2, 3, 4, 5].map((n) => (
        <button
          key={n}
          type="button"
          role="radio"
          aria-checked={value === n}
          aria-label={`${n} star${n > 1 ? 's' : ''}`}
          className={n <= shown ? 'is-on' : ''}
          onMouseEnter={() => setHover(n)}
          onFocus={() => setHover(n)}
          onBlur={() => setHover(0)}
          onClick={() => onChange(n)}
        >
          <i className={`fa-${n <= shown ? 'solid' : 'regular'} fa-star`} aria-hidden="true" />
        </button>
      ))}
      <span className="rvp-picker-label">{labels[shown]}</span>
    </div>
  );
}

export default function ReviewsPage({ page, s }) {
  const reviewsRes = useApi('/testimonials');
  const treksRes = useApi('/treks');
  const reviews = useMemo(() => (Array.isArray(reviewsRes.data) ? reviewsRes.data : []), [reviewsRes.data]);
  const trekNames = Array.isArray(treksRes.data) ? treksRes.data.map((t) => t.name) : [];

  const [stars, setStars] = useState(0); // 0 = all
  const [trip, setTrip] = useState('');
  const [sort, setSort] = useState('newest');
  const [visible, setVisible] = useState(PAGE_SIZE);

  const stats = useMemo(() => {
    const counts = [0, 0, 0, 0, 0, 0];
    reviews.forEach((r) => { counts[Math.min(5, Math.max(1, Math.round(Number(r.rating) || 5)))] += 1; });
    const total = reviews.length;
    const average = total ? reviews.reduce((sum, r) => sum + (Number(r.rating) || 5), 0) / total : 0;
    const countries = new Set(reviews.map((r) => (r.country || '').trim().toLowerCase()).filter(Boolean)).size;
    return { counts, total, average, countries };
  }, [reviews]);

  const trips = useMemo(
    () => [...new Set(reviews.map((r) => (r.trip || '').trim()).filter(Boolean))].sort(),
    [reviews],
  );

  const filtered = useMemo(() => {
    const list = reviews.filter((r) => (!stars || Math.round(Number(r.rating) || 5) === stars) && (!trip || r.trip === trip));
    const byDate = (a, b) => new Date(b.created_at || 0) - new Date(a.created_at || 0);
    if (sort === 'highest') return [...list].sort((a, b) => (b.rating || 0) - (a.rating || 0) || byDate(a, b));
    if (sort === 'lowest') return [...list].sort((a, b) => (a.rating || 0) - (b.rating || 0) || byDate(a, b));
    return [...list].sort(byDate);
  }, [reviews, stars, trip, sort]);

  const f = useForm(
    { name: '', email: '', country: '', trip: '', rating: 5, text: '' },
    (values) => api('/reviews', { method: 'POST', body: values }),
    { scrollTop: false },
  );

  const pickFilter = (fn) => { fn(); setVisible(PAGE_SIZE); };
  const tripOptions = [...new Set([...trekNames, ...trips])];

  return (
    <>
      <CmsHero page={page} />

      {/* ---- Summary ---- */}
      <section className="sp-section sp-section-tint">
        <div className="container">
          <div className="rvp-summary">
            <div className="rvp-score">
              <strong>{stats.total ? stats.average.toFixed(1) : '–'}</strong>
              <Stars value={stats.average} size="is-lg" />
              <span>Based on {stats.total} {stats.total === 1 ? 'review' : 'reviews'}</span>
              {stats.countries > 0 && <span className="rvp-score-sub">from travellers in {stats.countries} {stats.countries === 1 ? 'country' : 'countries'}</span>}
            </div>

            <div className="rvp-bars" aria-label="Rating breakdown">
              {[5, 4, 3, 2, 1].map((n) => {
                const count = stats.counts[n];
                const pct = stats.total ? Math.round((count / stats.total) * 100) : 0;
                return (
                  <button
                    type="button"
                    key={n}
                    className={`rvp-bar${stars === n ? ' is-active' : ''}`}
                    onClick={() => pickFilter(() => setStars(stars === n ? 0 : n))}
                    aria-pressed={stars === n}
                    disabled={!count}
                  >
                    <span className="rvp-bar-label">{n} <i className="fa-solid fa-star" aria-hidden="true" /></span>
                    <span className="rvp-bar-track"><span style={{ width: `${pct}%` }} /></span>
                    <span className="rvp-bar-count">{count}</span>
                  </button>
                );
              })}
            </div>

            <div className="rvp-intro">
              <SpHead kicker={s.summary_kicker} heading={s.summary_heading} lead={s.summary_text} />
              <a href="#write-review" className="sp-btn-dark">
                <i className="fa-solid fa-pen" aria-hidden="true" /> Write a review
              </a>
            </div>
          </div>

          {!!s.trust_points?.length && <div className="mt-4"><MiniCards items={s.trust_points} /></div>}
        </div>
      </section>

      {/* ---- Review wall ---- */}
      <section className="sp-section">
        <div className="container">
          <div className="rvp-toolbar">
            <h2>{s.list_heading || 'All reviews'} <span>({filtered.length})</span></h2>
            <div className="rvp-filters">
              <div className="rvp-chips" role="group" aria-label="Filter by rating">
                {[0, 5, 4, 3].map((n) => (
                  <button
                    type="button"
                    key={n}
                    className={stars === n ? 'is-active' : ''}
                    onClick={() => pickFilter(() => setStars(n))}
                    aria-pressed={stars === n}
                  >
                    {n ? <>{n} <i className="fa-solid fa-star" aria-hidden="true" /></> : 'All'}
                  </button>
                ))}
              </div>
              {trips.length > 1 && (
                <select className="form-select form-select-sm" value={trip} onChange={(e) => pickFilter(() => setTrip(e.target.value))} aria-label="Filter by trip">
                  <option value="">All trips</option>
                  {trips.map((t) => <option key={t} value={t}>{t}</option>)}
                </select>
              )}
              <select className="form-select form-select-sm" value={sort} onChange={(e) => setSort(e.target.value)} aria-label="Sort reviews">
                <option value="newest">Newest first</option>
                <option value="highest">Highest rated</option>
                <option value="lowest">Lowest rated</option>
              </select>
            </div>
          </div>

          {reviewsRes.loading && !reviewsRes.data ? (
            <Loading text="Loading reviews…" />
          ) : filtered.length ? (
            <>
              <div className="rvp-grid">
                {filtered.slice(0, visible).map((review) => <ReviewCard key={review.id || review.name} review={review} />)}
              </div>
              {visible < filtered.length && (
                <div className="text-center mt-4">
                  <button type="button" className="sp-btn-outline" onClick={() => setVisible((v) => v + PAGE_SIZE)}>
                    Show more reviews ({filtered.length - visible} left)
                  </button>
                </div>
              )}
            </>
          ) : (
            <div className="rvp-empty">
              <i className="fa-regular fa-comment-dots" aria-hidden="true" />
              <p>{reviews.length ? 'No reviews match these filters yet.' : 'No reviews yet — be the first to share your trip!'}</p>
              {(stars || trip) && (
                <button type="button" className="sp-btn-outline" onClick={() => pickFilter(() => { setStars(0); setTrip(''); })}>Clear filters</button>
              )}
            </div>
          )}
        </div>
      </section>

      {/* ---- Write a review ---- */}
      <section className="sp-section sp-section-tint" id="write-review">
        <div className="container">
          <div className="rvp-form-wrap">
            <div className="rvp-form-intro">
              <SpHead kicker={s.form_kicker} heading={s.form_heading} lead={s.form_text} />
              <ul className="sp-resp-list">
                <li><i className="fa-solid fa-check" aria-hidden="true" /><span>Takes about two minutes</span></li>
                <li><i className="fa-solid fa-check" aria-hidden="true" /><span>Your email is never shown publicly</span></li>
                <li><i className="fa-solid fa-check" aria-hidden="true" /><span>Published after a quick check by our team</span></li>
              </ul>
            </div>

            <div className="rvp-form-card">
              {f.sent ? (
                <div className="rvp-thanks">
                  <span className="sp-icon-badge is-gold"><i className="fa-solid fa-heart" aria-hidden="true" /></span>
                  <h3>{s.thanks_heading || 'Thank you for your review!'}</h3>
                  <p>{s.thanks_text || 'It will appear on this page once our team has checked it.'}</p>
                  <button type="button" className="sp-btn-outline" onClick={f.reset}>Write another review</button>
                </div>
              ) : (
                <form onSubmit={f.submit} className="row g-3" noValidate>
                  {f.banner && <div className="col-12">{f.banner}</div>}
                  <div className="col-12">
                    <label className="form-label fw-semibold">Your rating</label>
                    <StarPicker value={Number(f.v.rating)} onChange={(n) => f.set('rating', n)} />
                    {f.err('rating')}
                  </div>
                  <div className="col-md-6">
                    <label className="form-label" htmlFor="rv-name">Your name *</label>
                    <input id="rv-name" className="form-control" required maxLength={255} {...f.bind('name')} />
                    {f.err('name')}
                  </div>
                  <div className="col-md-6">
                    <label className="form-label" htmlFor="rv-email">Email * <small className="text-secondary">(not published)</small></label>
                    <input id="rv-email" type="email" className="form-control" required maxLength={255} {...f.bind('email')} />
                    {f.err('email')}
                  </div>
                  <div className="col-md-6">
                    <label className="form-label" htmlFor="rv-country">Country</label>
                    <input id="rv-country" className="form-control" maxLength={100} placeholder="e.g. Australia" {...f.bind('country')} />
                    {f.err('country')}
                  </div>
                  <div className="col-md-6">
                    <label className="form-label" htmlFor="rv-trip">Trip you took</label>
                    <input id="rv-trip" className="form-control" list="rv-trip-options" maxLength={255} placeholder="e.g. Everest Base Camp Trek" {...f.bind('trip')} />
                    <datalist id="rv-trip-options">
                      {tripOptions.map((t) => <option key={t} value={t} />)}
                    </datalist>
                    {f.err('trip')}
                  </div>
                  <div className="col-12">
                    <label className="form-label" htmlFor="rv-text">Your review *</label>
                    <textarea id="rv-text" className="form-control" rows={5} required minLength={20} maxLength={2000} placeholder="What made the trip special? How were the guides, the pacing, the lodges?" {...f.bind('text')} />
                    <div className="form-text text-end">{f.v.text.length} / 2000</div>
                    {f.err('text')}
                  </div>
                  <div className="col-12">
                    <button type="submit" className="sp-btn-dark" disabled={f.busy}>
                      {f.busy ? <><span className="spinner-border spinner-border-sm" aria-hidden="true" /> Sending…</> : <><i className="fa-solid fa-paper-plane" aria-hidden="true" /> Submit review</>}
                    </button>
                  </div>
                </form>
              )}
            </div>
          </div>
        </div>
      </section>

      <section className="sp-section">
        <div className="container">
          <CtaBand
            kicker={s.cta_kicker}
            heading={s.cta_heading}
            text={s.cta_text}
            actions={[
              { to: '/trekking', label: 'Explore Treks', icon: 'fa-solid fa-arrow-right', primary: true },
              { to: '/customize-trip', label: 'Plan a Custom Trip' },
            ]}
          />
        </div>
      </section>
    </>
  );
}
