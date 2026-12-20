import { Link } from 'react-router-dom';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Autoplay, Pagination } from 'swiper/modules';
import { imageSrc, img } from '../config.js';

const FALLBACK_SLIDES = [
  {
    image: img('everest.jpg'),
    badge: 'Everest Base Camp · 5,364 m',
    h: 'h1',
    title: 'Walk beneath the world’s highest peaks',
    text: 'Sherpa villages, monastery trails and the Khumbu Glacier, led by local guides.',
    buttons: [
      { to: '/trekking', label: 'Explore this trek', cls: 'hero-button-primary' },
      { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
    ],
  },
  {
    image: img('annapurna.jpg'),
    badge: 'Annapurna Circuit · Thorong La 5,416 m',
    h: 'h2',
    title: 'Cross high passes, find your wild',
    text: 'Follow ancient trails through mountain villages, deep valleys and the Annapurna range.',
    buttons: [
      { to: '/regions/annapurna', label: 'Explore this region', cls: 'hero-button-primary' },
      { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
    ],
  },
  {
    image: img('mustang.jpg'),
    badge: 'Upper Mustang · The forbidden kingdom',
    h: 'h2',
    title: 'Discover Nepal’s hidden kingdom',
    text: 'Explore wind-carved canyons, cliffside monasteries and the timeless culture of Mustang.',
    buttons: [
      { to: '/destinations', label: 'Explore Mustang', cls: 'hero-button-primary' },
      { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
    ],
  },
];

export default function Hero({ heroSlides, treks }) {
  const slides = heroSlides?.length
    ? heroSlides.map((s, i) => ({
        image: imageSrc(s, ['everest.jpg', 'annapurna.jpg', 'mustang.jpg'][i % 3]),
        badge: s.badge || '',
        h: i === 0 ? 'h1' : 'h2',
        title: s.title,
        text: s.subtitle || '',
        buttons: [
          s.button_text ? { to: s.button_url || '/trekking', label: s.button_text, cls: 'hero-button-primary' } : null,
          s.secondary_button_text ? { to: s.secondary_button_url || '/customize-trip', label: s.secondary_button_text, cls: 'hero-button-secondary' } : null,
        ].filter(Boolean),
      }))
    : treks?.length
      ? treks.slice(0, 3).map((t, i) => ({
          image: imageSrc(t, ['everest.jpg', 'annapurna.jpg', 'mustang.jpg'][i % 3]),
          badge: [
            t.region ? `${t.region} Region` : '',
            t.altitude ? `${Number(t.altitude).toLocaleString('en-US')} m` : '',
            t.days ? `${t.days} Days` : '',
          ]
            .filter(Boolean)
            .join(' · '),
          h: i === 0 ? 'h1' : 'h2',
          title: t.name,
          text: t.summary || 'Led by experienced local guides across Nepal’s iconic Himalayan trails.',
          buttons: [
            { to: `/trekking/${t.slug}`, label: 'Explore this trek', cls: 'hero-button-primary' },
            { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
          ],
        }))
      : FALLBACK_SLIDES;

  return (
    <section className="hero-section" aria-label="Featured Nepal adventures">
      <Swiper
        className="heroSwiper"
        modules={[Autoplay, Pagination]}
        loop={slides.length > 1}
        autoplay={{ delay: 3000, disableOnInteraction: false, pauseOnMouseEnter: true }}
        pagination={{ clickable: true }}
      >
        {slides.map((s, idx) => {
          const Heading = s.h;
          return (
            <SwiperSlide
              key={`${s.title}-${idx}`}
              className="hero-slide"
              style={{ backgroundImage: `url('${s.image}')` }}
            >
              <div className="hero-overlay" />
              <div className="container hero-content">
                {s.badge && (
                  <span className="hero-badge">
                    <i className="fa-solid fa-mountain" aria-hidden="true" />
                    {s.badge}
                  </span>
                )}
                <Heading className="hero-title">{s.title}</Heading>
                <p>{s.text}</p>
                <div className="hero-buttons">
                  {s.buttons.map((b) => (
                    <Link key={b.label} to={b.to} className={`hero-button ${b.cls}`}>
                      {b.label}
                    </Link>
                  ))}
                </div>
              </div>
            </SwiperSlide>
          );
        })}
      </Swiper>
    </section>
  );
}
