<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pregunta;
use App\Models\Respuesta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        $preguntas = Pregunta::all();
        return view('auth.register', compact('preguntas'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'cedula' => 'required|string|unique:users,cedula',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'pregunta_1' => 'required|exists:preguntas,id',
            'respuesta_1' => 'required|string',
            'pregunta_2' => 'required|exists:preguntas,id|different:pregunta_1',
            'respuesta_2' => 'required|string',
        ], [
            'pregunta_2.different' => 'Las preguntas de seguridad deben ser diferentes.',
        ]);

        // Crear usuario
        $user = User::create([
            'name' => $request->name,
            'cedula' => $request->cedula,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'intento_recuperar' => 0,
        ]);

        // Guardar respuestas de seguridad
        Respuesta::create([
            'user_id' => $user->id,
            'pregunta_id' => $request->pregunta_1,
            'respuesta' => strtolower(trim($request->respuesta_1)),
        ]);

        Respuesta::create([
            'user_id' => $user->id,
            'pregunta_id' => $request->pregunta_2,
            'respuesta' => strtolower(trim($request->respuesta_2)),
        ]);

        // Autenticar automáticamente al usuario
        Auth::login($user);

        return redirect('dashboard')->with('success', 'Registro exitoso. ¡Bienvenido!');
    }
}
