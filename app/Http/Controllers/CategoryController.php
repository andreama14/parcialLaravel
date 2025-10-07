<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Category::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $categoria = new Category();
        $categoria->categoria_nombre = $request->input('categoria_nombre');
        $categoria->categoria_descripcion = $request->input('categoria_descripcion');
        $categoria->categoria_calificacion = $request->input('categoria_calificacion');
        $categoria->categoria_estado = $request->input('categoria_estado');
        $categoria->save();

        return $categoria;
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $Category)
    {
        return response()->json([
            'success' => true,
            'categoria' => $Category,
            'books' => $Category->books()->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $Category)
    {
         if ($Category->update($request->all())) {
            return response()->json(['success' => true, 'Category' => $Category]);
        }
        return response()->json(['success' => false]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $Category)
    {
         if ($Category->delete()) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false]);
    }
}
