import { Navigate } from "react-router-dom";
import { useAuth } from "../context/AuthContext";

export default function ProtectedRoute({ children, role }) {
  const { user, loading } = useAuth();

  // مزال كيتشحن user
  if (loading) {
    return <div>Loading...</div>;
  }

  // ماكاينش user → رجع login
  if (!user) {
    return <Navigate to="/login" replace />;
  }

  // إلا كان role محدد و ما مطابقش
  if (role && user.role !== role) {
    return <Navigate to="/unauthorized" replace />;
  }

  // كلشي مزيان
  return children;
}