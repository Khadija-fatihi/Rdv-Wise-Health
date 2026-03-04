import api from "./api";

export const login = (email, password) => {
  return api.post("/login", { email, password });
};

export const register = (name, email, password, role) => {
  return api.post("/  VITE_API_URL=http://localho  VITE_API_URL=http://localho  VITE_API_URL=http://localho  VITE_API_URL=http://localhost:8000/api", { name, email, password, role });
};

export const logout = () => {
  return api.post("/logout");
};

// helper for retrieving the current authenticated user
export const getCurrentUser = () => {
  return api.get("/me");
};

// fetch CSRF cookie for Laravel Sanctum
export const getCsrf = () => {
  return api.get('/sanctum/csrf-cookie');
};