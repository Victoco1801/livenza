<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use SoftDeletes;

            protected $fillable = [
                'user_id', 'category_id', 'title', 'description', 'price', 
                'address', 'city', 'state', 'zip_code', 'operation_type', 
                'bedrooms', 'bathrooms', 'area_sqm', 'property_status', 
                'featured', 'status', 'latitude', 'longitude'
            ];

    public function scopeVisibleWithActiveCategory(Builder $query): Builder
    {
        return $query->whereHas('category', function (Builder $categoryQuery) {
            $categoryQuery->where('status', 1);
        });
    }

    // Relación: Pertenece a un Agente
    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relación: Pertenece a una Categoría
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relación: Tiene muchas imágenes (La tabla que ya conoces)
    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    // Acceso directo a la imagen principal
    public function mainImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_main', true);
    }

    // si es admin vera todas las propiedades
        public function isAdmin()
    {
        return $this->role === 'admin';
    }
}