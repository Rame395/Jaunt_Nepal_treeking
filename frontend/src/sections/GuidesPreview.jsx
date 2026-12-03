import SectionHeading from '../components/SectionHeading.jsx';
import GuideCard from '../components/GuideCard.jsx';

export default function GuidesPreview({ guides }) {
  if (!guides?.length) return null;
  return (
    <section className="page-section guides-preview-section">
      <div className="container">
        <SectionHeading eyebrow="MEET OUR GUIDES" title="Led by People Who Call Nepal Home" to="/guides" link="Meet the Team" />
        <div className="row g-4">
          {guides.slice(0, 4).map((g) => (
            <div className="col-sm-6 col-xl-3" key={g.id}><GuideCard g={g} /></div>
          ))}
        </div>
      </div>
    </section>
  );
}
