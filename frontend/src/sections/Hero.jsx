import { Link } from 'react-router-dom';
import { Swiper, SwiperSlide } from 'swiper/react';
import { Autoplay, Pagination } from 'swiper/modules';
import { img } from '../config.js';

const slides = [
  {
    image: 'everest.jpg',
    badge: 'Everest Base Camp · 5,364 m',
    h: 'h1',
    title: ['Walk beneath the', 'world’s highest peaks'],
    text: 'Sherpa villages, monastery trails and the Khumbu Glacier, led by local guides.',
    facts: [['Duration', '12–14 days'], ['Highest point', '5,364 m'], ['Best season', 'Mar–May, Oct–Nov']],
    buttons: [
      { to: '/trekking', label: 'Explore this trek', cls: 'hero-button-primary' },
      { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
    ],
  },
  {
    image: 'annapurna.jpg',
    badge: 'Annapurna Circuit · Thorong La 5,416 m',
    h: 'h2',
    title: ['Cross high passes,', 'find your wild'],
    text: 'Follow ancient trails through mountain villages, deep valleys and the Annapurna range.',
    facts: [['Duration', '14–18 days'], ['Highest point', '5,416 m'], ['Best season', 'Mar–May, Oct–Nov']],
    buttons: [
      { to: '/trekking?region=annapurna', label: 'Explore this region', cls: 'hero-button-primary' },
      { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
    ],
  },
  {
    image: 'mustang.jpg',
    badge: 'Upper Mustang · The forbidden kingdom',
    h: 'h2',
    title: ['Discover Nepal’s', 'hidden kingdom'],
    text: 'Explore wind-carved canyons, cliffside monasteries and the timeless culture of Mustang.',
    facts: [['Duration', '10–14 days'], ['Highest point', '4,230 m'], ['Best season', 'May–Oct']],
    buttons: [
      { to: '/destinations', label: 'Explore Mustang', cls: 'hero-button-primary' },
      { to: '/customize-trip', label: 'Customize my trip', cls: 'hero-button-secondary' },
    ],
  },
];

export default function Hero() {
  return (
    <section className="hero-section" aria-label="Featured Nepal adventures">
      <Swiper
        className="heroSwiper"
        modules={[Autoplay, Pagination]}
        loop
        autoplay={{ delay: 3000, disableOnInteraction: false, pauseOnMouseEnter: true }}
        pagination={{ clickable: true }}
      >
        {slides.map((s) => {
          const Heading = s.h;
          return (
            <SwiperSlide
              key={s.image}
              className="hero-slide"
              style={{ backgroundImage: `url('${img(s.image)}')` }}
            >
              <div className="hero-overlay" />
              <div className="container hero-content">
                <span className="hero-badge">
                  <i className="fa-solid fa-mountain" aria-hidden="true" />
                  {s.badge}
                </span>
                <Heading className="hero-title">{s.title[0]}<br />{s.title[1]}</Heading>
                <p>{s.text}</p>
                <div className="hero-buttons">
                  {s.buttons.map((b) => (
                    <Link key={b.label} to={b.to} className={`hero-button ${b.cls}`}>
                      {b.label}
                    </Link>
                  ))}
                </div>
                <dl className="hero-facts">
                  {s.facts.map(([label, value]) => (
                    <div className="hero-fact" key={label}>
                      <dt>{label}</dt>
                      <dd>{value}</dd>
                    </div>
                  ))}
                </dl>
              </div>
            </SwiperSlide>
          );
        })}
      </Swiper>
    </section>
  );
}
