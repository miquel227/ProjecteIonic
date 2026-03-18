<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Registra un nou usuari i retorna un token.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' demana que enviïs 'password_confirmation'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Creem el token de seguretat
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Usuari creat correctament',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Inicia sessió comprovant les credencials.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Comprovem si l'usuari existeix i la contrasenya és correcta
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Les credencials són incorrectes.'],
            ]);
        }

        // Creem el token de sessió
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Sessió iniciada correctament',
            'data' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    /**
     * Tanca sessió eliminant el token.
     */
    public function logout(Request $request)
    {
        // Esborra el token actual que està utilitzant l'usuari
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sessió tancada correctament'
        ], 200);
    }
}