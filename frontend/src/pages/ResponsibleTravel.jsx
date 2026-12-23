import { CmsHero, SpHead, MiniCards, CtaBand } from '../components/CmsBlocks.jsx';

export default function ResponsibleTravel({ page, s }) {
  return (
    <>
      <CmsHero page={page} />

      {!!s.pillars?.length && (
        <section className="sp-section">
          <div className="container">
            <SpHead kicker={s.pillars_kicker} heading={s.pillars_heading} lead={s.pillars_lead} center />

            <div className="sp-resp-grid">
              {s.pillars.map((pillar, i) => (
                <article className="sp-resp-card" key={`${pillar.title}-${i}`}>
                  <span className="sp-icon-badge is-gold">
                    <i className={`fa-solid ${pillar.icon || 'fa-leaf'}`} aria-hidden="true" />
                  </span>
                  <h3>{pillar.title}</h3>
                  <ul className="sp-resp-list">
                    {(pillar.items || []).map((item) => (
                      <li key={item}><i className="fa-solid fa-check" aria-hidden="true" /><span>{item}</span></li>
                    ))}
                  </ul>
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {!!s.etiquette?.length && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <SpHead kicker={s.etiquette_kicker} heading={s.etiquette_heading} lead={s.etiquette_lead} />
            <MiniCards items={s.etiquette} columns={4} gold={false} />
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
              { to: '/contact', label: 'Ask Our Team' },
            ]}
          />
        </div>
      </section>
    </>
  );
}
