import { Link } from 'react-router-dom';
import { img } from '../config.js';

const regions = [
  {
    name: 'Everest',
    image: 'everest.jpg',
    description: 'Trek to the world’s highest peaks, discover Sherpa culture and walk to Everest Base Camp.',
    altitude: '5,364 m',
    days: '12–18 days',
    difficulty: 'Challenging',
  },
  {
    name: 'Annapurna',
    image: 'annapurna.jpg',
    description: 'Explore a diverse landscape of mountain villages, rhododendron forests and high passes.',
    altitude: '4,130 m',
    days: '7–21 days',
    difficulty: 'Moderate',
  },
  {
    name: 'Manaslu',
    image: 'everest.jpg',
    description: 'Follow remote trails around the eighth-highest mountain and cross the Larkya La pass.',
    altitude: '5,106 m',
    days: '14–18 days',
    difficulty: 'Challenging',
  },
  {
    name: 'Langtang',
    image: 'mustang.jpg',
    description: 'A rewarding trek close to Kathmandu, with Tamang villages and sweeping mountain views.',
    altitude: '3,870 m',
    days: '6–10 days',
    difficulty: 'Easy–Moderate',
  },
];

const otherDestinations = [
  { name: 'Langtang', image: 'mustang.jpg' },
  { name: 'Manaslu', image: 'everest.jpg' },
  { name: 'Kanchenjunga', image: 'annapurna.jpg' },
  { name: 'Makalu', image: 'everest.jpg' },
];

function findTrek(treks, region) {
  return treks?.find((trek) => trek.region?.toLowerCase() === region.toLowerCase());
}

export default function PopularRegions({ treks = [] }) {
  return (
    <section className="popular-regions" aria-labelledby="popular-regions-title">
      <header className="popular-regions-heading" style={{ backgroundImage: `url('${img('everest.jpg')}')` }}>
        <div className="container">
          <span className="section-eyebrow">EXPLORE NEPAL</span>
          <h2 id="popular-regions-title">Popular Trekking <span>Regions</span></h2>
          <p>Discover Nepal’s world-renowned trekking regions, from Everest to Annapurna and beyond.</p>
        </div>
      </header>

      <div className="container popular-regions-content">
        <div className="row g-4">
          {regions.map((region) => {
            const trek = findTrek(treks, region.name);
            const regionSlug = trek?.trek_region?.slug || region.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            const regionUrl = `/trekking?region=${encodeURIComponent(regionSlug)}`;

            return (
              <div className="col-md-6" key={region.name}>
                <article className="region-card">
                  <Link
                    to={regionUrl}
                    className="region-card-image"
                    aria-label={`Explore ${region.name} region`}
                  >
                    <img src={trek?.image_url || img(region.image)} alt={`${region.name} Himalayan region`} loading="lazy" />
                    <span className="region-location">
                      <i className="fa-solid fa-location-dot" aria-hidden="true" />
                      {region.name} Region
                    </span>
                  </Link>
                  <div className="region-card-body">
                    <h3>{region.name} Region</h3>
                    <p>{region.description}</p>
                    <ul className="region-facts" aria-label={`${region.name} trek information`}>
                      <li><i className="fa-solid fa-mountain" aria-hidden="true" />{trek?.altitude ? `${Number(trek.altitude).toLocaleString()} m` : region.altitude}</li>
                      <li><i className="fa-regular fa-calendar" aria-hidden="true" />{trek?.days ? `${trek.days} days` : region.days}</li>
                      <li><i className="fa-solid fa-signal" aria-hidden="true" />{trek?.difficulty || region.difficulty}</li>
                    </ul>
                    <Link to={regionUrl} className="region-link">
                      Explore Region <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                    </Link>
                  </div>
                </article>
              </div>
            );
          })}
        </div>

        <div className="other-destinations">
          <h3><span />Other popular destinations<span /></h3>
          <div className="other-destinations-window" role="group" aria-label="Other popular trekking destinations">
            <div className="other-destinations-track">
              {[false, true].map((isDuplicate) => (
                <div
                  className={`other-destinations-set ${isDuplicate ? 'is-duplicate' : ''}`}
                  key={isDuplicate ? 'duplicate' : 'destinations'}
                  aria-hidden={isDuplicate}
                >
                  {otherDestinations.map((destination) => (
                    <Link
                      to="/trekking"
                      className="other-destination-card"
                      key={destination.name}
                      tabIndex={isDuplicate ? -1 : undefined}
                    >
                      <img src={img(destination.image)} alt="" loading="lazy" />
                      <span><i className="fa-solid fa-location-dot" aria-hidden="true" />{destination.name}</span>
                    </Link>
                  ))}
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
