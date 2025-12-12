<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class AuthController extends Controller
{
    public function login(Request $request){
        // validar credenciales
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // Intentar autenticacion
        if (!Auth::attempt($credentials)){
            return response()->json(['message' => 'Credenciales invalidas'], 401);
        }

        // Obtener usuario y crear token
        $user = User::where('email', $request->email) -> first();

        // El método `createToken` proviene del trait HasApiTokens[citation:2]
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);           
    }

    public function logout(Request $request){
        // Revocar tokens del usuario autenticado
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Cierre de sesión exitoso']);
    }
}
