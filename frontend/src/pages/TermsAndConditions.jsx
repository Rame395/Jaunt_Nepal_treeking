import { SITE } from '../config.js';
import { CmsHero, MiniCards, CtaBand, ClauseDocument } from '../components/CmsBlocks.jsx';

export default function TermsAndConditions({ page, s }) {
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

      <section className="sp-section">
        <div className="container">
          <ClauseDocument
            items={s.clauses}
            label={`${page.title} sections`}
            footer={(
              <CtaBand
                as="h3"
                kicker={s.cta_kicker}
                heading={s.cta_heading}
                text={s.cta_text}
                actions={[
                  { href: `mailto:${SITE.email}?subject=${encodeURIComponent(`Question about ${page.title}`)}`, label: `Email ${SITE.email}`, primary: true },
                  { to: '/payment-procedure', label: 'Payment Procedure' },
                ]}
              />
            )}
          />
        </div>
      </section>
    </>
  );
}
