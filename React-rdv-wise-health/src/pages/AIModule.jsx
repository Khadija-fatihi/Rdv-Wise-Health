import { useState, useContext } from "react";
import api from "../services/api";
import { AuthContext } from "../context/AuthContext";

export default function AIModule() {
  const { user } = useContext(AuthContext);
  const [symptoms, setSymptoms] = useState([]);
  const [result, setResult] = useState(null);

  const handleAnalyze = async () => {
    const res = await api.post("/analyze", {
      patient_id: user.id,
      symptoms
    });
    setResult(res.data);
  };

  return (
    <div>
      <h2>Analyse Symptômes</h2>
      <input placeholder="Symptômes séparés par ,"
             onChange={e=>setSymptoms(e.target.value.split(','))} />
      <button onClick={handleAnalyze}>Analyser</button>

      {result && (
        <div>
          <p>Maladie probable: {result.result}</p>
          <p>Spécialité recommandée: {result.suggested_specialty}</p>
        </div>
      )}
    </div>
  );
}