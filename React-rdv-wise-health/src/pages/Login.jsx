import { useState, useContext } from "react";
import { useNavigate } from "react-router-dom";
import { AuthContext } from "../context/AuthContext";

export default function Login() {
    const { login } = useContext(AuthContext);
    const navigate = useNavigate(); 
    const [email,setEmail] = useState("");
    const [password,setPassword] = useState("");

    const handleSubmit = async (e) => {
        e.preventDefault();
        await login(email,password);
        // Redirect selon role
        const user = JSON.parse(localStorage.getItem("user")); // si stocké localement
        if(user.role === "patient") navigate("/patient");
        if(user.role === "doctor") navigate("/doctor");
        if(user.role === "admin") navigate("/admin");
    };

    return (
        <form  method="POST" action="/login" onSubmit={handleSubmit} className="login-form">
             @csrf
            <input type="email" placeholder="Email" value={email} onChange={e=>setEmail(e.target.value)} />
            <input type="password" placeholder="Password" value={password} onChange={e=>setPassword(e.target.value)} />
            <button>Login</button>
         </form>

    );

    

}