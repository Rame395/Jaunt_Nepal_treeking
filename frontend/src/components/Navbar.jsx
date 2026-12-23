import { useEffect, useMemo, useRef, useState } from 'react';
import { Link, NavLink, useLocation } from 'react-router-dom';
import { imageSrc } from '../config.js';
import { infoPath } from '../data/infoPages.js';
import useApi from '../hooks/useApi.js';
import { useSiteSettings } from '../context/SiteSettingsContext.jsx';
import SiteSearch from './SiteSearch.jsx';

const FALLBACK_TREKS = [
  { slug: 'everest-base-camp', name: 'Everest Base Camp Trek', region: 'Everest', days: 14, altitude: 5364, difficulty: 'Challenging', image: 'everest.jpg' },
  { slug: 'annapurna-base-camp', name: 'Annapurna Base Camp Trek', region: 'Annapurna', days: 10, altitude: 4130, difficulty: 'Moderate', image: 'annapurna.jpg' },
  { slug: 'langtang-valley', name: 'Langtang Valley Trek', region: 'Langtang', days: 8, altitude: 3870, difficulty: 'Easy–Moderate', image: 'mustang.jpg' },
  { slug: 'manaslu-circuit', name: 'Manaslu Circuit Trek', region: 'Manaslu', days: 16, altitude: 5160, difficulty: 'Challenging', image: 'everest.jpg' },
];

const TREK_CATEGORIES = [
  { key: 'easy', label: 'Easy Treks', difficulties: ['easy', 'easymoderate'] },
  { key: 'moderate', label: 'Moderate Treks', difficulties: ['moderate'] },
  { key: 'challenging', label: 'Challenging Treks', difficulties: ['challenging', 'strenuous'] },
];

const difficultyKey = (difficulty) => String(difficulty || '').toLowerCase().replace(/[\s–-]+/g, '');

const isExternalUrl = (url) => /^https?:\/\//i.test(String(url || ''));

function ConfiguredNavLink({ to, className, children, onClick }) {
  return isExternalUrl(to)
    ? <a href={to} className={className} target="_blank" rel="noopener noreferrer" onClick={onClick}>{children}</a>
    : <NavLink to={to || '/'} className={className} onClick={onClick}>{children}</NavLink>;
}

export default function Navbar() {
  const [open, setOpen] = useState(false); // mobile collapse
  const [menu, setMenu] = useState(null);  // which dropdown is open
  const [activeRegion, setActiveRegion] = useState(null);
  const [searchOpen, setSearchOpen] = useState(false);
  const closeTimer = useRef(null);
  const ref = useRef(null);

  const { pathname, search, hash } = useLocation();
  const siteSettings = useSiteSettings();
  const menuItems = Array.isArray(siteSettings.header_menu) ? siteSettings.header_menu : [];
  const configuredMenu = (key) => menuItems.find((item) => item.key === key);
  const menuLinkProps = (key) => {
    const item = configuredMenu(key);
    return {
      label: item?.label || key[0].toUpperCase() + key.slice(1),
      url: item?.url || `/${key}`,
      children: Array.isArray(item?.children) ? item.children : null,
    };
  };
  const treksRes = useApi('/treks');

  const allTreks = useMemo(() => {
    const list = Array.isArray(treksRes.data) ? treksRes.data : FALLBACK_TREKS;
    return list.filter((t) => !t.destination || String(t.destination).toLowerCase() === 'nepal');
  }, [treksRes.data]);

  const regionTabs = useMemo(() => {
    const counts = new Map();
    allTreks.forEach((t) => {
      const regionName = String(t.trek_region?.name || t.region || '').trim();
      if (!regionName) return;
      const key = t.region_id ? `region-${t.region_id}` : `region-${regionName.toLowerCase()}`;
      const region = counts.get(key) || {
        key,
        regionName,
        slug: t.trek_region?.slug || regionName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, ''),
        sortOrder: Number(t.trek_region?.sort_order || 0),
      };
      counts.set(key, region);
    });
    return [...counts.values()]
      .sort((a, b) => a.sortOrder - b.sortOrder)
      .map((region) => ({ ...region, label: `${region.regionName} Region` }));
  }, [allTreks]);

  const activeRegionTab = regionTabs.find((tab) => tab.key === activeRegion) || regionTabs[0];
  const activeRegionKey = activeRegionTab?.key;
  const visibleTreks = useMemo(() => allTreks.filter((trek) => {
    const regionName = String(trek.trek_region?.name || trek.region || '').trim();
    const key = trek.region_id ? `region-${trek.region_id}` : `region-${regionName.toLowerCase()}`;
    return key === activeRegionKey;
  }), [allTreks, activeRegionKey]);

  const trekkingMenu = menuLinkProps('trekking');
  const aboutMenu = menuLinkProps('about');
  const contactMenu = menuLinkProps('contact');
  const defaultCompanyLinks = [
    { label: 'Why with us?', url: infoPath('why-jaunt-nepal') },
    { label: 'Our Vision', url: infoPath('our-vision') },
    { label: 'Review', url: '/reviews' },
    { label: 'Who we are?', url: '/about' },
    { label: 'Certificate & Permit', url: infoPath('legal-documents') },
    { label: 'Our Blog', url: '/blog' },
    { label: 'Our Team', url: '/guides' },
  ];
  const legacyCompanyLinks = [
    { label: 'About Jaunt Nepal', url: '/about' },
    { label: 'Our Vision', url: infoPath('our-vision') },
    { label: 'Why Jaunt Nepal', url: infoPath('why-jaunt-nepal') },
    { label: 'Responsible Travel', url: infoPath('responsible-travel') },
  ];
  const hasLegacyCompanyLinks = aboutMenu.children?.length === legacyCompanyLinks.length
    && aboutMenu.children.every((item, index) => (
      item.label === legacyCompanyLinks[index].label && item.url === legacyCompanyLinks[index].url
    ));
  const configuredCompanyLinks = hasLegacyCompanyLinks ? defaultCompanyLinks : aboutMenu.children || defaultCompanyLinks;

  // Pages from Admin -> Pages with "Show in header menu" join the matching dropdown automatically.
  const pagesRes = useApi('/pages');
  const cmsPages = Array.isArray(pagesRes.data) ? pagesRes.data : [];
  const pageLinks = (group) => cmsPages
    .filter((p) => p.menu_group === group)
    .map((p) => ({ label: p.title, url: infoPath(p.slug) }));
  const mergeLinks = (base, extra) => {
    const seen = new Set(base.map((l) => l.url));
    return [...base, ...extra.filter((l) => !seen.has(l.url))];
  };
  // Hide links to pages that were deleted or unpublished in the admin.
  const knownSlugs = new Set(cmsPages.map((p) => p.slug));
  const CMS_DEFAULT_SLUGS = ['our-vision', 'legal-documents', 'why-jaunt-nepal', 'responsible-travel', 'terms-and-conditions', 'payment-procedure', 'privacy-policy', 'reviews'];
  const isLivePageLink = (link) => {
    if (!pagesRes.data) return true;
    const slug = String(link.url || '').replace(/^\//, '');
    return !CMS_DEFAULT_SLUGS.includes(slug) || knownSlugs.has(slug);
  };

  const companyLinks = mergeLinks(configuredCompanyLinks, pageLinks('company')).filter(isLivePageLink);
  const usefulInfoLinks = mergeLinks([
    { label: 'Destinations', url: '/destinations' },
    { label: 'Adventure Activities', url: '/activities' },
    { label: 'Customize My Trip', url: '/customize-trip' },
  ], pagesRes.data ? pageLinks('useful') : [
    { label: 'Responsible Travel', url: infoPath('responsible-travel') },
    { label: 'Payment Procedure & Details', url: infoPath('payment-procedure') },
    { label: 'Terms and Conditions', url: infoPath('terms-and-conditions') },
    { label: 'Privacy Policy', url: infoPath('privacy-policy') },
  ]);

  useEffect(() => {
    setOpen(false);
    setMenu(null);
    setSearchOpen(false);
  }, [pathname, search, hash]);

  useEffect(() => {
    const onClick = (e) => {
      if (ref.current && !ref.current.contains(e.target)) {
        setMenu(null);
        setOpen(false);
      }
    };
    const onKey = (e) => {
      if (e.key === 'Escape') {
        setMenu(null);
        setSearchOpen(false);
      }
    };
    document.addEventListener('click', onClick);
    document.addEventListener('keydown', onKey);
    return () => {
      document.removeEventListener('click', onClick);
      document.removeEventListener('keydown', onKey);
      clearTimeout(closeTimer.current);
    };
  }, []);

  const isDesktop = () => typeof window !== 'undefined' && window.innerWidth >= 1200;

  const openMenuHover = (name) => {
    if (!isDesktop()) return;
    clearTimeout(closeTimer.current);
    setMenu(name);
  };

  const closeMenuHover = () => {
    if (!isDesktop()) return;
    clearTimeout(closeTimer.current);
    closeTimer.current = setTimeout(() => setMenu(null), 220);
  };

  const toggle = (name) => (e) => {
    if (isExternalUrl(e.currentTarget?.getAttribute('href'))) return;
    e.preventDefault();
    clearTimeout(closeTimer.current);
    if (isDesktop()) {
      setMenu(name);
      return;
    }
    setMenu((m) => (m === name ? null : name));
  };

  const selectRegion = (key) => {
    setActiveRegion(key);
  };

  const cls = ({ isActive }) => 'nav-link' + (isActive ? ' active' : '');

  return (
    <nav className="navbar navbar-expand-xl main-navbar sticky-top" ref={ref}>
      <div className="container">
        <Link className="navbar-brand d-flex align-items-center gap-2" to="/">
          <img
            src={siteSettings.logo || '/images/logo.png'}
            className="brand-logo"
            alt={`${siteSettings.site_name || 'Jaunt Nepal'} logo`}
          />
        </Link>

        <button
          className="navbar-toggler"
          type="button"
          aria-controls="mainNavbar"
          aria-expanded={open}
          aria-label="Toggle navigation"
          onClick={() => setOpen((o) => !o)}
        >
          <i className={`fa-solid ${open ? 'fa-xmark' : 'fa-bars'}`} />
        </button>

        <div className={'collapse navbar-collapse' + (open ? ' show' : '')} id="mainNavbar">
          <ul className="navbar-nav ms-xl-auto align-items-xl-center">
            <li className="nav-item" style={{ order: 0 }}>
              <NavLink to="/" end className={cls}>Home</NavLink>
            </li>

            {/* Main Trekking Mega-Dropdown */}
            <li
              className={'nav-item dropdown mega-dropdown' + (menu === 'trek' ? ' is-open' : '')}
              style={{ order: 1 }}
              onMouseEnter={() => openMenuHover('trek')}
              onMouseLeave={closeMenuHover}
            >
              <a
                className={'nav-link dropdown-toggle jn-nav-trigger' + (menu === 'trek' ? ' is-open' : '')}
                href={trekkingMenu.url}
                aria-expanded={menu === 'trek'}
                onClick={toggle('trek')}
              >
                {trekkingMenu.label} <i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
              </a>

              <div className={'dropdown-menu mega-menu jn-mega' + (menu === 'trek' ? ' show' : '')}>
                <div className="jn-mega-title">
                  <h3>Trekking</h3>
                  {activeRegionTab && (
                    <Link
                      to={`/regions/${encodeURIComponent(activeRegionTab.slug)}`}
                      onClick={() => setMenu(null)}
                    >
                      Browse {activeRegionTab.regionName} treks
                      <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                    </Link>
                  )}
                </div>
                <div className="jn-mega-grid">
                  <div className="jn-mega-side">
                    <span className="jn-mega-eyebrow">Regions</span>
                    <div className="jn-mega-tabs" role="group" aria-label="Trekking regions">
                      {regionTabs.map((tab) => (
                        <button
                          type="button"
                          key={tab.key}
                          className={'jn-mega-tab' + (activeRegionTab?.key === tab.key ? ' on' : '')}
                          aria-pressed={activeRegionTab?.key === tab.key}
                          onMouseEnter={() => selectRegion(tab.key)}
                          onFocus={() => selectRegion(tab.key)}
                          onClick={() => selectRegion(tab.key)}
                        >
                          {tab.label}
                        </button>
                      ))}
                    </div>
                  </div>

                  <div className="jn-trek-categories">
                    {TREK_CATEGORIES.map((category) => {
                      const categoryTreks = visibleTreks.filter((trek) => (
                        category.difficulties.includes(difficultyKey(trek.difficulty))
                      ));

                      return (
                        <section className="jn-trek-category" key={category.key}>
                          <h4>{category.label}</h4>
                          {categoryTreks.length ? (
                            <div className="jn-trek-card-list">
                              {categoryTreks.map((trek) => (
                                <Link
                                  to={`/trekking/${trek.slug}`}
                                  className="jn-trek-card"
                                  key={trek.slug}
                                  onClick={() => setMenu(null)}
                                >
                                  <img src={imageSrc(trek)} alt="" />
                                  <span>{trek.name}</span>
                                </Link>
                              ))}
                            </div>
                          ) : (
                            <p className="jn-trek-category-empty">No treks in this category yet.</p>
                          )}
                        </section>
                      );
                    })}
                  </div>
                </div>
              </div>
            </li>

            <li
              className={'nav-item dropdown' + (menu === 'about' ? ' is-open' : '')}
              style={{ order: 2 }}
              onMouseEnter={() => openMenuHover('about')}
              onMouseLeave={closeMenuHover}
            >
              <a
                className={'nav-link dropdown-toggle jn-nav-trigger' + (menu === 'about' ? ' is-open' : '')}
                href={aboutMenu.url}
                aria-expanded={menu === 'about'}
                onClick={toggle('about')}
              >
                Company <i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
              </a>
              <div className={'dropdown-menu nav-grid-menu company-menu' + (menu === 'about' ? ' show' : '')}>
                <h3 className="nav-grid-menu-title">Company</h3>
                <ul className="nav-grid-menu-links">
                {companyLinks.map((item, index) => (
                  <li key={`${item.label}-${index}`}><ConfiguredNavLink className="nav-grid-menu-link" to={item.url || '/about'}>{item.label}</ConfiguredNavLink></li>
                ))}
                </ul>
              </div>
            </li>
            <li
              className={'nav-item dropdown' + (menu === 'info' ? ' is-open' : '')}
              style={{ order: 3 }}
              onMouseEnter={() => openMenuHover('info')}
              onMouseLeave={closeMenuHover}
            >
              <a
                className={'nav-link dropdown-toggle jn-nav-trigger' + (menu === 'info' ? ' is-open' : '')}
                href="/destinations"
                aria-expanded={menu === 'info'}
                onClick={toggle('info')}
              >
                Useful Info <i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
              </a>
              <div className={'dropdown-menu nav-grid-menu useful-info-menu' + (menu === 'info' ? ' show' : '')}>
                <h3 className="nav-grid-menu-title">Useful Info</h3>
                <ul className="nav-grid-menu-links">
                {usefulInfoLinks.map((item) => (
                  <li key={item.url}><ConfiguredNavLink className="nav-grid-menu-link" to={item.url}>{item.label}</ConfiguredNavLink></li>
                ))}
                </ul>
              </div>
            </li>
            <li className="nav-item" style={{ order: 4 }}>
              <ConfiguredNavLink to={contactMenu.url} className={cls}>Contact Us</ConfiguredNavLink>
            </li>
          </ul>

          <div className={'nav-actions d-flex align-items-center' + (searchOpen ? ' search-open' : '')}>
            {searchOpen ? (
              <SiteSearch onDone={() => { setSearchOpen(false); setOpen(false); }} />
            ) : (
              <button type="button" className="nav-search-trigger" onClick={() => setSearchOpen(true)} aria-label="Search the website" aria-expanded={searchOpen}>
                <i className="fa-solid fa-magnifying-glass" aria-hidden="true" />
              </button>
            )}
          </div>
        </div>
      </div>
    </nav>
  );
}
