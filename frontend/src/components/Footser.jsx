import { Link } from 'react-router-dom';
import { LOGO } from '../config.js';

export default function Footer() {
  return (
    <footer className="site-footer">
      <div
        className="footer-scenery"
        style={{ backgroundImage: "url('/images/hero/everest.jpg')" }}
        aria-hidden="true"
      />
      <div className="footer-content">
        <div className="container">
          <div className="footer-main">
            <div className="footer-about">
              <Link className="footer-brand" to="/">
                <img src={LOGO} alt="Jaunt Nepal - Explore the Adventures" className="footer-logo" />
              </Link>
              <p>Your trusted local partner for thoughtful trekking experiences and unforgettable adventures in Nepal.</p>
              <span className="footer-location">
                <i className="fa-solid fa-location-dot" aria-hidden="true" /> Kathmandu, Nepal
              </span>
              <div className="footer-socials" aria-label="Contact Jaunt Nepal">
                <a href="https://wa.me/9779800000000" aria-label="WhatsApp Jaunt Nepal">
                  <i className="fa-brands fa-whatsapp" aria-hidden="true" />
                </a>
                <a href="mailto:info@jauntnepal.com" aria-label="Email Jaunt Nepal">
                  <i className="fa-regular fa-envelope" aria-hidden="true" />
                </a>
              </div>
            </div>

            <nav className="footer-links" aria-label="Activities">
              <h2><i className="fa-solid fa-person-hiking" aria-hidden="true" /> Activities</h2>
              <Link to="/trekking">Trekking in Nepal</Link>
              <Link to="/tours">Nepal Tour Packages</Link>
              <Link to="/activities">Adventure Activities</Link>
              <Link to="/customize-trip">Custom Trips</Link>
            </nav>

            <nav className="footer-links" aria-label="Company">
              <h2><i className="fa-solid fa-mountain-sun" aria-hidden="true" /> Company</h2>
              <Link to="/about">About Jaunt Nepal</Link>
              <Link to="/guides">Meet Our Guides</Link>
              <Link to="/contact">Contact Us</Link>
              <Link to="/blog">Travel Stories</Link>
            </nav>

            <nav className="footer-links" aria-label="Useful links">
              <h2><i className="fa-solid fa-link" aria-hidden="true" /> Useful Links</h2>
              <Link to="/destinations">Destinations</Link>
              <Link to="/#packages">Popular Treks</Link>
              <Link to="/activities">Things to Do</Link>
              <Link to="/customize-trip">Plan Your Trip</Link>
            </nav>

            <div className="footer-newsletter">
              <h2><i className="fa-regular fa-envelope" aria-hidden="true" /> Let’s plan your next trip</h2>
              <p>Get in touch for travel advice, trip ideas and help planning your Nepal adventure.</p>
              <a href="mailto:info@jauntnepal.com?subject=Plan%20my%20Nepal%20trip" className="footer-newsletter-link">
                Email our team <i className="fa-solid fa-paper-plane" aria-hidden="true" />
              </a>
            </div>
          </div>

          <div className="footer-bottom">
            <span>&copy; {new Date().getFullYear()} Jaunt Nepal. All rights reserved.</span>
            <Link to="/" onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}>
              Back to top <i className="fa-solid fa-arrow-up" aria-hidden="true" />
            </Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
