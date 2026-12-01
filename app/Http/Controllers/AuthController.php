<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function mostrarRegistro()
    {
        return view('auth.register');
    }

    public function mostrarIngreso()
    {
        return view('auth.login');
    }

    public function registrar(Request $peticion)
    {
        $datos = $peticion->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => [...$this->reglasContrasena(), 'min:8', 'confirmed'],
        ]);

        // El registro nunca toma el rol enviado desde el navegador.
        $usuario = User::create($datos);
        Auth::login($usuario);
        $peticion->session()->regenerate();

        return redirect()->route('tickets.index');
    }

    public function ingresar(Request $peticion)
    {
        $credenciales = $peticion->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => $this->reglasContrasena(),
        ]);

        if (! Auth::attempt($credenciales)) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales no son correctas.',
            ]);
        }

        $peticion->session()->regenerate();
        $destino = $peticion->user()->role === 'admin' ? 'admin.tickets.index' : 'tickets.index';

        return redirect()->intended(route($destino));
    }

    public function salir(Request $peticion)
    {
        Auth::logout();
        $peticion->session()->invalidate();
        $peticion->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function reglasContrasena(): array
    {
        return [
            'required',
            'string',
            function (string $atributo, mixed $valor, Closure $fallar): void {
                // Bcrypt admite 72 bytes, que no siempre equivalen a 72 letras.
                if (is_string($valor) && (strlen($valor) > 72 || str_contains($valor, "\0"))) {
                    $fallar('La contraseña debe ocupar como máximo 72 bytes y no contener caracteres nulos.');
                }
            },
        ];
    }
}
