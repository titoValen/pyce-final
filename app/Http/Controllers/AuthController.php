<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Gestiona el inicio y cierre de sesión del área de administración.
 */
class AuthController extends Controller
{
    /**
    * Muestra el formulario de inicio de sesión.
     */
    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->authenticatedRedirect();
        }

        return view('admin.login');
    }

    /** Muestra el formulario de registro de usuario habitual. */
    public function registerForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->authenticatedRedirect();
        }

        return view('auth.register');
    }

    /** Valida y registra una cuenta normal sin aceptar un rol desde el formulario. */
    public function register(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return $this->authenticatedRedirect();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede superar los :max caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa una dirección de correo electrónico válida.',
            'email.unique' => 'Ya existe una cuenta con ese correo electrónico.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Tu cuenta se creó correctamente.');
    }

    /**
    * Valida las credenciales e inicia la sesión del usuario.
     */
    public function loginProcess(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa una dirección de correo electrónico válida.',
            'email.max' => 'El correo electrónico no puede superar los :max caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.string' => 'La contraseña debe ser texto.',
        ]);

        if (! Auth::attempt($credentials)) {
            return redirect()
                ->route('login')
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Las credenciales ingresadas no son válidas.']);
        }

        $request->session()->regenerate();

        return $this->authenticatedRedirect()->with('success', '¡Bienvenido de vuelta!');
    }

    /**
    * Cierra la sesión del usuario y lo redirige al formulario de inicio de sesión con un mensaje de confirmación.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Has cerrado tu sesión correctamente.');
    }

    /** Redirige a cada usuario autenticado al área correspondiente a su rol. */
    private function authenticatedRedirect(): RedirectResponse
    {
        return Auth::user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }
}
