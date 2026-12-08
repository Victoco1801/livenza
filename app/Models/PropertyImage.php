<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyImage extends Model
{
    protected $fillable = ['property_id', 'image_path', 'is_main'];

    // Relación: La imagen pertenece a una propiedad
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}