import { useRef } from 'react';
import { Link } from 'react-router-dom';
import { imageSrc, img } from '../config.js';

const DEFAULT_REGION_COPY = {
  everest:
    'Trek beneath the world’s highest peaks, experience authentic Sherpa hospitality in Namche Bazaar, and stand at Everest Base Camp.',
  annapurna:
    'Journey through terraced Gurung villages, blooming rhododendron forests, and dramatic high-altitude passes beneath 8,000 m giants.',
  langtang:
    'A rewarding Himalayan valley close to Kathmandu with Tamang heritage, alpine pastures, and sweeping views from Kyanjin Ri.',
  manaslu:
    'Follow remote trails around the eighth-highest mountain in the world and cross the dramatic Larkya La pass.',
};

const plainText = (html) =>
  String(html || '')
    .replace(/<[^>]+>/g, ' ')
    .replace(/\s+/g, ' ')
    .trim();

const shortText = (value, max = 165) => {
  const clean = plainText(value);
  if (clean.length <= max) return clean;
  const sentenceEnd = clean.slice(0, max + 1).search(/[.!?](?=\s|$)/);
  if (sentenceEnd >= max * 0.55) return clean.slice(0, sentenceEnd + 1);
  return `${clean.slice(0, max).replace(/\s+\S*$/, '')}…`;
};

function findTrek(treks, regionName) {
  return treks?.find((trek) => (trek.region || trek.trek_region?.name || '').toLowerCase() === regionName.toLowerCase());
}

export default function PopularRegions({ regions = [], treks = [] }) {
  const otherDestinationsRef = useRef(null);

  if (!regions?.length) return null;

  const featuredRegions = regions.slice(0, 2);
  const otherDestinations = regions.slice(2);

  const scrollOtherDestinations = (direction) => {
    const container = otherDestinationsRef.current;
    if (!container) return;
    const card = container.querySelector('.other-destination-card');
    const distance = card ? card.getBoundingClientRect().width + 16 : container.clientWidth;
    container.scrollBy({ left: direction * distance, behavior: 'smooth' });
  };

  return (
    <section className="popular-regions" aria-labelledby="popular-regions-title">
      <div className="container popular-regions-content">
        <div className="section-heading">
          <div>
            <span className="section-eyebrow">EXPLORE NEPAL</span>
            <h2 id="popular-regions-title">Popular Trekking Regions</h2>
          </div>
          <Link className="section-more-link" to="/trekking">
            View All Treks <i className="fa-solid fa-arrow-right ms-1" aria-hidden="true" />
          </Link>
        </div>

        <div className="region-slide-pair">
          {featuredRegions.map((region, index) => {
            const trek = findTrek(treks, region.name);
            const regionSlug = region.slug || region.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            const regionUrl = `/regions/${encodeURIComponent(regionSlug)}`;
            const photo = region.image_url || trek?.image_url || img(['everest.jpg', 'annapurna.jpg'][index % 2]);
            const summary = shortText(
              plainText(region.description) ||
                plainText(region.content) ||
                plainText(trek?.summary) ||
                DEFAULT_REGION_COPY[regionSlug] ||
                `Explore Nepal’s ${region.name} Region with experienced local guides, scenic trails, and comfortable teahouse stays.`,
            );

            const facts = [
              trek?.altitude ? ['fa-mountain', `Up to ${Number(trek.altitude).toLocaleString('en-US')} m`] : null,
              trek?.days ? ['fa-calendar-days', `${trek.days} Days`] : null,
              trek?.season ? ['fa-sun', trek.season] : null,
            ].filter(Boolean);

            return (
              <article className="dest-block popular-region-block" key={region.slug || region.name}>
                <div className="about-layout">
                  <div className="about-visual">
                    <Link
                      to={regionUrl}
                      className="region-card-image"
                      aria-label={`Explore ${region.name} region`}
                    >
                      <img src={photo} alt={`${region.name} Himalayan region`} className="about-image" loading="lazy" />
                    </Link>
                    <div className="about-image-caption">
                      <i className="fa-solid fa-location-dot" aria-hidden="true" />
                      <span>0{index + 1} &middot; Featured Region</span>
                    </div>
                  </div>
                  <div className="about-copy">
                    <span className="section-eyebrow">{region.name} Himalaya</span>
                    <h2>{region.name} Region</h2>
                    <p>{summary}</p>
                    {facts.length > 0 && (
                      <ul className="about-points">
                        {facts.map(([icon, label]) => (
                          <li key={label}>
                            <i className={`fa-solid ${icon}`} aria-hidden="true" />
                            {label}
                          </li>
                        ))}
                      </ul>
                    )}
                    <Link to={regionUrl} className="btn btn-brand about-button">
                      Explore {region.name} <i className="fa-solid fa-arrow-right ms-2" aria-hidden="true" />
                    </Link>
                  </div>
                </div>
              </article>
            );
          })}
        </div>

        {otherDestinations.length > 0 && (
          <div className="other-destinations">
            <div className="other-destinations-heading">
              <h3><span />Other popular destinations<span /></h3>
              <div className="other-destinations-controls">
                <button type="button" onClick={() => scrollOtherDestinations(-1)} aria-label="Previous destinations">
                  <i className="fa-solid fa-arrow-left" aria-hidden="true" />
                </button>
                <button type="button" onClick={() => scrollOtherDestinations(1)} aria-label="Next destinations">
                  <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                </button>
              </div>
            </div>
            <div className="other-destinations-window" ref={otherDestinationsRef} role="region" aria-label="Other popular trekking destinations" tabIndex={0}>
              <div className="other-destinations-track">
                <div className="other-destinations-set">
                  {otherDestinations.map((destination, i) => (
                    <Link
                      to={`/regions/${encodeURIComponent(destination.slug)}`}
                      className="other-destination-card"
                      key={destination.slug || destination.name}
                    >
                      <img
                        src={imageSrc(destination, ['mustang.jpg', 'everest.jpg', 'annapurna.jpg'][i % 3])}
                        alt={`${destination.name} region`}
                        loading="lazy"
                      />
                    <span>{destination.name}</span>
                    </Link>
                  ))}
                </div>
              </div>
            </div>
          </div>
        )}
      </div>
    </section>
  );
}
