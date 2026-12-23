import { Link } from 'react-router-dom';
import { SITE } from '../config.js';
import { CmsHero, SpHead } from '../components/CmsBlocks.jsx';

export default function PaymentProcedure({ page, s }) {
  return (
    <>
      <CmsHero page={page} />

      {!!s.steps?.length && (
        <section className="sp-section">
          <div className="container">
            <SpHead kicker={s.steps_kicker} heading={s.steps_heading} lead={s.steps_lead} center />
            <div className="sp-steps-grid">
              {s.steps.map((step, i) => (
                <article className="sp-step-card" key={`${step.title}-${i}`}>
                  <span className="sp-step-num">{String(i + 1).padStart(2, '0')}</span>
                  <h3>{step.title}</h3>
                  {step.text && <p>{step.text}</p>}
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {!!s.methods?.length && (
        <section className="sp-section sp-section-tint">
          <div className="container">
            <SpHead kicker={s.methods_kicker} heading={s.methods_heading} lead={s.methods_lead} />
            <div className="sp-method-grid">
              {s.methods.map((method, i) => (
                <article className="sp-method-card" key={`${method.title}-${i}`}>
                  <span className="sp-icon-badge is-gold">
                    <i className={`fa-solid ${method.icon || 'fa-credit-card'}`} aria-hidden="true" />
                  </span>
                  {method.badge && <span className="sp-doc-tag">{method.badge}</span>}
                  <h3>{method.title}</h3>
                  {method.text && <p>{method.text}</p>}
                </article>
              ))}
            </div>
          </div>
        </section>
      )}

      {(!!s.good_to_know?.length || s.refunds_heading || s.refunds_text) && (
        <section className="sp-section">
          <div className="container">
            <div className="sp-compare-grid">
              {!!s.good_to_know?.length && (
                <div className="sp-notice-box">
                  <h3><i className="fa-solid fa-shield-halved" aria-hidden="true" />Good to Know &amp; Security</h3>
                  <ul className="sp-resp-list">
                    {s.good_to_know.map((item) => (
                      <li key={item}><i className="fa-solid fa-circle-info" aria-hidden="true" /><span>{item}</span></li>
                    ))}
                  </ul>
                </div>
              )}

              {(s.refunds_heading || s.refunds_text) && (
                <div className="sp-pillar-card">
                  <div className="sp-pillar-top">
                    <span className="sp-icon-badge"><i className="fa-solid fa-rotate-left" aria-hidden="true" /></span>
                  </div>
                  {s.refunds_heading && <h3>{s.refunds_heading}</h3>}
                  {s.refunds_text && <p>{s.refunds_text}</p>}
                  <div style={{ marginTop: '20px', display: 'flex', flexWrap: 'wrap', gap: '12px' }}>
                    <Link to="/terms-and-conditions" className="sp-btn-outline">Read Terms &amp; Conditions</Link>
                    <a href={`mailto:${SITE.email}?subject=${encodeURIComponent('Payment & Invoice Enquiry')}`} className="sp-btn-dark">
                      Billing Question? Email Us
                    </a>
                  </div>
                </div>
              )}
            </div>
          </div>
        </section>
      )}
    </>
  );
}
