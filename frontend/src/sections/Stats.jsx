import CountUp from '../components/CountUp.jsx';

// Company highlights. These are marketing numbers, so they stay in code.
const stats = [
  ['fa-person-hiking', '15+', 'Years of local experience'],
  ['fa-people-group', '5,000+', 'Happy travelers'],
  ['fa-mountain', '40+', 'Trails and tours'],
  ['fa-user-shield', '100%', 'Licensed local guides'],
];

export default function Stats() {
  return (
    <section className="stats-section">
      <div className="container stats-grid">
        {stats.map(([icon, num, label]) => (
          <div className="stat" key={label}>
            <span className="stat-icon"><i className={`fa-solid ${icon}`} aria-hidden="true" /></span>
            <strong><CountUp value={num} /></strong>
            <span>{label}</span>
          </div>
        ))}
      </div>
    </section>
  );
}
