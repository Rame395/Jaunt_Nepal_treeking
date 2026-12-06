import { useEffect } from 'react';
import Hero from '../sections/Hero.jsx';
import AssociatedWith from '../sections/AssociatedWith.jsx';
// import TripSearch from '../sections/TripSearch.jsx';
import BestPackages from '../sections/BestPackages.jsx';
import Destinations from '../sections/Destinations.jsx';
import About from '../sections/About.jsx';
import PopularRegions from '../sections/PopularRegions.jsx';
import Stats from '../sections/Stats.jsx';
import ActivitiesPreview from '../sections/ActivitiesPreview.jsx';
import WhyChooseUs from '../sections/WhyChooseUs.jsx';
// import GuidesPreview from '../sections/GuidesPreview.jsx';
import Testimonials from '../sections/Testimonials.jsx';
import LatestBlog from '../sections/LatestBlog.jsx';
import Faq from '../sections/Faq.jsx';
import CtaBanner from '../sections/CtaBanner.jsx';
import useApi from '../hooks/useApi.js';
import { ApiErrorBox } from '../components/Status.jsx';

export default function Home() {
  useEffect(() => {
    document.title = 'Jaunt Nepal | Trekking & Adventures';
    document.body.classList.add('home-page');
    return () => document.body.classList.remove('home-page');
  }, []);

  // One request loads every dynamic section on the home page.
  const home = useApi('/home');
  const d = home.data || {};

  return (
    <>
      <Hero />
      <AssociatedWith />
      {/* <TripSearch /> */}
      {home.error && !home.data && (
        <div className="container mt-4"><ApiErrorBox error={home.error} onRetry={home.reload} /></div>
      )}
      <BestPackages treks={d.treks} loading={home.loading} />
      <Destinations destinations={d.destinations} />
      <About />
      <PopularRegions treks={d.treks} />
      <Stats />
      <ActivitiesPreview activities={d.activities} />
      <WhyChooseUs />
      {/* <GuidesPreview guides={d.guides} /> */}
      <Testimonials testimonials={d.testimonials} />
      <LatestBlog posts={d.posts} />
      <Faq faqs={d.faqs} />
      <CtaBanner />
    </>
  );
}
