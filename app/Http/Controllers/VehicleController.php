<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $activos = Vehicle::getActiveVehicles();
        $recientes = Vehicle::getRecentHistory();

        return view('vehicles.index', compact('activos', 'recientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|max:10',
            'tipo' => 'required'
        ]);

        Vehicle::storeVehicle($request->all());

        return back()->with('success', '¡Vehículo ingresado!');
    }

    public function registrarSalida(Vehicle $vehicle)
    {
        Vehicle::setExit($vehicle);

        return back()->with('success', '¡Salida registrada correctamente!');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'placa' => 'required|max:10',
            'tipo' => 'required'
        ]);

        Vehicle::updateVehicle($vehicle, $request->all());

        return redirect()->route('vehicles.index')->with('success', 'Registro actualizado.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return back()->with('success', 'Registro eliminado del historial.');
    }
}