<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Vehicle extends Model
{
    use SoftDeletes; 

    protected $fillable = [
        'placa', 'tipo', 'dueno', 'observacion', 'hora_entrada', 'hora_salida', 'esta_activo'
    ];

    protected $casts = [
        'hora_entrada' => 'datetime',
        'hora_salida' => 'datetime',
        'esta_activo' => 'boolean'
    ];


    
    public static function getActiveVehicles()
    {
        return self::where('esta_activo', true)
                   ->orderBy('hora_entrada', 'desc')
                   ->get();
    }

    public static function getRecentHistory()
    {
        return self::where('esta_activo', false)
                   ->orderBy('hora_salida', 'desc')
                   ->take(10)
                   ->get();
    }

    public static function storeVehicle($data)
    {
        return self::create([
            'placa' => strtoupper($data['placa']), 
            'tipo' => $data['tipo'],
            'dueno' => $data['dueno'] ?? null,
            'observacion' => $data['observacion'] ?? null,
            'hora_entrada' => Carbon::now(), 
            'esta_activo' => true
        ]);
    }

    public static function updateVehicle(Vehicle $vehicle, $data)
    {
        return $vehicle->update([
            'placa' => strtoupper($data['placa']),
            'tipo' => $data['tipo'],
            'dueno' => $data['dueno'],
            'observacion' => $data['observacion'],
        ]);
    }

    public static function setExit(Vehicle $vehicle)
    {
        return $vehicle->update([
            'esta_activo' => false,
            'hora_salida' => Carbon::now()
        ]);
    }
}