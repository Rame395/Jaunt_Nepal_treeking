import { SITE } from '../config.js';
import { useSiteSettings } from '../context/SiteSettingsContext.jsx';

export const socialIconClass = (label) => ({
  facebook: 'fa-brands fa-facebook-f',
  instagram: 'fa-brands fa-instagram',
  tiktok: 'fa-brands fa-tiktok',
  whatsapp: 'fa-brands fa-whatsapp',
  youtube: 'fa-brands fa-youtube',
  linkedin: 'fa-brands fa-linkedin-in',
  x: 'fa-brands fa-x-twitter',
}[String(label || '').toLowerCase()] || 'fa-solid fa-link');

export default function Topbar() {
  const settings = useSiteSettings();
  const socials = (settings.social_links || []).filter((item) => item?.url && /^https:\/\//i.test(item.url));

  return (
    <div className="topbar">
      <div className="container">
        <div className="d-flex justify-content-between align-items-center">
          <div className="topbar-contact d-flex align-items-center gap-3">
            {SITE.address && <span><i className="fa-solid fa-location-dot me-1" />{SITE.address}</span>}
            {SITE.email && (
              <a href={`mailto:${SITE.email}`}><i className="fa-regular fa-envelope me-1" />{SITE.email}</a>
            )}
            {SITE.phone && (
              <a href={`tel:${SITE.phone}`}><i className="fa-solid fa-phone me-1" />{SITE.phone}</a>
            )}
          </div>
          {!!socials.length && <div className="topbar-social d-flex align-items-center gap-3">
            <span className="d-none d-lg-inline">Follow Us:</span>
            {socials.map((item, index) => <a key={`${item.label}-${index}`} href={item.url} aria-label={item.label} target="_blank" rel="noopener noreferrer"><i className={socialIconClass(item.label)} /></a>)}
          </div>}
        </div>
      </div>
      {settings.header_notice && <div className="site-header-notice">{settings.header_notice}</div>}
    </div>
  );
}
