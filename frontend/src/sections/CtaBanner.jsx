import { Link } from 'react-router-dom';
import { SITE, img, telLink, waLink } from '../config.js';

export default function CtaBanner() {
  return (
    <section className="cta-wrap">
      <div className="container">
        <div className="cta-card" style={{ backgroundImage: `linear-gradient(100deg, rgb(2 29 66 / 94%), rgb(1 59 132 / 72%) 55%, rgb(1 59 132 / 20%)), url('${img('mustang.jpg')}')` }}>
          <div className="cta-card-copy">
            <span className="section-eyebrow">Journey beyond limits</span>
            <h2>Ready for your Himalayan adventure?</h2>
            <p>Tell us your dates and interests and our Kathmandu team will design the trip around you — free, with no obligation.</p>
            <div className="d-flex flex-wrap gap-2">
              <Link to="/customize-trip" className="btn btn-gold btn-lg">Customize my trip</Link>
              <a href={waLink('Hello Jaunt Nepal, I would like to plan a trip.')} target="_blank" rel="noreferrer" className="btn btn-glass btn-lg"><i className="fa-brands fa-whatsapp me-2" />WhatsApp us</a>
            </div>
          </div>
          <a href={telLink()} className="cta-card-call">
            <span><i className="fa-solid fa-phone" /></span>
            <small>Talk to an expert</small>
            <strong>{SITE.phone}</strong>
          </a>
        </div>
      </div>
    </section>
  );
}
