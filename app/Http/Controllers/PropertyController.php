<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Category;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    /**
     * Muestra el catálogo en tarjetas (Cards).
     */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'state' => 'nullable|string|max:255',
            'property_status' => 'nullable|in:available,reserved,sold,rented',
            'operation_type' => 'nullable|in:sale,rent',
        ]);

        // Cargamos relaciones para evitar el error de "name on null"
        // y optimizar las consultas a la DB.
        $properties = Property::with(['category', 'mainImage', 'user'])
            ->visibleWithActiveCategory()
            ->when(!empty($filters['state']), fn ($query) => $query->where(DB::raw('TRIM(state)'), trim($filters['state'])))
            ->when(!empty($filters['property_status']), fn ($query) => $query->where('property_status', $filters['property_status']))
            ->when(!empty($filters['operation_type']), fn ($query) => $query->where('operation_type', $filters['operation_type']))
            ->latest()
            ->get();
            
        return view('properties.index', [
            'properties' => $properties,
            'filters' => $filters,
        ]);
    }

    /**
     * Formulario para crear nueva propiedad.
     */
    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('properties.create', compact('categories'));
    }

    /**
     * Guarda la propiedad y sus imágenes.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required',
            'price' => 'required|numeric',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
            'operation_type' => 'required|in:sale,rent',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area_sqm' => 'nullable|numeric|min:0',
            'property_status' => 'required|in:available,reserved,sold,rented',
            'featured' => 'nullable|boolean',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Creamos la propiedad vinculándola al usuario autenticado
        $property = Property::create($validated + [
            'user_id' => Auth::id(),
            'featured' => $request->boolean('featured'),
            'status' => 1 // Activo por defecto
        ]);

        // Procesamiento de múltiples imágenes
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_main' => ($index === 0), // La primera imagen será la principal
                ]);
            }
        }

        return redirect()->route('properties.index')->with('success', 'Propiedad publicada exitosamente.');
    }

    /**
     * Ficha técnica detallada de la propiedad.
     */
    public function show(Property $property)
    {
        $property->load(['category', 'images', 'user']);

        abort_if((int) optional($property->category)->status !== 1, 404);

        return view('properties.show', compact('property'));
    }

    /**
     * Formulario de edición.
     */
    public function edit(Property $property)
    {
        // Seguridad básica: solo el dueño o admin (opcional)
        $property->load(['images' => fn ($query) => $query->orderByDesc('is_main')->orderBy('id')]);
        $categories = Category::all();
        return view('properties.edit', compact('property', 'categories'));
    }

    /**
     * Actualiza los datos de la propiedad.
     */
    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'title' => 'required|max:200',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required',
            'price' => 'required|numeric',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
            'operation_type' => 'required|in:sale,rent',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area_sqm' => 'nullable|numeric|min:0',
            'property_status' => 'required|in:available,reserved,sold,rented',
            'featured' => 'nullable|boolean',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $property->update($validated + [
            'featured' => $request->boolean('featured'),
        ]);

        // Si se suben nuevas imágenes, se añaden a la galería existente
        if ($request->hasFile('images')) {
            $hasMainImage = $property->images()->where('is_main', true)->exists();

            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('properties', 'public');
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'is_main' => ! $hasMainImage && $index === 0,
                ]);
            }
        }

        return redirect()->route('properties.index')->with('success', 'Propiedad actualizada.');
    }

    /**
     * Cambia la visibilidad (Activo/Inactivo) - El botón del OJO.
     */
    public function toggleStatus(Property $property)
    {
        // Alterna entre 1 y 0
        $property->status = ($property->status == 1) ? 0 : 1;
        $property->save();

        $mensaje = $property->status == 1 ? 'Propiedad activada.' : 'Propiedad desactivada.';
        return back()->with('info', $mensaje);
    }

    /**
     * Elimina la propiedad de la base de datos.
     */
    public function destroy(Property $property)
    {
        // Opcional: Eliminar archivos físicos de Storage antes de borrar el registro
        foreach($property->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }

        $property->delete();
        return redirect()->route('properties.index')->with('success', 'Propiedad eliminada permanentemente.');
    }

    /**
     * Marca una imagen de la propiedad como principal.
     */
    public function setMainImage(Property $property, PropertyImage $image)
    {
        abort_unless($image->property_id === $property->id, 404);

        $property->images()->update(['is_main' => false]);
        $image->update(['is_main' => true]);

        return back()->with('success', 'La imagen principal fue actualizada.');
    }

    /**
     * Elimina una imagen individual de la galería.
     */
    public function destroyImage(Property $property, PropertyImage $image)
    {
        abort_unless($image->property_id === $property->id, 404);

        $wasMain = (bool) $image->is_main;

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        if ($wasMain) {
            $replacementImage = $property->images()->orderBy('id')->first();

            if ($replacementImage) {
                $replacementImage->update(['is_main' => true]);
            }
        }

        return back()->with('success', 'La imagen fue eliminada correctamente.');
    }
}