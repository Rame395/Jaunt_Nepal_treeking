import DOMPurify from 'dompurify';

// Videos are allowed only from YouTube and Vimeo.
const VIDEO_SRC = /^https:\/\/(www\.)?(youtube\.com|youtube-nocookie\.com)\/embed\/|^https:\/\/player\.vimeo\.com\/video\//;

DOMPurify.addHook('uponSanitizeElement', (node, data) => {
  if (data.tagName === 'iframe' && !VIDEO_SRC.test(node.getAttribute('src') || '')) {
    node.parentNode?.removeChild(node);
  }
});
DOMPurify.addHook('afterSanitizeAttributes', (node) => {
  // Outside links open in a new tab.
  if (node.tagName === 'A' && /^https?:\/\//.test(node.getAttribute('href') || '')) {
    node.setAttribute('target', '_blank');
    node.setAttribute('rel', 'noopener noreferrer');
  }
});

const escapeHtml = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const looksLikeHtml = (s) => /<\/?[a-z][\s\S]*>/i.test(s);

/** Plain text (old content) -> paragraphs. */
const textToHtml = (text) =>
  text.split(/\n{2,}/).map((p) => `<p>${escapeHtml(p).replace(/\n/g, '<br>')}</p>`).join('');

export const sanitize = (value = '') => {
  const html = looksLikeHtml(value) ? value : textToHtml(value);
  return DOMPurify.sanitize(html, {
    ADD_TAGS: ['iframe'],
    ADD_ATTR: ['allow', 'allowfullscreen', 'frameborder', 'target', 'data-list'],
  });
};

/** Shows HTML written with the admin panel's rich text editor. */
export default function RichText({ html, className = '' }) {
  if (!html || !String(html).trim()) return null;
  return <div className={`rich-text ${className}`} dangerouslySetInnerHTML={{ __html: sanitize(String(html)) }} />;
}
