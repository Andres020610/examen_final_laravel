<?php

namespace App\Http\Controllers;

use App\Models\vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicles = Vehicle::all();
        return response()->json($vehicles);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = request()->validate([
            'brand' => 'required|string|max:45',
            'model' => 'string|max:45',
            'year' => 'string|max:45',
            'plate' => 'string|max:45',
            'type' => 'string|max:45'
        ]);

        $vehicle = Vehicle::create($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(vehicle $vehicle)
    {
        return response()->json($vehicle);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(vehicle $vehicle)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, vehicle $vehicle)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(vehicle $vehicle)
    {
        $vehicle->delete();

        return response()->json([
            'mensaje' => 'vehicle eliminado correctamente'
        ], 200);
    }
}
