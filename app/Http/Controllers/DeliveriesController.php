<?php

namespace App\Http\Controllers;

use App\Models\deliveries;
use Illuminate\Http\Request;

class DeliveriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $deliveries = deliveries::all();
        return response()->json($deliveries);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = request()->validate([
            'gender' => 'string|max:45',
            'vehicle_type' => 'string|max:45',
            'dni_document_front' => 'string|max:45',
            'dni_document_back' => 'string|max:45',
            'legal_driving_licenserepresentative_email' => 'string|max:45',
            'transit_license' => 'string|max:45'
        ]);

        $deliveries = Deliveries::create($data);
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
    public function show(deliveries $deliveries)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(deliveries $deliveries)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, deliveries $deliveries)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(deliveries $deliveries)
    {
        $deliveries->delete();

        return response()->json([
            'mensaje' => 'deliveri eliminado correctamente'
        ], 200);
    }
}
