import { useEffect, useMemo, useRef, useState } from 'react';
import { Link, Navigate, useParams } from 'react-router-dom';
import DOMPurify from 'dompurify';
import { Loading, ApiErrorBox } from '../components/Status.jsx';
import BlogCard from '../components/BlogCard.jsx';
import useApi from '../hooks/useApi.js';
import { imageSrc, waLink } from '../config.js';
import { formatDate } from '../utils.js';
import { usePageSeo } from '../context/SiteSettingsContext.jsx';

const slugify = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
const escape = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const initials = (name) => String(name).split(' ').map((w) => w[0]).join('').slice(0, 2).toUpperCase();

function articleBody(body, excerpt) {
  const content = String(body || '').trim();
  const summary = String(excerpt || '').trim();
  if (!content) return summary;
  if (!summary || content === summary) return content;

  const copies = content.split(summary);
  return copies.length > 2 && copies.every((copy) => !copy.trim()) ? summary : content;
}

/**
 * The body may be HTML (from the admin rich-text editor) or plain text.
 * Plain text: blank line = new paragraph, "## Heading" / "### Heading", "- item" lists, "> quote".
 */
function toHtml(body = '') {
  if (/<\/?[a-z][\s\S]*>/i.test(body)) return DOMPurify.sanitize(body);
  return body.split(/\n{2,}/).map((block) => {
    const b = block.trim();
    if (!b) return '';
    if (b.startsWith('### ')) return `<h3>${escape(b.slice(4))}</h3>`;
    if (b.startsWith('## ')) return `<h2>${escape(b.slice(3))}</h2>`;
    if (b.split('\n').every((l) => /^[-*] /.test(l.trim()))) {
      return `<ul>${b.split('\n').map((l) => `<li>${escape(l.trim().slice(2))}</li>`).join('')}</ul>`;
    }
    if (b.startsWith('> ')) return `<blockquote>${escape(b.slice(2))}</blockquote>`;
    return `<p>${escape(b).replace(/\n/g, '<br>')}</p>`;
  }).join('');
}

function Share({ title }) {
  const [copied, setCopied] = useState(false);
  const url = window.location.href;
  const enc = encodeURIComponent;
  const copy = async () => {
    try { await navigator.clipboard.writeText(url); setCopied(true); setTimeout(() => setCopied(false), 1800); } catch { /* blocked */ }
  };
  return (
    <div className="bd-share">
      <a href={`https://www.facebook.com/sharer/sharer.php?u=${enc(url)}`} target="_blank" rel="noreferrer" aria-label="Share on Facebook"><i className="fa-brands fa-facebook-f" /></a>
      <a href={`https://twitter.com/intent/tweet?url=${enc(url)}&text=${enc(title)}`} target="_blank" rel="noreferrer" aria-label="Share on X"><i className="fa-brands fa-x-twitter" /></a>
      <a href={`https://wa.me/?text=${enc(`${title} ${url}`)}`} target="_blank" rel="noreferrer" aria-label="Share on WhatsApp"><i className="fa-brands fa-whatsapp" /></a>
      <a href={`https://www.linkedin.com/sharing/share-offsite/?url=${enc(url)}`} target="_blank" rel="noreferrer" aria-label="Share on LinkedIn"><i className="fa-brands fa-linkedin-in" /></a>
      <button type="button" onClick={copy} className={copied ? 'done' : ''} aria-label="Copy link">
        <i className={`fa-solid ${copied ? 'fa-check' : 'fa-link'}`} />
      </button>
    </div>
  );
}

export default function BlogPost() {
  const { slug } = useParams();
  const { data: p, loading, error, reload } = useApi(`/posts/${slug}`);
  usePageSeo(p ? {
    title: p.meta_title || `${p.title} | Jaunt Nepal`,
    description: p.meta_description || p.excerpt,
    image: p.image_url,
  } : {});
  const all = useApi('/posts');
  const bodyRef = useRef(null);
  const [toc, setToc] = useState([]);
  const [activeH, setActiveH] = useState('');

  const body = useMemo(() => articleBody(p?.body, p?.excerpt), [p?.body, p?.excerpt]);
  const html = useMemo(() => toHtml(body), [body]);
  const minutes = useMemo(() => Math.max(3, Math.round(html.replace(/<[^>]+>/g, ' ').split(/\s+/).filter(Boolean).length / 200)), [html]);

  // Give headings ids, build the "In this article" list and track the current one.
  useEffect(() => {
    const el = bodyRef.current;
    if (!el) return undefined;
    const hs = [...el.querySelectorAll('h2, h3')];
    hs.forEach((h, i) => { if (!h.id) h.id = slugify(h.textContent) || `section-${i}`; });
    setToc(hs.map((h) => ({ id: h.id, text: h.textContent, sub: h.tagName === 'H3' })));
    const onScroll = () => {
      let cur = '';
      hs.forEach((h) => { if (h.getBoundingClientRect().top < 150) cur = h.id; });
      setActiveH(cur);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, [html]);

  if (error?.status === 404) return <Navigate to="/blog" replace />;
  if (!p) return <div className="container page-section">{loading ? <Loading /> : <ApiErrorBox error={error} onRetry={reload} />}</div>;

  const list = all.data || [];
  const idx = list.findIndex((x) => x.slug === p.slug);
  const prev = idx > 0 ? list[idx - 1] : null;
  const next = idx >= 0 && idx < list.length - 1 ? list[idx + 1] : null;
  const others = list.filter((x) => x.slug !== p.slug);
  const recent = others.slice(0, 4);
  const related = [...others].sort((a, b) => (b.category === p.category) - (a.category === p.category)).slice(0, 3);
  const author = p.author?.name || p.author || 'Jaunt Nepal Team';
  const category = p.category || 'Stories';
  const tags = [...new Set([p.category, 'Nepal', 'Trekking'].filter(Boolean))];

  return (
    <div className="bd">
      {/* ---------- Hero Header ---------- */}
      <section
        className="bd-hero"
        style={{ backgroundImage: `linear-gradient(180deg, rgb(2 29 66 / 74%), rgb(2 29 66 / 88%)), url('${imageSrc(p)}')` }}
      >
        <header className="container bd-head">
          <nav aria-label="breadcrumb">
            <ol className="td-crumbs td-crumbs--hero">
              <li><Link to="/"><i className="fa-solid fa-house" /> Home</Link></li>
              <li><Link to="/blog">Blog</Link></li>
              <li aria-current="page">{category}</li>
            </ol>
          </nav>
          <span className="bd-cat">{category}</span>
          <h1 className="bd-title">{p.title}</h1>
          {p.excerpt && <p className="bd-lead">{p.excerpt}</p>}
          <div className="bd-meta-row">
            <div className="bd-meta">
              <span className="td-avatar">{initials(author)}</span>
              <div>
                <strong>{author}</strong>
                <small>
                  <time dateTime={p.published_at || undefined}>
                    {formatDate(p.published_at, { month: 'long', day: 'numeric', year: 'numeric' })}
                  </time>
                  <span className="dot" />{minutes} min read
                </small>
              </div>
            </div>
            <Share title={p.title} />
          </div>
        </header>
      </section>

      {/* ---------- Featured image ---------- */}
      <div className="container">
        <figure className="bd-cover"><img src={imageSrc(p)} alt={p.title} /></figure>
      </div>

      {/* ---------- Article + sidebar ---------- */}
      <section className="container bd-main">
        <div className="row g-4 g-lg-5">
          <article className="col-lg-8">
            <div ref={bodyRef} className="bd-content" dangerouslySetInnerHTML={{ __html: html }} />

            <div className="bd-foot">
              <div className="bd-tags">
                <span>Tags:</span>
                {tags.map((tag) => <Link key={tag} to="/blog">{tag}</Link>)}
              </div>
              <div className="d-flex align-items-center gap-2"><small className="muted">Share:</small><Share title={p.title} /></div>
            </div>

            <div className="bd-author">
              <span className="td-avatar">{initials(author)}</span>
              <div>
                <small>Written by</small>
                <h3>{author}</h3>
                <p>Our Kathmandu team of guides and trip planners share what they learn on the trails every season.</p>
              </div>
            </div>

            {(prev || next) && (
              <nav className="bd-pager" aria-label="More articles">
                {prev ? (
                  <Link to={`/blog/${prev.slug}`} className="bd-pager-item">
                    <small><i className="fa-solid fa-arrow-left me-1" />Previous</small>
                    <strong>{prev.title}</strong>
                  </Link>
                ) : <span />}
                {next && (
                  <Link to={`/blog/${next.slug}`} className="bd-pager-item text-end">
                    <small>Next<i className="fa-solid fa-arrow-right ms-1" /></small>
                    <strong>{next.title}</strong>
                  </Link>
                )}
              </nav>
            )}
          </article>

          <aside className="col-lg-4">
            <div className="bd-side">
              {toc.length > 1 && (
                <nav className="bd-box" aria-label="In this article">
                  <h3 className="bd-box-title">In this article</h3>
                  <ol className="bd-toc">
                    {toc.map((h) => (
                      <li key={h.id} className={(h.sub ? 'sub ' : '') + (activeH === h.id ? 'on' : '')}>
                        <a href={`#${h.id}`} onClick={(e) => { e.preventDefault(); document.getElementById(h.id)?.scrollIntoView({ behavior: 'smooth' }); }}>{h.text}</a>
                      </li>
                    ))}
                  </ol>
                </nav>
              )}

              {recent.length > 0 && (
                <div className="bd-box">
                  <h3 className="bd-box-title">Recent articles</h3>
                  <ul className="bd-recent">
                    {recent.map((r) => (
                      <li key={r.slug}>
                        <Link to={`/blog/${r.slug}`}>
                          <img src={imageSrc(r)} alt="" loading="lazy" />
                          <span><strong>{r.title}</strong><small><i className="fa-regular fa-calendar me-1" />{formatDate(r.published_at)}</small></span>
                        </Link>
                      </li>
                    ))}
                  </ul>
                </div>
              )}

              <div className="td-help">
                <h3>Planning a trek?</h3>
                <p>Our team can turn this story into your next adventure.</p>
                <div className="d-grid gap-2">
                  <Link to="/trekking" className="btn btn-gold">Browse treks</Link>
                  <a href={waLink(`Hi, I read "${p.title}" and would like to plan a trip.`)} target="_blank" rel="noreferrer" className="btn btn-glass"><i className="fa-brands fa-whatsapp me-1" />Ask on WhatsApp</a>
                </div>
              </div>
            </div>
          </aside>
        </div>
      </section>

      {/* ---------- Related ---------- */}
      {related.length > 0 && (
        <section className="bd-related">
          <div className="container">
            <div className="section-heading">
              <div><span className="section-eyebrow">Keep reading</span><h2>You may also like</h2></div>
              <Link className="section-more-link" to="/blog">All articles <i className="fa-solid fa-arrow-right ms-1" /></Link>
            </div>
            <div className="row g-4">
              {related.map((r) => <div className="col-md-6 col-lg-4" key={r.slug}><BlogCard p={r} /></div>)}
            </div>
          </div>
        </section>
      )}
    </div>
  );
}
