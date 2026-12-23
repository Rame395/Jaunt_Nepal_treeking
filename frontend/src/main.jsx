import React from 'react';
import { createRoot } from 'react-dom/client';
import { BrowserRouter } from 'react-router-dom';
import 'bootstrap/dist/css/bootstrap.min.css';
import '@fortawesome/fontawesome-free/css/all.min.css';
import 'swiper/css';
import 'swiper/css/pagination';
import './styles/style.css';
import './styles/responsive.css';
import './styles/pages.css';
import './styles/profile.css';
import './styles/theme.css';
import './styles/trek-detail.css';
import './styles/home.css';
import './styles/pages-modern.css';
import './styles/blog-why.css';
import './styles/site-additions.css';
import './styles/standalone-pages.css';
import './styles/design-system.css';
import App from './App.jsx';
import { AuthProvider } from './context/AuthContext.jsx';
import { SiteSettingsProvider } from './context/SiteSettingsContext.jsx';

createRoot(document.getElementById('root')).render(
  <BrowserRouter>
    <AuthProvider>
      <SiteSettingsProvider>
        <App />
      </SiteSettingsProvider>
    </AuthProvider>
  </BrowserRouter>
);
