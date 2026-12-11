<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Models\User;

/** Gestiona el perfil de la cuenta autenticada. */
class AccountController extends Controller
{
    /** Muestra el perfil y el formulario para editarlo. */
    public function edit(Request $request): View
    {
        return view('account.profile', [
            'user' => $request->user(),
        ]);
    }

    /** Valida y guarda los datos editables del usuario autenticado. */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'name.max' => 'El nombre no puede superar los :max caracteres.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa una dirección de correo electrónico válida.',
            'email.unique' => 'Ya existe una cuenta con ese correo electrónico.',
            'current_password.required_with' => 'Ingresa tu contraseña actual para cambiarla.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('account.profile.edit')
            ->with('success', 'Los datos de tu cuenta se actualizaron correctamente.');
    }

    /** Elimina la cuenta autenticada después de verificar su contraseña. */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ], [
            'current_password.required' => 'Ingresa tu contraseña para confirmar la eliminación.',
            'current_password.current_password' => 'La contraseña ingresada no es correcta.',
        ]);

        $user = $request->user();

        if ($user->posts()->exists()) {
            return redirect()
                ->route('account.profile.edit')
                ->with('error', 'No se puede eliminar la cuenta mientras tenga publicaciones asociadas. Elimina o reasigna esas publicaciones primero.');
        }

        if ($user->getAttribute('role') === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()
                ->route('account.profile.edit')
                ->with('error', 'No se puede eliminar la última cuenta administradora.');
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Tu cuenta se eliminó correctamente.');
    }
}