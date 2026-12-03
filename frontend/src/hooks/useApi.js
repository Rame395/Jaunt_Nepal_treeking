import { useCallback, useEffect, useState } from 'react';
import { api } from '../api.js';

// Keeps the last response per URL so going back to a page shows data instantly
// while a fresh copy loads in the background.
const cache = new Map();

/**
 * const { data, loading, error, reload } = useApi('/treks');
 * Pass null as the path to skip the request.
 */
export default function useApi(path) {
  const [state, setState] = useState(() => ({
    data: path ? cache.get(path) ?? null : null,
    loading: Boolean(path && !cache.has(path)),
    error: null,
  }));
  const [tick, setTick] = useState(0);

  useEffect(() => {
    if (!path) { setState({ data: null, loading: false, error: null }); return undefined; }
    const ctrl = new AbortController();
    setState({ data: cache.get(path) ?? null, loading: !cache.has(path), error: null });

    api(path, { signal: ctrl.signal })
      .then((data) => { cache.set(path, data); setState({ data, loading: false, error: null }); })
      .catch((error) => { if (error.name !== 'AbortError') setState((s) => ({ ...s, loading: false, error })); });

    return () => ctrl.abort();
  }, [path, tick]);

  const reload = useCallback(() => setTick((t) => t + 1), []);
  return { ...state, reload };
}
