// Layered ridge line used as a divider. Same language as the footer silhouette.
// fill = colour of the section the ridge belongs to, back = the green hill behind it.
const BACK = 'M0 56C120 32 210 28 320 42c100 13 150 44 262 40 118-4 170-58 300-62 118-4 196 34 306 40 100 5 190-22 252-40V120H0Z';
const FRONT = 'M0 76C92 60 170 42 264 54c88 11 142 46 232 42 102-5 152-54 266-58 100-3 152 30 256 42 112 12 192-24 284-40 62-11 110-8 138-3V120H0Z';

export default function Ridge({ fill = '#fff', back = '#f5b432', className = '' }) {
  return (
    <svg
      className={`rj-ridge ${className}`.trim()}
      viewBox="0 0 1440 120"
      preserveAspectRatio="none"
      aria-hidden="true"
      focusable="false"
    >
      <path d={BACK} fill={back} />
      <path d={FRONT} fill={fill} />
    </svg>
  );
}
