<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Symptom;
use App\Models\AiAnalysis;
use App\Models\Disease;

class AIController extends Controller
{
    public function analyze(Request $request){
    $request->validate([
        'patient_id'=>'required|exists:users,id',
        'symptoms'=>'required|array',
    ]);

    $selectedSymptoms = $request->symptoms;

    $diseases = Disease::with('symptoms')->get();
    $scores = [];

    foreach($diseases as $d){
        if(!$d->symptoms) continue; // safety
        $match = count(array_intersect($selectedSymptoms, $d->symptoms->pluck('name')->toArray()));
        $scores[$d->name] = $match;
    }

    if(empty($scores) || max($scores) == 0){
        return response()->json(['message'=>'No disease matches symptoms'], 404);
    }

    arsort($scores);
    $bestDisease = key($scores);

    $disease = Disease::where('name',$bestDisease)->first();
    $specialty = $disease ? $disease->specialty : null;

    $analysis = AiAnalysis::create([
        'patient_id'=>$request->patient_id,
        'symptoms'=>json_encode($selectedSymptoms),
        'result'=>$bestDisease,
        'suggested_specialty'=>$specialty
    ]);

    return response()->json($analysis);
}
}