import { useEffect, useRef, useState } from 'react';
import { Link, useNavigate, useSearchParams } from 'react-router-dom';
import { api, ADMIN_URL, fieldError } from '../api.js';
import { useAuth } from '../context/AuthContext.jsx';
import useApi from '../hooks/useApi.js';
import { Async } from '../components/Status.jsx';
import { imageSrc, money } from '../config.js';
import { formatDate } from '../utils.js';

const TABS = [
  ['overview', 'fa-user', 'Overview'],
  ['bookings', 'fa-calendar-check', 'My bookings'],
  ['requests', 'fa-route', 'Trip requests'],
  ['edit', 'fa-pen-to-square', 'Edit profile'],
  ['security', 'fa-lock', 'Password'],
];

const initials = (name = '') => name.split(' ').map((w) => w[0]).join('').slice(0, 2).toUpperCase();

function StatusBadge({ status }) {
  return <span className={`pf-status pf-status-${status}`}>{status.replace('_', ' ')}</span>;
}

/* ---------------------------------------------------------------- header */
function ProfileHeader({ user, setUser }) {
  const fileRef = useRef(null);
  const [uploading, setUploading] = useState(false);
  const [error, setError] = useState('');

  const upload = async (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const body = new FormData();
    body.append('avatar', file);
    setUploading(true);
    setError('');
    try {
      setUser(await api('/profile/avatar', { method: 'POST', body }));
    } catch (ex) {
      setError(fieldError(ex, 'avatar') || ex.message);
    } finally {
      setUploading(false);
      e.target.value = '';
    }
  };

  const location = [user.city, user.country].filter(Boolean).join(', ');

  return (
    <section className="pf-hero">
      <div className="container">
        <div className="pf-hero-inner">
          <div className="pf-avatar-wrap">
            {user.avatar_url
              ? <img src={user.avatar_url} alt={user.name} className="pf-avatar" />
              : <div className="pf-avatar pf-avatar-initials">{initials(user.name)}</div>}
            <button type="button" className="pf-avatar-btn" onClick={() => fileRef.current?.click()} disabled={uploading} aria-label="Change photo">
              <i className={`fa-solid ${uploading ? 'fa-spinner fa-spin' : 'fa-camera'}`} />
            </button>
            <input ref={fileRef} type="file" accept="image/*" hidden onChange={upload} />
          </div>
          <div className="pf-identity">
            <span className="section-eyebrow">MY PROFILE</span>
            <h1>{user.name}</h1>
            <div className="pf-meta">
              <span><i className="fa-regular fa-envelope" />{user.email}</span>
              {location && <span><i className="fa-solid fa-location-dot" />{location}</span>}
              {user.member_since && <span><i className="fa-regular fa-calendar" />Member since {user.member_since}</span>}
            </div>
            {error && <div className="pf-hero-error">{error}</div>}
          </div>
          {user.is_admin && (
            <a href={ADMIN_URL} className="btn btn-warning pf-admin-btn" target="_blank" rel="noreferrer">
              <i className="fa-solid fa-gauge-high me-1" /> Admin dashboard
            </a>
          )}
        </div>

        <div className="pf-stats">
          <div><strong>{user.bookings_count ?? 0}</strong><span>Total bookings</span></div>
          <div><strong>{user.upcoming_bookings_count ?? 0}</strong><span>Upcoming trips</span></div>
          <div><strong>{user.completed_bookings_count ?? 0}</strong><span>Completed</span></div>
          <div><strong>{user.trip_requests_count ?? 0}</strong><span>Trip requests</span></div>
        </div>
      </div>
    </section>
  );
}

/* ---------------------------------------------------------------- overview */
function Overview({ user, go }) {
  const bookings = useApi('/my/bookings');
  const rows = [
    ['fa-user', 'Full name', user.name],
    ['fa-envelope', 'Email', user.email],
    ['fa-phone', 'Phone / WhatsApp', user.phone],
    ['fa-city', 'City', user.city],
    ['fa-earth-asia', 'Country', user.country],
    ['fa-cake-candles', 'Date of birth', user.date_of_birth && formatDate(user.date_of_birth, { day: 'numeric', month: 'long', year: 'numeric' })],
  ];
  const next = (bookings.data || [])
    .filter((b) => ['pending', 'confirmed'].includes(b.status) && new Date(b.travel_date) >= new Date(new Date().toDateString()))
    .sort((a, b) => a.travel_date.localeCompare(b.travel_date))[0];

  return (
    <div className="row g-4">
      <div className="col-lg-7">
        <div className="card-panel h-100">
          <div className="d-flex justify-content-between align-items-center mb-3">
            <h2 className="title mb-0">Personal details</h2>
            <button type="button" className="btn btn-sm btn-outline-primary" onClick={() => go('edit')}><i className="fa-solid fa-pen me-1" />Edit</button>
          </div>
          <dl className="pf-details">
            {rows.map(([icon, label, value]) => (
              <div key={label}>
                <dt><i className={`fa-solid ${icon}`} />{label}</dt>
                <dd className={value ? '' : 'muted'}>{value || 'Not added yet'}</dd>
              </div>
            ))}
          </dl>
          <h3 className="pf-subtitle">About me</h3>
          <p className={user.bio ? 'mb-0' : 'muted mb-0'}>{user.bio || 'Tell us a little about your trekking experience so our guides can plan better.'}</p>
        </div>
      </div>
      <div className="col-lg-5 d-grid gap-4 align-content-start">
        <div className="card-panel">
          <h2 className="title mb-3">Next adventure</h2>
          {bookings.loading && !bookings.data ? <p className="muted mb-0">Loading…</p> : next ? (
            <div className="pf-next">
              <img src={imageSrc(next.trek)} alt="" />
              <div>
                <strong>{next.trek_name}</strong>
                <span>{formatDate(next.travel_date, { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })}</span>
                <StatusBadge status={next.status} />
              </div>
            </div>
          ) : (
            <>
              <p className="muted">No upcoming trips yet.</p>
              <Link to="/trekking" className="btn btn-brand btn-sm">Find a trek</Link>
            </>
          )}
        </div>
        <div className="card-panel">
          <h2 className="title mb-3">Quick links</h2>
          <div className="d-grid gap-2">
            <button type="button" className="pf-quick" onClick={() => go('bookings')}><i className="fa-solid fa-calendar-check" />My bookings<i className="fa-solid fa-chevron-right ms-auto" /></button>
            <Link to="/customize-trip" className="pf-quick"><i className="fa-solid fa-route" />Request a custom trip<i className="fa-solid fa-chevron-right ms-auto" /></Link>
            <button type="button" className="pf-quick" onClick={() => go('security')}><i className="fa-solid fa-lock" />Change password<i className="fa-solid fa-chevron-right ms-auto" /></button>
          </div>
        </div>
      </div>
    </div>
  );
}

/* ---------------------------------------------------------------- bookings */
function Bookings({ onChange }) {
  const bookings = useApi('/my/bookings');
  const [busyId, setBusyId] = useState(null);
  const [error, setError] = useState('');

  const cancel = async (b) => {
    if (!window.confirm(`Cancel your booking for ${b.trek_name}?`)) return;
    setBusyId(b.id);
    setError('');
    try {
      await api(`/bookings/${b.id}/cancel`, { method: 'POST' });
      bookings.reload();
      onChange();
    } catch (ex) {
      setError(ex.message);
    } finally {
      setBusyId(null);
    }
  };

  return (
    <div className="card-panel">
      <div className="d-flex justify-content-between align-items-center mb-3">
        <h2 className="title mb-0">My bookings</h2>
        <Link to="/trekking" className="btn btn-sm btn-brand"><i className="fa-solid fa-plus me-1" />New booking</Link>
      </div>
      {error && <div className="alert alert-danger py-2">{error}</div>}
      <Async state={bookings} empty={
        <div className="pf-empty">
          <i className="fa-solid fa-mountain-sun" />
          <p>You haven’t booked a trek yet.</p>
          <Link to="/trekking" className="btn btn-brand">Browse treks</Link>
        </div>
      }>
        {(list) => (
          <div className="d-grid gap-3">
            {list.map((b) => (
              <article className="pf-booking" key={b.id}>
                <img src={imageSrc(b.trek)} alt="" />
                <div className="pf-booking-body">
                  <div className="d-flex flex-wrap align-items-center gap-2">
                    <h3>{b.trek?.slug ? <Link to={`/trekking/${b.trek.slug}`}>{b.trek_name}</Link> : b.trek_name}</h3>
                    <StatusBadge status={b.status} />
                  </div>
                  <div className="pf-booking-meta">
                    <span><i className="fa-regular fa-calendar" />{formatDate(b.travel_date)}</span>
                    <span><i className="fa-solid fa-users" />{b.travelers} {b.travelers === 1 ? 'traveler' : 'travelers'}</span>
                    <span><i className="fa-solid fa-hashtag" />{b.reference}</span>
                  </div>
                  {b.notes && <p className="small muted mb-1">Your note: {b.notes}</p>}
                  {b.admin_note && <div className="pf-admin-note"><i className="fa-solid fa-comment-dots" />{b.admin_note}</div>}
                </div>
                <div className="pf-booking-side">
                  <strong>{money(b.total_price)}</strong>
                  <small className="muted">booked {formatDate(b.created_at)}</small>
                  {b.can_cancel && (
                    <button type="button" className="btn btn-sm btn-outline-danger mt-2" disabled={busyId === b.id} onClick={() => cancel(b)}>
                      {busyId === b.id ? 'Cancelling…' : 'Cancel'}
                    </button>
                  )}
                </div>
              </article>
            ))}
          </div>
        )}
      </Async>
    </div>
  );
}

/* ---------------------------------------------------------------- trip requests */
function Requests() {
  const requests = useApi('/my/trip-requests');
  return (
    <div className="card-panel">
      <div className="d-flex justify-content-between align-items-center mb-3">
        <h2 className="title mb-0">My trip requests</h2>
        <Link to="/customize-trip" className="btn btn-sm btn-brand"><i className="fa-solid fa-plus me-1" />New request</Link>
      </div>
      <Async state={requests} empty={
        <div className="pf-empty">
          <i className="fa-solid fa-route" />
          <p>Want something tailor-made? Tell us your plans and we’ll design the itinerary.</p>
          <Link to="/customize-trip" className="btn btn-brand">Customize a trip</Link>
        </div>
      }>
        {(list) => (
          <div className="table-responsive">
            <table className="table align-middle mb-0">
              <thead><tr><th>Sent</th><th>Destination</th><th>Duration</th><th>Travelers</th><th>Interests</th><th>Status</th></tr></thead>
              <tbody>
                {list.map((r) => (
                  <tr key={r.id}>
                    <td className="small">{formatDate(r.created_at)}</td>
                    <td className="fw-semibold">{r.destination}</td>
                    <td>{r.duration}</td>
                    <td>{r.travelers}</td>
                    <td className="small">{(r.interests || []).join(', ') || '—'}</td>
                    <td><StatusBadge status={r.status} /></td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </Async>
    </div>
  );
}

/* ---------------------------------------------------------------- edit */
function EditProfile({ user, setUser, done }) {
  const pick = (u) => ({
    name: u.name || '', email: u.email || '', phone: u.phone || '', city: u.city || '',
    country: u.country || '', date_of_birth: u.date_of_birth || '', bio: u.bio || '',
  });
  const [v, setV] = useState(pick(user));
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState(null);
  const bind = (k) => ({ name: k, value: v[k], onChange: (e) => setV({ ...v, [k]: e.target.value }) });
  const err = (k) => fieldError(error, k);
  const cls = (k) => 'form-control' + (err(k) ? ' is-invalid' : '');

  const save = async (e) => {
    e.preventDefault();
    setBusy(true);
    setError(null);
    try {
      const body = Object.fromEntries(Object.entries(v).map(([k, val]) => [k, val === '' ? null : val]));
      setUser(await api('/profile', { method: 'PUT', body }));
      done('Profile updated.');
    } catch (ex) {
      setError(ex);
    } finally {
      setBusy(false);
    }
  };

  const field = (k, label, props = {}) => (
    <div className="col-md-6">
      <label className="form-label">{label}</label>
      <input className={cls(k)} {...bind(k)} {...props} />
      <div className="invalid-feedback">{err(k)}</div>
    </div>
  );

  return (
    <form className="card-panel" onSubmit={save}>
      <h2 className="title mb-3">Edit profile</h2>
      {error && !Object.keys(error.errors || {}).length && <div className="alert alert-danger py-2">{error.message}</div>}
      <div className="row g-3">
        {field('name', 'Full name', { required: true })}
        {field('email', 'Email', { type: 'email', required: true })}
        {field('phone', 'Phone / WhatsApp', { placeholder: '+977 98…' })}
        {field('date_of_birth', 'Date of birth', { type: 'date', max: new Date().toISOString().slice(0, 10) })}
        {field('city', 'City')}
        {field('country', 'Country')}
        <div className="col-12">
          <label className="form-label">About me</label>
          <textarea rows="4" maxLength="1000" className={cls('bio')} placeholder="Past treks, fitness level, what you’re dreaming of…" {...bind('bio')} />
          <div className="invalid-feedback">{err('bio')}</div>
        </div>
      </div>
      <div className="d-flex gap-2 justify-content-end mt-4">
        <button type="button" className="btn btn-light" onClick={() => done()}>Cancel</button>
        <button className="btn btn-brand px-4" disabled={busy}>{busy ? 'Saving…' : 'Save changes'}</button>
      </div>
    </form>
  );
}

/* ---------------------------------------------------------------- password */
function Security({ done }) {
  const empty = { current_password: '', password: '', password_confirmation: '' };
  const [v, setV] = useState(empty);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState(null);
  const bind = (k) => ({ name: k, value: v[k], onChange: (e) => setV({ ...v, [k]: e.target.value }) });
  const err = (k) => fieldError(error, k);

  const save = async (e) => {
    e.preventDefault();
    setBusy(true);
    setError(null);
    try {
      await api('/profile/password', { method: 'PUT', body: v });
      setV(empty);
      done('Password changed. Other devices have been signed out.');
    } catch (ex) {
      setError(ex);
    } finally {
      setBusy(false);
    }
  };

  return (
    <form className="card-panel" style={{ maxWidth: 560 }} onSubmit={save}>
      <h2 className="title mb-3">Change password</h2>
      {error && !Object.keys(error.errors || {}).length && <div className="alert alert-danger py-2">{error.message}</div>}
      <div className="d-grid gap-3">
        <div>
          <label className="form-label">Current password</label>
          <input type="password" required autoComplete="current-password" className={'form-control' + (err('current_password') ? ' is-invalid' : '')} {...bind('current_password')} />
          <div className="invalid-feedback">{err('current_password')}</div>
        </div>
        <div>
          <label className="form-label">New password</label>
          <input type="password" required minLength="6" autoComplete="new-password" className={'form-control' + (err('password') ? ' is-invalid' : '')} {...bind('password')} />
          <div className="invalid-feedback">{err('password')}</div>
        </div>
        <div>
          <label className="form-label">Confirm new password</label>
          <input type="password" required minLength="6" autoComplete="new-password" className="form-control" {...bind('password_confirmation')} />
        </div>
        <button className="btn btn-brand" disabled={busy}>{busy ? 'Saving…' : 'Update password'}</button>
      </div>
    </form>
  );
}

/* ---------------------------------------------------------------- page */
export default function Profile() {
  const { user, setUser, logout, refresh } = useAuth();
  const navigate = useNavigate();
  const [params, setParams] = useSearchParams();
  const tab = TABS.some(([k]) => k === params.get('tab')) ? params.get('tab') : 'overview';
  const [flash, setFlash] = useState('');

  useEffect(() => { document.title = 'My Profile | Jaunt Nepal'; }, []);
  useEffect(() => { refresh(); }, [refresh]); // fresh stats every visit
  useEffect(() => {
    if (!flash) return undefined;
    const t = setTimeout(() => setFlash(''), 4000);
    return () => clearTimeout(t);
  }, [flash]);

  const go = (key) => setParams(key === 'overview' ? {} : { tab: key });
  const done = (msg) => { if (msg) setFlash(msg); go('overview'); };
  const signOut = async () => { await logout(); navigate('/'); };

  return (
    <>
      <ProfileHeader user={user} setUser={setUser} />
      <section className="page-section pf-body">
        <div className="container">
          <div className="row g-4">
            <aside className="col-lg-3">
              <nav className="card-panel pf-nav">
                {TABS.map(([key, icon, label]) => (
                  <button type="button" key={key} className={tab === key ? 'on' : ''} onClick={() => go(key)}>
                    <i className={`fa-solid ${icon}`} />{label}
                  </button>
                ))}
                <hr />
                <button type="button" className="text-danger" onClick={signOut}><i className="fa-solid fa-right-from-bracket" />Log out</button>
              </nav>
            </aside>
            <div className="col-lg-9">
              {flash && <div className="alert-ok mb-3"><i className="fa-solid fa-circle-check me-2" />{flash}</div>}
              {tab === 'overview' && <Overview user={user} go={go} />}
              {tab === 'bookings' && <Bookings onChange={refresh} />}
              {tab === 'requests' && <Requests />}
              {tab === 'edit' && <EditProfile user={user} setUser={setUser} done={done} />}
              {tab === 'security' && <Security done={done} />}
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
