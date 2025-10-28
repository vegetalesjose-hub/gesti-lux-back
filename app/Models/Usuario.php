<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'nombre_usuario',
        'contrasena',
        'documento',
        'telefono',
        'nombre_pais',
        'id_rol'
    ];

    protected $hidden = [
        'contrasena',
    ];

    // Sobrescribimos el método getAuthPassword para usar 'contrasena'
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}
