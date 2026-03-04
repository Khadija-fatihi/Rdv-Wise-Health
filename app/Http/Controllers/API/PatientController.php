<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Liste tous les patients
    public function index() {
        return response()->json(User::where('role','patient')->get());
    }

    // Créer un patient
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6',
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>bcrypt($request->password),
            'role'=>'patient',
        ]);

        return response()->json($user);
    }

    // Show patient
    public function show($id){
        return response()->json(User::where('role','patient')->findOrFail($id));
    }

    // Update patient
    public function update(Request $request, $id){
        $user = User::where('role','patient')->findOrFail($id);
        $user->update($request->all());
        return response()->json($user);
    }

    // Delete patient
    public function destroy($id){
        User::where('role','patient')->findOrFail($id)->delete();
        return response()->json(['message'=>'Patient deleted']);
    }
}