import { createContext, useCallback, useContext, useEffect, useState } from 'react';
import { api, getToken, setToken } from '../api.js';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null);
  const [ready, setReady] = useState(!getToken()); // wait for /user only if we have a token

  const refresh = useCallback(async () => {
    if (!getToken()) { setUser(null); setReady(true); return null; }
    try {
      const u = await api('/user');
      setUser(u);
      return u;
    } catch {
      setUser(null);
      return null;
    } finally {
      setReady(true);
    }
  }, []);

  useEffect(() => { refresh(); }, [refresh]);

  // api.js fires this when the server rejects our token.
  useEffect(() => {
    const onLogout = () => setUser(null);
    window.addEventListener('jn:logout', onLogout);
    return () => window.removeEventListener('jn:logout', onLogout);
  }, []);

  const finish = async ({ token }) => {
    setToken(token);
    return refresh(); // load the full profile (with stats)
  };

  const login = async (email, password) => finish(await api('/login', { method: 'POST', body: { email, password } }));

  const register = async (form) => finish(await api('/register', { method: 'POST', body: form }));

  const logout = async () => {
    try { await api('/logout', { method: 'POST' }); } catch { /* token may already be invalid */ }
    setToken(null);
    setUser(null);
  };

  return (
    <AuthContext.Provider value={{ user, setUser, ready, login, register, logout, refresh }}>
      {children}
    </AuthContext.Provider>
  );
}

export const useAuth = () => useContext(AuthContext);
