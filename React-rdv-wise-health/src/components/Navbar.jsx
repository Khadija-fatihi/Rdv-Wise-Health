import { useContext } from "react";
import { AuthContext } from "../context/AuthContext";

export default function Navbar() {
  const { user, logout } = useContext(AuthContext);
  return (
    <nav>
      <span>{user ? `Bonjour, ${user.name}` : "Non connecté"}</span>
      {user && <button onClick={logout}>Logout</button>}
    </nav>
  );
}