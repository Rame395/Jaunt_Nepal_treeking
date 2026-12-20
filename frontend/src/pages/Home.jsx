import { useEffect } from 'react';
import Hero from '../sections/Hero.jsx';
import AssociatedWith from '../sections/AssociatedWith.jsx';
import TopCategories from '../sections/TopCategories.jsx';
import About from '../sections/About.jsx';
import BestPackages from '../sections/BestPackages.jsx';
import PopularRegions from '../sections/PopularRegions.jsx';
import ActivitiesPreview from '../sections/ActivitiesPreview.jsx';
import WhyChooseUs from '../sections/WhyChooseUs.jsx';
import Testimonials from '../sections/Testimonials.jsx';
import LatestBlog from '../sections/LatestBlog.jsx';
import Faq from '../sections/Faq.jsx';
import CtaBanner from '../sections/CtaBanner.jsx';
import useApi from '../hooks/useApi.js';
import { ApiErrorBox } from '../components/Status.jsx';
import { useSiteSettings } from '../context/SiteSettingsContext.jsx';

// Default order; Admin -> Site settings -> Home layout can reorder or hide any of these.
const DEFAULT_ORDER = ['hero', 'associations', 'categories', 'about', 'packages', 'regions', 'activities', 'why', 'testimonials', 'blog', 'faq', 'cta'];

export default function Home() {
  const { home_sections: configured } = useSiteSettings();

  useEffect(() => {
    document.body.classList.add('home-page');
    return () => document.body.classList.remove('home-page');
  }, []);

  // One request loads every dynamic section on the home page.
  const home = useApi('/home');
  const d = home.data || {};

  const sections = {
    hero: () => <Hero heroSlides={d.hero_slides} treks={d.treks} />,
    associations: () => <AssociatedWith associations={d.associations} />,
    categories: () => <TopCategories categories={d.categories} treks={d.treks} />,
    about: () => <About />,
    packages: () => <BestPackages treks={d.treks} loading={home.loading} />,
    regions: () => <PopularRegions regions={d.regions} treks={d.treks} />,
    activities: () => <ActivitiesPreview activities={d.activities} />,
    why: () => <WhyChooseUs />,
    testimonials: () => <Testimonials testimonials={d.testimonials} />,
    blog: () => <LatestBlog posts={d.posts} />,
    faq: () => <Faq faqs={d.faqs} />,
    cta: () => <CtaBanner />,
  };

  const order = Array.isArray(configured) && configured.length
    ? configured.filter((s) => s.enabled !== false).map((s) => s.key)
    : DEFAULT_ORDER;

  return (
    <>
      {home.error && !home.data && (
        <div className="container mt-5 pt-5"><ApiErrorBox error={home.error} onRetry={home.reload} /></div>
      )}
      {order.filter((key) => sections[key]).map((key) => <div className={`home-block home-block-${key}`} key={key} style={{ display: 'contents' }}>{sections[key]()}</div>)}
    </>
  );
}
