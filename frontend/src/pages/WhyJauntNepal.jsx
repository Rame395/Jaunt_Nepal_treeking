import { CmsHero, SpHead, MiniCards, PillarCards, CtaBand } from '../components/CmsBlocks.jsx';

export default function WhyJauntNepal({ page, s }) {
  const ours = s.our_way || [];
  const others = s.other_way || [];

  return (
    <>
      <CmsHero page={page} />

      {!!s.promises?.length && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <MiniCards items={s.promises} columns={4} />
          </div>
        </section>
      )}

      {!!s.reasons?.length && (
        <section className="sp-section">
          <div className="container">
            <SpHead kicker={s.reasons_kicker} heading={s.reasons_heading} lead={s.reasons_lead} />
            <PillarCards items={s.reasons} />
          </div>
        </section>
      )}

      {(ours.length > 0 || others.length > 0) && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <SpHead kicker="SIDE BY SIDE" heading={s.compare_heading} center />

            <div className="sp-compare-grid">
              <div className="sp-compare-card is-ours">
                <h3><i className="fa-solid fa-circle-check" aria-hidden="true" />With {page.title.replace(/^Why\s+/i, '') || 'Us'}</h3>
                <ul className="sp-check-list">
                  {ours.map((point) => (
                    <li key={point}><i className="fa-solid fa-check" aria-hidden="true" /><span>{point}</span></li>
                  ))}
                </ul>
              </div>

              <div className="sp-compare-card">
                <h3><i className="fa-regular fa-circle-xmark" aria-hidden="true" />Typical Volume Agencies</h3>
                <ul className="sp-check-list">
                  {others.map((point) => (
                    <li key={point}><i className="fa-solid fa-xmark" aria-hidden="true" /><span>{point}</span></li>
                  ))}
                </ul>
              </div>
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
              { to: '/customize-trip', label: 'Customize Your Trip', icon: 'fa-solid fa-arrow-right', primary: true },
              { to: '/trekking', label: 'Browse Treks' },
            ]}
          />
        </div>
      </section>
    </>
  );
}
