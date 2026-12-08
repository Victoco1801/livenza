<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // Listado
    public function index() {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Formulario de creación
    public function create() {
        return view('categories.create');
    }

    // Guardar en DB
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|max:50',
            'description' => 'nullable|string',
        ]);

        Category::create($validated + ['user_id' => Auth::id()]);

        return redirect()->route('categories.index')->with('success', 'Categoría creada.');
    }

    // Formulario de edición
    public function edit(Category $category) {
        return view('categories.edit', compact('category'));
    }

    // Actualizar en DB
    public function update(Request $request, Category $category) {
        $validated = $request->validate([
            'name' => 'required|max:50',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')->with('success', 'Categoría actualizada.');
    }

    // Borrado lógico (Soft Delete)
    public function destroy(Category $category) {
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Categoría eliminada.');
    }

    public function toggleStatus(Category $category)
    {
        // Cambiamos el estado: si es 1 (activo) pasa a 2 (inactivo) y viceversa
        $category->status = ($category->status == 1) ? 2 : 1;
        $category->save();

        $mensaje = ($category->status == 1) ? 'Categoría activada.' : 'Categoría inactivada.';
        
        return back()->with('success', $mensaje);
    }
}