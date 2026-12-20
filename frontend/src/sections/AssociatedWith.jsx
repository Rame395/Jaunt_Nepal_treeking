import { useRef, useState } from 'react';
import { A11y } from 'swiper/modules';
import { Swiper, SwiperSlide } from 'swiper/react';

const getAbbreviation = (association) =>
  association.abbreviation?.trim() ||
  association.name
    .trim()
    .split(/\s+/)
    .map((word) => word[0])
    .join('')
    .slice(0, 5)
    .toUpperCase();

export default function AssociatedWith({ associations = [] }) {
  const items = Array.isArray(associations) ? associations : [];
  const swiperRef = useRef(null);
  const [navigation, setNavigation] = useState({ previous: false, next: items.length > 1 });

  const updateNavigation = (swiper) => {
    const canNavigate = !swiper.isLocked;
    setNavigation({
      previous: canNavigate && !swiper.isBeginning,
      next: canNavigate && !swiper.isEnd,
    });
  };

  if (!items.length) return null;

  const hasOverflow = navigation.previous || navigation.next;

  return (
    <section className="associated-section" aria-labelledby="associated-heading">
      <div className="container">
        <div className="associated-heading">
          <span className="associated-eyebrow">Official Accreditations</span>
          <h2 id="associated-heading">Associated With</h2>
        </div>
      </div>
      <div className={`associated-carousel${hasOverflow ? ' has-overflow' : ''}`}>
        <button
          type="button"
          className="associated-carousel-arrow"
          aria-label="Previous organizations"
          disabled={!navigation.previous}
          onClick={() => swiperRef.current?.slidePrev()}
        >
          <i className="fa-solid fa-arrow-left" aria-hidden="true" />
        </button>
        <Swiper
          className="associated-swiper"
          modules={[A11y]}
          slidesPerView={1}
          spaceBetween={16}
          breakpoints={{
            576: { slidesPerView: 3, spaceBetween: 24 },
            992: { slidesPerView: 5, spaceBetween: 24 },
          }}
          watchOverflow
          onSwiper={(swiper) => {
            swiperRef.current = swiper;
            updateNavigation(swiper);
          }}
          onSlideChange={updateNavigation}
          onResize={updateNavigation}
          a11y={{ enabled: true }}
        >
          {items.map((association) => (
            <SwiperSlide key={association.id ?? association.name}>
              <div className="associated-logo">
                {association.image_url ? (
                  <img className="associated-logo-image" src={association.image_url} alt="" loading="lazy" />
                ) : (
                  <span className="associated-logo-mark" aria-hidden="true">
                    {getAbbreviation(association)}
                  </span>
                )}
                {/* <span className="associated-logo-wordmark">
                  {association.abbreviation && association.image_url && <strong>{association.abbreviation}</strong>}
                  <span>{association.name}</span>
                </span> */}
              </div>
            </SwiperSlide>
          ))}
        </Swiper>
        <button
          type="button"
          className="associated-carousel-arrow"
          aria-label="Next organizations"
          disabled={!navigation.next}
          onClick={() => swiperRef.current?.slideNext()}
        >
          <i className="fa-solid fa-arrow-right" aria-hidden="true" />
        </button>
      </div>
    </section>
  );
}
