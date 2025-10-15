<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'temperature' => 'required|numeric|min:-50|max:100',
            'humidity' => 'required|numeric|min:0|max:100',
            'buzzer_status' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $temperature = $request->temperature;
        $status = SensorData::determineStatus($temperature);

        $sensorData = SensorData::create([
            'temperature' => $temperature,
            'humidity' => $request->humidity,
            'buzzer_status' => $request->buzzer_status,
            'status' => $status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $sensorData
        ], 201);
    }

    public function latest()
    {
        $latest = SensorData::latest()->first();
        
        if (!$latest) {
            return response()->json([
                'success' => false,
                'message' => 'Belum ada data'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $latest
        ]);
    }

    public function history(Request $request)
    {
        $perPage = $request->input('per_page', 50);
        $data = SensorData::orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function chartData()
    {
        $data = SensorData::where('created_at', '>=', now()->subHours(24))
            ->orderBy('created_at', 'asc')
            ->get(['temperature', 'humidity', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function statistics()
    {
        $latest = SensorData::latest()->first();
        $avgTemp24h = SensorData::where('created_at', '>=', now()->subHours(24))
            ->avg('temperature');
        $avgHum24h = SensorData::where('created_at', '>=', now()->subHours(24))
            ->avg('humidity');
        $warningCount = SensorData::where('created_at', '>=', now()->subHours(24))
            ->where('status', '!=', 'normal')
            ->where('status', '!=', 'warning')
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'current_temperature' => $latest ? $latest->temperature : 0,
                'current_humidity' => $latest ? $latest->humidity : 0,
                'current_status' => $latest ? $latest->status : 'unknown',
                'buzzer_active' => $latest ? $latest->buzzer_status : false,
                'avg_temperature_24h' => round($avgTemp24h, 2),
                'avg_humidity_24h' => round($avgHum24h, 2),
                'warning_count_24h' => $warningCount,
                'last_update' => $latest ? $latest->created_at->diffForHumans() : 'N/A'
            ]
        ]);
    }
}