import { useState } from 'react';
import { Navigate, useLocation, useNavigate } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import { fieldError } from '../api.js';
import { useAuth } from '../context/AuthContext.jsx';

export default function Login() {
  const { user, login, register } = useAuth();
  const navigate = useNavigate();
  const location = useLocation();
  const goTo = location.state?.from || '/profile';

  const [mode, setMode] = useState('login');
  const [v, setV] = useState({ name: '', email: '', password: '', password_confirmation: '' });
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState(null);
  const [show, setShow] = useState(false);
  const reg = mode === 'register';

  if (user) return <Navigate to={goTo} replace />;

  const bind = (k) => ({ name: k, value: v[k], onChange: (e) => setV({ ...v, [k]: e.target.value }) });
  const err = (k) => fieldError(error, k);
  const switchTo = (m) => { setMode(m); setError(null); };

  const submit = async (e) => {
    e.preventDefault();
    setBusy(true);
    setError(null);
    try {
      if (reg) await register(v);
      else await login(v.email, v.password);
      navigate(goTo, { replace: true });
    } catch (ex) {
      setError(ex);
    } finally {
      setBusy(false);
    }
  };

  const general = error && !Object.keys(error.errors || {}).length ? error.message : '';

  return (
    <>
      <PageHero eyebrow="YOUR ACCOUNT" title={reg ? 'Create Account' : 'Login'} text="Save trips, manage bookings and plan with our team." />
      <section className="page-section">
        <div className="container">
          <div className="auth-wrap card-panel">
            <div className="auth-tabs">
              <button type="button" className={mode === 'login' ? 'on' : ''} onClick={() => switchTo('login')}>Login</button>
              <button type="button" className={reg ? 'on' : ''} onClick={() => switchTo('register')}>Register</button>
            </div>

            {location.state?.from && !general && (
              <div className="alert alert-info py-2 small">Please log in to continue.</div>
            )}
            {general && <div className="alert alert-danger py-2">{general}</div>}

            <form onSubmit={submit} className="d-grid gap-3" noValidate={false}>
              {reg && (
                <div>
                  <label className="form-label">Full name</label>
                  <input required autoComplete="name" className={'form-control' + (err('name') ? ' is-invalid' : '')} {...bind('name')} />
                  <div className="invalid-feedback">{err('name')}</div>
                </div>
              )}
              <div>
                <label className="form-label">Email</label>
                <input required type="email" autoComplete="email" className={'form-control' + (err('email') ? ' is-invalid' : '')} {...bind('email')} />
                <div className="invalid-feedback">{err('email')}</div>
              </div>
              <div>
                <label className="form-label">Password</label>
                <div className="input-group has-validation">
                  <input required type={show ? 'text' : 'password'} minLength="6" autoComplete={reg ? 'new-password' : 'current-password'}
                    className={'form-control' + (err('password') ? ' is-invalid' : '')} {...bind('password')} />
                  <button type="button" className="btn btn-outline-secondary" onClick={() => setShow(!show)} aria-label={show ? 'Hide password' : 'Show password'}>
                    <i className={`fa-regular ${show ? 'fa-eye-slash' : 'fa-eye'}`} />
                  </button>
                  <div className="invalid-feedback">{err('password')}</div>
                </div>
              </div>
              {reg && (
                <div>
                  <label className="form-label">Confirm password</label>
                  <input required type={show ? 'text' : 'password'} minLength="6" autoComplete="new-password" className="form-control" {...bind('password_confirmation')} />
                </div>
              )}
              <button className="btn btn-brand" disabled={busy}>
                {busy ? 'Please wait…' : reg ? 'Create Account' : 'Login'}
              </button>
              <p className="text-center small muted mb-0">
                {reg ? 'Already have an account? ' : 'New to Jaunt Nepal? '}
                <button type="button" className="btn btn-link btn-sm p-0 align-baseline" onClick={() => switchTo(reg ? 'login' : 'register')}>
                  {reg ? 'Log in' : 'Create one'}
                </button>
              </p>
            </form>
          </div>
        </div>
      </section>
    </>
  );
}
