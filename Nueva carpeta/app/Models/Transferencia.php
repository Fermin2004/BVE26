<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transferencia extends Model
{
    use HasFactory;

    protected $table = 'transferencias';

    protected $primaryKey = 'id_transferencia';

    protected $fillable = [
        'cuenta_origen_id',
        'cuenta_destino_id',
        'Importe',
        'Fecha',
        'Extras',
        'Notas',
    ];

    public function cuentaOrigen() {
        return $this->belongsTo(Cuenta::class, 'cuenta_origen_id');
    }

    public function cuentaDestino() {
        return $this->belongsTo(Cuenta::class, 'cuenta_destino_id');
    }
}
