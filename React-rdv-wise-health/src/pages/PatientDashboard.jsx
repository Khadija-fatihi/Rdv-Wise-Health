import { useEffect, useState } from "react";
import { getAppointments, createAppointment, suggestAppointment } from "../services/appointmentService";

export default function PatientDashboard() {
  const [appointments, setAppointments] = useState([]);
  const [doctorId, setDoctorId] = useState("");
  const [date, setDate] = useState("");
  const [priority, setPriority] = useState("normal");

  useEffect(() => {
    loadAppointments();
  }, []);

  const loadAppointments = async () => {
    const res = await getAppointments();
    setAppointments(res.data);
  };

  // 🧠 Smart Suggestion
  const handleSuggest = async () => {
    try {
      const res = await suggestAppointment(doctorId, priority);
      setDate(res.data.suggested_date + "T" + res.data.suggested_time);
    } catch (err) {
      alert("No available slots for this doctor today");
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    await createAppointment({
      doctor_id: doctorId,
      date: date,        // دابا name متوافق مع Laravel API
      priority: priority // نضيف priority
    });
    loadAppointments();
  };

  return (
    <div>
      <h2>Patient Dashboard</h2>

      {/* 🟢 Priority Selector */}
      <label>Priority:</label>
      <select value={priority} onChange={(e) => setPriority(e.target.value)}>
        <option value="normal">Normal</option>
        <option value="urgent">Urgent</option>
      </select>

      {/* 🟢 Suggest Button */}
      <button type="button" onClick={handleSuggest}>
        Suggest Time
      </button>

      {/* 🟢 Booking Form */}
      <form onSubmit={handleSubmit}>
        <input
          type="number"
          placeholder="Doctor ID"
          value={doctorId}
          onChange={(e) => setDoctorId(e.target.value)}
        />
        <input
          type="datetime-local"
          value={date}
          onChange={(e) => setDate(e.target.value)}
        />
        <button type="submit">Book Appointment</button>
      </form>

      {/* 🟢 My Appointments */}
      <h3>My Appointments</h3>
      <ul>
        {appointments.map((app) => (
          <li key={app.id}>
            Doctor: {app.doctor_id} | Date: {app.date} | Time: {app.time} | Status: {app.status} | Priority: {app.priority}
          </li>
        ))}
      </ul>
    </div>
  );
}