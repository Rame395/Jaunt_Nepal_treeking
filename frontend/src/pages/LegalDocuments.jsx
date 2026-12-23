import { SITE, waLink } from '../config.js';
import { CmsHero, SpHead, MiniCards, CtaBand } from '../components/CmsBlocks.jsx';

export default function LegalDocuments({ page, s }) {
  const documents = s.documents || [];

  return (
    <>
      <CmsHero page={page} />

      {!!s.highlights?.length && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <MiniCards items={s.highlights} />
          </div>
        </section>
      )}

      {!!documents.length && (
        <section className="sp-section">
          <div className="container">
            <SpHead kicker={s.docs_kicker} heading={s.docs_heading} lead={s.docs_lead} />

            <div className="sp-doc-grid">
              {documents.map((doc, i) => (
                <article className="sp-doc-card" key={`${doc.title}-${i}`}>
                  <div className="sp-doc-top">
                    <span className="sp-icon-badge">
                      <i className={`fa-solid ${doc.icon || 'fa-file-contract'}`} aria-hidden="true" />
                    </span>
                    <div>
                      {doc.tag && <span className="sp-doc-tag">{doc.tag}</span>}
                      <h3>{doc.title}</h3>
                      {doc.note && <p>{doc.note}</p>}
                    </div>
                  </div>

                  <div className="sp-doc-foot">
                    <span className="sp-status-pill">
                      <i className="fa-solid fa-circle-check" aria-hidden="true" />
                      Active &amp; Verified
                    </span>
                    {doc.file_url ? (
                      <a href={doc.file_url} target="_blank" rel="noreferrer" className="sp-btn-outline">
                        View Document <i className="fa-solid fa-arrow-up-right-from-square" aria-hidden="true" />
                      </a>
                    ) : (
                      <a
                        href={`mailto:${SITE.email}?subject=${encodeURIComponent(`Document Request: ${doc.title}`)}`}
                        className="sp-btn-outline"
                      >
                        Request a Copy <i className="fa-regular fa-envelope" aria-hidden="true" />
                      </a>
                    )}
                  </div>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      <section className="sp-section">
        <div className="container">
          <CtaBand
            kicker={s.cta_kicker}
            heading={s.cta_heading}
            text={s.cta_text}
            actions={[
              { href: `mailto:${SITE.email}?subject=${encodeURIComponent('Legal Documents Request')}`, label: 'Email Us', icon: 'fa-regular fa-envelope', iconFirst: true, primary: true },
              { href: waLink('Hello, I would like to request copies of your legal documents.'), label: 'WhatsApp', icon: 'fa-brands fa-whatsapp', iconFirst: true, external: true },
              { to: '/contact', label: 'Contact Page' },
            ]}
          />
        </div>
      </section>
    </>
  );
}
