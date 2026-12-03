// "2026-10-12" -> "Oct 12, 2026"
export const formatDate = (value, opts = { month: 'short', day: '2-digit', year: 'numeric' }) => {
  if (!value) return '';
  const d = new Date(String(value).length === 10 ? `${value}T00:00:00` : value);
  return Number.isNaN(d.getTime()) ? value : d.toLocaleDateString('en-US', opts);
};

// Tomorrow as YYYY-MM-DD, for <input type="date" min=...>
export const tomorrow = () => {
  const d = new Date();
  d.setDate(d.getDate() + 1);
  return d.toISOString().slice(0, 10);
};
