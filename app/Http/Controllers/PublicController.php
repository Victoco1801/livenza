<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(Request $request): View
    {
        $venezuelanStates = [
            'Amazonas', 'Anzoategui', 'Apure', 'Aragua', 'Barinas', 'Bolivar', 'Carabobo',
            'Cojedes', 'Delta Amacuro', 'Distrito Capital', 'Falcon', 'Guarico', 'La Guaira',
            'Lara', 'Merida', 'Miranda', 'Monagas', 'Nueva Esparta', 'Portuguesa', 'Sucre',
            'Tachira', 'Trujillo', 'Yaracuy', 'Zulia',
        ];

        $filters = $request->validate([
            'state' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,id',
            'operation_type' => 'nullable|in:sale,rent',
        ]);

        $categories = Category::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        $publicProperties = Property::with(['mainImage', 'category'])
            ->visibleWithActiveCategory()
            ->where('status', 1)
            ->where('property_status', 'available')
            ->when(!empty($filters['state']), fn ($query) => $query->whereRaw('TRIM(state) = ?', [trim($filters['state'])]))
            ->when(!empty($filters['category_id']), fn ($query) => $query->where('category_id', $filters['category_id']))
            ->when(!empty($filters['operation_type']), fn ($query) => $query->where('operation_type', $filters['operation_type']))
            ->orderByDesc('featured')
            ->latest()
            ->get();

        return view('publics.welcome', compact('publicProperties', 'filters', 'venezuelanStates', 'categories'));
    }

    public function show(Property $property): View
    {
        $property->load(['images' => fn ($query) => $query->orderByDesc('is_main')->orderBy('id'), 'mainImage', 'category']);

        abort_unless(
            (int) $property->status === 1
            && (int) optional($property->category)->status === 1
            && $property->property_status === 'available',
            404
        );

        return view('publics.show', compact('property'));
    }
}