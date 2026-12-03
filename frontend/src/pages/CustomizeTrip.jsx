import { useEffect } from 'react';
import PageHero from '../components/PageHero.jsx';
import { Link, useLocation } from 'react-router-dom';
import useForm from '../components/useForm.js';
import { api } from '../api.js';
import { useAuth } from '../context/AuthContext.jsx';

const interests = ['Trekking', 'Culture', 'Wildlife', 'Rafting', 'Photography', 'Spiritual', 'Helicopter'];

export default function CustomizeTrip() {
  const { user } = useAuth();
  const { state } = useLocation(); // e.g. { activity: 'White Water Rafting' } from the Activities page
  const f = useForm(
    { name: user?.name || '', email: user?.email || '', phone: user?.phone || '', destination: 'Nepal', duration: '', travelers: '2', month: '', budget: '', interests: [], notes: state?.activity ? `Interested in: ${state.activity}` : '' },
    (v) => api('/trip-requests', { method: 'POST', body: { ...v, travelers: Number(v.travelers) || 1 } }),
  );
  // The user may finish loading after the form is created (e.g. on page refresh).
  useEffect(() => {
    if (user) f.setV((s) => ({ ...s, name: s.name || user.name, email: s.email || user.email, phone: s.phone || user.phone || '' }));
  }, [user]); // eslint-disable-line react-hooks/exhaustive-deps

  return (
    <>
      <PageHero eyebrow="TAILOR-MADE" title="Customize Your Trip" text="Tell us what you have in mind and we will design an itinerary around you." image="annapurna.jpg" />
      <section className="page-section">
        <div className="container">
          <div className="card-panel mx-auto" style={{ maxWidth: 860 }}>
            {f.sent ? (
              <div className="alert-ok">
                Thanks, {f.v.name}! Our team will send a draft itinerary to {f.v.email}.
                {user && <> You can follow it under <Link to="/profile?tab=requests">My trip requests</Link>.</>}
                <button className="btn btn-link p-0 ms-2" onClick={f.reset}>Plan another</button>
              </div>
            ) : (
              <form onSubmit={f.submit} className="row g-3">
                {f.banner && <div className="col-12">{f.banner}</div>}
                <div className="col-md-6"><label className="form-label">Full name</label><input required className="form-control" {...f.bind('name')} />{f.err('name')}</div>
                <div className="col-md-6"><label className="form-label">Email</label><input required type="email" className="form-control" {...f.bind('email')} />{f.err('email')}</div>
                <div className="col-md-6"><label className="form-label">Phone / WhatsApp</label><input className="form-control" {...f.bind('phone')} />{f.err('phone')}</div>
                <div className="col-md-6"><label className="form-label">Destination</label>
                  <select className="form-select" {...f.bind('destination')}><option>Nepal</option><option>Bhutan</option><option>Tibet</option><option>Multiple countries</option></select></div>
                <div className="col-md-4"><label className="form-label">Duration</label>
                  <select required className="form-select" {...f.bind('duration')}><option value="">Select</option><option>1 – 5 days</option><option>6 – 10 days</option><option>11 – 15 days</option><option>16+ days</option></select>{f.err('duration')}</div>
                <div className="col-md-4"><label className="form-label">Travelers</label><input type="number" min="1" max="30" className="form-control" {...f.bind('travelers')} /></div>
                <div className="col-md-4"><label className="form-label">Preferred month</label><input type="month" className="form-control" {...f.bind('month')} /></div>
                <div className="col-12"><label className="form-label">Budget per person (USD)</label>
                  <select className="form-select" {...f.bind('budget')}><option value="">Not sure yet</option><option>Under $800</option><option>$800 – $1,500</option><option>$1,500 – $3,000</option><option>$3,000+</option></select></div>
                <div className="col-12"><label className="form-label d-block">Interests</label>
                  <div className="chip-group">
                    {interests.map((i) => (
                      <button type="button" key={i} className={'chip' + (f.v.interests.includes(i) ? ' on' : '')} onClick={() => f.toggle('interests', i)}>{i}</button>
                    ))}
                  </div></div>
                <div className="col-12"><label className="form-label">Anything else?</label><textarea rows="4" className="form-control" {...f.bind('notes')} /></div>
                <div className="col-12"><button className="btn btn-brand px-4" disabled={f.busy}>{f.busy ? 'Sending…' : 'Request My Itinerary'} <i className="fa-solid fa-arrow-right ms-1" /></button></div>
              </form>
            )}
          </div>
        </div>
      </section>
    </>
  );
}
