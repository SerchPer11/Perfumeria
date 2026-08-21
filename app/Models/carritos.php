<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class carritos extends Model
{
    use HasFactory;
    protected $table = 'carritos';
    protected $fillable = [
        'cantidad',
        'total',
        'cliente_id',
        'perfume_id'
    ];
    public function cliente()
    {
        return $this->belongsTo(usuarios::class, 'cliente_id');
    }
    public function perfume()
    {
        return $this->belongsTo(perfumes::class, 'perfume_id');
    }
    public function ventas()
    {
        return $this->hasMany(ventas::class, 'carrito_id');
    }
}
