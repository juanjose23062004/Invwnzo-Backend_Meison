<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';
    
    protected $fillable = [
        'empresa_id',
        'alertas_stock',
        'movimientos',
        'productos_nuevos',
        'correo_alertas',
        'correo_movimientos'
    ];
}
