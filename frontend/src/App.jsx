import { Routes, Route, Navigate, useParams } from 'react-router-dom';
import Topbar from './components/Topbar.jsx';
import Navbar from './components/Navbar.jsx';
import Footer from './components/Footer.jsx';
import ScrollManager from './components/ScrollManager.jsx';
import ScrollEffects from './components/ScrollEffects.jsx';
import Home from './pages/Home.jsx';
import AboutPage from './pages/AboutPage.jsx';
import CmsPage from './pages/CmsPage.jsx';
import Destinations from './pages/Destinations.jsx';
import Trekking from './pages/Trekking.jsx';
import TrekDetail from './pages/TrekDetail.jsx';
import CategoryDetail from './pages/CategoryDetail.jsx';
import RegionDetail from './pages/RegionDetail.jsx';
import Search from './pages/Search.jsx';
import Tours from './pages/Tours.jsx';
import Activities from './pages/Activities.jsx';
import ActivityDetail from './pages/ActivityDetail.jsx';
import Guides from './pages/Guides.jsx';
import Blog from './pages/Blog.jsx';
import Contact from './pages/Contact.jsx';
import Login from './pages/Login.jsx';
import CustomizeTrip from './pages/CustomizeTrip.jsx';
import NotFound from './pages/NotFound.jsx';
import Profile from './pages/Profile.jsx';
import BlogPost from './pages/BlogPost.jsx';
import RequireAuth from './components/RequireAuth.jsx';
import { usePageSeo } from './context/SiteSettingsContext.jsx';

// Old /about/<slug> links now live at /<slug>.
function LegacyAboutRedirect() {
  const { slug } = useParams();
  return <Navigate to={`/${slug}`} replace />;
}

export default function App() {
  usePageSeo();
  return (
    <>
      <ScrollManager />
      <Topbar />
      <Navbar />
      <main>
        <Routes>
          <Route path="/" element={<Home />} />
          <Route path="/about" element={<AboutPage />} />
          <Route path="/about/:slug" element={<LegacyAboutRedirect />} />
          <Route path="/destinations" element={<Destinations />} />
          <Route path="/trekking" element={<Trekking />} />
          <Route path="/trekking/:slug" element={<TrekDetail />} />
          <Route path="/categories/:slug" element={<CategoryDetail />} />
          <Route path="/regions/:slug" element={<RegionDetail />} />
          <Route path="/search" element={<Search />} />
          <Route path="/tours" element={<Tours />} />
          <Route path="/activities" element={<Activities />} />
          <Route path="/activities/:slug" element={<ActivityDetail />} />
          <Route path="/guides" element={<Guides />} />
          <Route path="/blog" element={<Blog />} />
          <Route path="/blog/:slug" element={<BlogPost />} />
          <Route path="/contact" element={<Contact />} />
          <Route path="/login" element={<Login />} />
          <Route path="/customize-trip" element={<CustomizeTrip />} />
          <Route path="/profile" element={<RequireAuth><Profile /></RequireAuth>} />
          {/* Admin -> Pages: Our Vision, Legal Documents, Why Jaunt Nepal, Terms, Privacy, custom pages… */}
          <Route path="/:slug" element={<CmsPage />} />
          <Route path="*" element={<NotFound />} />
        </Routes>
      </main>
      <Footer />
      <ScrollEffects />
    </>
  );
}
