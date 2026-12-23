import { Link } from 'react-router-dom';
import PageHero from './PageHero.jsx';

/** Hero banner shared by every admin-managed page. */
export function CmsHero({ page }) {
  return (
    <PageHero
      eyebrow={page.eyebrow}
      title={page.title}
      text={page.lead}
      imageUrl={page.image_url}
      setTitle={false}
    />
  );
}

/** Section heading: kicker + title + intro text. Renders nothing if all are empty. */
export function SpHead({ kicker, heading, lead, center = false }) {
  if (!kicker && !heading && !lead) return null;
  return (
    <div className={`sp-head${center ? ' is-center' : ''}`}>
      {kicker && <span className="sp-kicker">{kicker}</span>}
      {heading && <h2>{heading}</h2>}
      {lead && <p>{lead}</p>}
    </div>
  );
}

/** Row of small icon cards. */
export function MiniCards({ items, columns = 3, gold = true }) {
  if (!items?.length) return null;
  return (
    <div className={columns === 4 ? 'sp-strip-4' : 'sp-strip-3'}>
      {items.map((item, i) => (
        <div className="sp-mini-card" key={`${item.title}-${i}`}>
          <span className={`sp-icon-badge${gold ? ' is-gold' : ''}`}>
            <i className={`fa-solid ${item.icon || 'fa-circle-check'}`} aria-hidden="true" />
          </span>
          <div>
            <h4>{item.title}</h4>
            {item.text && <p>{item.text}</p>}
          </div>
        </div>
      ))}
    </div>
  );
}

/** Numbered pillar cards (01, 02 …). */
export function PillarCards({ items, gold = false }) {
  if (!items?.length) return null;
  return (
    <div className="sp-pillar-grid">
      {items.map((item, i) => (
        <article className="sp-pillar-card" key={`${item.title}-${i}`}>
          <div className="sp-pillar-top">
            <span className={`sp-icon-badge${gold ? ' is-gold' : ''}`}>
              <i className={`fa-solid ${item.icon || 'fa-star'}`} aria-hidden="true" />
            </span>
            <span className="sp-num">{String(i + 1).padStart(2, '0')}</span>
          </div>
          <h3>{item.title}</h3>
          {item.text && <p>{item.text}</p>}
        </article>
      ))}
    </div>
  );
}

/**
 * Dark call-to-action band. `actions` is a list of
 * { to | href, label, icon, primary, external }.
 */
export function CtaBand({ kicker, heading, text, actions = [], as: Heading = 'h2' }) {
  if (!kicker && !heading && !text) return null;
  return (
    <div className="sp-band">
      <div>
        {kicker && <span className="sp-kicker">{kicker}</span>}
        {heading && <Heading>{heading}</Heading>}
        {text && <p>{text}</p>}
      </div>
      {!!actions.length && (
        <div className="sp-band-actions">
          {actions.map((a) => {
            const cls = a.primary ? 'sp-btn-primary' : 'sp-btn-ghost';
            const inner = (
              <>
                {a.icon && a.iconFirst && <i className={a.icon} aria-hidden="true" />} {a.label}{' '}
                {a.icon && !a.iconFirst && <i className={a.icon} aria-hidden="true" />}
              </>
            );
            return a.to
              ? <Link key={a.label} to={a.to} className={cls}>{inner}</Link>
              : <a key={a.label} href={a.href} className={cls} {...(a.external ? { target: '_blank', rel: 'noreferrer' } : {})}>{inner}</a>;
          })}
        </div>
      )}
    </div>
  );
}

/** Sticky "On this page" index + numbered clause cards (Terms, Privacy). */
export function ClauseDocument({ items, label, footer }) {
  const withIds = (items || []).map((item, i) => ({
    ...item,
    num: String(i + 1).padStart(2, '0'),
    id: `${String(item.title || 'section').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '')}-${i + 1}`,
  }));

  return (
    <div className="sp-doc-layout">
      <aside className="sp-toc" aria-label={label}>
        <p className="sp-toc-title">On This Page</p>
        <ol>
          {withIds.map((item) => (
            <li key={item.id}>
              <a href={`#${item.id}`}><span>{item.num}.</span><span>{item.title}</span></a>
            </li>
          ))}
        </ol>
      </aside>

      <div className="sp-clause-stack">
        {withIds.map((item) => (
          <article className="sp-clause-card" id={item.id} key={item.id}>
            <div className="sp-clause-head">
              <span className="sp-clause-num">{item.num}</span>
              <h2>{item.title}</h2>
            </div>
            {String(item.body || '').split(/\n{2,}/).filter(Boolean).map((p) => <p key={p}>{p}</p>)}
            {!!item.list?.length && (
              <ul className="sp-resp-list" style={{ marginTop: '8px' }}>
                {item.list.map((li) => (
                  <li key={li}><i className="fa-solid fa-check" aria-hidden="true" /><span>{li}</span></li>
                ))}
              </ul>
            )}
          </article>
        ))}
        {footer}
      </div>
    </div>
  );
}
