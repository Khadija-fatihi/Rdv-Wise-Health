<?php

namespace App\Http\Controllers\API;

use App\Models\Doctor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        return response()->json(Doctor::with('user')->get(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'specialty' => 'required|string',
        ]);

        $doctor = Doctor::create($request->only(['user_id', 'specialty']));

        return response()->json($doctor->load('user'), 201);
    }

    public function show(Doctor $doctor)
    {
        return response()->json($doctor->load('user'), 200);
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'specialty' => 'sometimes|string',
        ]);

        $doctor->update($request->only(['user_id', 'specialty']));

        return response()->json($doctor->fresh()->load('user'), 200);
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return response()->json(['message' => 'Deleted'], 200);
    }
}

