import { Link } from 'react-router-dom';
import { imageSrc } from '../config.js';
import { formatDate } from '../utils.js';

const readMinutes = (p) => {
  if (p.read_minutes) return p.read_minutes;
  const words = String(p.body || p.excerpt || '').replace(/<[^>]+>/g, ' ').split(/\s+/).filter(Boolean).length;
  return Math.max(3, Math.round(words / 200));
};

const authorName = (p) => p.author?.name || p.author || 'Jaunt Nepal Editorial Team';

export default function LatestBlog({ posts }) {
  if (!posts?.length) return null;

  const [lead, ...rest] = posts.slice(0, 4);

  return (
    <section className="page-section blog-home">
      <div className="container">
        <div className="blog-home-head">
          <span className="blog-home-eyebrow">FIELD JOURNAL &amp; TRAIL GUIDES</span>
          <h2>LATEST FROM THE HIMALAYAS</h2>
          <p>
            Seasonal trail reports, acclimatisation notes, and route guides written by our Kathmandu expedition team.
          </p>
        </div>

        <div className="blog-home-grid">
          <Link to={`/blog/${lead.slug}`} className="blog-lead-card">
            <div className="blog-lead-media">
              <img src={imageSrc(lead)} alt={lead.title} loading="lazy" />
            </div>
            <div className="blog-lead-body">
              <div className="blog-meta-line">
                <span className="blog-cat-text">{lead.category || 'Trekking Guide'}</span>
                <span className="blog-dot" aria-hidden="true">&middot;</span>
                <span>By {authorName(lead)}</span>
                {lead.published_at && (
                  <>
                    <span className="blog-dot" aria-hidden="true">&middot;</span>
                    <span>{formatDate(lead.published_at)}</span>
                  </>
                )}
                <span className="blog-dot" aria-hidden="true">&middot;</span>
                <span>{readMinutes(lead)} min read</span>
              </div>
              <h3>{lead.title}</h3>
              {lead.excerpt && <p>{lead.excerpt}</p>}
              <div className="blog-lead-footer">
                <span>Read article</span>
                <i className="fa-solid fa-arrow-right" aria-hidden="true" />
              </div>
            </div>
          </Link>

          {rest.length > 0 && (
            <div className="blog-side-stack">
              {rest.map((p) => (
                <Link to={`/blog/${p.slug}`} className="blog-side-card" key={p.slug}>
                  <div className="blog-side-media">
                    <img src={imageSrc(p)} alt={p.title} loading="lazy" />
                  </div>
                  <div className="blog-side-body">
                    <div className="blog-meta-line">
                      <span className="blog-cat-text">{p.category || 'Trekking Guide'}</span>
                      {p.published_at && (
                        <>
                          <span className="blog-dot" aria-hidden="true">&middot;</span>
                          <span>{formatDate(p.published_at)}</span>
                        </>
                      )}
                    </div>
                    <h3>{p.title}</h3>
                    <div className="blog-side-author">
                      By {authorName(p)} &middot; {readMinutes(p)} min
                    </div>
                  </div>
                </Link>
              ))}
            </div>
          )}
        </div>

        <div className="blog-home-cta">
          <Link to="/blog" className="blog-all-btn">
            <span>View all articles</span>
            <span className="blog-all-btn__icon">
              <i className="fa-solid fa-arrow-right" aria-hidden="true" />
            </span>
          </Link>
        </div>
      </div>
    </section>
  );
}
