const features = [
  [
    'fa-shield-heart',
    'blue',
    'Safety-First Trekking',
    'Pulse-oximeter checks, weather monitoring, and Kathmandu rescue coordination help keep every trekker supported.',
  ],
  [
    'fa-mountain',
    'gold',
    'Smart Acclimatization',
    'Structured ascent plans and rest days help your body adjust gradually to higher elevations.',
  ],
  [
    'fa-location-dot',
    'green',
    'Responsible Mountain Care',
    'Small groups, fair porter welfare, and family-run teahouses help support the communities we visit.',
  ],
  [
    'fa-people-group',
    'purple',
    'Local Sherpa Guides',
    'Our guides are born and raised across Nepal’s mountain valleys, with first-hand knowledge of local trails.',
  ],
  [
    'fa-circle-check',
    'teal',
    'Clear, Direct Pricing',
    'Upfront itemized costs for permits, flights, and lodges—no hidden fees or surprises.',
  ],
  [
    'fa-sliders',
    'gold',
    'Tailored Private Pacing',
    'Daily distances, rest days, and route extensions tailored to your pace and travel window.',
  ],
];

export default function WhyChooseUs() {
  return (
    <section className="why2" aria-labelledby="why2-heading">
      <div className="container">
        <div className="why2-head">
          <span className="why2-eyebrow">Discover the Difference</span>
          <h2 id="why2-heading">Why Trek With Jaunt Nepal?</h2>
        </div>

        <div className="why2-grid">
          {features.map(([icon, color, title, text]) => (
            <div className="why2-item" key={title}>
              <span className={`why2-icon-box why2-icon-${color}`}>
                <i className={`fa-solid ${icon}`} aria-hidden="true" />
              </span>
              <div className="why2-item-body">
                <h3>{title}</h3>
                <p>{text}</p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
