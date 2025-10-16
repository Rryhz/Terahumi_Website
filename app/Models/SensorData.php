<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;

    protected $table = 'sensor_data';

    protected $fillable = [
        'temperature',
        'humidity',
        'buzzer_status',
        'status'
    ];

    protected $casts = [
        'temperature' => 'decimal:2',
        'humidity' => 'decimal:2',
        'buzzer_status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Tentukan status berdasarkan suhu
     */
    public static function determineStatus($temperature, $humidity = null)
    {
        $tempStatus = 'normal';
        $humStatus = 'normal';
        
        // Temperature status
        if ($temperature >= 30) {
            $tempStatus = 'critical';
        } elseif ($temperature >= 27) {
            $tempStatus = 'warning';
        }
        
        // Humidity status
        if ($humidity !== null) {
            if ($humidity > 60  ) {
                $humStatus = 'high';
            }
        }
        
        // Return worst status
        if ($tempStatus === 'critical' || $humStatus === 'high') {
            return 'critical';
        } elseif ($tempStatus === 'warning') {
            return 'warning';
        }
        
        return 'normal';
    }
}