import { createContext, useState, useContext, useEffect } from "react";
import { login as loginApi, logout as logoutApi, getCurrentUser, getCsrf } from "../services/authService";

export const AuthContext = createContext();

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [loading, setLoading] = useState(true);

  // try to fetch existing session when the provider mounts
  useEffect(() => {
    const fetchUser = async () => {
      try {
        const res = await getCurrentUser();
        setUser(res.data.user);
        if(res.data.user) localStorage.setItem('user', JSON.stringify(res.data.user));
      } catch (e) {
        setUser(null);
      } finally {
        setLoading(false);
      }
    };
    fetchUser();
  }, []);

  const login = async (email, password) => {
    // ensure CSRF cookie is set for Sanctum
    try {
      console.log('fetching CSRF cookie');
      await getCsrf();
    } catch (e) {
      console.warn('CSRF fetch failed', e);
    }

    console.log('sending login request', { email });
    const res = await loginApi(email, password);
    console.log('login response', res);
    setUser(res.data.user);
    try { localStorage.setItem('user', JSON.stringify(res.data.user)); } catch(e){}
  };

  const logout = async () => {
    await logoutApi();
    setUser(null);
    try { localStorage.removeItem('user'); } catch(e){}
  };

  return (
    <AuthContext.Provider value={{ user, loading, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
};

// convenience hook for consuming the auth context
export const useAuth = () => {
  return useContext(AuthContext);
};