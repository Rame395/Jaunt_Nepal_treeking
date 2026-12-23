import RichText from '../components/RichText.jsx';
import { CmsHero } from '../components/CmsBlocks.jsx';

/** Free-form page written with the rich text editor in Admin -> Pages. */
export default function StandardPage({ page }) {
  return (
    <>
      <CmsHero page={page} />
      <section className="sp-section">
        <div className="container" style={{ maxWidth: 860 }}>
          <RichText html={page.content} />
        </div>
      </section>
    </>
  );
}
