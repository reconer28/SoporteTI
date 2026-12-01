<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
class AuthController extends Controller
{
    public function registerForm() { return view('auth.register'); }
    public function loginForm() { return view('auth.login'); }
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        // El rol lo asigna la base de datos; nunca se toma del formulario.
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('tickets.index');
    }
    public function login(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (!Auth::attempt($data)) {
            throw ValidationException::withMessages(['email' => 'Las credenciales no son correctas.']);
        }
        $request->session()->regenerate();
        return redirect()->intended(route($request->user()->role === 'admin' ? 'admin.tickets.index' : 'tickets.index'));
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
