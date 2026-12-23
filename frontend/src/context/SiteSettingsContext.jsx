import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import { useLocation } from 'react-router-dom';
import { api } from '../api.js';
import { updateSiteConfig } from '../config.js';

// Mirrors SiteSetting::themeDefaults() in the Laravel backend. Everything here can be changed in Admin -> Site settings -> Theme.
const DEFAULT_THEME = {
  brand: '#243010', brand_dark: '#243010', brand_deep: '#243010', accent: '#c6a15b', accent_dark: '#a98243', page_bg: '#ffffff',
  topbar_bg: '#243010', nav_bg: '#ffffff', nav_text: '#243010', nav_active: '#a98243', nav_hover: '#c6a15b', nav_dropdown_bg: '#ffffff',
  title: '#243010', title_hover: '#a98243', text: '#1b2a25', muted: '#66726a', link_hover: '#a98243',
  button_bg: '#243010', button_text: '#ffffff', button_hover_bg: '#c6a15b', button_hover_text: '#243010', button_alt_bg: '#c6a15b', button_alt_text: '#243010',
  arrow: '#243010', arrow_bg: '#eef2df', arrow_hover: '#ffffff', arrow_hover_bg: '#243010',
  footer_bg: '#243010', footer_text: '#d4e0f5', footer_heading: '#ffffff', footer_hover: '#c6a15b',
  font: 'Poppins', heading_font: 'Cormorant', base_font_size: '16', title_scale: 'balanced', section_spacing: 'comfortable', radius: 'soft', motion: 'smooth',
};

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
    { key: 'about', label: 'About', url: '/about', children: [
      { label: 'Why with us?', url: '/why-jaunt-nepal' },
      { label: 'Our Vision', url: '/our-vision' },
      { label: 'Review', url: '/reviews' },
      { label: 'Who we are?', url: '/about' },
      { label: 'Certificate & Permit', url: '/legal-documents' },
      { label: 'Our Blog', url: '/blog' },
      { label: 'Our Team', url: '/guides' },
    ] },
    { key: 'guides', label: 'Guides', url: '/guides' },
    { key: 'blog', label: 'Blog', url: '/blog' },
    { key: 'contact', label: 'Contact', url: '/contact' },
  ],
  footer_about: 'A Kathmandu-based team of guides and planners. We run treks, tours and activities across Nepal, and we answer our own emails.',
  footer_columns: [
    { title: 'Trips', links: [{ label: 'Trekking in Nepal', url: '/trekking' }, { label: 'Tour packages', url: '/tours' }, { label: 'Activities', url: '/activities' }, { label: 'Destinations', url: '/destinations' }] },
    { title: 'Company', links: [{ label: 'About us', url: '/about' }, { label: 'Traveller reviews', url: '/reviews' }, { label: 'Our vision', url: '/our-vision' }, { label: 'Why Jaunt Nepal', url: '/why-jaunt-nepal' }, { label: 'Our guides', url: '/guides' }, { label: 'Blog', url: '/blog' }] },
    { title: 'Help', links: [{ label: 'Contact us', url: '/contact' }, { label: 'Payment procedure', url: '/payment-procedure' }, { label: 'Terms and conditions', url: '/terms-and-conditions' }, { label: 'Privacy policy', url: '/privacy-policy' }] },
  ],
  footer_copyright: '',
  social_links: [
    { label: 'Facebook', url: '' },
    { label: 'Instagram', url: '' },
    { label: 'TikTok', url: '' },
    { label: 'YouTube', url: '' },
  ],
  theme: DEFAULT_THEME,
  home_sections: [],
  seo: { title: 'Jaunt Nepal | Trekking & Adventures', description: 'Explore Nepal with local guides.', routes: {} },
};

const SettingsContext = createContext(DEFAULT_SETTINGS);

const COLOR_VARS = {
  brand: '--brand', brand_dark: '--brand-dark', brand_deep: '--brand-deep', accent: '--accent', accent_dark: '--accent-dark', page_bg: '--page-bg',
  topbar_bg: '--topbar-bg', nav_bg: '--nav-bg', nav_text: '--nav-text', nav_active: '--nav-active', nav_hover: '--nav-hover', nav_dropdown_bg: '--nav-dropdown-bg',
  title: '--title-color', title_hover: '--title-hover', text: '--text-color', muted: '--muted-color', link_hover: '--link-hover',
  button_bg: '--btn-bg', button_text: '--btn-text', button_hover_bg: '--btn-hover-bg', button_hover_text: '--btn-hover-text', button_alt_bg: '--btn-alt-bg', button_alt_text: '--btn-alt-text',
  arrow: '--arrow-color', arrow_bg: '--arrow-bg', arrow_hover: '--arrow-hover-color', arrow_hover_bg: '--arrow-hover-bg',
  footer_bg: '--footer-bg', footer_text: '--footer-text', footer_heading: '--footer-heading', footer_hover: '--footer-hover',
};

const SPACING = { compact: '40px', comfortable: '56px', spacious: '72px' };
const RADIUS = { sharp: '6px', soft: '18px', round: '28px' };
const MOTION = { off: '0ms', subtle: '420ms', smooth: '700ms', lively: '900ms' };
const TITLE_SCALE = { compact: '.9', balanced: '1', bold: '1.12' };
const FALLBACK_FONT = { Cormorant: 'Georgia, serif', 'Playfair Display': 'Georgia, serif', 'DM Serif Display': 'Georgia, serif' };

function loadFonts(fonts) {
  const families = [...new Set(fonts.filter(Boolean))];
  const id = 'jn-theme-fonts';
  const href = `https://fonts.googleapis.com/css2?${families.map((f) => `family=${encodeURIComponent(f).replace(/%20/g, '+')}:wght@400;500;600;700`).join('&')}&display=swap`;
  let link = document.getElementById(id);
  if (!link) {
    link = document.createElement('link');
    link.id = id;
    link.rel = 'stylesheet';
    document.head.appendChild(link);
  }
  if (link.href !== href) link.href = href;
}

function applyTheme(input = {}) {
  const theme = { ...DEFAULT_THEME, ...input };
  // Older saves stored "Cormorant Garamond" (Poppins text + Cormorant titles).
  if (theme.font === 'Cormorant Garamond') { theme.font = 'Poppins'; theme.heading_font = input.heading_font || 'Cormorant'; }
  const root = document.documentElement;

  Object.entries(COLOR_VARS).forEach(([key, name]) => {
    if (theme[key]) root.style.setProperty(name, theme[key]);
  });
  root.style.setProperty('--brand-soft', `color-mix(in srgb, ${theme.brand} 10%, white)`);
  root.style.setProperty('--accent-soft', `color-mix(in srgb, ${theme.accent} 16%, white)`);
  root.style.setProperty('--bs-primary', theme.brand);
  root.style.setProperty('--bs-link-color', theme.brand);

  root.style.setProperty('--site-font', `"${theme.font}", system-ui, sans-serif`);
  root.style.setProperty('--site-font-display', `"${theme.heading_font}", ${FALLBACK_FONT[theme.heading_font] || 'system-ui, sans-serif'}`);
  loadFonts([theme.font, theme.heading_font]);

  root.style.setProperty('--fs-base', `${Number(theme.base_font_size) || 16}px`);
  root.style.setProperty('--title-scale', TITLE_SCALE[theme.title_scale] || '1');
  root.style.setProperty('--section-space', SPACING[theme.section_spacing] || SPACING.comfortable);
  root.style.setProperty('--radius', RADIUS[theme.radius] || RADIUS.soft);
  root.style.setProperty('--motion-duration', MOTION[theme.motion] ?? MOTION.smooth);
  root.dataset.motion = theme.motion || 'smooth';
}

const STANDALONE_SLUGS = new Set([
  'our-vision',
  'legal-documents',
  'why-jaunt-nepal',
  'responsible-travel',
  'terms-and-conditions',
  'payment-procedure',
  'privacy-policy',
]);

function normalizeStandaloneUrl(url) {
  if (typeof url !== 'string') return url;
  // The old "Review" link scrolled to the home page section; reviews now have their own page.
  if (url === '/#rv-title') return '/reviews';
  const match = url.match(/^\/about\/([^/?#]+)(.*)$/);
  if (match && STANDALONE_SLUGS.has(match[1])) {
    return `/${match[1]}${match[2]}`;
  }
  return url;
}

function normalizeMenus(data) {
  const header_menu = Array.isArray(data.header_menu)
    ? data.header_menu.map((item) => ({
        ...item,
        url: normalizeStandaloneUrl(item.url),
        children: Array.isArray(item.children)
          ? item.children.map((child) => ({ ...child, url: normalizeStandaloneUrl(child.url) }))
          : item.children,
      }))
    : data.header_menu;

  const footer_columns = Array.isArray(data.footer_columns)
    ? data.footer_columns.map((col) => ({
        ...col,
        links: Array.isArray(col.links)
          ? col.links.map((link) => ({ ...link, url: normalizeStandaloneUrl(link.url) }))
          : col.links,
      }))
    : data.footer_columns;

  return { ...data, header_menu, footer_columns };
}

export function SiteSettingsProvider({ children }) {
  const [settings, setSettings] = useState(DEFAULT_SETTINGS);

  useEffect(() => {
    // Apply the last saved theme straight away so the page doesn't flash the default colours.
    let cached = null;
    try { cached = JSON.parse(localStorage.getItem('jn_theme') || 'null'); } catch { /* storage blocked */ }
    applyTheme(cached || DEFAULT_THEME);

    let active = true;
    api('/site-settings')
      .then((data) => {
        if (!active || !data || typeof data !== 'object') return;
        const normalized = normalizeMenus(data);
        const next = {
          ...DEFAULT_SETTINGS,
          ...normalized,
          theme: { ...DEFAULT_SETTINGS.theme, ...(normalized.theme || {}) },
          seo: { ...DEFAULT_SETTINGS.seo, ...(normalized.seo || {}) },
        };
        updateSiteConfig(next);
        applyTheme(next.theme);
        try { localStorage.setItem('jn_theme', JSON.stringify(next.theme)); } catch { /* storage blocked */ }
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
