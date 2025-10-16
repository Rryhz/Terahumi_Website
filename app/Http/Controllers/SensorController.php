<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class SensorController extends Controller
{
    /**
     * Terima data dari ESP32
     */
    public function store(Request $request)
    {
        Log::info('Sensor data received:', $request->all());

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
        $humidity = $request->humidity;
        $status = SensorData::determineStatus($temperature, $humidity);

        try {
            $sensorData = SensorData::create([
                'temperature' => $temperature,
                'humidity' => $humidity,
                'buzzer_status' => $request->buzzer_status,
                'status' => $status
            ]);

            Log::info('Data saved successfully', ['id' => $sensorData->id]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan',
                'data' => $sensorData
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error saving data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ambil data terbaru untuk dashboard
     */
    public function latest()
    {
        try {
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
        } catch (\Exception $e) {
            Log::error('Error fetching latest: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ambil history data dengan pagination
     */
    public function history(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 50);
            $data = SensorData::orderBy('created_at', 'desc')->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching history: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Ambil data untuk grafik (24 jam terakhir)
     */
    public function chartData()
    {
        try {
            $data = SensorData::where('created_at', '>=', now()->subHours(24))
                ->orderBy('created_at', 'asc')
                ->get(['temperature', 'humidity', 'created_at']);

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching chart data: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistik dashboard
     */
    public function statistics()
    {
        try {
            $latest = SensorData::latest()->first();
            
            // Hitung rata-rata 24 jam
            $avgTemp24h = SensorData::where('created_at', '>=', now()->subHours(24))
                ->avg('temperature');
            
            $avgHum24h = SensorData::where('created_at', '>=', now()->subHours(24))
                ->avg('humidity');
            
            $warningCount = SensorData::where('created_at', '>=', now()->subHours(24))
                ->where('status', '!=', 'normal')
                ->where('status', '!=', 'warning')
                ->count();

            // Tentukan status berdasarkan temperature saat ini
            $currentTemp = $latest ? (float)$latest->temperature : 0;
            $currentStatus = 'unknown';
            
            if ($currentTemp >= 30) {
                $currentStatus = 'critical';
            } elseif ($currentTemp >= 27) {
                $currentStatus = 'warning';
            } elseif ($currentTemp > 0) {
                $currentStatus = 'normal';
            }

            // Tentukan buzzer status (hanya aktif di critical)
            $buzzerActive = ($currentTemp >= 30);

            $response = [
                'success' => true,
                'data' => [
                    'current_temperature' => $currentTemp,
                    'current_humidity' => $latest ? (float)$latest->humidity : 0,
                    'current_status' => $currentStatus,  // ← PENTING: ini harus ada
                    'buzzer_active' => $buzzerActive,
                    'avg_temperature_24h' => $avgTemp24h ? round($avgTemp24h, 2) : 0,
                    'avg_humidity_24h' => $avgHum24h ? round($avgHum24h, 2) : 0,
                    'warning_count_24h' => $warningCount,
                    'last_update' => $latest ? $latest->created_at->diffForHumans() : 'N/A'
                ]
            ];

            Log::info('Statistics response:', $response);

            return response()->json($response);
            
        } catch (\Exception $e) {
            Log::error('Error fetching statistics: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}