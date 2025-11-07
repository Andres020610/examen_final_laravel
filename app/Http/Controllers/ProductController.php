<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = product::all();

        return response()->json($products);


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = request()->validate([
            'name' => 'required|string|max:45',
            'description' => 'string|max:45',
            'quantity' => 'string|max:45',
            'price' => 'string|max:45',
            'imaje' => 'string|max:45'
        ]);

        $product = Product::create($data);

        if(!$product){
            return response()->json([
                'mensaje' => 'Error: El producto no se ha creado correctamente'
            ],400);
        }
        else{
            return response()->json([
                'mensaje' => 'producto creado con exito'
            ],201);
        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        return response()->json($product);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        $product->delete();

        return response()->json([
            'mensaje' => 'product eliminado correctamente'
        ], 200);
    }
}
