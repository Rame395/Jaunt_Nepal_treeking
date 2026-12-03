export const SITE = {
  name: 'Jaunt Nepal',
  tagline: 'Journey Beyond Limits',
  // Shown in the topbar, footer and trek CTAs. Replace with your real details.
  email: 'info@jauntnepal.com',
  phone: '+977 980 000 0000',
  whatsapp: '9779800000000', // digits only, used for https://wa.me/<number>
  address: 'Kathmandu, Nepal',
};
export let LOGO = '/images/logo/jaunt-nepal-logo.png';
export const updateSiteConfig = (settings = {}) => {
  SITE.name = settings.site_name || 'Jaunt Nepal';
  SITE.tagline = settings.tagline || 'Journey Beyond Limits';
  SITE.email = settings.email || '';
  SITE.phone = settings.phone || '';
  SITE.whatsapp = String(settings.whatsapp || '').replace(/\D/g, '');
  SITE.address = settings.address || '';
  LOGO = settings.logo || '/images/logo/jaunt-nepal-logo.png';
};
export const waLink = (text = '') => SITE.whatsapp
  ? `https://wa.me/${SITE.whatsapp}${text ? `?text=${encodeURIComponent(text)}` : ''}`
  : '/contact';
export const telLink = () => `tel:${SITE.phone.replace(/[^+\d]/g, '')}`;
export const img = (name) => `/images/hero/${name}`;

/** Image for an item coming from the API (falls back to a bundled photo). */
export const imageSrc = (item, fallback = 'everest.jpg') => item?.image_url || img(item?.image || fallback);

export const money = (n) => `${CURRENCY.symbol}${Number(n || 0).toLocaleString(CURRENCY.locale, { maximumFractionDigits: 0 })}`;
// frontend/src/config.js
export const CURRENCY = { code: 'USD', symbol: '$', locale: 'en-US' };