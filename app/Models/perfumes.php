<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class perfumes extends Model
{
    use HasFactory;
    protected $table = 'perfumes';
    protected $fillable = [
        'name',
        'marca',
        'tipo',
        'concentracion',
        'precio',
        'tamano',
        'cantidad',
        'imagen'
    ];
    public function carritos()
    {
        return $this->hasMany(carritos::class, 'perfume_id');
    }
    public function ventas()
    {
        return $this->hasMany(ventas::class, 'perfume_id');
    }
}
