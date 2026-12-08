import { Fragment, useEffect, useMemo, useRef, useState } from 'react';
import { Link, NavLink, useLocation, useNavigate } from 'react-router-dom';
import { LOGO, imageSrc } from '../config.js';
import { useAuth } from '../context/AuthContext.jsx';
import { ADMIN_URL } from '../api.js';
import { INFO_PAGES, infoPath } from '../data/infoPages.js';
import useApi from '../hooks/useApi.js';
import { useSiteSettings } from '../context/SiteSettingsContext.jsx';

const DEFAULT_DESTINATIONS = [
  { label: 'Nepal', url: '/destinations#nepal' },
  { label: 'Bhutan', url: '/destinations#bhutan' },
  { label: 'Tibet', url: '/destinations#tibet' },
];

const DEFAULT_TREKKING_LINKS = [
  { label: 'Bhutan', url: '/destinations#bhutan' },
  { label: 'Tibet', url: '/destinations#tibet' },
  { label: 'All trips', url: '/tours' },
];

const activities = [
  ['Hiking', 'hiking', 'fa-person-hiking', '1–3 days · Easy to moderate', 'Day hikes and short walks around Nepal.', 'annapurna.jpg'],
  ['Rafting', 'rafting', 'fa-water', '1–3 days · Grade II–IV', 'Paddle Nepal’s rivers with certified local guides.', 'mustang.jpg'],
  ['Jungle Safari', 'safari', 'fa-paw', '2–4 days · Easy', 'Explore Chitwan and Bardia with local naturalists.', 'mustang.jpg'],
  ['Helicopter Tours', 'helicopter', 'fa-helicopter', '3–5 hours · All levels', 'Take in Everest and Annapurna from above.', 'everest.jpg'],
];

const FALLBACK_ACTIVITIES = activities.map(([name, slug, icon, meta, text]) => ({
  name, slug, icon, meta, text,
}));

const FALLBACK_TREKS = [
  { slug: 'everest-base-camp', name: 'Everest Base Camp Trek', region: 'Everest', days: 14, altitude: 5364, difficulty: 'Challenging', image: 'everest.jpg' },
  { slug: 'annapurna-base-camp', name: 'Annapurna Base Camp Trek', region: 'Annapurna', days: 10, altitude: 4130, difficulty: 'Moderate', image: 'annapurna.jpg' },
  { slug: 'langtang-valley', name: 'Langtang Valley Trek', region: 'Langtang', days: 8, altitude: 3870, difficulty: 'Easy–Moderate', image: 'mustang.jpg' },
  { slug: 'manaslu-circuit', name: 'Manaslu Circuit Trek', region: 'Manaslu', days: 16, altitude: 5160, difficulty: 'Challenging', image: 'everest.jpg' },
];

const isExternalUrl = (url) => /^https?:\/\//i.test(String(url || ''));

function ConfiguredNavLink({ to, className, children, onClick }) {
  return isExternalUrl(to)
    ? <a href={to} className={className} target="_blank" rel="noopener noreferrer" onClick={onClick}>{children}</a>
    : <NavLink to={to || '/'} className={className} onClick={onClick}>{children}</NavLink>;
}

export default function Navbar() {
  const [open, setOpen] = useState(false); // mobile collapse
  const [menu, setMenu] = useState(null);  // which dropdown is open
  const [activeRegion, setActiveRegion] = useState('popular');
  const [hoveredSlug, setHoveredSlug] = useState(null);
  const [hoveredActivitySlug, setHoveredActivitySlug] = useState(null);
  const closeTimer = useRef(null);
  const ref = useRef(null);

  const { pathname, search, hash } = useLocation();
  const navigate = useNavigate();
  const { user, logout } = useAuth();
  const siteSettings = useSiteSettings();
  const menuItems = Array.isArray(siteSettings.header_menu) ? siteSettings.header_menu : [];
  const configuredMenu = (key) => menuItems.find((item) => item.key === key);
  const configuredMenuStyle = (key, fallbackOrder) => {
    if (!menuItems.length) return { order: fallbackOrder };
    const index = menuItems.findIndex((item) => item.key === key);
    return { order: index < 0 ? menuItems.length : index, display: index < 0 ? 'none' : undefined };
  };
  const menuLinkProps = (key, fallbackOrder) => {
    const item = configuredMenu(key);
    return {
      label: item?.label || key[0].toUpperCase() + key.slice(1),
      url: item?.url || `/${key}`,
      style: configuredMenuStyle(key, fallbackOrder),
      children: Array.isArray(item?.children) ? item.children : null,
    };
  };
  const treksRes = useApi('/treks');
  const activitiesRes = useApi('/activities');

  const signOut = async () => { setMenu(null); await logout(); navigate('/'); };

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
        count: 0,
      };
      region.count += 1;
      counts.set(key, region);
    });
    return [
      { key: 'popular', label: 'Popular treks', count: allTreks.length },
      ...[...counts.values()]
        .sort((a, b) => a.sortOrder - b.sortOrder || a.regionName.localeCompare(b.regionName))
        .map((region) => ({ ...region, label: `${region.regionName} Region` })),
    ];
  }, [allTreks]);

  const visibleTreks = useMemo(() => {
    if (activeRegion === 'popular') return allTreks.slice(0, 12);
    return allTreks.filter((t) => {
      const regionName = String(t.trek_region?.name || t.region || '').trim();
      const key = t.region_id ? `region-${t.region_id}` : `region-${regionName.toLowerCase()}`;
      return key === activeRegion;
    }).slice(0, 12);
  }, [allTreks, activeRegion]);

  const activeRegionTab = regionTabs.find((tab) => tab.key === activeRegion);

  const previewTrek = useMemo(() => {
    return visibleTreks.find((t) => t.slug === hoveredSlug)
      || visibleTreks[0]
      || allTreks[0]
      || (Array.isArray(treksRes.data) ? null : FALLBACK_TREKS[0]);
  }, [visibleTreks, hoveredSlug, allTreks, treksRes.data]);

  const allActivities = useMemo(() => {
    return activitiesRes.data?.length ? activitiesRes.data : FALLBACK_ACTIVITIES;
  }, [activitiesRes.data]);
  const trekkingMenu = menuLinkProps('trekking', 0);
  const destinationsMenu = menuLinkProps('destinations', 1);
  const toursMenu = menuLinkProps('tours', 2);
  const activitiesMenu = menuLinkProps('activities', 3);
  const aboutMenu = menuLinkProps('about', 4);
  const guidesMenu = menuLinkProps('guides', 5);
  const blogMenu = menuLinkProps('blog', 6);
  const contactMenu = menuLinkProps('contact', 7);
  const trekkingDropdownLinks = trekkingMenu.children || DEFAULT_TREKKING_LINKS;
  const destinationLinks = destinationsMenu.children || DEFAULT_DESTINATIONS;
  const aboutLinks = aboutMenu.children || [
    { label: 'About Jaunt Nepal', url: '/about' },
    ...INFO_PAGES.map((page) => ({ label: page.title, url: infoPath(page.slug) })),
  ];
  const previewActivity = useMemo(() => {
    return allActivities.find((activity) => activity.slug === hoveredActivitySlug) || allActivities[0];
  }, [allActivities, hoveredActivitySlug]);

  useEffect(() => {
    setOpen(false);
    setMenu(null);
  }, [pathname, search, hash]);

  useEffect(() => {
    const onClick = (e) => {
      if (ref.current && !ref.current.contains(e.target)) {
        setMenu(null);
        setOpen(false);
      }
    };
    const onKey = (e) => {
      if (e.key === 'Escape') setMenu(null);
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
    setHoveredSlug(null);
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
/>        </Link>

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
          <ul className="navbar-nav mx-auto align-items-xl-center">
            {/* Main Trekking Mega-Dropdown */}
            <li
              className={'nav-item dropdown mega-dropdown' + (menu === 'trek' ? ' is-open' : '')}
              style={trekkingMenu.style}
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
                <div className="jn-mega-grid">
                  {/* Left column: Region tabs + cross-border */}
                  <div className="jn-mega-side">
                    <span className="jn-mega-eyebrow">Nepal regions</span>
                    <div className="jn-mega-tabs" role="group" aria-label="Trekking regions">
                      {regionTabs.map((tab) => (
                        <Link
                          key={tab.key}
                          to={tab.key === 'popular' ? '/trekking' : `/trekking?region=${encodeURIComponent(tab.slug)}`}
                          className={'jn-mega-tab' + (activeRegion === tab.key ? ' on' : '')}
                          onMouseEnter={() => selectRegion(tab.key)}
                          onClick={() => setMenu(null)}
                        >
                          <span className="jn-mega-tab-left">
                            <span className="jn-mega-dot" aria-hidden="true" />
                            <span>{tab.label}</span>
                          </span>
                          <span className="jn-mega-count">{tab.count}</span>
                        </Link>
                      ))}
                    </div>

                    <div className="jn-mega-also">
                      <span className="jn-mega-eyebrow">More trekking links</span>
                      <div className="jn-mega-also-links">
                        {trekkingDropdownLinks.map((item, index) => (
                          <Fragment key={`${item.label}-${index}`}>
                            {index > 0 && <span aria-hidden="true">·</span>}
                            <ConfiguredNavLink to={item.url} onClick={() => setMenu(null)}>{item.label}</ConfiguredNavLink>
                          </Fragment>
                        ))}
                      </div>
                    </div>
                  </div>

                  {/* Center column: Interactive 2-column route grid */}
                  <div className="jn-mega-center">
                    <div className="jn-mega-head">
                      <div>
                        <h5>
                          {activeRegion === 'popular'
                            ? 'Popular treks in Nepal'
                            : `${activeRegionTab?.regionName || 'Selected'} Region treks`}
                        </h5>
                        <p>
                          {activeRegion === 'popular'
                            ? 'Handpicked routes ranked by seasonal demand across Nepal'
                            : `Curated teahouse & lodge routes in the ${activeRegionTab?.regionName || 'selected'} Himalayas`}
                        </p>
                      </div>
                      <Link
                        to={activeRegion === 'popular' ? '/trekking' : `/trekking?region=${encodeURIComponent(activeRegionTab?.slug || '')}`}
                        className="jn-mega-all"
                        onClick={() => setMenu(null)}
                      >
                        {activeRegion === 'popular' ? 'All Nepal treks' : `Explore ${activeRegionTab?.regionName || 'region'} Region`}
                        <i className="fa-solid fa-arrow-right" />
                      </Link>
                    </div>

                    <div className="jn-mega-routes">
                      {visibleTreks.map((t) => (
                        <Link
                          key={t.slug}
                          to={`/trekking/${t.slug}`}
                          className={'jn-route-item' + (previewTrek?.slug === t.slug ? ' active' : '')}
                          onMouseEnter={() => setHoveredSlug(t.slug)}
                          onFocus={() => setHoveredSlug(t.slug)}
                          onClick={() => setMenu(null)}
                        >
                          <span className="jn-route-name">{t.name}</span>
                          <span className="jn-route-meta">
                            {t.days ? `${t.days}d` : ''}
                            {t.days && t.altitude ? ' · ' : ''}
                            {t.altitude ? `${Number(t.altitude).toLocaleString('en-US')}m` : ''}
                          </span>
                        </Link>
                      ))}
                    </div>

                    <div className="jn-mega-foot">
                      <span>Private &amp; small-group departures from Kathmandu</span>
                      <Link to="/trekking" onClick={() => setMenu(null)}>
                        Compare all Nepal routes <i className="fa-solid fa-arrow-right" />
                      </Link>
                    </div>
                  </div>

                  {/* Right column: Live featured preview card */}
                  <div className="jn-mega-preview">
                    {previewTrek && (
                      <Link
                        to={`/trekking/${previewTrek.slug}`}
                        className="jn-preview-card"
                        onClick={() => setMenu(null)}
                      >
                        <div className="jn-preview-media">
                          <img src={imageSrc(previewTrek)} alt={previewTrek.name} />
                          {previewTrek.difficulty && (
                            <span className="jn-preview-badge">{previewTrek.difficulty}</span>
                          )}
                        </div>
                        <div className="jn-preview-body">
                          <span className="jn-preview-region">{previewTrek.region} Region, Nepal</span>
                          <strong>{previewTrek.name}</strong>
                          <span className="jn-preview-meta">
                            {previewTrek.days ? `${previewTrek.days} days` : ''}
                            {previewTrek.days && previewTrek.altitude ? ' · ' : ''}
                            {previewTrek.altitude ? `${Number(previewTrek.altitude).toLocaleString('en-US')} m` : ''}
                          </span>
                          <span className="jn-preview-cta">
                            View itinerary <i className="fa-solid fa-arrow-right" />
                          </span>
                        </div>
                      </Link>
                    )}
                  </div>
                </div>
              </div>
            </li>

            <li
              className={'nav-item dropdown' + (menu === 'dest' ? ' is-open' : '')}
              style={destinationsMenu.style}
              onMouseEnter={() => openMenuHover('dest')}
              onMouseLeave={closeMenuHover}
            >
              <a
                className={'nav-link dropdown-toggle jn-nav-trigger' + (menu === 'dest' ? ' is-open' : '')}
                href={destinationsMenu.url}
                aria-expanded={menu === 'dest'}
                onClick={toggle('dest')}
              >
                {destinationsMenu.label} <i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
              </a>
              <ul className={'dropdown-menu' + (menu === 'dest' ? ' show' : '')}>
                {destinationLinks.map((item, index) => (
                  <li key={`${item.label}-${index}`}><ConfiguredNavLink className="dropdown-item" to={item.url || '/destinations'}>{item.label}</ConfiguredNavLink></li>
                ))}
              </ul>
            </li>

            <li className="nav-item" style={toursMenu.style}><ConfiguredNavLink to={toursMenu.url} className={cls}>{toursMenu.label}</ConfiguredNavLink></li>

            <li
              className={'nav-item dropdown mega-dropdown activities-mega-dropdown' + (menu === 'act' ? ' is-open' : '')}
              style={activitiesMenu.style}
              onMouseEnter={() => openMenuHover('act')}
              onMouseLeave={closeMenuHover}
            >
              <a
                className={'nav-link dropdown-toggle jn-nav-trigger' + (menu === 'act' ? ' is-open' : '')}
                href={activitiesMenu.url}
                aria-expanded={menu === 'act'}
                onClick={toggle('act')}
              >
                {activitiesMenu.label} <i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
              </a>
              <div className={'dropdown-menu mega-menu jn-mega activities-mega' + (menu === 'act' ? ' show' : '')}>
                <div className="jn-mega-grid">
                  <div className="jn-mega-side">
                    <span className="jn-mega-eyebrow">Make the most of Nepal</span>
                    <p className="jn-mega-side-copy">
                      Add a day on the river, a wildlife safari, or a scenic flight to your trip.
                    </p>
                    <div className="jn-mega-also">
                      <span className="jn-mega-eyebrow">Plan your adventure</span>
                      <div className="jn-mega-also-links">
                        <Link to="/activities" onClick={() => setMenu(null)}>All activities</Link>
                        <span aria-hidden="true">·</span>
                        <Link to="/customize-trip" onClick={() => setMenu(null)}>Build a trip</Link>
                      </div>
                    </div>
                  </div>

                  <div className="jn-mega-center">
                    <div className="jn-mega-head">
                      <div>
                        <h5>Adventure activities</h5>
                        <p>Find an experience to make your Nepal trip your own.</p>
                      </div>
                      <Link to="/activities" className="jn-mega-all" onClick={() => setMenu(null)}>
                        All activities <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                      </Link>
                    </div>

                    <div className="jn-mega-routes jn-activity-routes">
                      {allActivities.map((activity) => (
                        <Link
                          key={activity.slug}
                          to={`/activities#${activity.slug}`}
                          className={'jn-route-item jn-activity-item' + (previewActivity?.slug === activity.slug ? ' active' : '')}
                          onMouseEnter={() => setHoveredActivitySlug(activity.slug)}
                          onFocus={() => setHoveredActivitySlug(activity.slug)}
                          onClick={() => setMenu(null)}
                        >
                          <span className="jn-route-name">
                            <i className={`fa-solid ${activity.icon || 'fa-person-hiking'}`} aria-hidden="true" />
                            {activity.name}
                          </span>
                          <span className="jn-route-meta">{activity.meta || 'Explore in Nepal'}</span>
                        </Link>
                      ))}
                    </div>

                    <div className="jn-mega-foot">
                      <span>Pair an activity with a trek or custom tour.</span>
                      <Link to="/customize-trip" onClick={() => setMenu(null)}>
                        Plan your trip <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                      </Link>
                    </div>
                  </div>

                  <div className="jn-mega-preview">
                    {previewActivity && (
                      <Link
                        to={`/activities#${previewActivity.slug}`}
                        className="jn-preview-card"
                        onClick={() => setMenu(null)}
                      >
                        <div className="jn-preview-media">
                          <img
                            src={imageSrc(
                              previewActivity,
                              activities.find(([, slug]) => slug === previewActivity.slug)?.[5] || 'everest.jpg',
                            )}
                            alt={previewActivity.name}
                          />
                          <span className="jn-preview-badge">Nepal activity</span>
                        </div>
                        <div className="jn-preview-body">
                          <span className="jn-preview-region">Adventure in Nepal</span>
                          <strong>{previewActivity.name}</strong>
                          <span className="jn-preview-meta">{previewActivity.meta || 'Ask us to plan your experience'}</span>
                          <span className="jn-preview-cta">
                            View activity <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                          </span>
                        </div>
                      </Link>
                    )}
                  </div>
                </div>
              </div>
            </li>

            <li
              className={'nav-item dropdown' + (menu === 'about' ? ' is-open' : '')}
              style={aboutMenu.style}
              onMouseEnter={() => openMenuHover('about')}
              onMouseLeave={closeMenuHover}
            >
              <a
                className={'nav-link dropdown-toggle jn-nav-trigger' + (menu === 'about' ? ' is-open' : '')}
                href={aboutMenu.url}
                aria-expanded={menu === 'about'}
                onClick={toggle('about')}
              >
                {aboutMenu.label} <i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
              </a>
              <ul className={'dropdown-menu about-menu' + (menu === 'about' ? ' show' : '')}>
                {aboutLinks.map((item, index) => (
                  <li key={`${item.label}-${index}`}><ConfiguredNavLink className="dropdown-item" to={item.url || '/about'}>{item.label}<i className="fa-solid fa-chevron-right" aria-hidden="true" /></ConfiguredNavLink></li>
                ))}
              </ul>
            </li>

            <li className="nav-item" style={guidesMenu.style}><ConfiguredNavLink to={guidesMenu.url} className={cls}>{guidesMenu.label}</ConfiguredNavLink></li>
            <li className="nav-item" style={blogMenu.style}><ConfiguredNavLink to={blogMenu.url} className={cls}>{blogMenu.label}</ConfiguredNavLink></li>
            <li className="nav-item" style={contactMenu.style}><ConfiguredNavLink to={contactMenu.url} className={cls}>{contactMenu.label}</ConfiguredNavLink></li>
            {menuItems.filter((item) => !['trekking', 'destinations', 'tours', 'activities', 'about', 'guides', 'blog', 'contact'].includes(item.key)).map((item, index) => (
              <li className="nav-item" key={item.key || item.url || index} style={{ order: menuItems.indexOf(item) }}>
                {item.children?.length ? (
                  <div className={'dropdown' + (menu === `custom-${index}` ? ' show' : '')}>
                    <a className="nav-link dropdown-toggle jn-nav-trigger" href={item.url || '#'} onClick={toggle(`custom-${index}`)} aria-expanded={menu === `custom-${index}`}>
                      {item.label}<i className="fa-solid fa-chevron-down jn-chev" aria-hidden="true" />
                    </a>
                    <ul className={'dropdown-menu' + (menu === `custom-${index}` ? ' show' : '')}>
                      {item.children.map((child, childIndex) => <li key={`${child.label}-${childIndex}`}><ConfiguredNavLink className="dropdown-item" to={child.url} onClick={() => setMenu(null)}>{child.label}</ConfiguredNavLink></li>)}
                    </ul>
                  </div>
                ) : <ConfiguredNavLink to={item.url} className={cls}>{item.label}</ConfiguredNavLink>}
              </li>
            ))}
          </ul>

          <div className="nav-actions d-flex align-items-center gap-3">
            {user ? (
              <div className="dropdown">
                <button type="button" className="user-menu-btn" onClick={toggle('user')} aria-expanded={menu === 'user'}>
                  {user.avatar_url
                    ? <img src={user.avatar_url} alt="" className="nav-avatar" />
                    : <span className="nav-avatar">{user.name.split(' ').map((w) => w[0]).join('').slice(0, 2).toUpperCase()}</span>}
                  <span className="d-none d-xxl-inline">{user.name.split(' ')[0]}</span>
                  <i className="fa-solid fa-chevron-down small" />
                </button>
                <ul className={'dropdown-menu dropdown-menu-end user-menu' + (menu === 'user' ? ' show' : '')}>
                  <li className="dropdown-header"><strong className="d-block text-dark">{user.name}</strong><small>{user.email}</small></li>
                  <li><hr className="dropdown-divider" /></li>
                  <li><Link className="dropdown-item" to="/profile"><i className="fa-regular fa-user me-2" />My profile</Link></li>
                  <li><Link className="dropdown-item" to="/profile?tab=bookings"><i className="fa-regular fa-calendar-check me-2" />My bookings</Link></li>
                  <li><Link className="dropdown-item" to="/profile?tab=edit"><i className="fa-regular fa-pen-to-square me-2" />Edit profile</Link></li>
                  {user.is_admin && <li><a className="dropdown-item" href={ADMIN_URL} target="_blank" rel="noreferrer"><i className="fa-solid fa-gauge-high me-2" />Admin dashboard</a></li>}
                  <li><hr className="dropdown-divider" /></li>
                  <li><button type="button" className="dropdown-item text-danger" onClick={signOut}><i className="fa-solid fa-right-from-bracket me-2" />Log out</button></li>
                </ul>
              </div>
            ) : (
              <Link to="/login" className="login-link"><i className="fa-regular fa-user me-1" />Login</Link>
            )}
            <Link to="/customize-trip" className="btn btn-brand">Plan a Trip</Link>
          </div>
        </div>
      </div>
    </nav>
  );
}
