<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cuenta extends Model
{
    use HasFactory;

    protected $table = 'cuentas';

    protected $primaryKey = 'id_cuenta';

    protected $fillable = [
        'id_cliente',
        'IBAN',
        'Saldo',
        'Fec_creacion',
        'Ultimo_acceso',
        'Tipo_cuenta',
        'Estado',
    ];

    public function cliente() {
        return $this->belongsTo(User::class, 'id_cliente', 'id_cliente');
    }

    public function tarjetas() {
        return $this->hasMany(Tarjeta::class, 'id_cuenta', 'id_cuenta');
    }

    public function transferenciasRealizadas() {
        return $this->hasMany(Transferencias::class, 'id_cuenta', 'cuenta_origen_id');
    }

    public function transferenciasRecibidas() {
        return $this->hasMany(Transferencias::class, 'id_cuenta', 'cuenta_destino_id');
    }

    public function movimientos() {
        return $this->hasManyThrough(Movimiento::class, Tarjeta::class, 'id_cuenta', 'id_tarjeta', 'id_cuenta', 'id_tarjeta');
    }

    public function buzon() {
        return $this->hasMany(Buzon::class, 'id_cuenta', 'id_cuenta');
    }
}
