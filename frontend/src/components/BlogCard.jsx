import { Link } from 'react-router-dom';
import { imageSrc } from '../config.js';

const readMinutes = (p) => {
  const words = String(p.body || p.excerpt || '').replace(/<[^>]+>/g, ' ').split(/\s+/).filter(Boolean).length;
  return Math.max(3, Math.round(words / 200));
};

/** Blog card used on the home page, blog list and related posts. */
export default function BlogCard({ p }) {
  const d = p.published_at ? new Date(p.published_at) : null;
  const valid = d && !Number.isNaN(d.getTime());
  return (
    <article className="bcard h-100">
      <Link to={`/blog/${p.slug}`} className="bcard-media" tabIndex={-1} aria-hidden="true">
        <img src={imageSrc(p)} alt="" loading="lazy" />
        {valid && (
          <span className="bcard-date">
            <strong>{d.getDate()}</strong>
            <small>{d.toLocaleString('en-US', { month: 'short' })}</small>
          </span>
        )}
        {p.category && <span className="bcard-cat">{p.category}</span>}
      </Link>
      <div className="bcard-body">
        <div className="bcard-meta">
          <span><i className="fa-regular fa-user" />{p.author?.name || p.author || 'Jaunt Nepal'}</span>
          <span><i className="fa-regular fa-clock" />{readMinutes(p)} min read</span>
        </div>
        <h3><Link to={`/blog/${p.slug}`}>{p.title}</Link></h3>
        {p.excerpt && <p>{p.excerpt}</p>}
        <Link to={`/blog/${p.slug}`} className="bcard-more">Read more <i className="fa-solid fa-arrow-right" /></Link>
      </div>
    </article>
  );
}
