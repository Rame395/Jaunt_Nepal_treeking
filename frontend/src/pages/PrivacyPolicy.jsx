import { SITE } from '../config.js';
import { CmsHero, MiniCards, CtaBand, ClauseDocument } from '../components/CmsBlocks.jsx';

export default function PrivacyPolicy({ page, s }) {
  return (
    <>
      <CmsHero page={page} />

      {!!s.commitments?.length && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <MiniCards items={s.commitments} />
          </div>
        </section>
      )}

      <section className="sp-section">
        <div className="container">
          <ClauseDocument
            items={s.policy_sections}
            label={`${page.title} sections`}
            footer={(
              <CtaBand
                as="h3"
                kicker={s.cta_kicker}
                heading={s.cta_heading}
                text={s.cta_text}
                actions={[
                  { href: `mailto:${SITE.email}?subject=${encodeURIComponent('Privacy & Data Request')}`, label: 'Email Privacy Team', icon: 'fa-regular fa-envelope', iconFirst: true, primary: true },
                  { to: '/contact', label: 'Contact Us' },
                ]}
              />
            )}
          />
        </div>
      </section>
    </>
  );
}
