<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservacion extends Model
{
    protected $table = 'reservaciones';
    
    protected $fillable = ['user_id','nombre_cliente','telefono','fecha_evento','hora_evento','lugar','paquete_id','estado',];

    public function paquete()
    {
        return $this->belongsTo(Paquete::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
