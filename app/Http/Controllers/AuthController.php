<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->email)->first();

        // 1. Si el usuario no existe
        if (!$user) {
            throw ValidationException::withMessages(['email' => 'Credenciales incorrectas.']);
        }

        // 2. Si el usuario está bloqueado (Status 3)
        if ($user->status == 3) {
            throw ValidationException::withMessages([
                'email' => 'Tu cuenta ha sido bloqueada por seguridad tras 3 intentos fallidos. Restablece tu contraseña para desbloquearla.'
            ]);
        }

        // 3. Si el usuario está inactivo (Status 2)
        if ($user->status == 2) {
            throw ValidationException::withMessages(['email' => 'Tu cuenta está inactiva. Contacta al administrador.']);
        }

        // 4. Intentar el Login
        // Nota: Solo permitimos login si el status es 1
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'status' => 1])) {
            
            // Si entra con éxito, reseteamos sus intentos fallidos a 0 (opcional si tienes columna)
            // $user->login_attempts = 0; 
            // $user->save();

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // 5. SI FALLA EL LOGIN (Contraseña incorrecta)
        // Manejamos los intentos fallidos
        $this->incrementLoginAttempts($user);

        throw ValidationException::withMessages([
            'email' => 'Contraseña incorrecta. Intento fallido registrado.',
        ]);
    }

    /**
     * Lógica para bloquear al usuario al 3er intento
     */
    protected function incrementLoginAttempts($user)
    {
        // Usamos la sesión para contar intentos rápidos sin tocar la BD en cada clic
        
        $attempts = session()->get('login_attempts_' . $user->id, 0) + 1;
        session()->put('login_attempts_' . $user->id, $attempts);

        if ($attempts >= 3) {
            $user->status = 3; // Bloqueado
            $user->save();
            session()->forget('login_attempts_' . $user->id); // Limpiamos contador de sesión
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}