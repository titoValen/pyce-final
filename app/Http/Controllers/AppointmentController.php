<?php

namespace App\Http\Controllers;

use App\Models\AppointmentRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestiona las solicitudes de turnos del sitio público.
 */
class AppointmentController extends Controller
{
    /**
    * Muestra el formulario con los servicios disponibles.
     */
    public function create(): View
    {
        $services = Service::where('is_active', true)->get();

        return view('appointments.create', [
            'services' => $services,
        ]);
    }

    /**
    * Valida y almacena la solicitud.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'requested_for' => 'required|date|after:today',
            'message' => 'nullable|string|max:255',
        ], [
            'service_id.required' => 'Debes seleccionar un servicio.',
            'service_id.exists' => 'El servicio seleccionado no es válido.',
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'El nombre debe ser texto.',
            'name.max' => 'El nombre no puede superar los :max caracteres.',
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'Ingresa una dirección de correo electrónico válida.',
            'email.max' => 'El correo electrónico no puede superar los :max caracteres.',
            'phone.required' => 'El campo teléfono es obligatorio.',
            'phone.string' => 'El teléfono debe ser texto.',
            'phone.max' => 'El teléfono no puede superar los :max caracteres.',
            'requested_for.required' => 'El campo fecha tentativa es obligatorio.',
            'requested_for.date' => 'Ingresa una fecha y hora válida.',
            'requested_for.after' => 'La fecha tentativa debe ser posterior a hoy.',
            'message.string' => 'El mensaje debe ser texto.',
            'message.max' => 'El mensaje no puede superar los :max caracteres.',
        ]);

        AppointmentRequest::create([
            ...$validated,
            'status' => AppointmentRequest::PENDING,
        ]);

        return redirect(url('/'))
            ->with('success', 'Solicitud de cita enviada correctamente. Nos pondremos en contacto contigo pronto.');
    }
}
