import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';

export default function NotFound() {
  return (
    <>
      <PageHero eyebrow="404" title="Page not found" text="The trail you were looking for doesn’t exist." />
      <section className="page-section">
        <div className="container text-center">
          <Link to="/" className="btn btn-brand">Back to Home</Link>
        </div>
      </section>
    </>
  );
}
