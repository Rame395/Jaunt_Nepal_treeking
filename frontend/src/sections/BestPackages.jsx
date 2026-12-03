import { Link } from 'react-router-dom';
import TrekCard from '../components/TrekCard.jsx';
import { Loading } from '../components/Status.jsx';

export default function BestPackages({ treks, loading }) {
  return (
    <section className="best-packages-section" id="packages">
      <div className="container">
        <div className="section-heading">
          <div>
            <span className="section-eyebrow">POPULAR TREKKING PACKAGES</span>
            <h2>Top Treks in Nepal</h2>
          </div>
          <Link className="section-more-link" to="/trekking">
            View All Treks <i className="fa-solid fa-arrow-right ms-1" aria-hidden="true" />
          </Link>
        </div>

        {loading && !treks && <Loading />}
        <div className="row g-3">
          {(treks || []).map((t) => (
            <div className="col-sm-6 col-xl-3" key={t.slug}><TrekCard t={t} /></div>
          ))}
        </div>
      </div>
    </section>
  );
}
