<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'empresa_id',
        'nombre',
        'codigo',
        'categoria_id',
        'precio',
        'cantidad',
        'stock_minimo',
        'activo',
        'foto'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }
}
