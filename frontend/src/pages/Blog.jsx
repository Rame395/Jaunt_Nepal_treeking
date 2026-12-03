import { useMemo, useState } from 'react';
import { Link } from 'react-router-dom';
import PageHero from '../components/PageHero.jsx';
import BlogCard from '../components/BlogCard.jsx';
import { Async } from '../components/Status.jsx';
import useApi from '../hooks/useApi.js';
import { imageSrc } from '../config.js';
import { formatDate } from '../utils.js';

export default function Blog() {
  const posts = useApi('/posts');
  const [cat, setCat] = useState('');
  const [q, setQ] = useState('');
  const cats = useMemo(() => [...new Set((posts.data || []).map((p) => p.category).filter(Boolean))], [posts.data]);

  return (
    <>
      <nav className="container blog-crumb-wrap" aria-label="breadcrumb">
        <ol className="td-crumbs">
          <li><Link to="/"><i className="fa-solid fa-house" aria-hidden="true" /> Home</Link></li>
          <li aria-current="page">Blog</li>
        </ol>
      </nav>
      <PageHero eyebrow="STORIES & TIPS" title="Blog" text="Trail advice, culture and planning notes from our team in Kathmandu." image="annapurna.jpg" />
      <section className="page-section blog-list-section">
        <div className="container">
          <Async state={posts} empty={<p className="alert alert-info">No articles yet.</p>}>
            {(list) => {
              const term = q.trim().toLowerCase();
              const filtered = list.filter((p) => (!cat || p.category === cat) && (!term || `${p.title} ${p.excerpt}`.toLowerCase().includes(term)));
              const showFeature = !cat && !term && filtered.length > 3;
              const [feature, ...rest] = filtered;
              return (
                <>
                  {showFeature && (
                    <Link to={`/blog/${feature.slug}`} className="blog-featured">
                      <div className="blog-featured-media"><img src={imageSrc(feature)} alt="" /></div>
                      <div className="blog-featured-body">
                        <span className="bcard-tag">Featured · {feature.category}</span>
                        <h2>{feature.title}</h2>
                        {feature.excerpt && <p>{feature.excerpt}</p>}
                        <span className="blog-featured-meta"><i className="fa-regular fa-calendar me-1" />{formatDate(feature.published_at, { month: 'long', day: 'numeric', year: 'numeric' })}</span>
                        <span className="btn btn-brand mt-3 align-self-start">Read article <i className="fa-solid fa-arrow-right ms-2" /></span>
                      </div>
                    </Link>
                  )}

                  <div className="blog-toolbar">
                    <div className="chip-row mb-0" role="group" aria-label="Filter articles by category">
                      <button type="button" className={'filter-chip' + (!cat ? ' on' : '')} onClick={() => setCat('')}>All</button>
                      {cats.map((c) => <button type="button" key={c} className={'filter-chip' + (cat === c ? ' on' : '')} onClick={() => setCat(c)}>{c}</button>)}
                    </div>
                    <label className="filter-search blog-search">
                      <i className="fa-solid fa-magnifying-glass" aria-hidden="true" />
                      <input type="search" placeholder="Search articles…" value={q} onChange={(e) => setQ(e.target.value)} aria-label="Search articles" />
                    </label>
                  </div>

                  <p className="blog-results-note" aria-live="polite">
                    {filtered.length} {filtered.length === 1 ? 'article' : 'articles'}
                  </p>

                  {(showFeature ? rest : filtered).length ? (
                    <div className="row g-4">
                      {(showFeature ? rest : filtered).map((p) => (
                        <div className="col-md-6 col-xl-4" key={p.slug}><BlogCard p={p} /></div>
                      ))}
                    </div>
                  ) : (
                    <div className="empty-state"><i className="fa-regular fa-newspaper" /><h3>No articles found</h3><p>Try another search or category.</p></div>
                  )}
                </>
              );
            }}
          </Async>
        </div>
      </section>
    </>
  );
}
