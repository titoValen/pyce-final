<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TattooArtist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
    * Muestra todos los servicios, incluidos los inactivos, y sus artistas.
     */
    public function index(): View
    {
        return view('admin.services.index', [
            'services' => Service::with('tattooArtists')->latest()->paginate(10),
        ]);
    }

    /**
    * Muestra el formulario para crear un servicio.
     */
    public function create(): View
    {
        return view('admin.services.create', [
            'service' => new Service(),
            'tattooArtists' => TattooArtist::orderBy('name')->get(),
        ]);
    }

    /**
    * Valida y almacena un servicio y sus artistas asociados.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        $artistIds = $validated['tattoo_artists'] ?? [];
        unset($validated['tattoo_artists']);
        $validated['estimated_duration'] .= ':00';
        $validated['is_active'] = $request->boolean('is_active');

        $service = Service::create($validated);
        $service->tattooArtists()->sync($artistIds);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Servicio creado correctamente.');
    }

    /**
    * Muestra el formulario de edición con los artistas relacionados.
     */
    public function edit(Service $service): View
    {
        $service->load('tattooArtists');

        return view('admin.services.edit', [
            'service' => $service,
            'tattooArtists' => TattooArtist::orderBy('name')->get(),
        ]);
    }

    /**
    * Valida y actualiza un servicio y sincroniza sus artistas asociados.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        $artistIds = $validated['tattoo_artists'] ?? [];
        unset($validated['tattoo_artists']);
        $validated['estimated_duration'] .= ':00';
        $validated['is_active'] = $request->boolean('is_active');

        $service->update($validated);
        $service->tattooArtists()->sync($artistIds);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Servicio actualizado correctamente.');
    }

    /**
    * Elimina el servicio solo si no tiene solicitudes de turno o contratos asociados.
     */
    public function destroy(Service $service): RedirectResponse
    {
        if ($service->appointmentRequests()->exists() || $service->serviceContracts()->exists()) {
            return redirect()
                ->route('admin.services.index')
                ->with('error', 'No se puede eliminar: tiene solicitudes o contrataciones asociadas. Puedes desactivarlo.');
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Servicio eliminado correctamente.');
    }

    /**
    * Reglas de validación para los datos editables del servicio.
     *
     * @return array<string, array<int, string>>
     */
    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'base_price' => ['required', 'numeric', 'min:0'],
            'estimated_duration' => ['required', 'date_format:H:i'],
            'style' => ['required', 'string', 'max:255'],
            'tattoo_artists' => ['sometimes', 'array'],
            'tattoo_artists.*' => ['integer', 'exists:tattoo_artists,id'],
        ];
    }

    /**
    * Mensajes de validación en español.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'El nombre del servicio es obligatorio.',
            'name.string' => 'El nombre del servicio debe ser texto.',
            'name.max' => 'El nombre no puede superar los :max caracteres.',
            'description.required' => 'La descripción es obligatoria.',
            'description.string' => 'La descripción debe ser texto.',
            'base_price.required' => 'El precio base es obligatorio.',
            'base_price.numeric' => 'El precio base debe ser un número.',
            'base_price.min' => 'El precio base no puede ser negativo.',
            'estimated_duration.required' => 'La duración estimada es obligatoria.',
            'estimated_duration.date_format' => 'La duración debe tener el formato horas:minutos.',
            'style.required' => 'El estilo es obligatorio.',
            'style.string' => 'El estilo debe ser texto.',
            'style.max' => 'El estilo no puede superar los :max caracteres.',
            'tattoo_artists.array' => 'Los tatuadores seleccionados no son válidos.',
            'tattoo_artists.*.integer' => 'Uno de los tatuadores seleccionados no es válido.',
            'tattoo_artists.*.exists' => 'Uno de los tatuadores seleccionados no existe.',
        ];
    }
}
