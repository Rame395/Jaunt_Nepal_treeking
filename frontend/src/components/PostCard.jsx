import { Link } from 'react-router-dom';
import { imageSrc } from '../config.js';
import { formatDate } from '../utils.js';

// variant: 'card' (default) | 'lead' (large, for the first post) | 'row' (compact, for sidebars)
export default function PostCard({ p, variant = 'card' }) {
  return (
    <Link to={`/blog/${p.slug}`} className={`rj-post rj-post--${variant}`}>
      <span className="rj-post__media">
        <img src={imageSrc(p)} alt="" loading="lazy" />
      </span>
      <span className="rj-post__body">
        <span className="rj-post__cat">{p.category}</span>
        <h3>{p.title}</h3>
        {variant !== 'row' && p.excerpt && <p>{p.excerpt}</p>}
        <span className="rj-post__date">{formatDate(p.published_at)}</span>
      </span>
    </Link>
  );
}
