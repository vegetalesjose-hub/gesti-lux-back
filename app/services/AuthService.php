<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(array $credentials)
    {
        $usuario = Usuario::where('nombre_usuario', $credentials['nombre_usuario'])->first();

        if (!$usuario || !Hash::check($credentials['contrasena'], $usuario->contrasena)) {
            return null;
        }

        // Crear token con Sanctum
        $token = $usuario->createToken('auth_token')->plainTextToken;

        return [
            'usuario' => $usuario,
            'token' => $token
        ];
    }

    public function register(array $data)
    {
        $data['contrasena'] = Hash::make($data['contrasena']);
        $usuario = Usuario::create($data);

        $token = $usuario->createToken('auth_token')->plainTextToken;

        return [
            'usuario' => $usuario,
            'token' => $token
        ];
    }

    public function logout($usuario)
    {
        // Elimina todos los tokens del usuario autenticado
        $usuario->tokens()->delete();
        return true;
    }
}
