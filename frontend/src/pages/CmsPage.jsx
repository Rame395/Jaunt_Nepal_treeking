import { useParams } from 'react-router-dom';
import useApi from '../hooks/useApi.js';
import { usePageSeo } from '../context/SiteSettingsContext.jsx';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import NotFound from './NotFound.jsx';
import OurVision from './OurVision.jsx';
import LegalDocuments from './LegalDocuments.jsx';
import WhyJauntNepal from './WhyJauntNepal.jsx';
import ResponsibleTravel from './ResponsibleTravel.jsx';
import TermsAndConditions from './TermsAndConditions.jsx';
import PaymentProcedure from './PaymentProcedure.jsx';
import PrivacyPolicy from './PrivacyPolicy.jsx';
import StandardPage from './StandardPage.jsx';
import ReviewsPage from './ReviewsPage.jsx';

// Every standalone page is managed in Admin -> Pages. The "template" chosen there decides the layout.
const TEMPLATES = {
  'our-vision': OurVision,
  'legal-documents': LegalDocuments,
  'why-jaunt-nepal': WhyJauntNepal,
  'responsible-travel': ResponsibleTravel,
  'terms-and-conditions': TermsAndConditions,
  'payment-procedure': PaymentProcedure,
  'privacy-policy': PrivacyPolicy,
  reviews: ReviewsPage,
  standard: StandardPage,
};

export default function CmsPage({ slug: fixedSlug }) {
  const params = useParams();
  const slug = fixedSlug || params.slug;
  const state = useApi(slug ? `/pages/${encodeURIComponent(slug)}` : null);
  const page = state.data;

  usePageSeo({
    title: page ? page.meta_title || `${page.title} | Jaunt Nepal` : undefined,
    description: page ? page.meta_description || page.lead || '' : undefined,
    image: page?.image_url || undefined,
  });

  if (state.error?.status === 404) return <NotFound />;

  if (!page) {
    return (
      <section className="sp-section">
        <div className="container">
          {state.error ? <ApiErrorBox error={state.error} onRetry={state.reload} /> : <Loading text="Loading page…" />}
        </div>
      </section>
    );
  }

  const Template = TEMPLATES[page.template] || StandardPage;
  return <Template page={page} s={page.sections || {}} />;
}
