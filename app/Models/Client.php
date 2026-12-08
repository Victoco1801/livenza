<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'address', 
        'id_type', 'id_number', 'client_type', 'notes'
    ];

    // Relación: El cliente pertenece a un agente
    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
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
