import { Link } from 'react-router-dom';
import { LOGO, SITE, waLink } from '../config.js';
import RichText from './RichText.jsx';
import { socialIconClass } from './Topbar.jsx';
import { useSiteSettings } from '../context/SiteSettingsContext.jsx';

export default function Footer() {
  const settings = useSiteSettings();
  const columns = settings.footer_columns || [];
  const socials = (settings.social_links || []).filter((item) => item?.url && /^https:\/\//i.test(item.url));
  const footerSocials = socials.some((item) => String(item.label || '').toLowerCase() === 'whatsapp')
    ? socials
    : [...socials, { label: 'WhatsApp', url: waLink() }];
  const internalLink = (url) => String(url || '').startsWith('/');

  return (
    <footer className="ft">
      <div className="ft-scenery" aria-hidden="true">
        <img className="ft-hills" src="/images/footer-scenery.svg" alt="" />
        <span className="ft-hills-color" />
      </div>

      <div className="ft-body">
        <div className="container">
          <div className="ft-grid">
            <div className="ft-about">
              <Link to="/" className="ft-logo" aria-label="Jaunt Nepal home">
                <img src={LOGO} alt={`${settings.site_name || 'Jaunt Nepal'} logo`} />
              </Link>
              <RichText html={settings.footer_about || 'A Kathmandu-based team of guides and planners. We run treks, tours and activities across Nepal, and we answer our own emails.'} />
              <ul className="ft-contact">
                <li><i className="fa-solid fa-location-dot" aria-hidden="true" />{SITE.address}</li>
                <li><a href={`mailto:${SITE.email}`}><i className="fa-regular fa-envelope" aria-hidden="true" />{SITE.email}</a></li>
                <li><a href={waLink()}><i className="fa-brands fa-whatsapp" aria-hidden="true" />{SITE.phone}</a></li>
              </ul>
            </div>

            {columns.map((column, index) => (
              <nav className="ft-col" aria-label={column.title || `Footer links ${index + 1}`} key={`${column.title}-${index}`}>
                <h2>{column.title}</h2>
                {(column.links || []).map((item, linkIndex) => (
                  internalLink(item.url)
                    ? <Link key={`${item.label}-${linkIndex}`} to={item.url}>{item.label}</Link>
                    : <a key={`${item.label}-${linkIndex}`} href={item.url} target="_blank" rel="noopener noreferrer">{item.label}</a>
                ))}
                {index === columns.length - 1 && !!footerSocials.length && (
                  <div className="ft-social" role="group" aria-label="Follow us">
                    {footerSocials.map((item, socialIndex) => (
                      <a key={`${item.label}-${socialIndex}`} href={item.url} aria-label={item.label} title={item.label} data-social={String(item.label || '').toLowerCase()} target="_blank" rel="noopener noreferrer">
                        <i className={socialIconClass(item.label)} aria-hidden="true" />
                      </a>
                    ))}
                  </div>
                )}
              </nav>
            ))}
          </div>

          <div className="ft-bottom">
            <span>{settings.footer_copyright || `© ${new Date().getFullYear()} ${SITE.name}. All rights reserved.`}</span>
            <Link to="/" onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}>Back to top</Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
