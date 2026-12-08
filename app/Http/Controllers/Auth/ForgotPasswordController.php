<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Mail\ResetCodeMail;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // 1. Muestra el formulario para pedir el email
    public function showEmailForm() 
    {
        return view('auth.forgot-password');
    }

    // 2. Genera el código de 6 dígitos y envía el email
    public function sendCode(Request $request) 
    {
        $request->validate(['email' => 'required|email|exists:users,email'], [
            'email.exists' => 'El correo no está registrado en nuestro sistema.'
        ]);

        $user = User::where('email', $request->email)->first();
        $code = rand(100000, 999999);

        // Guardamos en la tabla password_reset_tokens (nativa de Laravel)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $code,
                'created_at' => now()
            ]
        );

        // Enviamos el correo (Pasamos código y nombre del usuario)
        Mail::to($request->email)->send(new ResetCodeMail($code, $user->name));

        return redirect()->route('password.verify', ['email' => $request->email])
                         ->with('success', 'Código enviado con éxito.');
    }

    // 3. Muestra el formulario para ingresar los 6 dígitos
    public function showVerifyForm($email) 
    {
        return view('auth.verify-code', compact('email'));
    }

    // 4. Valida que el código sea correcto y no hayan pasado más de 3 min
    public function verifyCode(Request $request) 
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|numeric'
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->code)
            ->first();

        // Validación de los 3 minutos
        if (!$record || Carbon::parse($record->created_at)->addMinutes(3)->isPast()) {
            return back()->withErrors(['code' => 'Código inválido o expirado (3 min).']);
        }

        return redirect()->route('password.reset', ['email' => $request->email, 'code' => $request->code]);
    }

    // 5. Muestra el formulario final de nueva contraseña
    public function showResetForm($email, $code) 
    {
        return view('auth.reset-password', compact('email', 'code'));
    }

    // 6. Guarda la nueva contraseña y actualiza el STATUS a 1 (Activo)
    public function resetPassword(Request $request) 
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        // Verificación final del token
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->code)
            ->first();

        if (!$record || Carbon::parse($record->created_at)->addMinutes(3)->isPast()) {
            return redirect()->route('password.request')->withErrors(['email' => 'La sesión ha expirado.']);
        }

        // Actualizamos usuario: nueva clave y status activo
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        
        // STATUS: 1: activo, 2: inactivo, 3: bloqueado
        // Al resetear exitosamente, lo activamos (1)
        $user->status = 1; 
        $user->save();

        // Limpiamos la tabla de tokens
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Contraseña actualizada. Ya puedes ingresar.');
    }
}