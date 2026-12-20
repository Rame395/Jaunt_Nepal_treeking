import { useEffect, useMemo, useRef, useState } from 'react';
import { Link, Navigate, useParams } from 'react-router-dom';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Navigation, A11y } from 'swiper/modules';
import DOMPurify from 'dompurify';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import TrekCard from '../components/TrekCard.jsx';
import useApi from '../hooks/useApi.js';
import useForm from '../components/useForm.js';
import { api } from '../api.js';
import { useAuth } from '../context/AuthContext.jsx';
import { money } from '../config.js';
import { SITE, imageSrc, img, telLink, waLink } from '../config.js';
import { tomorrow } from '../utils.js';
import { usePageSeo } from '../context/SiteSettingsContext.jsx';

/* ------------------------------------------------------------------
   Helpers — the API may send plain strings or richer objects, so every
   optional field has a sensible fallback and the page never breaks.
   ------------------------------------------------------------------ */
const TABS = [
  ['introduction', 'Intro', 'fa-circle-info'],
  ['overview', 'Overview', 'fa-compass'],
  ['highlights', 'Highlights', 'fa-star'],
  ['why-choose', 'Why choose', 'fa-thumbs-up'],
  ['itinerary', 'Itinerary', 'fa-route'],
  ['map', 'Route map', 'fa-map-location-dot'],
  ['elevation', 'Elevation', 'fa-chart-line'],
  ['difficulty', 'Difficulty', 'fa-person-hiking'],
  ['best-time', 'Best time', 'fa-sun'],
  ['cost', 'Cost', 'fa-money-bill-wave'],
  ['accommodation', 'Stay', 'fa-bed'],
  ['meals', 'Meals', 'fa-utensils'],
  ['transportation', 'Transport', 'fa-van-shuttle'],
  ['permits', 'Permits', 'fa-file-shield'],
  ['gear', 'Packing', 'fa-suitcase-rolling'],
  ['altitude', 'Altitude safety', 'fa-heart-pulse'],
  ['safety', 'Safety', 'fa-shield-halved'],
  ['faqs', 'FAQs', 'fa-circle-question'],
  ['reviews', 'Reviews', 'fa-star'],
  ['gallery', 'Gallery', 'fa-images'],
];

/** "Day 3: Namche Bazaar (3,440 m) - Acclimatisation hike" → { title, text } */
function parseDay(item, i) {
  if (item && typeof item === 'object') {
    return {
      day: item.day ?? i + 1,
      title: item.title || item.name || `Day ${i + 1}`,
      text: item.description || item.text || '',
      altitude: item.altitude || item.elevation,
      duration: item.duration || item.hours,
      meals: item.meals,
      stay: item.accommodation || item.stay,
    };
  }
  const raw = String(item || '').replace(/^\s*day\s*\d+\s*[:.\-–]\s*/i, '');
  const m = raw.match(/^(.{6,90}?)(?:\s[-–—]\s|:\s|\.\s)(.+)$/);
  return { day: i + 1, title: m ? m[1] : raw, text: m ? m[2] : '' };
}

const list = (v) => (Array.isArray(v) ? v.filter(Boolean) : typeof v === 'string' && v.trim() ? v.split(/\r?\n|;/).map((s) => s.trim()).filter(Boolean) : []);
const text = (v) => typeof v === 'string' || typeof v === 'number' ? String(v).trim() : '';
const textList = (v) => list(v).map(text).filter(Boolean);
const meters = (n) => (n ? `${Number(n).toLocaleString('en-US')} m` : '—');
const mediaUrl = (value) => {
  const src = typeof value === 'string' ? value.trim() : '';
  if (!src) return '';
  if (/^https?:\/\//i.test(src) || src.startsWith('/')) return src;
  return img(src);
};

function availableTabIds(trek) {
  if (!trek) return TABS.map(([id]) => id);
  const details = trek.details && typeof trek.details === 'object' && !Array.isArray(trek.details) ? trek.details : {};
  const includes = textList(trek.includes);
  const days = (Array.isArray(trek.itinerary) ? trek.itinerary : []).map(parseDay);
  const gallery = [...list(trek.gallery), ...list(details.gallery)];
  const faqs = (Array.isArray(details.faqs) ? details.faqs : []).filter((faq) => text(faq?.question || faq?.q) && text(faq?.answer || faq?.a));
  const gearGroups = Array.isArray(details.gear_list) && details.gear_list.some((group) => textList(group?.items).length);
  const hasGear = gearGroups || textList(details.packing_list).length > 0;
  const hasTransport = text(details.transportation) || includes.some((item) => /transport|transfer|flight|vehicle/i.test(item))
    || days.some((day) => /flight|fly|drive|bus|vehicle|jeep|transfer/i.test(`${day.title} ${day.text}`));
  const hasMeals = text(details.meals) || includes.some((item) => /meal|food|breakfast|lunch|dinner/i.test(item))
    || textList(trek.excludes).some((item) => /meal|food/i.test(item));
  const hasAccommodation = text(details.accommodation_short) || text(details.accommodation) || text(details.kathmandu_accommodation)
    || includes.some((item) => /accommodation|teahouse|hotel/i.test(item));
  const hasPermits = textList(details.permits).length > 0 || includes.some((item) => /permit|park fee/i.test(item));
  const hasElevation = [...list(details.elevation_profile), ...days.filter((day) => day.altitude)].length > 1;
  const hasMap = Boolean(details.route_map_image_url || details.route_map_image || trek.map_image_url || trek.map_image);
  const hasGallery = Boolean(trek.image_url || trek.image || gallery.length);
  const hasOverview = Boolean(trek.description || trek.summary);
  const hasIntroduction = Boolean(details.introduction || trek.summary || details.main_attraction);
  const hasHighlights = textList(details.highlights).length > 0 || textList(trek.highlights).length > 0;
  const hasWhyChoose = Array.isArray(details.why_choose)
    ? details.why_choose.some((item) => typeof item === 'string' ? text(item) : text(item?.title) || text(item?.text) || text(item?.description))
    : textList(details.why_choose).length > 0;
  const hasDifficulty = Boolean(trek.difficulty || details.walking_hours || details.terrain || details.fitness);
  const hasBestTime = Boolean(trek.season || details.best_time);
  const hasCost = trek.price != null || details.private_price != null || details.cost_note;
  const hasAltitudeSafety = Boolean(details.altitude_sickness);
  const hasSafety = Boolean(details.safety || textList(trek.excludes).some((item) => /insurance|rescue/i.test(item)));
  const available = {
    introduction: hasIntroduction,
    overview: hasOverview,
    highlights: hasHighlights,
    'why-choose': hasWhyChoose,
    itinerary: days.length > 0,
    map: hasMap,
    elevation: hasElevation,
    difficulty: hasDifficulty,
    'best-time': hasBestTime,
    cost: hasCost,
    accommodation: hasAccommodation,
    meals: hasMeals,
    transportation: Boolean(hasTransport),
    permits: hasPermits,
    gear: hasGear || Boolean(details.gear_pdf_url || details.gear_pdf),
    altitude: hasAltitudeSafety,
    safety: hasSafety,
    faqs: faqs.length > 0,
    reviews: Array.isArray(trek.reviews) && trek.reviews.length > 0,
    gallery: hasGallery,
  };

  return TABS.filter(([id]) => available[id]).map(([id]) => id);
}

/* ------------------------------------------------------------------ */
function BookingBox({ trek }) {
  const { user } = useAuth();
  const [booking, setBooking] = useState(null);
  const f = useForm(
    { name: user?.name || '', email: user?.email || '', phone: user?.phone || '', travel_date: '', travelers: '1', notes: '' },
    async (v) => {
      const result = await api('/bookings', {
        method: 'POST',
        body: { ...v, trek_slug: trek.slug, travelers: Number(v.travelers) },
      });
      setBooking(result);
      return result;
    },
    { scrollTop: false },
  );

  useEffect(() => {
    if (!user) return;
    f.setV((values) => ({
      ...values,
      name: values.name || user.name || '',
      email: values.email || user.email || '',
      phone: values.phone || user.phone || '',
    }));
  }, [user, f.setV]);

  const whatsappBookingMessage = booking ? [
    `Hello Jaunt Nepal, I submitted a booking request${booking.reference ? ` (${booking.reference})` : ''}.`,
    `Trek: ${booking.trek_name || trek.name}`,
    `Travel date: ${booking.travel_date || f.v.travel_date}`,
    `Travelers: ${booking.travelers || f.v.travelers}`,
    `Name: ${f.v.name}`,
    `Phone/WhatsApp: ${f.v.phone}`,
  ].join('\n') : '';

  if (f.sent) {
    return (
      <div className="td-book-body">
        <div className="alert-ok mb-3">
          <strong>Booking request received!</strong>
          <p className="mb-1 mt-2">Our team will follow up using the contact details you provided.</p>
          {booking?.reference && <small>Reference: {booking.reference}</small>}
        </div>
        {SITE.whatsapp && booking && <a className="btn btn-wa w-100" href={waLink(whatsappBookingMessage)} target="_blank" rel="noreferrer">
          <i className="fa-brands fa-whatsapp me-1" />Send booking details on WhatsApp
        </a>}
        {user && <Link to="/profile?tab=bookings" className="btn btn-brand w-100">View my bookings</Link>}
        <button type="button" className="btn btn-link w-100 mt-1" onClick={() => { setBooking(null); f.reset(); }}>Book another date</button>
      </div>
    );
  }

  const people = Math.max(1, Number(f.v.travelers) || 1);
  return (
    <form className="td-book-body d-grid gap-3" onSubmit={f.submit}>
      {f.banner}
      <div>
        <label className="form-label">Full name</label>
        <input type="text" required autoComplete="name" className="form-control" {...f.bind('name')} />
        {f.err('name')}
      </div>
      <div>
        <label className="form-label">Email</label>
        <input type="email" required autoComplete="email" className="form-control" {...f.bind('email')} />
        {f.err('email')}
      </div>
      <div>
        <label className="form-label">Phone / WhatsApp</label>
        <input type="tel" required autoComplete="tel" className="form-control" {...f.bind('phone')} />
        {f.err('phone')}
      </div>
      <div className="row g-2">
        <div className="col-7">
          <label className="form-label">Start date</label>
          <input type="date" required min={tomorrow()} className="form-control" {...f.bind('travel_date')} />
          {f.err('travel_date')}
        </div>
        <div className="col-5">
          <label className="form-label">Travelers</label>
          <div className="td-stepper">
            <button type="button" aria-label="Fewer travelers" onClick={() => f.set('travelers', String(Math.max(1, people - 1)))}>−</button>
            <input type="number" required min="1" max="30" className="form-control" {...f.bind('travelers')} />
            <button type="button" aria-label="More travelers" onClick={() => f.set('travelers', String(Math.min(30, people + 1)))}>+</button>
          </div>
          {f.err('travelers')}
        </div>
      </div>
      <div>
        <label className="form-label">Notes (optional)</label>
        <textarea rows="2" className="form-control" placeholder="Dietary needs, extra nights…" {...f.bind('notes')} />
      </div>
      <div className="booking-total">
        <span>{money(trek.price)} × {people}</span>
        <strong>{money(trek.price * people)}</strong>
      </div>
      <button className="btn btn-gold py-2" disabled={f.busy}>
        {f.busy ? 'Sending…' : 'Request booking'} <i className="fa-solid fa-arrow-right ms-1" />
      </button>
    </form>
  );
}

/* ------------------------------------------------------------------ */
function InquiryModal({ trek, open, onClose }) {
  const { user } = useAuth();
  const f = useForm(
    { name: user?.name || '', email: user?.email || '', phone: user?.phone || '', travel_date: '', travelers: '2', message: '' },
    (v) => api('/contact', {
      method: 'POST',
      body: {
        name: v.name,
        email: v.email,
        phone: v.phone,
        subject: `Trip inquiry: ${trek.name}`,
        message: [
          `Trek: ${trek.name} (${trek.days} days)`,
          v.travel_date && `Preferred date: ${v.travel_date}`,
          `Travelers: ${v.travelers}`,
          '',
          v.message,
        ].filter((x) => x !== false && x !== undefined).join('\n'),
      },
    }),
    { scrollTop: false },
  );

  useEffect(() => {
    if (!open) return undefined;
    const onKey = (e) => e.key === 'Escape' && onClose();
    document.addEventListener('keydown', onKey);
    document.body.style.overflow = 'hidden';
    return () => { document.removeEventListener('keydown', onKey); document.body.style.overflow = ''; };
  }, [open, onClose]);

  if (!open) return null;
  return (
    <div className="td-modal" role="dialog" aria-modal="true" aria-labelledby="inq-title" onMouseDown={(e) => e.target === e.currentTarget && onClose()}>
      <div className="td-modal-card">
        <button type="button" className="td-modal-close" onClick={onClose} aria-label="Close"><i className="fa-solid fa-xmark" /></button>
        <span className="section-eyebrow">Trip inquiry</span>
        <h2 id="inq-title" className="td-modal-title">{trek.name}</h2>
        <p className="muted small mb-3">Ask anything — dates, private trips, budget. We usually reply within a few hours.</p>
        {f.sent ? (
          <div className="alert-ok">
            Thank you{f.v.name ? `, ${f.v.name.split(' ')[0]}` : ''}! Your inquiry is on its way. We will email you shortly.
            <div className="mt-3 d-flex gap-2">
              <button type="button" className="btn btn-brand btn-sm" onClick={onClose}>Close</button>
              <a className="btn btn-ghost btn-sm" href={waLink(`Hi, I just sent an inquiry about ${trek.name}.`)} target="_blank" rel="noreferrer"><i className="fa-brands fa-whatsapp me-1" />Chat now</a>
            </div>
          </div>
        ) : (
          <form className="row g-3" onSubmit={f.submit}>
            {f.banner && <div className="col-12">{f.banner}</div>}
            <div className="col-md-6"><label className="form-label">Full name</label><input required className="form-control" {...f.bind('name')} />{f.err('name')}</div>
            <div className="col-md-6"><label className="form-label">Email</label><input required type="email" className="form-control" {...f.bind('email')} />{f.err('email')}</div>
            <div className="col-md-6"><label className="form-label">Phone / WhatsApp</label><input className="form-control" {...f.bind('phone')} />{f.err('phone')}</div>
            <div className="col-6 col-md-3"><label className="form-label">Date</label><input type="date" min={tomorrow()} className="form-control" {...f.bind('travel_date')} /></div>
            <div className="col-6 col-md-3"><label className="form-label">People</label><input type="number" min="1" max="30" className="form-control" {...f.bind('travelers')} /></div>
            <div className="col-12"><label className="form-label">Message</label><textarea required rows="4" className="form-control" placeholder="Tell us what you have in mind…" {...f.bind('message')} />{f.err('message')}</div>
            <div className="col-12 d-flex flex-wrap gap-2">
              <button className="btn btn-gold px-4" disabled={f.busy}>{f.busy ? 'Sending…' : 'Send inquiry'} <i className="fa-solid fa-paper-plane ms-1" /></button>
              <button type="button" className="btn btn-ghost" onClick={onClose}>Cancel</button>
            </div>
          </form>
        )}
      </div>
    </div>
  );
}

/* ------------------------------------------------------------------ */
function Itinerary({ days }) {
  const [open, setOpen] = useState(() => new Set([0]));
  const all = open.size === days.length;
  const toggle = (i) => setOpen((s) => { const n = new Set(s); n.has(i) ? n.delete(i) : n.add(i); return n; });

  if (!days.length) return null;
  return (
    <>
      <div className="d-flex justify-content-end mb-3">
        <button type="button" className="td-link-btn" onClick={() => setOpen(all ? new Set() : new Set(days.map((_, i) => i)))}>
          <i className={`fa-solid ${all ? 'fa-compress' : 'fa-expand'} me-1`} />{all ? 'Collapse all' : 'Expand all'}
        </button>
      </div>
      <ol className="td-days">
        {days.map((d, i) => {
          const isOpen = open.has(i);
          return (
            <li key={i} className={'td-day' + (isOpen ? ' open' : '')}>
              <button type="button" className="td-day-head" onClick={() => toggle(i)} aria-expanded={isOpen}>
                <span className="td-day-pill">Day {d.day}</span>
                <span className="td-day-title">{d.title}</span>
                {d.altitude && <span className="td-day-alt d-none d-md-inline"><i className="fa-solid fa-mountain" />{typeof d.altitude === 'number' ? meters(d.altitude) : d.altitude}</span>}
                <i className="fa-solid fa-chevron-down td-day-caret" aria-hidden="true" />
              </button>
              <div className="td-day-body">
                <div>
                  {d.text && <p>{d.text}</p>}
                  {(d.duration || d.meals || d.stay) && (
                    <ul className="td-day-meta">
                      {d.duration && <li><i className="fa-regular fa-clock" />{d.duration}</li>}
                      {d.meals && <li><i className="fa-solid fa-utensils" />{d.meals}</li>}
                      {d.stay && <li><i className="fa-solid fa-bed" />{d.stay}</li>}
                    </ul>
                  )}
                </div>
              </div>
            </li>
          );
        })}
      </ol>
    </>
  );
}

function ElevationProfile({ points }) {
  const valid = (Array.isArray(points) ? points : []).map((point, index) => ({
    label: String(point?.label || point?.place || point?.name || `Point ${index + 1}`),
    altitude: Number(point?.altitude ?? point?.elevation),
  })).filter((point) => Number.isFinite(point.altitude) && point.altitude > 0);

  if (valid.length < 2) return null;

  const width = 900;
  const height = 300;
  const padX = 44;
  const padY = 36;
  const min = Math.min(...valid.map((point) => point.altitude));
  const max = Math.max(...valid.map((point) => point.altitude));
  const range = max - min || 1;
  const coordinates = valid.map((point, index) => ({
    ...point,
    x: padX + index * (width - padX * 2) / (valid.length - 1),
    y: height - padY - (point.altitude - min) * (height - padY * 2) / range,
  }));
  const line = coordinates.map((point) => `${point.x},${point.y}`).join(' ');
  const area = `${padX},${height - padY} ${line} ${width - padX},${height - padY}`;

  return (
    <div className="td-elevation-chart">
      <svg viewBox={`0 0 ${width} ${height}`} role="img" aria-label={`Elevation profile from ${meters(min)} to ${meters(max)}`}>
        <defs>
          <linearGradient id="td-elevation-fill" x1="0" x2="0" y1="0" y2="1">
            <stop offset="0%" stopColor="var(--brand)" stopOpacity=".24" />
            <stop offset="100%" stopColor="var(--brand)" stopOpacity=".02" />
          </linearGradient>
        </defs>
        <line x1={padX} x2={width - padX} y1={height - padY} y2={height - padY} className="td-elevation-axis" />
        <polygon points={area} fill="url(#td-elevation-fill)" />
        <polyline points={line} className="td-elevation-line" />
        {coordinates.map((point, index) => (
          <g key={`${point.label}-${point.altitude}-${index}`}>
            <circle cx={point.x} cy={point.y} r="5" className="td-elevation-point" />
            <text x={point.x} y={Math.max(20, point.y - 14)} textAnchor="middle">{meters(point.altitude)}</text>
            <text x={point.x} y={height - 8} textAnchor="middle">{point.label}</text>
          </g>
        ))}
      </svg>
    </div>
  );
}

/* ------------------------------------------------------------------ */
function SimilarTrips({ current }) {
  const { data } = useApi('/treks');
  const prev = useRef(null);
  const next = useRef(null);
  const trips = useMemo(() => {
    const others = (data || []).filter((t) => t.slug !== current.slug);
    const same = others.filter((t) => t.region === current.region);
    return [...same, ...others.filter((t) => t.region !== current.region)].slice(0, 8);
  }, [data, current.slug, current.region]);

  if (!trips.length) return null;
  return (
    <section className="td-similar mountain-bg">
      <div className="container">
        <div className="section-heading">
          <div>
            <span className="section-eyebrow">You may also like</span>
            <h2>Similar Trips</h2>
          </div>
          <div className="td-swiper-nav">
            <button ref={prev} type="button" aria-label="Previous trips"><i className="fa-solid fa-chevron-left" /></button>
            <button ref={next} type="button" aria-label="Next trips"><i className="fa-solid fa-chevron-right" /></button>
          </div>
        </div>
        <Swiper
          modules={[Navigation, A11y]}
          spaceBetween={20}
          slidesPerView={1.15}
          breakpoints={{ 576: { slidesPerView: 2 }, 992: { slidesPerView: 3 }, 1200: { slidesPerView: 4 } }}
          onBeforeInit={(sw) => { sw.params.navigation.prevEl = prev.current; sw.params.navigation.nextEl = next.current; }}
          navigation={{ prevEl: prev.current, nextEl: next.current }}
          className="pb-2"
        >
          {trips.map((t) => <SwiperSlide key={t.slug} className="h-auto"><TrekCard t={t} /></SwiperSlide>)}
        </Swiper>
      </div>
    </section>
  );
}

/* ------------------------------------------------------------------ */
function useScrollSpy(ids, offset = 260) {
  const [active, setActive] = useState(ids[0]);
  useEffect(() => {
    const onScroll = () => {
      let cur = ids[0];
      for (const id of ids) {
        const el = document.getElementById(id);
        if (el && el.getBoundingClientRect().top - offset <= 0) cur = id;
      }
      setActive(cur);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, [ids, offset]);
  return active;
}

/* ================================================================== */
export default function TrekDetail() {
  const { slug } = useParams();
  const { data: t, loading, error, reload } = useApi(`/treks/${slug}`);
  usePageSeo(t ? {
    title: t.meta_title || `${t.name} | Jaunt Nepal`,
    description: t.meta_description || t.summary,
    image: t.image_url,
  } : {});
  const [inquiry, setInquiry] = useState(false);
  const [photo, setPhoto] = useState(0);
  const tabIds = useMemo(() => availableTabIds(t), [t]);
  const active = useScrollSpy(tabIds);
  const tabsRef = useRef(null);

  useEffect(() => { setPhoto(0); }, [slug]);

  useEffect(() => {
    document.body.classList.add('trek-detail-page');
    return () => document.body.classList.remove('trek-detail-page');
  }, []);

  // Keep the active tab visible inside the horizontally-scrolling tab bar (mobile).
  useEffect(() => {
    const bar = tabsRef.current;
    const btn = bar?.querySelector(`[data-tab="${active}"]`);
    if (bar && btn) bar.scrollTo({ left: btn.offsetLeft - bar.clientWidth / 2 + btn.clientWidth / 2, behavior: 'smooth' });
  }, [active]);

  if (error?.status === 404) return <Navigate to="/trekking" replace />;
  if (!t) {
    return (
      <div className="container page-section">
        {loading ? <Loading text="Loading trek…" /> : <ApiErrorBox error={error} onRetry={reload} />}
      </div>
    );
  }

  /* ---- per-trek data ---- */
  const country = t.country || ({ nepal: 'Nepal', bhutan: 'Bhutan', tibet: 'Tibet' }[t.destination] || 'Nepal');
  const region = t.region || country;
  const regionSlug = t.trek_region?.slug || region.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  const details = t.details && typeof t.details === 'object' && !Array.isArray(t.details) ? t.details : {};
  const galleryEntries = [...list(t.gallery), ...list(details.gallery)];
  const galleryPhotos = galleryEntries.map((entry) => {
    const src = typeof entry === 'string' ? entry : entry?.url || entry?.src;
    return {
      src: mediaUrl(src),
      alt: typeof entry === 'object' ? text(entry?.alt) || `${t.name} trekking photograph` : `${t.name} trekking photograph`,
      caption: typeof entry === 'object' ? text(entry?.caption) : '',
    };
  }).filter((entry) => entry.src);
  const coverPhoto = t.image_url || (t.image ? imageSrc(t) : '');
  const photos = [...new Set([coverPhoto, ...galleryPhotos.map((entry) => entry.src)].filter(Boolean))];
  const hero = photos[photo] || photos[0] || '';
  const days = (t.itinerary || []).map(parseDay);
  const includes = list(t.includes);
  const excludes = list(t.excludes);
  const reviews = Array.isArray(t.reviews) ? t.reviews : [];
  const rating = reviews.length ? reviews.reduce((s, r) => s + Number(r.rating || 5), 0) / reviews.length : Number(t.rating) || 0;
  const rawGear = Array.isArray(details.gear_list) && details.gear_list.length ? details.gear_list : t.gear_list;
  const legacyGear = textList(details.packing_list);
  const gear = Array.isArray(rawGear) && rawGear.length
    ? rawGear.map((group) => ({
      group: text(group?.group) || 'Packing list',
      icon: text(group?.icon),
      items: textList(group?.items),
    })).filter((group) => group.items.length)
    : legacyGear.length ? [{ group: 'What to pack', icon: 'fa-suitcase-rolling', items: legacyGear }] : [];
  const highlights = textList(details.highlights).length ? textList(details.highlights) : textList(t.highlights);
  const whyChoose = Array.isArray(details.why_choose)
    ? details.why_choose.map((item) => typeof item === 'string'
      ? text(item)
      : [text(item?.title), text(item?.text) || text(item?.description)].filter(Boolean).join(' — ')).filter(Boolean)
    : textList(details.why_choose);
  const elevationProfile = list(details.elevation_profile).length
    ? list(details.elevation_profile)
    : days.filter((day) => day.altitude);
  const suppliedFaqs = (Array.isArray(details.faqs) ? details.faqs : [])
    .map((faq) => ({ question: text(faq?.question || faq?.q), answer: text(faq?.answer || faq?.a) }))
    .filter((faq) => faq.question && faq.answer);
  const faqItems = suppliedFaqs;
  const stars = (n) => [...Array(5)].map((_, i) => <i key={i} className={`fa-${i < Math.round(n) ? 'solid' : 'regular'} fa-star`} />);

  const tripFacts = [
    ['fa-calendar-days', 'Duration', `${t.days} days`],
    ['fa-person-walking', 'Walking days', details.walking_days ? `${details.walking_days} days` : ''],
    ['fa-mountain', 'Max elevation', t.altitude ? meters(t.altitude) : ''],
    ['fa-bed', 'Accommodation', text(details.accommodation_short) || text(details.accommodation) || includes.find((item) => /accommodation|teahouse|hotel/i.test(item)) || ''],
    ['fa-sun', 'Best season', t.season || text(details.best_time)],
    ['fa-users', 'Group size', text(details.group_size)],
    ['fa-signal', 'Difficulty', text(t.difficulty)],
  ].filter(([, , value]) => value);
  const stats = [
    ['fa-earth-asia', 'Country', country],
    ['fa-calendar-days', 'Duration', `${t.days} days`],
    ['fa-mountain-sun', 'Elevation', t.altitude ? meters(t.altitude) : ''],
    ['fa-layer-group', 'Region', text(details.mountain_range) || t.range || region],
  ].filter(([, , value]) => value);

  const goTo = (id) => document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  const mapSrc = mediaUrl(text(details.route_map_image_url) || text(details.route_map_image) || t.map_image_url || t.map_image);
  const permitItems = textList(details.permits).length
    ? textList(details.permits)
    : includes.filter((item) => /permit|park fee/i.test(item));
  const routeTransport = days.filter((day) => /flight|fly|drive|bus|vehicle|jeep|transfer/i.test(`${day.title} ${day.text}`)).map((day) => day.title);
  const transportDetails = text(details.transportation) || [
    ...includes.filter((item) => /transport|transfer|flight|vehicle/i.test(item)),
    ...routeTransport,
  ].join('. ');
  const mealDetails = text(details.meals) || includes.filter((item) => /meal|food|breakfast|lunch|dinner/i.test(item)).join('. ');
  const accommodationDetails = text(details.accommodation) || includes.find((item) => /accommodation|teahouse|hotel/i.test(item));
  const kathmanduAccommodation = text(details.kathmandu_accommodation);
  const accommodationShort = text(details.accommodation_short);
  const privatePrice = Number(details.private_price);
  const hasPrivatePrice = Number.isFinite(privatePrice) && privatePrice > 0;
  const oldPrice = Number(details.old_price ?? t.old_price);
  const hasOldPrice = Number.isFinite(oldPrice) && oldPrice > Number(t.price || 0);
  const gearPdf = mediaUrl(text(details.gear_pdf_url) || text(details.gear_pdf));
  const hasSafetyInsuranceNote = excludes.some((item) => /insurance|rescue/i.test(item));
  const visibleTabs = TABS.filter(([id]) => tabIds.includes(id));
  const faqStructuredData = JSON.stringify({
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: faqItems.map(({ question, answer }) => ({
      '@type': 'Question',
      name: question,
      acceptedAnswer: { '@type': 'Answer', text: answer },
    })),
  }).replace(/</g, '\\u003c');
  const waText = `Hello Jaunt Nepal, I'm interested in the ${t.name} (${t.days} days).`;

  return (
    <div className="trek-detail">
      {faqItems.length > 0 && <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: faqStructuredData }} />}
      {/* ---------- Full-bleed Hero ---------- */}
      <section className="td-hero" style={{ backgroundImage: hero ? `url('${hero}')` : 'linear-gradient(135deg, var(--brand-dark), var(--brand))' }}>
        <div className="td-hero-shade" />
        <div className="container td-hero-inner">
          <div className="td-hero-copy">
            <nav aria-label="breadcrumb">
              <ol className="td-crumbs td-crumbs--hero">
                <li><Link to="/"><i className="fa-solid fa-house" /> Home</Link></li>
                <li><Link to="/trekking">Trekking</Link></li>
                <li><Link to={`/regions/${encodeURIComponent(regionSlug)}`}>{region} Region</Link></li>
                <li aria-current="page">{t.name}</li>
              </ol>
            </nav>
            <span className="td-hero-badge">
              <i className="fa-solid fa-mountain-sun" />
              {region} Region{t.days ? ` · ${t.days}-Day Trek` : ''}
            </span>
            <h1>{t.name}</h1>
            <div className="td-head-meta td-hero-meta">
              {rating > 0 && <span className="td-rating">{stars(rating)} <b>{rating.toFixed(1)}</b>{reviews.length > 0 && <small>({reviews.length} reviews)</small>}</span>}
              <span><i className="fa-solid fa-location-dot" />{region}, {country}</span>
              {t.difficulty && <span className="td-chip td-chip--hero">{t.difficulty}</span>}
            </div>
            {t.summary && <p className="td-hero-summary">{t.summary}</p>}
            <div className="td-hero-cta">
              <button type="button" className="btn btn-gold" onClick={() => goTo('book')}>Book Now <i className="fa-solid fa-arrow-right ms-1" /></button>
              <button type="button" className="btn btn-glass" onClick={() => setInquiry(true)}><i className="fa-regular fa-paper-plane me-1" />Send Inquiry</button>
            </div>
          </div>
          {photos.length > 1 && (
            <div className="td-thumbs">
              {photos.slice(0, 5).map((p, i) => (
                <button type="button" key={p} className={i === photo ? 'on' : ''} onClick={() => setPhoto(i)} aria-label={`Show photo ${i + 1}`} style={{ backgroundImage: `url('${p}')` }} />
              ))}
            </div>
          )}
        </div>
      </section>

      <section className="container">
        {/* ---------- Overlapping trip-facts card ---------- */}
        <div className="td-facts td-reveal">
          <div className="td-facts-name">
            <span className="td-label">Trip facts</span>
            <h3>{t.name}</h3>
            <p><i className="fa-regular fa-calendar me-1" />Duration: <b>{t.days} days</b></p>
            <div className="td-price">
              <small>From</small>
              {hasOldPrice && <del>{money(oldPrice)}</del>}
              <strong>{money(t.price)}</strong>
              <small>per person</small>
            </div>
          </div>
          <ul className="td-facts-list">
            {tripFacts.map(([icon, label, value]) => (
              <li key={label}><i className={`fa-solid ${icon}`} /><span>{label}</span><b>{value}</b></li>
            ))}
          </ul>
          <div className="td-facts-cta">
            <a href={telLink()} className="td-contact"><span><i className="fa-solid fa-phone" /></span><div><small>Call us</small>{SITE.phone}</div></a>
            <a href={`mailto:${SITE.email}?subject=${encodeURIComponent(`Inquiry: ${t.name}`)}`} className="td-contact"><span><i className="fa-regular fa-envelope" /></span><div><small>Mail us</small>{SITE.email}</div></a>
            <button type="button" className="btn btn-gold w-100" onClick={() => setInquiry(true)}>Inquiry <i className="fa-solid fa-paper-plane ms-1" /></button>
            <a href={waLink(waText)} target="_blank" rel="noreferrer" className="btn btn-wa w-100"><i className="fa-brands fa-whatsapp me-1" />WhatsApp</a>
          </div>
        </div>

        {/* ---------- 4 stat cards ---------- */}
        <div className="td-stats">
          {stats.map(([icon, label, value]) => (
            <div className="td-stat td-reveal" key={label}>
              <i className={`fa-solid ${icon}`} />
              <span>{label}</span>
              <strong>{value}</strong>
            </div>
          ))}
        </div>
        {tabIds.includes('introduction') && <article id="introduction" className="td-intro td-section td-reveal">
          <div>
            <span className="td-label">Introduction</span>
            <h2>{t.name}</h2>
            {(text(details.introduction) || t.summary) && <p>{text(details.introduction) || t.summary}</p>}
          </div>
          <ul>
            <li><i className="fa-solid fa-location-dot" /><span>Location</span><strong>{region}, {country}</strong></li>
            <li><i className="fa-regular fa-calendar" /><span>Duration</span><strong>{t.days} days</strong></li>
            {details.main_attraction && <li><i className="fa-solid fa-mountain-sun" /><span>Main attraction</span><strong>{text(details.main_attraction)}</strong></li>}
          </ul>
        </article>}
      </section>

      {/* ---------- Sticky tabs ---------- */}
      <div className="td-tabs-wrap">
        <div className="container">
          <div className="td-tabs" ref={tabsRef} role="tablist">
            {visibleTabs.map(([id, label, icon]) => (
              <button key={id} type="button" data-tab={id} role="tab" aria-selected={active === id} className={active === id ? 'on' : ''} onClick={() => goTo(id)}>
                <i className={`fa-solid ${icon}`} />{label}
              </button>
            ))}
          </div>
        </div>
      </div>

      {/* ---------- Content + sidebar ---------- */}
      <section className="td-body">
        <div className="container">
          <div className="row g-4 g-xl-5">
            <div className="col-lg-8">
              {tabIds.includes('overview') && <article id="overview" className="td-section td-reveal">
                <h2 className="td-h2">Overview</h2>
                {t.description
                  ? <div className="td-prose" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(t.description) }} />
                  : <p className="td-prose">{t.summary}</p>}
              </article>}

              {tabIds.includes('highlights') && <article id="highlights" className="td-section td-reveal">
                <h2 className="td-h2">Route Highlights</h2>
                <div className="td-highlights"><ul>{highlights.map((h, i) => <li key={`${h}-${i}`}><i className="fa-solid fa-check" />{h}</li>)}</ul></div>
              </article>}

              {tabIds.includes('why-choose') && <article id="why-choose" className="td-section td-reveal">
                <h2 className="td-h2">Why Choose This Trek?</h2>
                <ul className="td-why-grid">
                  {whyChoose.map((item, index) => (
                    <li key={`${item}-${index}`}><span>{String(index + 1).padStart(2, '0')}</span><p>{item}</p></li>
                  ))}
                </ul>
              </article>}

              {tabIds.includes('itinerary') && <article id="itinerary" className="td-section td-reveal">
                <h2 className="td-h2">Itinerary</h2>
                <Itinerary days={days} />
              </article>}

              {tabIds.includes('map') && <article id="map" className="td-section td-reveal">
                <h2 className="td-h2">Route Map</h2>
                <div className="td-map">
                  <img src={mapSrc} alt={`${t.name} route map`} loading="lazy" />
                </div>
              </article>}

              {tabIds.includes('elevation') && <article id="elevation" className="td-section td-reveal">
                <h2 className="td-h2">Elevation Profile</h2>
                <ElevationProfile points={elevationProfile} />
              </article>}

              {tabIds.includes('difficulty') && <article id="difficulty" className="td-section td-reveal">
                <h2 className="td-h2">Difficulty & Fitness</h2>
                <div className="td-info-grid">
                    {t.difficulty && <div className="td-info-card"><span>Route grade</span><strong>{t.difficulty}</strong></div>}
                    {details.walking_hours && <div className="td-info-card"><span>Walking hours</span><strong>{text(details.walking_hours)}</strong></div>}
                    {details.terrain && <div className="td-info-card"><span>Terrain</span><div className="td-prose" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(text(details.terrain)) }} /></div>}
                    {details.fitness && <div className="td-info-card"><span>Fitness preparation</span><div className="td-prose" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(text(details.fitness)) }} /></div>}
                </div>
              </article>}

              {tabIds.includes('best-time') && <article id="best-time" className="td-section td-reveal">
                <h2 className="td-h2">Best Time to Trek</h2>
                <div className="td-info-panel">
                    <i className="fa-solid fa-sun" aria-hidden="true" />
                    <div>
                      {t.season && <strong>{t.season}</strong>}
                      {details.best_time && <div className="td-prose" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(text(details.best_time)) }} />}
                    </div>
                </div>
              </article>}

              {tabIds.includes('cost') && <article id="cost" className="td-section td-reveal">
                <h2 className="td-h2">Trekking Cost</h2>
                <div className="td-price-options">
                    <div className="td-price-option">
                      <span>Group / published rate</span>
                      <strong>{money(t.price)} <small>per person</small></strong>
                      {details.group_size && <p>Group size: {text(details.group_size)}</p>}
                    </div>
                    {hasPrivatePrice && <div className="td-price-option private">
                      <span>Private trek</span>
                      <strong>{money(privatePrice)} <small>per person</small></strong>
                      <button type="button" className="btn btn-ghost btn-sm" onClick={() => setInquiry(true)}>Ask about private pricing</button>
                    </div>}
                </div>
                {details.cost_note && <p className="td-prose mt-3">{text(details.cost_note)}</p>}
              </article>}

              {(includes.length > 0 || excludes.length > 0) && <div className="row g-3 td-section">
                {includes.length > 0 && <div className="col-md-6" id="includes">
                  <div className="td-cost td-reveal">
                    <h2 className="td-h3"><i className="fa-solid fa-circle-check" />Cost Includes</h2>
                    <ul className="check-list">{includes.map((x) => <li key={x}><i className="fa-solid fa-check" />{x}</li>)}</ul>
                  </div>
                </div>}
                {excludes.length > 0 && <div className="col-md-6" id="excludes">
                  <div className="td-cost no td-reveal">
                    <h2 className="td-h3"><i className="fa-solid fa-circle-xmark" />Cost Excludes</h2>
                    <ul className="check-list no">{excludes.map((x) => <li key={x}><i className="fa-solid fa-xmark" />{x}</li>)}</ul>
                  </div>
                </div>}
              </div>}

              {tabIds.includes('accommodation') && <article id="accommodation" className="td-section td-reveal">
                <h2 className="td-h2">Accommodation</h2>
                <div className="td-info-grid">
                  {kathmanduAccommodation && <div className="td-info-card"><span>Kathmandu</span><strong>{kathmanduAccommodation}</strong></div>}
                  {(accommodationShort || accommodationDetails) && <div className="td-info-card"><span>Trekking region</span><strong>{accommodationShort || accommodationDetails}</strong></div>}
                </div>
              </article>}

              {tabIds.includes('meals') && <article id="meals" className="td-section td-reveal">
                <h2 className="td-h2">Food & Meals</h2>
                <div className="td-info-panel">
                  <i className="fa-solid fa-utensils" aria-hidden="true" />
                  <div>
                    {mealDetails && <p>{mealDetails}</p>}
                    {excludes.some((item) => /meal|food/i.test(item)) && <small>{excludes.filter((item) => /meal|food/i.test(item)).join('; ')}</small>}
                  </div>
                </div>
              </article>}

              {tabIds.includes('transportation') && <article id="transportation" className="td-section td-reveal">
                <h2 className="td-h2">Transportation</h2>
                <div className="td-info-panel">
                  <i className="fa-solid fa-van-shuttle" aria-hidden="true" />
                  <p>{transportDetails}</p>
                </div>
              </article>}

              {tabIds.includes('permits') && <article id="permits" className="td-section td-reveal">
                <h2 className="td-h2">Permits & Fees</h2>
                <ul className="check-list">{permitItems.map((permit, index) => <li key={`${permit}-${index}`}><i className="fa-solid fa-check" />{permit}</li>)}</ul>
              </article>}

              {tabIds.includes('gear') && <article id="gear" className="td-section td-reveal">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <h2 className="td-h2 mb-0">Packing List</h2>
                  {gearPdf && <a className="btn btn-ghost btn-sm" href={gearPdf} target="_blank" rel="noreferrer"><i className="fa-solid fa-download me-1" />Download PDF</a>}
                </div>
                {gear.length > 0 && <div className="td-gear">
                  {gear.map((g, index) => (
                    <div className="td-gear-group" key={`${g.group}-${index}`}>
                      <h3><i className={`fa-solid ${g.icon || 'fa-check'}`} />{g.group}</h3>
                      <ul>{g.items.map((x, itemIndex) => <li key={`${x}-${itemIndex}`}>{x}</li>)}</ul>
                    </div>
                  ))}
                </div>}
              </article>}

              {tabIds.includes('altitude') && <article id="altitude" className="td-section td-reveal">
                <h2 className="td-h2">Altitude Sickness</h2>
                <div className="td-safety-note">
                  <i className="fa-solid fa-heart-pulse" aria-hidden="true" />
                  <div className="td-prose" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(text(details.altitude_sickness)) }} />
                </div>
              </article>}

              {tabIds.includes('safety') && <article id="safety" className="td-section td-reveal">
                <h2 className="td-h2">Safety & Emergency Arrangements</h2>
                <div className="td-safety-note">
                  <i className="fa-solid fa-shield-halved" aria-hidden="true" />
                  <div>
                    {details.safety && <div className="td-prose" dangerouslySetInnerHTML={{ __html: DOMPurify.sanitize(text(details.safety)) }} />}
                    {hasSafetyInsuranceNote && <small>{excludes.find((item) => /insurance|rescue/i.test(item))}</small>}
                  </div>
                </div>
              </article>}

              {tabIds.includes('faqs') && <article id="faqs" className="td-section td-reveal">
                <h2 className="td-h2">Frequently Asked Questions</h2>
                <div className="td-faqs">
                  {faqItems.map((faq, index) => (
                    <details className="td-faq" key={`${faq.question}-${index}`}>
                      <summary>{faq.question}<i className="fa-solid fa-chevron-down" aria-hidden="true" /></summary>
                      <p>{faq.answer}</p>
                    </details>
                  ))}
                </div>
              </article>}

              {tabIds.includes('reviews') && <article id="reviews" className="td-section td-reveal">
                <h2 className="td-h2">Reviews</h2>
                <div className="td-review-summary">
                  <strong>{rating.toFixed(1)}</strong>
                  <div><div className="stars">{stars(rating)}</div><small>Based on {reviews.length} traveller review{reviews.length > 1 ? 's' : ''}</small></div>
                </div>
                <div className="d-grid gap-3">
                  {reviews.map((r, i) => (
                    <figure className="td-review" key={r.id || i}>
                      <div className="td-review-head">
                        <span className="td-avatar">{(r.name || 'T').split(' ').map((w) => w[0]).join('').slice(0, 2).toUpperCase()}</span>
                        <div><strong>{r.name || 'Traveller'}</strong><small>{[r.country, r.date].filter(Boolean).join(' · ')}</small></div>
                        <span className="stars ms-auto">{stars(r.rating || 5)}</span>
                      </div>
                      {r.title && <h4>{r.title}</h4>}
                      <blockquote>{r.text || r.comment}</blockquote>
                    </figure>
                  ))}
                </div>
              </article>}

              {tabIds.includes('gallery') && <article id="gallery" className="td-section td-reveal">
                <h2 className="td-h2">Trek Gallery</h2>
                {photos.length > 1 ? (
                  <div className="td-gallery">
                    {photos.map((src, index) => {
                      const photoDetails = galleryPhotos.find((entry) => entry.src === src);
                      return (
                        <button type="button" key={`${src}-${index}`} onClick={() => { setPhoto(index); window.scrollTo({ top: 0, behavior: 'smooth' }); }} aria-label={`View ${photoDetails?.alt || `${t.name} photo ${index + 1}`} in the main image`}>
                          <img src={src} alt={photoDetails?.alt || `${t.name} photo ${index + 1}`} loading="lazy" />
                          {photoDetails?.caption && <span>{photoDetails.caption}</span>}
                        </button>
                      );
                    })}
                  </div>
                ) : <div className="td-gallery"><button type="button" onClick={() => { setPhoto(0); window.scrollTo({ top: 0, behavior: 'smooth' }); }} aria-label={`View ${t.name} cover photo in the main image`}><img src={photos[0]} alt={`${t.name} trekking photograph`} loading="lazy" /></button></div>}
              </article>}
            </div>

            {/* ---------- Sidebar ---------- */}
            <aside className="col-lg-4">
              <div className="td-side">
                <div className="td-book" id="book">
                  <div className="td-book-head">
                    <div>
                      <small>Price from</small>
                      {hasOldPrice && <del>{money(oldPrice)}</del>}
                      <strong>{money(t.price)}</strong>
                      <small>per person</small>
                    </div>
                    <span className="td-book-tag"><i className="fa-solid fa-shield-halved" />Best price</span>
                  </div>
                  <BookingBox trek={t} />
                  <ul className="td-trust">
                    <li><i className="fa-solid fa-circle-check" />No payment now — we confirm first</li>
                    <li><i className="fa-solid fa-circle-check" />Free cancellation up to 30 days</li>
                    <li><i className="fa-solid fa-circle-check" />Licensed local guides</li>
                  </ul>
                </div>

                <div className="td-help">
                  <h3>Need help planning?</h3>
                  <p>Talk to a trek expert in Kathmandu.</p>
                  <div className="d-grid gap-2">
                    <a href={waLink(waText)} target="_blank" rel="noreferrer" className="btn btn-wa"><i className="fa-brands fa-whatsapp me-1" />Chat on WhatsApp</a>
                    <a href={telLink()} className="btn btn-glass"><i className="fa-solid fa-phone me-1" />{SITE.phone}</a>
                    <button type="button" className="btn btn-glass" onClick={() => setInquiry(true)}><i className="fa-regular fa-paper-plane me-1" />Send inquiry</button>
                  </div>
                  <Link to="/customize-trip" className="td-help-link">Want changes? Customize this trek <i className="fa-solid fa-arrow-right" /></Link>
                </div>
              </div>
            </aside>
          </div>
        </div>
      </section>

      {/* ---------- Big CTA band ---------- */}
      <section className="td-cta" style={{ backgroundImage: `linear-gradient(100deg, rgb(36 48 16 / 92%), rgb(36 48 16 / 70%) 55%, rgb(36 48 16 / 25%)), url('${img('annapurna.jpg')}')` }}>
        <div className="container td-reveal">
          <span className="section-eyebrow">Explore the adventures</span>
          <h2>Ready to trek the {t.name}?</h2>
          <p>Fixed departures and private trips every season. Lock in your dates today — we handle permits, flights and guides.</p>
          <div className="d-flex flex-wrap gap-2">
            <button type="button" className="btn btn-gold btn-lg" onClick={() => goTo('book')}>Book this trek</button>
            <button type="button" className="btn btn-glass btn-lg" onClick={() => setInquiry(true)}>Send inquiry</button>
            <a className="btn btn-glass btn-lg" href={waLink(waText)} target="_blank" rel="noreferrer"><i className="fa-brands fa-whatsapp me-1" />WhatsApp</a>
          </div>
        </div>
      </section>

      <SimilarTrips current={t} />

      {/* ---------- Mobile sticky booking bar ---------- */}
      <div className="td-mobile-bar">
        <div><small>From</small><strong>{money(t.price)}</strong></div>
        <button type="button" className="btn btn-ghost btn-sm" onClick={() => setInquiry(true)}>Inquiry</button>
        <button type="button" className="btn btn-gold btn-sm" onClick={() => goTo('book')}>Book Now</button>
      </div>

      <InquiryModal trek={t} open={inquiry} onClose={() => setInquiry(false)} />
    </div>
  );
}
