import { useState } from 'react';
import SectionHeading from '../components/SectionHeading.jsx';
import RichText from '../components/RichText.jsx';

export default function Faq({ faqs }) {
  const [open, setOpen] = useState(0);
  if (!faqs?.length) return null;
  return (
    <section className="page-section alt">
      <div className="container faq-wrap">
        <SectionHeading eyebrow="GOOD TO KNOW" title="Frequently Asked Questions" />
        {faqs.map((f, i) => (
          <div className={'faq-item' + (open === i ? ' open' : '')} key={f.id}>
            <button type="button" aria-expanded={open === i} onClick={() => setOpen(open === i ? -1 : i)}>
              {f.question}<i className="fa-solid fa-chevron-down" />
            </button>
            {open === i && <RichText html={f.answer} />}
          </div>
        ))}
      </div>
    </section>
  );
}
