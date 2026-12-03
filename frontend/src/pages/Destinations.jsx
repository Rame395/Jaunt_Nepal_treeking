import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import { Async } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';
import { imageSrc } from '../config.js';
import RichText from '../components/RichText.jsx';

export default function Destinations() {
  const destinations = useApi('/destinations');
  return (
    <>
      <PageHero eyebrow="EXPLORE DESTINATIONS" title="Destinations" text="Nepal, Bhutan and Tibet, explored with people who know them well." />
      <section className="page-section alt">
        <div className="container">
          <Async state={destinations}>
            {(list) => list.map((d) => (
              <div className="dest-block" id={d.slug} key={d.slug}>
                <div className="about-layout">
                  <div className="about-visual">
                    <img src={imageSrc(d)} alt={d.name} className="about-image" loading="lazy" />
                    {d.tagline && <div className="about-image-caption"><i className="fa-solid fa-location-dot" /><span>{d.tagline}</span></div>}
                  </div>
                  <div className="about-copy">
                    <span className="section-eyebrow">{(d.tagline || '').toUpperCase()}</span>
                    <h2>{d.name}</h2>
                    <RichText html={d.text} />
                    <ul className="about-points">
                      {(d.highlights || []).map((h) => <li key={h}><i className="fa-solid fa-circle-check" />{h}</li>)}
                    </ul>
                    <Link to={`/trekking?destination=${d.slug}`} className="btn btn-brand about-button">
                      View {d.name} Trips <i className="fa-solid fa-arrow-right ms-2" />
                    </Link>
                  </div>
                </div>
              </div>
            ))}
          </Async>
        </div>
      </section>
    </>
  );
}
