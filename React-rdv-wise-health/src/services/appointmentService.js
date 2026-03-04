import api from "./api";

export const getAppointments = () => {
  return api.get("/appointments");
};

export const createAppointment = (data) => {
  return api.post("/appointments", data);
};

export const suggestAppointment = (doctorId, priority) => {
  // backend currently ignores priority, but include for future
  return api.get(`/appointments/suggest/${doctorId}`, {
    params: { priority }
  });
};