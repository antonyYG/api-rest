<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
class CategoryController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('auth:api', except: ['index','show']),
        ];
    }
    public function index()
    {
        $categories = Category::getOrPaginate();

        return CategoryResource::collection($categories);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate([
            'name' => 'required|string|max:255'
        ]);

        Category::create($data);

        return response()->json([
            'message'=> 'Categoria creada con exito'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $data = CategoryResource::make($category);
        return response()->json([
            'message' => 'Categoria encontrada',
            'data' => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $data=$request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category->update($data);

        return response()->json([
            'message'=> 'Categoria actualizada con exito'
        ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return response()->json([
            'message' => 'Categoria Eliminada'
        ]);
    }
}
