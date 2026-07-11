<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Auditoria extends Model
{
    protected $fillable = [
        'usuario_id',
        'empresa_id',
        'accion',
        'modulo'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}