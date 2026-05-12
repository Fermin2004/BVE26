<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buzon extends Model
{
    use HasFactory;

    protected $table = 'buzons';

    protected $primaryKey = 'id_mensaje';

    protected $fillable = [
        'id_cuenta',
        'Asunto',
        'Contenido',
        'Fecha_envio',
    ];

    public function cuenta() {
        return $this->belongsTo(Cuenta::class, 'id_cuenta', 'id_cuenta');
    }
}
