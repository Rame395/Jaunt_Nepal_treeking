import { Link } from 'react-router-dom';
import { SITE, img, waLink } from '../config.js';

export default function CtaBanner() {
  const whatsappHref = waLink('Hello Jaunt Nepal, I would like to plan a trip.');

  return (
    <section className="cta-wrap">
      <div className="container">
        {/* <div
          className="cta-card"
          style={{
            backgroundImage: `linear-gradient(105deg, rgb(36 48 16 / 95%) 0%, rgb(36 48 16 / 80%) 52%, rgb(36 48 16 / 38%) 100%), url('${img('mustang.jpg')}')`,
          }}
        > */}
                <div className="cta-card" style={{ backgroundImage: `linear-gradient(100deg, rgb(2 29 66 / 94%), rgb(1 59 132 / 72%) 55%, rgb(1 59 132 / 20%)), url('${img('mustang.jpg')}')` }}>
          <div className="cta-card-copy">
            <span className="section-eyebrow">Journey beyond limits</span>
            <h2>Ready for your Himalayan adventure?</h2>
            <p>Tell us your dates and interests and our Kathmandu team will design the trip around you — free, with no obligation.</p>
            <div className="cta-card-actions">
              <Link to="/customize-trip" className="btn btn-lg cta-btn-primary">
                Customize my trip <i className="fa-solid fa-arrow-right ms-2" aria-hidden="true" />
              </Link>
              {/* <a href={whatsappHref} target="_blank" rel="noreferrer" className="btn btn-lg cta-btn-glass">
                <i className="fa-brands fa-whatsapp me-2" aria-hidden="true" />WhatsApp us
              </a> */}
            </div>
          </div>
          <a href={whatsappHref} target="_blank" rel="noreferrer" className="cta-card-call" aria-label={`Chat on WhatsApp at ${SITE.phone}`}>
            <span className="cta-wa-badge">
              <i className="fa-brands fa-whatsapp" aria-hidden="true" />
            </span>
            <small>Talk to an expert</small>
            <strong>{SITE.phone}</strong>
            <em className="cta-wa-hint">Instant WhatsApp reply</em>
          </a>
        </div>
      </div>
    </section>
  );
}
