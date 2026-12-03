import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { useLocation } from 'react-router-dom';
import { api } from '../api.js';
import { updateSiteConfig } from '../config.js';

const DEFAULT_SETTINGS = {
  site_name: 'Jaunt Nepal',
  tagline: 'Journey Beyond Limits',
  email: 'info@jauntnepal.com',
  phone: '+977 980 000 0000',
  whatsapp: '9779800000000',
  address: 'Kathmandu, Nepal',
  logo: '/images/logo/jaunt-nepal-logo.png',
  favicon: '',
  header_notice: '',
  header_menu: [
    { key: 'trekking', label: 'Trekking', url: '/trekking' },
    { key: 'destinations', label: 'Destinations', url: '/destinations' },
    { key: 'tours', label: 'Tours', url: '/tours' },
    { key: 'activities', label: 'Activities', url: '/activities' },
    { key: 'about', label: 'About', url: '/about' },
    { key: 'guides', label: 'Guides', url: '/guides' },
    { key: 'blog', label: 'Blog', url: '/blog' },
    { key: 'contact', label: 'Contact', url: '/contact' },
  ],
  footer_about: 'A Kathmandu-based team of guides and planners. We run treks, tours and activities across Nepal, and we answer our own emails.',
  footer_columns: [
    { title: 'Trips', links: [{ label: 'Trekking in Nepal', url: '/trekking' }, { label: 'Tour packages', url: '/tours' }, { label: 'Activities', url: '/activities' }, { label: 'Destinations', url: '/destinations' }] },
    { title: 'Company', links: [{ label: 'About us', url: '/about' }, { label: 'Our guides', url: '/guides' }, { label: 'Blog', url: '/blog' }] },
    { title: 'Help', links: [{ label: 'Contact us', url: '/contact' }, { label: 'Privacy policy', url: '/about/privacy-policy' }] },
  ],
  footer_copyright: '',
  social_links: [
    { label: 'Facebook', url: '' },
    { label: 'Instagram', url: '' },
    { label: 'TikTok', url: '' },
    { label: 'YouTube', url: '' },
  ],
  theme: { brand: '#013b84', brand_dark: '#012a5e', brand_deep: '#021d42', accent: '#f5b432', accent_dark: '#d99412', font: 'Poppins' },
  seo: { title: 'Jaunt Nepal | Trekking & Adventures', description: 'Explore Nepal with local guides.', routes: {} },
};

const SettingsContext = createContext(DEFAULT_SETTINGS);

function applyTheme(theme = {}) {
  const root = document.documentElement;
  const values = {
    '--brand': theme.brand,
    '--brand-dark': theme.brand_dark,
    '--brand-deep': theme.brand_deep,
    '--accent': theme.accent,
    '--accent-dark': theme.accent_dark,
    '--site-font': `"${theme.font || 'Poppins'}", system-ui, sans-serif`,
  };
  Object.entries(values).forEach(([name, value]) => {
    if (value) root.style.setProperty(name, value);
  });
  root.style.setProperty('--brand-soft', `color-mix(in srgb, ${theme.brand || '#013b84'} 10%, white)`);
  root.style.setProperty('--accent-soft', `color-mix(in srgb, ${theme.accent || '#f5b432'} 16%, white)`);
}

export function SiteSettingsProvider({ children }) {
  const [settings, setSettings] = useState(DEFAULT_SETTINGS);

  useEffect(() => {
    let active = true;
    api('/site-settings')
      .then((data) => {
        if (!active || !data || typeof data !== 'object') return;
        const next = {
          ...DEFAULT_SETTINGS,
          ...data,
          theme: { ...DEFAULT_SETTINGS.theme, ...(data.theme || {}) },
          seo: { ...DEFAULT_SETTINGS.seo, ...(data.seo || {}) },
        };
        updateSiteConfig(next);
        applyTheme(next.theme);
        setSettings(next);
      })
      .catch((error) => {
        if (error.name !== 'AbortError') console.error('Unable to load public site settings.', error);
      });
    return () => { active = false; };
  }, []);

  const value = useMemo(() => settings, [settings]);
  return <SettingsContext.Provider value={value}>{children}</SettingsContext.Provider>;
}

export const useSiteSettings = () => useContext(SettingsContext);

export function usePageSeo({ title, description, image } = {}) {
  const settings = useSiteSettings();
  const { pathname } = useLocation();
  const routeSeo = settings.seo?.routes?.[pathname] || {};
  const pageTitle = title || routeSeo.title || settings.seo?.title || settings.site_name;
  const pageDescription = description || routeSeo.description || settings.seo?.description || '';

  useEffect(() => {
    document.title = pageTitle;
    const setMeta = (selector, attribute, value, create) => {
      let element = document.head.querySelector(selector);
      if (!value && !element) return;
      if (!element && create) {
        element = document.createElement('meta');
        if (selector.startsWith('meta[name=')) element.name = create;
        else element.setAttribute('property', create);
        document.head.appendChild(element);
      }
      element?.setAttribute(attribute, value);
    };
    setMeta('meta[name="description"]', 'content', pageDescription, 'description');
    setMeta('meta[property="og:title"]', 'content', pageTitle, 'og:title');
    setMeta('meta[property="og:description"]', 'content', pageDescription, 'og:description');
    setMeta('meta[property="og:type"]', 'content', 'website', 'og:type');
    setMeta('meta[property="og:url"]', 'content', window.location.href, 'og:url');
    setMeta('meta[property="og:image"]', 'content', image || '', 'og:image');
    setMeta('meta[name="twitter:card"]', 'content', image ? 'summary_large_image' : 'summary', 'twitter:card');
    setMeta('meta[name="twitter:title"]', 'content', pageTitle, 'twitter:title');
    setMeta('meta[name="twitter:description"]', 'content', pageDescription, 'twitter:description');
    let canonical = document.head.querySelector('link[rel="canonical"]');
    if (!canonical) {
      canonical = document.createElement('link');
      canonical.rel = 'canonical';
      document.head.appendChild(canonical);
    }
    canonical.href = window.location.href.split(/[?#]/)[0];
    if (settings.favicon) {
      let favicon = document.head.querySelector('link[rel="icon"]');
      if (!favicon) {
        favicon = document.createElement('link');
        favicon.rel = 'icon';
        document.head.appendChild(favicon);
      }
      favicon.href = settings.favicon;
    }
  }, [pageTitle, pageDescription, image, settings.favicon]);
}
