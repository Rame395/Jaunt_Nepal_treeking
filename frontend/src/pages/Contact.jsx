import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import useForm from '../components/useForm.js';
import { api } from '../api.js';
import { useAuth } from '../context/AuthContext.jsx';
import { SITE, telLink, waLink } from '../config.js';

const TOPICS = ['General question', 'Trek booking', 'Custom trip', 'Group / corporate', 'Other'];
const FAQS = [
  ['How fast do you reply?', 'Usually within a few hours during office time, and always within one working day. WhatsApp is the quickest way to reach us.'],
  ['Do I need to pay a deposit to book?', 'No payment is needed to send a request. We confirm availability first, then share the payment details.'],
  ['Can you arrange airport pickup and hotels?', 'Yes — airport transfers are included in every trek, and we can book hotels in Kathmandu and Pokhara for you.'],
  ['Can I visit your office?', 'Of course! Drop by our Kathmandu office Sunday to Friday. Message us first so the right person is there to meet you.'],
];

/** Office is open Sun–Fri, 9:00–18:00 Nepal time (UTC+5:45). */
function useOfficeOpen() {
  const calc = () => {
    const now = new Date();
    const npt = new Date(now.getTime() + now.getTimezoneOffset() * 60000 + 345 * 60000);
    const mins = npt.getHours() * 60 + npt.getMinutes();
    return { open: npt.getDay() !== 6 && mins >= 540 && mins < 1080, time: npt.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) };
  };
  const [s, setS] = useState(calc);
  useEffect(() => { const id = setInterval(() => setS(calc()), 60000); return () => clearInterval(id); }, []);
  return s;
}

export default function Contact() {
  const { user } = useAuth();
  const office = useOfficeOpen();
  const [faq, setFaq] = useState(0);
  const f = useForm(
    { name: user?.name || '', email: user?.email || '', phone: user?.phone || '', subject: TOPICS[0], message: '' },
    (v) => api('/contact', { method: 'POST', body: v }),
    { scrollTop: false },
  );
  // The user may finish loading after the form is created (e.g. on page refresh).
  useEffect(() => {
    if (user) f.setV((s) => ({ ...s, name: s.name || user.name, email: s.email || user.email, phone: s.phone || user.phone || '' }));
  }, [user]); // eslint-disable-line react-hooks/exhaustive-deps

  const mapLink = `https://maps.google.com/?q=${encodeURIComponent(SITE.address)}`;
  const methods = [
    ['fa-solid fa-phone', 'Call us', SITE.phone, telLink(), 'Sun–Fri, 9 am – 6 pm'],
    ['fa-brands fa-whatsapp', 'WhatsApp', 'Chat with us', waLink('Hello Jaunt Nepal!'), 'Fastest reply', 'wa'],
    ['fa-regular fa-envelope', 'Email', SITE.email, `mailto:${SITE.email}`, 'Reply within 24 h'],
    ['fa-solid fa-location-dot', 'Visit us', SITE.address, mapLink, 'Come say namaste'],
  ];

  return (
    <>
      <PageHero eyebrow="GET IN TOUCH" title="Let’s plan your adventure" text="Questions about a trek, dates or prices? Our Kathmandu team is happy to help." />

      <section className="contact-methods-wrap">
        <div className="container">
          <div className="contact-methods">
            {methods.map(([icon, label, value, href, note, mod]) => (
              <a key={label} href={href} target={href.startsWith('http') ? '_blank' : undefined} rel="noreferrer" className={'contact-method' + (mod ? ` ${mod}` : '')}>
                <span className="contact-method-icon"><i className={icon} /></span>
                <small>{label}</small>
                <strong>{value}</strong>
                <em>{note}</em>
              </a>
            ))}
          </div>
        </div>
      </section>

      <section className="page-section">
        <div className="container">
          <div className="row g-4">
            <div className="col-lg-8">
              <div className="contact-form-card">
                <span className="section-eyebrow">Send a message</span>
                <h2 className="contact-h2">How can we help?</h2>
                {f.sent ? (
                  <div className="contact-sent">
                    <span><i className="fa-solid fa-paper-plane" /></span>
                    <h3>Message sent!</h3>
                    <p>Thank you, {f.v.name?.split(' ')[0] || 'friend'}. We’ll reply to <b>{f.v.email}</b> soon.</p>
                    <div className="d-flex flex-wrap justify-content-center gap-2">
                      <button type="button" className="btn btn-ghost" onClick={f.reset}>Send another</button>
                      <Link to="/trekking" className="btn btn-brand">Browse treks</Link>
                    </div>
                  </div>
                ) : (
                  <form onSubmit={f.submit} className="row g-3">
                    {f.banner && <div className="col-12">{f.banner}</div>}
                    <div className="col-12">
                      <label className="form-label">What is it about?</label>
                      <div className="chip-row mb-0">
                        {TOPICS.map((t) => (
                          <button type="button" key={t} className={'filter-chip' + (f.v.subject === t ? ' on' : '')} onClick={() => f.set('subject', t)}>{t}</button>
                        ))}
                      </div>
                      {f.err('subject')}
                    </div>
                    <div className="col-md-6"><label className="form-label">Full name</label><input required className="form-control" placeholder="Your name" {...f.bind('name')} />{f.err('name')}</div>
                    <div className="col-md-6"><label className="form-label">Email</label><input required type="email" className="form-control" placeholder="you@example.com" {...f.bind('email')} />{f.err('email')}</div>
                    <div className="col-12"><label className="form-label">Phone / WhatsApp <span className="muted fw-normal">(optional)</span></label><input className="form-control" placeholder="+977 …" {...f.bind('phone')} />{f.err('phone')}</div>
                    <div className="col-12">
                      <label className="form-label">Message</label>
                      <textarea required rows="5" maxLength={2000} className="form-control" placeholder="Tell us your dates, group size and what you'd love to do…" {...f.bind('message')} />
                      <div className="d-flex justify-content-between">{f.err('message') || <span />}<small className="muted">{(f.v.message || '').length}/2000</small></div>
                    </div>
                    <div className="col-12 d-flex flex-wrap align-items-center gap-3">
                      <button className="btn btn-gold px-4 py-2" disabled={f.busy}>{f.busy ? 'Sending…' : 'Send message'} <i className="fa-solid fa-paper-plane ms-1" /></button>
                      <small className="muted"><i className="fa-solid fa-lock me-1" />We never share your details.</small>
                    </div>
                  </form>
                )}
              </div>
            </div>

            <div className="col-lg-4">
              <div className="d-grid gap-3">
                <div className="contact-side-card">
                  <div className="d-flex justify-content-between align-items-center mb-3">
                    <h3><i className="fa-regular fa-clock" />Office hours</h3>
                    <span className={'office-status' + (office.open ? ' open' : '')}>{office.open ? 'Open now' : 'Closed'}</span>
                  </div>
                  <ul className="hours">
                    <li><span>Sunday – Friday</span><b>9:00 am – 6:00 pm</b></li>
                    <li><span>Saturday</span><b>Closed</b></li>
                    <li><span>Time in Kathmandu</span><b>{office.time}</b></li>
                  </ul>
                  <p className="muted small mb-0 mt-2">WhatsApp is answered 7 days a week, also during treks.</p>
                </div>

                <div className="td-help">
                  <h3>Prefer to chat?</h3>
                  <p>Message a trek expert directly on WhatsApp.</p>
                  <a href={waLink('Hello Jaunt Nepal!')} target="_blank" rel="noreferrer" className="btn btn-wa w-100"><i className="fa-brands fa-whatsapp me-1" />Start chat</a>
                </div>

                <div className="contact-side-card">
                  <h3 className="mb-3"><i className="fa-solid fa-share-nodes" />Follow our adventures</h3>
                  <div className="social-row">
                    {/* Replace # with your real social media URLs */}
                    <a href="#" aria-label="Facebook"><i className="fa-brands fa-facebook-f" /></a>
                    <a href="#" aria-label="Instagram"><i className="fa-brands fa-instagram" /></a>
                    <a href="#" aria-label="TikTok"><i className="fa-brands fa-tiktok" /></a>
                    <a href="#" aria-label="YouTube"><i className="fa-brands fa-youtube" /></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="container">
        <div className="contact-map">
          <iframe title="Jaunt Nepal office map" loading="lazy" referrerPolicy="no-referrer-when-downgrade" src={`https://maps.google.com/maps?q=${encodeURIComponent(SITE.address)}&z=14&output=embed`} />
          <div className="contact-map-card">
            <strong>Jaunt Nepal</strong>
            <span>{SITE.address}</span>
            <a href={mapLink} target="_blank" rel="noreferrer">Get directions <i className="fa-solid fa-arrow-right ms-1" /></a>
          </div>
        </div>
      </section>

      <section className="page-section pb-5">
        <div className="container faq-wrap">
          <div className="text-center mb-4">
            <span className="section-eyebrow">Good to know</span>
            <h2 className="steps-title">Quick answers</h2>
          </div>
          {FAQS.map(([q, a], i) => (
            <div className={'faq-item' + (faq === i ? ' open' : '')} key={q}>
              <button type="button" aria-expanded={faq === i} onClick={() => setFaq(faq === i ? -1 : i)}>{q}<i className="fa-solid fa-chevron-down" /></button>
              {faq === i && <p>{a}</p>}
            </div>
          ))}
        </div>
      </section>
    </>
  );
}
