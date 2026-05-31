<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservations extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function customer()
    {
        return $this->belongsTo(Customers::class, 'id_pelanggan', 'id');
    
    }
    public function service()
    {
        return $this->belongsTo(Services::class, 'id_layanan', 'id');
    }
}
