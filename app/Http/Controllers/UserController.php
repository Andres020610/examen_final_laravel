<?php

namespace App\Http\Controllers;

use App\Models\user;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //obtener todos los usuarios
        $users = user::all();

        return response()->json($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = request()->validate([
            'name' => 'required|string|max:45',
            'lastname' => 'string|max:45',
            'email' => 'string|max:45',
            'country' => 'string|max:45',
            'phone' => 'string|max:45',
            'password' => 'string|max:45'
        ]);

        $user = User::create($data);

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
    public function show(user $user)
    {
        return response()->json($user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(user $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, user $user)
    {
    $data = $request->validate([
        'name' => 'required|string|max:50',
        'lastname' => 'nullable|string|max:50',
        'email' => 'required|string|max:50',
        'country' => 'nullable|string|max:50',
        'phone' => 'required|string|max:10',
        'password' => 'nullable|string|min:6'
    ]);

    $user->update($data);

    return response()->json([
        'mensaje' => 'Usuario actualizado con éxito',
        'user' => $user
    ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user $user)
    {
        //eliminar usuario
        $user->delete();
        return response()->json([
            'mensaje' => 'user eliminado con exito'
        ]);

    }
}
