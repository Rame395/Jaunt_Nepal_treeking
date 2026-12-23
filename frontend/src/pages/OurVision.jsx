import { img } from '../config.js';
import { CmsHero, SpHead, PillarCards, CtaBand } from '../components/CmsBlocks.jsx';

export default function OurVision({ page, s }) {
  const photo = s.story_image_url || page.image_url || img('annapurna.jpg');

  return (
    <>
      <CmsHero page={page} />

      {(s.story_heading || s.story_paragraphs?.length) && (
        <section className="sp-section">
          <div className="container">
            <div className="sp-split">
              <div>
                {s.story_kicker && (
                  <span className="sp-kicker">
                    <i className="fa-solid fa-mountain" aria-hidden="true" />
                    {s.story_kicker}
                  </span>
                )}
                {s.story_heading && <h2>{s.story_heading}</h2>}
                {(s.story_paragraphs || []).map((p) => <p key={p}>{p}</p>)}
                {s.quote && <blockquote className="sp-quote">“{s.quote}”</blockquote>}
              </div>

              <div className="sp-photo-frame">
                <img src={photo} alt={page.title} />
                {s.badge_text && (
                  <span className="sp-photo-badge">
                    <i className="fa-solid fa-location-dot" aria-hidden="true" />
                    {s.badge_text}
                  </span>
                )}
              </div>
            </div>
          </div>
        </section>
      )}

      {!!s.pillars?.length && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <SpHead kicker={s.pillars_kicker} heading={s.pillars_heading} lead={s.pillars_lead} center />
            <PillarCards items={s.pillars} gold />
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
              { to: '/trekking', label: 'Explore Treks', icon: 'fa-solid fa-arrow-right', primary: true },
              { to: '/customize-trip', label: 'Plan a Custom Trip' },
            ]}
          />
        </div>
      </section>
    </>
  );
}
