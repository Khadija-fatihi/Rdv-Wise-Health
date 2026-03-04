export default function AdminDashboard() {
  return (
    <div>
      <h2>Admin Dashboard</h2>
      <Link to="/patients">Gérer Patients</Link>
      <Link to="/doctors">Gérer Médecins</Link>
    </div>
  );
}