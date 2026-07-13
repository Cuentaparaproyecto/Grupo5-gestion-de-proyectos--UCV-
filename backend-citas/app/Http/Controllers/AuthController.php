<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registro(Request $request)
    {
        $request->validate([
            'dni' => 'required|string|max:8|unique:users',
            'nombre_apellidos' => 'required|string',
            'correo' => 'required|string|email|unique:users,email',
            'password' => 'required|string'
        ]);

        $user = User::create([
            'dni' => $request->dni,
            'nombre_apellidos' => $request->nombre_apellidos,
            'email' => $request->correo, // Relacionamos el 'correo' del frontend con 'email' de BD
            'celular' => $request->celular,
            'direccion' => $request->direccion,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Paciente registrado con éxito', 'user' => $user], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'dni' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('dni', $request->dni)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'DNI o contraseña incorrectos'], 401);
        }

        return response()->json([
            'message' => 'Login exitoso',
            'user' => $user
        ], 200);
    }
}