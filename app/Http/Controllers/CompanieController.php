<?php

namespace App\Http\Controllers;

use App\Models\companie;
use Illuminate\Http\Request;

class CompanieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = companie::all();
        return response()->json($companies);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = request()->validate([
            'company_name' => 'string|max:45',
            'legal_representative_lastname' => 'string|max:45',
            'legal_representative_dni' => 'string|max:45',
            'nit' => 'string|max:45',
            'legal_representative_email' => 'string|max:45',
            'legal_name_company' => 'string|max:45',
            'profile_photo' => 'string|max:45',
            'bank_name' => 'string|max:45',
            'account_type' => 'string|max:45',
        ]);

        $companie = Companie::create($data);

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
    public function show(companie $companie)
    {
        return response()->json($companie);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(companie $companie)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, companie $companie)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(companie $companie)
    {
        $companie->delete();

        return response()->json([
            'mensaje' => 'companie eliminado correctamente'
        ], 200);
    }
}
