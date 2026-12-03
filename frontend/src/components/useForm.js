import { createElement, useState } from 'react';
import { fieldError } from '../api.js';

/**
 * Small form helper.
 *   const f = useForm({ name: '' }, async (values) => api('/contact', { method: 'POST', body: values }));
 *   <form onSubmit={f.submit}> <input {...f.bind('name')} /> {f.err('name')} ...
 */
export default function useForm(initial, onSubmit, { scrollTop = true } = {}) {
  const [v, setV] = useState(initial);
  const [sent, setSent] = useState(false);
  const [busy, setBusy] = useState(false);
  const [error, setError] = useState(null);

  const bind = (k) => ({ name: k, value: v[k] ?? '', onChange: (e) => setV((s) => ({ ...s, [k]: e.target.value })) });
  const set = (k, value) => setV((s) => ({ ...s, [k]: value }));
  const toggle = (k, item) => setV((s) => ({ ...s, [k]: s[k].includes(item) ? s[k].filter((x) => x !== item) : [...s[k], item] }));

  const submit = async (e) => {
    e?.preventDefault();
    setBusy(true);
    setError(null);
    try {
      if (onSubmit) await onSubmit(v);
      setSent(true);
      if (scrollTop) window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (err) {
      setError(err);
    } finally {
      setBusy(false);
    }
  };

  // Validation message for one field (from Laravel's 422 response).
  const err = (k) => {
    const msg = fieldError(error, k);
    return msg ? createElement('div', { className: 'invalid-feedback d-block' }, msg) : null;
  };
  // General error banner (network down, server error ...).
  const banner = error && !Object.keys(error.errors || {}).length
    ? createElement('div', { className: 'alert alert-danger py-2' }, error.message)
    : null;

  return { v, setV, set, bind, toggle, sent, busy, error, err, banner, submit, reset: () => { setV(initial); setSent(false); setError(null); } };
}
