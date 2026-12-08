<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Campos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'name',
        'email',
        'id_type',
        'id_number',
        'password',
        'phone',
        'role',
        'photo',
        'status',
    ];

    /**
     * Campos ocultos (no se muestran en consultas JSON).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relaciones de Livenza App
     */

    // Un usuario (agente) tiene muchas propiedades
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    // Un usuario (agente) tiene muchos clientes
    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Funciones de ayuda (Helpers)
     */
    
    // Para saber si es admin rápido: $user->isAdmin()
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Para saber si está activo: $user->isActive()
    public function isActive()
    {
        return $this->status === 1;
    }

    public function getDocumentPrefixAttribute(): string
    {
        return match ($this->id_type) {
            'venezolano' => 'V',
            'extranjero' => 'E',
            'pasaporte' => 'P',
            default => 'O',
        };
    }

    public function getFormattedDocumentAttribute(): ?string
    {
        if (! $this->id_number) {
            return null;
        }

        return $this->document_prefix . preg_replace('/\s+/', '', $this->id_number);
    }

}
