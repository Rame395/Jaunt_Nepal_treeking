import SectionHeading from '../components/SectionHeading.jsx';
import BlogCard from '../components/BlogCard.jsx';

export default function LatestBlog({ posts }) {
  if (!posts?.length) return null;
  return (
    <section className="page-section blog-home">
      <div className="container">
        <SectionHeading eyebrow="STORIES & TIPS" title="From Our Travel Blog" to="/blog" link="All Articles" />
        <div className="row g-4">
          {posts.slice(0, 3).map((p) => (
            <div className="col-md-6 col-lg-4" key={p.slug}><BlogCard p={p} /></div>
          ))}
        </div>
      </div>
    </section>
  );
}
