import { Link } from 'react-router-dom';
import { img } from '../config.js';

const points = [
  'Local guides who know the trails and communities',
  'Carefully planned treks with your safety in mind',
  'Responsible travel that respects local places',
];

export default function About() {
  return (
    <section className="about-section" id="about">
      <div className="container">
        <div className="about-layout">
          <div className="about-visual">
            <img
              src={img('annapurna.jpg')}
              alt="A Himalayan trail in the Annapurna region"
              className="about-image"
              loading="lazy"
            />
            <div className="about-image-caption">
              <i className="fa-solid fa-location-dot" aria-hidden="true" />
              <span>Made for the mountains. Rooted in Nepal.</span>
            </div>
          </div>

          <div className="about-copy">
            <span className="section-eyebrow">ABOUT JAUNT NEPAL</span>
            <h2>Real adventures, led by people who call Nepal home.</h2>
            <p>
              Based in Kathmandu, we create thoughtful small-group journeys through Nepal's
              mountains and communities. Our local team helps you explore at your own pace,
              with care at every step.
            </p>

            <ul className="about-points">
              {points.map((p) => (
                <li key={p}><i className="fa-solid fa-circle-check" aria-hidden="true" />{p}</li>
              ))}
            </ul>

            <Link to="/about" className="btn btn-brand about-button">
              More About Us <i className="fa-solid fa-arrow-right ms-2" aria-hidden="true" />
            </Link>
          </div>
        </div>
      </div>
    </section>
  );
}
