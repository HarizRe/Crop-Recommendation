<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PredictionController extends Controller
{
    public function index()
    {
        return view('predict'); // Loads the frontend form
    }

    public function predictCrop(Request $request)
    {
        // Validate the incoming data from your web form
        $validated = $request->validate([
            'N' => 'required|numeric',
            'P' => 'required|numeric',
            'K' => 'required|numeric',
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'ph' => 'required|numeric',
            'rainfall' => 'required|numeric',
        ]);

        // Send the data to your Python Flask API (which will run on port 5000)
        try {
            $response = Http::post('http://127.0.0.1:5000/predict', $validated);
            
            $recommendedCrop = $response->json()['recommended_crop'];

            return back()->with('success', 'Recommended Crop: ' . $recommendedCrop);
            
        } catch (\Exception $e) {
            return back()->with('error', 'Error connecting to the AI Engine. Is Python running?');
        }
    }
}