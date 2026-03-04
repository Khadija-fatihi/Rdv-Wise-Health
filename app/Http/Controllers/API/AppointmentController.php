<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    // GET /api/appointments
    public function index()
    {
        $user = Auth::user();

        if($user->role === 'patient'){
            $appointments = Appointment::where('patient_id', $user->id)
                            ->with('doctor')
                            ->get();
        } elseif($user->role === 'doctor'){
            $appointments = Appointment::where('doctor_id', $user->id)
                            ->with('patient')
                            ->get();
        } else { // admin
            $appointments = Appointment::with('patient', 'doctor')->get();
        }

        return response()->json($appointments);
    }

    // POST /api/appointments
    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'=>'required|exists:users,id',
            'date'=>'required|date',
            'time'=>'required',
            'priority'=>'nullable|in:normal,urgent',
            'reason'=>'nullable|string'
        ]);

        // حساب score بسيط
        $score = 0;
        if($request->priority === 'urgent') $score += 10;
        if($request->reason && strlen($request->reason) > 20) $score += 5;
        if(Carbon::parse($request->time)->hour > 15) $score += 3;

        $appointment = Appointment::create([
            'patient_id'=>Auth::id(),
            'doctor_id'=>$request->doctor_id,
            'date'=>$request->date,
            'time'=>$request->time,
            'status'=>'pending',
            'reason'=>$request->reason,
            'priority'=>$request->priority ?? 'normal',
            'score'=>$score
        ]);

        return response()->json($appointment, 201);
    }

    // PUT /api/appointments/{id}/status
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'=>'required|in:pending,confirmed,cancelled,completed'
        ]);

        $appointment = Appointment::findOrFail($id);

        // فقط doctor أو admin يقدرو يبدلو status
        if(Auth::user()->role === 'doctor' && $appointment->doctor_id !== Auth::id()){
            return response()->json(['message'=>'Unauthorized'], 403);
        }

        $appointment->status = $request->status;
        $appointment->save();

        return response()->json($appointment);
    }

    // GET /api/appointments/suggest/{doctor_id}
    public function suggest($doctor_id)
    {
        // مثال بسيط: أقرب وقت فارغ عند الطبيب
        $today = Carbon::now();
        $existing = Appointment::where('doctor_id',$doctor_id)
                        ->whereDate('date',$today->toDateString())
                        ->pluck('time')->toArray();

        $suggested_time = '09:00';
        while(in_array($suggested_time, $existing)){
            $suggested_time = Carbon::parse($suggested_time)->addHour()->format('H:i');
        }

        return response()->json([
            'suggested_date'=>$today->toDateString(),
            'suggested_time'=>$suggested_time
        ]);
    }
}