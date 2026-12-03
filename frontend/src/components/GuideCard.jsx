import { waLink } from '../config.js';
import RichText from './RichText.jsx';

export default function GuideCard({ g, showAction = false }) {
  const name = g.name || 'Local guide';
  const initials = name
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((word) => word[0])
    .join('')
    .toUpperCase();
  const languages = g.langs
    ? g.langs.split(',').map((language) => language.trim()).filter(Boolean)
    : [];

  return (
    <article className="card-panel guide-card h-100">
      <div className={`guide-card-media ${g.photo_url ? '' : 'is-placeholder'}`}>
        {g.photo_url
          ? <img src={g.photo_url} alt={`${name}, ${g.role || 'local guide'}`} loading="lazy" decoding="async" />
          : <span className="guide-card-initials" aria-hidden="true">{initials}</span>}
        <span className="guide-card-badge">
          <i className="fa-solid fa-location-dot" aria-hidden="true" />
          {g.focus || 'Based in Nepal'}
        </span>
      </div>

      <div className="guide-card-content">
        <span className="guide-role">{g.role || 'Local guide'}</span>
        <h3>{name}</h3>

        <div className="guide-card-experience">
          <i className="fa-solid fa-person-hiking" aria-hidden="true" />
          <strong>{g.years || 0} years</strong> on the trail
        </div>
        {g.bio && <RichText html={g.bio} className="guide-card-bio" />}

        {languages.length > 0 && (
          <div className="guide-language-list" aria-label="Languages spoken">
            {languages.map((language) => <span key={language}>{language}</span>)}
          </div>
        )}

        {showAction && (
          <a
            className="guide-card-action"
            href={waLink(`Hi Jaunt Nepal, I'd like to ask about trekking with ${name}.`)}
            target="_blank"
            rel="noreferrer"
          >
            Ask about this guide
            <i className="fa-brands fa-whatsapp" aria-hidden="true" />
          </a>
        )}
      </div>
    </article>
  );
}
