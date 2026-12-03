import { Link, Navigate, useParams } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import { INFO_PAGES, INFO_BY_SLUG, infoPath } from '../data/infoPages.js';
import { SITE } from '../config.js';

export default function InfoPage() {
  const { slug } = useParams();
  const page = INFO_BY_SLUG[slug];
  if (!page) return <Navigate to="/about" replace />;

  return (
    <>
      <PageHero eyebrow="ABOUT JAUNT NEPAL" title={page.title} text={page.lead} image={page.image} />
      <section className="info-wrap">
        <div className="container">
          <div className="info-layout">
            <nav className="info-menu" aria-label="About Jaunt Nepal">
              <ul>
                {INFO_PAGES.map((p) => (
                  <li key={p.slug}>
                    <Link to={infoPath(p.slug)} className={p.slug === slug ? 'is-current' : ''} aria-current={p.slug === slug ? 'page' : undefined}>
                      {p.title}<i className="fa-solid fa-chevron-right" aria-hidden="true" />
                    </Link>
                  </li>
                ))}
              </ul>
            </nav>

            <article className="info-body">
              {page.docs && (
                <ul className="info-docs">
                  {page.docs.map((d) => (
                    <li key={d.title}>
                      <div><strong>{d.title}</strong><span>{d.note}</span></div>
                      {d.file
                        ? <a href={d.file} target="_blank" rel="noreferrer">View PDF</a>
                        : <a href={`mailto:${SITE.email}?subject=${encodeURIComponent(`Request: ${d.title}`)}`}>Request a copy</a>}
                    </li>
                  ))}
                </ul>
              )}

              {page.sections.map((s) => (
                <section key={s.h}>
                  <h2>{s.h}</h2>
                  {s.p?.map((t) => <p key={t}>{t}</p>)}
                  {s.list && <ul>{s.list.map((t) => <li key={t}>{t}</li>)}</ul>}
                </section>
              ))}

              <p className="info-contact">
                Questions about this page? Write to <a href={`mailto:${SITE.email}`}>{SITE.email}</a> or visit our <Link to="/contact">contact page</Link>.
              </p>
            </article>
          </div>
        </div>
      </section>
    </>
  );
}
