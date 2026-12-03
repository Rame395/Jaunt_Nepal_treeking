import { LOGO } from '../config.js';

// Replace with real partner logos (e.g. NTB, TAAN, KEEP) in public/images/partners/.
const items = [
  ['Nepal Tourism Board', LOGO],
  ['TAAN', LOGO],
  ['NMA', LOGO],
  ['KEEP', LOGO],
  ['Himalayan Rescue Association', LOGO],
  ['Government of Nepal', LOGO],
];

export default function AssociatedWith() {
  const row = [...items, ...items]; // duplicated for a seamless loop
  return (
    <section className="associated-section" aria-labelledby="associated-heading">
      <div className="container">
        <h2 id="associated-heading">Associated with</h2>
      </div>
      <div className="marquee">
        <ul className="marquee-track">
          {row.map(([name, src], i) => (
            <li key={i} aria-hidden={i >= items.length}>
              <img src={src} alt={name} loading="lazy" />
              <span>{name}</span>
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
