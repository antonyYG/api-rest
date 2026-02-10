<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Listado de usuarios'
        ]);
    }

    public function store()
    {
        return response()->json([
            'message' => 'Usuario credo'
        ]);
    }

    public function show(int $id)
    {
        return response()->json([
            'message'=> 'Usuario encontrado ' . $id
        ]);
    }

    public function update(int $id)
    {
        return response()->json([
            'message' => 'Usuario actualizado, ' .$id
        ]);
    }

    public function destroy(int $id)
    {
        return response()->json([
            'message'=> 'usuario Eliminado, '. $id
        ]);
    }
        
}
