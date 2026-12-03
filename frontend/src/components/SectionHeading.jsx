import { Link } from 'react-router-dom';

export default function SectionHeading({ eyebrow, title, to, link }) {
  return (
    <div className="section-heading">
      <div>
        <span className="section-eyebrow">{eyebrow}</span>
        <h2>{title}</h2>
      </div>
      {to && (
        <Link className="section-more-link" to={to}>
          {link} <i className="fa-solid fa-arrow-right ms-1" aria-hidden="true" />
        </Link>
      )}
    </div>
  );
}
