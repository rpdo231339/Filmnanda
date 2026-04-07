<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    protected $fillable = [
        'nombre_cliente',
        'telefono',
        'fecha_evento',
        'lugar',
        'paquete_id',
        'estado',
    ];
        public function paquete()
    {
        return $this->belongsTo(Paquete::class);
    }
}
