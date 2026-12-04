// Small fetch wrapper for the Laravel API.
// In development Vite forwards "/api" to Laravel (see vite.config.js), so no .env is needed.
// For a live site you can set VITE_API_URL=https://api.your-site.com/api
export const API_URL = (import.meta.env.VITE_API_URL || '/api').replace(/\/$/, '');

// Laravel admin dashboard
const adminOrigin = API_URL.startsWith('http')
  ? API_URL.replace(/^(https?:\/\/)api\./i, '$1').replace(/\/api$/, '')
  : 'http://127.0.0.1:8000';
export const ADMIN_URL = import.meta.env.VITE_ADMIN_URL
  || `${adminOrigin}/admin`;

const TOKEN_KEY = 'jn_token';

export const getToken = () => {
  try { return localStorage.getItem(TOKEN_KEY); } catch { return null; }
};
export const setToken = (token) => {
  try { token ? localStorage.setItem(TOKEN_KEY, token) : localStorage.removeItem(TOKEN_KEY); } catch { /* storage blocked */ }
};

export class ApiError extends Error {
  constructor(message, status, errors = {}) {
    super(message);
    this.status = status;
    this.errors = errors; // Laravel validation errors: { field: ['message'] }
  }
}

/**
 * api('/treks')                                   GET
 * api('/login', { method: 'POST', body: {...} })  JSON body
 * api('/profile/avatar', { method: 'POST', body: formData })  file upload
 */
export async function api(path, { method = 'GET', body, signal } = {}) {
  const headers = { Accept: 'application/json' };
  const token = getToken();
  if (token) headers.Authorization = `Bearer ${token}`;

  let payload = body;
  if (body && !(body instanceof FormData)) {
    headers['Content-Type'] = 'application/json';
    payload = JSON.stringify(body);
  }

  let res;
  try {
    res = await fetch(API_URL + path, { method, headers, body: payload, signal });
  } catch (e) {
    if (e.name === 'AbortError') throw e;
    throw new ApiError('Cannot reach the server. Start Laravel with "php artisan serve" (it must run on http://127.0.0.1:8000).', 0);
  }

  const data = res.status === 204 ? null : await res.json().catch(() => null);

  if (!res.ok) {
    if (res.status === 401 && token) {
      setToken(null);
      window.dispatchEvent(new Event('jn:logout'));
    }
    throw new ApiError(data?.message || `Request failed (${res.status})`, res.status, data?.errors || {});
  }
  return data;
}

/** First validation message for a field, or ''. */
export const fieldError = (err, field) => err?.errors?.[field]?.[0] || '';
