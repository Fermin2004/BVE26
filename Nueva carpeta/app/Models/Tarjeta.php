<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tarjeta extends Model
{
    use HasFactory;

    protected $table = 'tarjetas';

    protected $primaryKey = 'id_tarjeta';

    protected $fillable = [
        'id_cuenta',
        'PAN',
        'Tipo_tarjeta',
        'PIN',
        'Fec_expiracion',
        'Estado',
        'Formato',
    ];

    public function cuenta() {
        return $this->belongsTo(Cuenta::class, 'id_cuenta', 'id_cuenta');
    }

    public function movimientos() {
        return $this->hasMany(Movimiento::class, 'id_tarjeta', 'id_tarjeta');
    }
}
