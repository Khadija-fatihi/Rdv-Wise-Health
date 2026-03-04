import axios from "axios";

const api = axios.create({
  baseURL: process.env.VITE_API_URL || "http://localhost:5174/api", // API ديال Laravel
  withCredentials: true, // مهم بزاف لـ Sanctum
});

// log every request for debugging
api.interceptors.request.use((config) => {
  console.log(`API request: ${config.method.toUpperCase()} ${config.baseURL}${config.url}`);
  return config;
});

api.interceptors.response.use(
  (response) => {
    console.log(`API response: ${response.status} ${response.config.url}`);
    return response;
  },
  (error) => {
    console.error('API error', error);
    return Promise.reject(error);
  } 
);

export default api;