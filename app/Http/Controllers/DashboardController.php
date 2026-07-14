<?php

namespace App\Http\Controllers;

use App\Models\StuntingPrediction;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil semua data
        $totalPrediksi = StuntingPrediction::count();

        // Gunakan logika yang lebih spesifik untuk memisahkan Normal dan Stunting
        // Jika status mengandung kata "TIDAK", maka masuk kategori Normal
        $stunting = StuntingPrediction::where('prediction_status', 'LIKE', '%Stunting%')
            ->where('prediction_status', 'NOT LIKE', '%TIDAK%')
            ->count();

        $normal = StuntingPrediction::where('prediction_status', 'LIKE', '%Normal%')
            ->orWhere('prediction_status', 'LIKE', '%TIDAK%')
            ->count();

        return view('dashboard', compact('totalPrediksi', 'stunting', 'normal'));
    }
}
?>