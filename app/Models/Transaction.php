<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'property_id', 'client_id', 'user_id', 'transaction_type', 
        'amount', 'start_date', 'end_date', 'contract_number', 
        'status', 'commission', 'notes'
    ];

    public function property() { return $this->belongsTo(Property::class); }
    public function client() { return $this->belongsTo(Client::class); }
    public function agent() { return $this->belongsTo(User::class, 'user_id'); }
}