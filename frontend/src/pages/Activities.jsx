import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import { Async } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';
import { imageSrc, money, waLink } from '../config.js';
import RichText from '../components/RichText.jsx';

const FALLBACK = ['annapurna.jpg', 'mustang.jpg', 'everest.jpg'];
const STEPS = [
  ['fa-magnifying-glass', 'Pick an activity', 'Browse and choose what excites you — or combine a few.'],
  ['fa-comments', 'Tell us your dates', 'Send an enquiry or WhatsApp us. We reply within a few hours.'],
  ['fa-circle-check', 'We arrange everything', 'Transport, permits, gear and a certified local guide.'],
];

export default function Activities() {
  const activities = useApi('/activities');
  const [cat, setCat] = useState('');
  const cats = useMemo(() => [...new Set((activities.data || []).map((a) => a.category).filter(Boolean))], [activities.data]);

  return (
    <>
      <PageHero eyebrow="MORE WAYS TO EXPLORE" title="Adventure Activities" text="Rafting, safaris, paragliding and scenic flights — add a thrill to your Nepal trip." image="mustang.jpg">
        <div className="hero-mini-stats">
          <span><i className="fa-solid fa-water" /> Rafting</span>
          <span><i className="fa-solid fa-paw" /> Safari</span>
          <span><i className="fa-solid fa-helicopter" /> Flights</span>
        </div>
      </PageHero>

      <section className="page-section">
        <div className="container">
          {cats.length > 1 && (
            <div className="chip-row justify-content-center mb-4" role="group" aria-label="Activity type">
              <button type="button" className={'filter-chip' + (!cat ? ' on' : '')} onClick={() => setCat('')}>All</button>
              {cats.map((c) => <button type="button" key={c} className={'filter-chip' + (cat === c ? ' on' : '')} onClick={() => setCat(c)}>{c}</button>)}
            </div>
          )}

          <Async state={activities} empty={<p className="alert alert-info">No activities yet.</p>}>
            {(list) => (
              <div className="row g-4">
                {list.filter((a) => !cat || a.category === cat).map((a, i) => (
                  <div className="col-md-6 col-xl-4" key={a.slug} id={a.slug}>
                    <article className="act-card h-100">
                      <Link to={`/activities/${a.slug}`} className="act-card-media d-block">
                        <img src={imageSrc(a, FALLBACK[i % 3])} alt={a.name} loading="lazy" />
                        <span className="act-card-icon"><i className={`fa-solid ${a.icon || 'fa-person-hiking'}`} /></span>
                        <span className="package-price">From {money(a.price)}</span>
                      </Link>
                      <div className="act-card-body">
                        {a.meta && <span className="act-card-meta"><i className="fa-regular fa-clock" />{a.meta}</span>}
                        <h3><Link to={`/activities/${a.slug}`} className="text-decoration-none text-reset">{a.name}</Link></h3>
                        <RichText html={a.text} />
                        <div className="act-card-actions">
                          <Link to={`/activities/${a.slug}`} className="btn btn-brand btn-sm">View details</Link>
                          <a href={waLink(`Hi, I'm interested in ${a.name}.`)} target="_blank" rel="noreferrer" className="btn btn-ghost btn-sm"><i className="fa-brands fa-whatsapp me-1" />WhatsApp</a>
                        </div>
                      </div>
                    </article>
                  </div>
                ))}
              </div>
            )}
          </Async>
        </div>
      </section>

      <section className="steps-section">
        <div className="container">
          <div className="text-center mb-4">
            <span className="section-eyebrow">Simple booking</span>
            <h2 className="steps-title">How it works</h2>
          </div>
          <div className="steps">
            {STEPS.map(([icon, title, text], i) => (
              <div className="step" key={title}>
                <span className="step-num">{String(i + 1).padStart(2, '0')}</span>
                <span className="step-icon"><i className={`fa-solid ${icon}`} /></span>
                <h3>{title}</h3>
                <p>{text}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="container pb-5">
        <div className="inline-cta">
          <div>
            <h3>Combine activities with a trek</h3>
            <p>Raft the Trishuli on the way to Pokhara or end with a Chitwan safari — we’ll plan the whole route.</p>
          </div>
          <Link to="/customize-trip" className="btn btn-gold">Build my trip <i className="fa-solid fa-arrow-right ms-1" /></Link>
        </div>
      </section>
    </>
  );
}
