<?php
use App\Http\Controllers\API\DoctorController;
use App\Http\Controllers\API\PatientController;
use App\Http\Controllers\API\AIController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AppointmentController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ------------------- Auth Routes -------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ------------------- Protected Routes -------------------
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // ------------------- Admin only -------------------
    Route::middleware('role:admin')->group(function(){
        Route::get('/admin', function(){
            return response()->json(['message'=>'Admin Access']);
        });

        Route::apiResource('doctors', DoctorController::class);
        Route::apiResource('patients', PatientController::class);
    });

    // ------------------- Appointments Routes -------------------
    Route::get('/appointments', [AppointmentController::class, 'index']);           // جميع appointments حسب role
    Route::post('/appointments', [AppointmentController::class, 'store']);          // إنشاء موعد جديد (patient)
    Route::put('/appointments/{id}/status', [AppointmentController::class, 'updateStatus']); // تغيير حالة الموعد (doctor/admin)
    Route::get('/appointments/suggest/{doctor_id}', [AppointmentController::class, 'suggest']); // اقتراح أقرب موعد للطبيب

    // ------------------- AI -------------------
    Route::post('/analyze', [AIController::class,'analyze']);
});