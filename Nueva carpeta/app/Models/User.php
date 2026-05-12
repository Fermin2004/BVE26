<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    protected $table = 'clientes';

    protected $primaryKey = 'id_cliente';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'Apellido',
        'DNI',
        'Telefono',
        'Ciudad',
        'Direccion',
        'email',
        'Fec_nacimiento',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function cuenta() {
        return $this->hasOne(Cuenta::class, 'id_cliente', 'id_cliente');
    }

    public function tarjetas() {
        return $this->hasManyThrough(Tarjeta::class, Cuenta::class, 'id_cliente', 'id_cuenta', 'id_cliente', 'id_cuenta');
    }
}
