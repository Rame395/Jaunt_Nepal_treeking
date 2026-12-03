import { useEffect } from 'react';
import About from '../sections/About.jsx';
import WhyChooseUs from '../sections/WhyChooseUs.jsx';

export default function AboutPage() {
  useEffect(() => { document.title = 'About Jaunt Nepal | Local Himalayan Trekking Experts'; }, []);
  return (
    <>
      <section className="about-page-hero">
        <div className="container">
          <span className="section-eyebrow">OUR STORY</span>
          <h1>About Jaunt Nepal</h1>
          <p>Local knowledge, thoughtful journeys, and a deep love for the Himalayas.</p>
        </div>
      </section>
      <About />
      <WhyChooseUs />
    </>
  );
}
