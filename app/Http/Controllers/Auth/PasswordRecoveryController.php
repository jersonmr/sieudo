<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class PasswordRecoveryController extends Controller
{
    /**
     * Mostrar el formulario para ingresar la cédula
     */
    public function showCedulaForm()
    {
        return view('auth.password-recovery.cedula');
    }

    /**
     * Verificar la cédula y mostrar las preguntas de seguridad
     */
    public function verifyCedula(Request $request)
    {
        $request->validate([
            'cedula' => 'required|string',
            'g-recaptcha-response' => 'required',
        ], [
            'g-recaptcha-response.required' => 'Por favor, complete el captcha de verificación.',
        ]);

        // Verificar reCAPTCHA
        if (!$this->verifyRecaptcha($request->input('g-recaptcha-response'))) {
            return back()->withErrors([
                'recaptcha' => 'La verificación de reCAPTCHA ha fallado. Por favor, inténtelo de nuevo.',
            ])->withInput();
        }

        $user = User::where('cedula', $request->cedula)->first();

        if (!$user) {
            return view('auth.password-recovery.error', [
                'message' => 'El número de Cédula de Identidad no se encuentra registrado en el sistema.',
                'redirect' => route('login')
            ]);
        }

        // Verificar si el usuario ha alcanzado el límite de intentos
        if ($user->intento_recuperar >= 5) {
            return view('auth.password-recovery.blocked', [
                'message' => 'Ha alcanzado el número máximo de intentos permitidos para la recuperación de contraseña. Por favor, contacte al administrador del sistema.',
            ]);
        }

        // Guardar el ID del usuario en la sesión
        Session::put('recovery_user_id', $user->id);

        // Obtener las preguntas de seguridad del usuario
        $respuestas = $user->respuestas()->with('pregunta')->get();

        return view('auth.password-recovery.security-questions', [
            'respuestas' => $respuestas,
            'intentos' => $user->intento_recuperar,
        ]);
    }

    /**
     * Verificar las respuestas de seguridad
     */
    public function verifySecurityQuestions(Request $request)
    {
        $userId = Session::get('recovery_user_id');

        if (!$userId) {
            return redirect()->route('password.recovery.cedula');
        }

        $user = User::findOrFail($userId);

        // Validar las respuestas
        $respuestas = $user->respuestas;
        $allCorrect = true;

        foreach ($respuestas as $respuesta) {
            $userAnswer = strtolower(trim($request->input('respuesta_' . $respuesta->id)));
            $correctAnswer = strtolower(trim($respuesta->respuesta));

            if ($userAnswer !== $correctAnswer) {
                $allCorrect = false;
                break;
            }
        }

        if (!$allCorrect) {
            // Incrementar el contador de intentos
            $user->increment('intento_recuperar');

            $remainingAttempts = 5 - $user->intento_recuperar;

            if ($user->intento_recuperar >= 5) {
                Session::forget('recovery_user_id');
                return view('auth.password-recovery.blocked', [
                    'message' => 'Ha alcanzado el número máximo de intentos permitidos. Su cuenta ha sido bloqueada para recuperación de contraseña. Por favor, contacte al administrador del sistema.',
                ]);
            }

            return view('auth.password-recovery.error', [
                'message' => "La respuesta a una o más preguntas de seguridad es incorrecta. Le quedan {$remainingAttempts} intentos.",
                'redirect' => route('login')
            ]);
        }

        // Las respuestas son correctas, mostrar formulario para nueva contraseña
        return view('auth.password-recovery.new-password');
    }

    /**
     * Actualizar la contraseña
     */
    public function updatePassword(Request $request)
    {
        $userId = Session::get('recovery_user_id');

        if (!$userId) {
            return redirect()->route('password.recovery.cedula');
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $user = User::findOrFail($userId);

        // Actualizar la contraseña y resetear el contador de intentos
        $user->update([
            'password' => Hash::make($request->password),
            'intento_recuperar' => 0,
        ]);

        // Limpiar la sesión
        Session::forget('recovery_user_id');

        return view('auth.password-recovery.success', [
            'message' => 'Su contraseña ha sido actualizada exitosamente. Ya puede iniciar sesión con su nueva contraseña.',
        ]);
    }

    /**
     * Verificar reCAPTCHA
     */
    private function verifyRecaptcha($recaptchaResponse)
    {
        $secretKey = config('recaptcha.secret_key');

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secretKey,
            'response' => $recaptchaResponse,
        ]);

        $result = $response->json();
        return $result['success'] ?? false;
    }
}
