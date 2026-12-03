import { Link } from 'react-router-dom';
import { SITE, img, telLink } from '../config.js';

const features = [
  ['fa-award', 'Local Expertise', 'Born in the Himalaya — we know every trail, teahouse and family on the way.'],
  ['fa-user-shield', 'Safety First', 'First-aid trained guides, daily health checks and a rescue plan on every trek.'],
  ['fa-hand-holding-dollar', 'Honest Pricing', 'No hidden fees. What we quote is what you pay — permits and transfers included.'],
  ['fa-leaf', 'Responsible Travel', 'Fair wages and insurance for porters, and support for the villages we visit.'],
];

export default function WhyChooseUs() {
  return (
    <section className="why2">
      <div className="container">
        <div className="row g-5 align-items-center">
          {/* Image collage */}
          <div className="col-lg-6">
            <div className="why2-visual">
              <img className="why2-img-main" src={img('everest.jpg')} alt="Trekkers below Everest" loading="lazy" />
              <img className="why2-img-small" src={img('annapurna.jpg')} alt="Annapurna trail" loading="lazy" />
              <div className="why2-years">
                <strong>15+</strong>
                <span>Years of<br />experience</span>
              </div>
              <div className="why2-rating">
                <span className="why2-rating-icon"><i className="fa-solid fa-star" /></span>
                <div><strong>4.9 / 5</strong><small>Traveller rating</small></div>
              </div>
            </div>
          </div>

          {/* Copy + features */}
          <div className="col-lg-6">
            <span className="section-eyebrow">Why choose Jaunt Nepal</span>
            <h2 className="why2-title">Your trusted local partner in the <span>Himalaya</span></h2>
            <p className="why2-lead">
              We are a Kathmandu-based team of guides and planners. Small groups, real local knowledge and
              a team that answers your messages — before, during and after your trek.
            </p>

            <div className="why2-features">
              {features.map(([icon, title, text], i) => (
                <div className="why2-feature" key={title}>
                  <span className="why2-icon"><i className={`fa-solid ${icon}`} aria-hidden="true" /></span>
                  <div>
                    <h3><small>0{i + 1}</small>{title}</h3>
                    <p>{text}</p>
                  </div>
                </div>
              ))}
            </div>

            <div className="why2-actions">
              <Link to="/customize-trip" className="btn btn-brand px-4 py-2">Plan my trip <i className="fa-solid fa-arrow-right ms-2" /></Link>
              <a href={telLink()} className="why2-call">
                <span><i className="fa-solid fa-phone" /></span>
                <div><small>Have questions?</small><strong>{SITE.phone}</strong></div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
