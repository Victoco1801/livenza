<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'description', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: Una categoría tiene muchas propiedades
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
}