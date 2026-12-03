// Loading spinner and error box shared by every page that talks to the API.
export function Loading({ text = 'Loading…' }) {
  return (
    <div className="api-loading" role="status">
      <span className="spinner-border spinner-border-sm text-primary" aria-hidden="true" />
      <span>{text}</span>
    </div>
  );
}

export function ApiErrorBox({ error, onRetry }) {
  if (!error) return null;
  return (
    <div className="alert alert-warning d-flex align-items-center justify-content-between gap-3">
      <span><i className="fa-solid fa-triangle-exclamation me-2" />{error.message}</span>
      {onRetry && <button type="button" className="btn btn-sm btn-outline-dark" onClick={onRetry}>Try again</button>}
    </div>
  );
}

/** Wraps a section: shows a spinner while loading and an error box on failure. */
export function Async({ state, children, empty = null }) {
  if (state.loading && !state.data) return <Loading />;
  if (state.error && !state.data) return <ApiErrorBox error={state.error} onRetry={state.reload} />;
  if (Array.isArray(state.data) && state.data.length === 0) return empty;
  return state.data ? children(state.data) : null;
}
