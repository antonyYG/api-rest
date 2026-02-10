<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PermisionResource;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions= Permission::all();

        return PermisionResource::collection($permissions);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
            'name' => 'required|unique:permissions,name'
        ]);

        $data['guard_name'] = 'api';

        Permission::create($data);

        return response()->json([
            'message'=> 'Permiso Creado'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        return PermisionResource::make($permission);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $data=$request->validate([
            'name' => 'required|unique:permissions,name,'.$permission->id
        ]);

        $permission->update($data);

        return PermisionResource::make($permission);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return response()->noContent();

    }
}
