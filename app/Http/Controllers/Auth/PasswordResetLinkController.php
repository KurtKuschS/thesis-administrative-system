<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validar que el correo sea obligatorio y válido
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Intentar enviar el enlace de restablecimiento
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Evaluar si el enlace fue enviado con éxito
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __('El enlace de restablecimiento de contraseña ha sido enviado a tu correo.'));
        }

        // En caso de error, regresar con el mensaje correspondiente
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __($status)]);
    }
}
