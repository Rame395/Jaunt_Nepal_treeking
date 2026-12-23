import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';

function Rating({ value }) {
  const rating = Math.min(5, Math.max(0, Math.round(Number(value) || 0)));

  return (
    <span className="rv-rating" role="img" aria-label={`${rating} out of 5 stars`}>
      {Array.from({ length: 5 }, (_, index) => (
        <i
          key={index}
          className={`fa-${index < rating ? 'solid' : 'regular'} fa-star`}
          aria-hidden="true"
        />
      ))}
    </span>
  );
}

export default function Testimonials({ testimonials }) {
  const [activeIndex, setActiveIndex] = useState(0);
  const [paused, setPaused] = useState(false);
  const [interactionPaused, setInteractionPaused] = useState(false);
  const list = testimonials?.slice(0, 6) || [];
  const currentIndex = list.length ? activeIndex % list.length : 0;
  const rated = list.filter((review) => Number(review.rating) > 0);
  const average = rated.length
    ? rated.reduce((sum, review) => sum + Number(review.rating), 0) / rated.length
    : 0;

  const showReview = (index) => {
    setActiveIndex((index + list.length) % list.length);
  };

  useEffect(() => {
    if (list.length < 2 || paused || interactionPaused) return undefined;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (reducedMotion.matches) return undefined;

    const interval = window.setInterval(() => {
      setActiveIndex((index) => (index + 1) % list.length);
    }, 6500);

    return () => window.clearInterval(interval);
  }, [list.length, paused, interactionPaused]);

  if (!list.length) return null;

  const active = list[currentIndex];
  const initials = active.name
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0])
    .join('')
    .toUpperCase();

  return (
    <section className="rv-section" aria-labelledby="rv-title">
      <div className="container">
        <div className="rv-layout">
          <div className="rv-intro">
            <span className="rv-eyebrow"><span /> NOTES FROM THE TRAIL</span>
            <h2 id="rv-title">The best part of the journey is who you meet.</h2>
            <p className="rv-intro-copy">
              A few words from travelers who explored Nepal with our local crew.
            </p>

            {average > 0 && (
              <div className="rv-summary">
                <strong>{average.toFixed(1)}</strong>
                <div>
                  <Rating value={average} />
                  <span>Average from {rated.length} {rated.length === 1 ? 'review' : 'reviews'}</span>
                </div>
              </div>
            )}

            {list.length > 1 && (
              <div className="rv-controls" aria-label="Review navigation">
                <button type="button" onClick={() => showReview(currentIndex - 1)} aria-label="Previous review">
                  <i className="fa-solid fa-arrow-left" aria-hidden="true" />
                </button>
                <span><strong>{String(currentIndex + 1).padStart(2, '0')}</strong> / {String(list.length).padStart(2, '0')}</span>
                <button type="button" onClick={() => showReview(currentIndex + 1)} aria-label="Next review">
                  <i className="fa-solid fa-arrow-right" aria-hidden="true" />
                </button>
                <button
                  type="button"
                  className="rv-toggle"
                  onClick={() => setPaused((value) => !value)}
                  aria-pressed={paused}
                  aria-label={paused ? 'Resume automatic reviews' : 'Pause automatic reviews'}
                >
                  <i className={`fa-solid ${paused ? 'fa-play' : 'fa-pause'}`} aria-hidden="true" />
                </button>
              </div>
            )}

            <Link to="/reviews" className="rv-all-link">
              Read all reviews <i className="fa-solid fa-arrow-right" aria-hidden="true" />
            </Link>
          </div>

          <div
            className="rv-feature"
            onMouseEnter={() => setInteractionPaused(true)}
            onMouseLeave={() => setInteractionPaused(false)}
            onFocusCapture={() => setInteractionPaused(true)}
            onBlurCapture={(event) => {
              if (!event.currentTarget.contains(event.relatedTarget)) setInteractionPaused(false);
            }}
          >
            <span className="rv-quote-mark" aria-hidden="true">“</span>
            <div className="rv-feature-top">
              <span className="rv-trip"><i className="fa-solid fa-mountain" aria-hidden="true" /> {active.trip || 'A Nepal adventure'}</span>
              <Rating value={active.rating || 5} />
            </div>
            <blockquote key={active.id || active.name}>{active.text}</blockquote>
            <div className="rv-reviewer">
              <span className="rv-reviewer-avatar" aria-hidden="true">{initials}</span>
              <span className="rv-reviewer-info">
                <strong>{active.name}</strong>
                <small>{active.country || 'Jaunt Nepal traveler'}</small>
              </span>
              <i className="fa-solid fa-quote-right rv-reviewer-mark" aria-hidden="true" />
            </div>

            {list.length > 1 && (
              <div className="rv-dots" role="group" aria-label="Choose a review">
                {list.map((review, index) => (
                  <button
                    type="button"
                    key={review.id || review.name}
                    className={index === currentIndex ? 'is-active' : ''}
                    aria-label={`Show review ${index + 1} by ${review.name}`}
                    aria-pressed={index === currentIndex}
                    onClick={() => showReview(index)}
                  />
                ))}
              </div>
            )}
          </div>
        </div>
      </div>
    </section>
  );
}
