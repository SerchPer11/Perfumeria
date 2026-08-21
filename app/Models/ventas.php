<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ventas extends Model
{
    use HasFactory;
    protected $table = 'ventas';
    protected $fillable = [
        'cantidad',
        'iva',
        'total',
        'fecha',
        'cliente_id',
        'carrito_id',
        'perfume_id'
    ];
    public function cliente()
    {
        return $this->belongsTo(usuarios::class, 'cliente_id');
    }
    public function carrito()
    {
        return $this->belongsTo(carritos::class, 'carrito_id');
    }
    public function perfume()
    {
        return $this->belongsTo(perfumes::class, 'perfume_id');
    }
}
