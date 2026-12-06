<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'nombre', 'apellido', 'cedula', 'telefono', 'modelo_vehiculo', 'matricula'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    /**
     * Vehículos registrados por el usuario.
     */
    public function vehiculos(): HasMany
    {
        return $this->hasMany(Vehiculo::class, 'user_id');
    }

    /**
     * Vehículo principal del usuario.
     */
    public function vehiculoPrincipal(): HasOne
    {
        return $this->hasOne(Vehiculo::class, 'user_id')->oldestOfMany();
    }

    /**
     * Citas registradas por el usuario.
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'user_id')->orderByDesc('fecha')->orderByDesc('id');
    }
}
