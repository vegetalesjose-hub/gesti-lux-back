<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request)
    {
        $data = $this->authService->login($request->validated());

        if (!$data) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'usuario' => $data['usuario'],
            'token' => $data['token']
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nombre_usuario' => 'required|string|unique:usuarios',
            'contrasena' => 'required|string|min:6',
            'documento' => 'required|string',
            'telefono' => 'required|string',
            'nombre_pais' => 'required|string',
            'id_rol' => 'required|integer',
        ]);

        $data = $this->authService->register($validated);

        return response()->json([
            'message' => 'Usuario registrado exitosamente',
            'usuario' => $data['usuario'],
            'token' => $data['token']
        ], 201);
    }

    public function logout(Request $request)
    {
    $user = $request->user();
    $this->authService->logout($user);

    return response()->json([
        'message' => 'Sesión cerrada correctamente'
    ]);
    }

}
