<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Permite al cliente consultar y cancelar sus propias contrataciones. */
class AccountServiceContractController extends Controller
{
    /** Muestra el historial de contratos del usuario autenticado. */
    public function index(Request $request): View
    {
        $contracts = $request->user()
            ->serviceContracts()
            ->with('service', 'mercadoPagoPayment')
            ->latest('contracted_at')
            ->paginate(10);

        $availableServices = Service::where('is_active', true)
            ->where('base_price', '>', 0)
            ->orderBy('name')
            ->get();

        return view('account.contracts.index', [
            'contracts' => $contracts,
            'availableServices' => $availableServices,
        ]);
    }

    /** Cancela una contratación activa que pertenece al usuario autenticado. */
    public function cancel(Request $request, int $serviceContract): RedirectResponse
    {
        $updated = ServiceContract::query()
            ->whereKey($serviceContract)
            ->where('user_id', $request->user()->id)
            ->where('status', ServiceContract::ACTIVE)
            ->update(['status' => ServiceContract::CANCELLED]);

        if ($updated !== 1) {
            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'No se pudo cancelar la contratación. Puede que ya esté cancelada o no pertenezca a tu cuenta.');
        }

        return redirect()
            ->route('account.contracts.index')
            ->with('success', 'La contratación se canceló correctamente.');
    }

    /** Crea una contratación pendiente sin iniciar un cobro todavía. */
    public function reserve(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
        ], [
            'service_id.required' => 'Selecciona un servicio.',
            'service_id.exists' => 'El servicio seleccionado no existe.',
        ]);

        $service = Service::whereKey($validated['service_id'])
            ->where('is_active', true)
            ->where('base_price', '>', 0)
            ->first();

        if (! $service) {
            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'El servicio seleccionado no está disponible.');
        }

        $alreadyExists = $request->user()
            ->serviceContracts()
            ->where('service_id', $service->id)
            ->whereIn('status', [ServiceContract::PENDING, ServiceContract::ACTIVE])
            ->exists();

        if ($alreadyExists) {
            return redirect()
                ->route('account.contracts.index')
                ->with('error', 'Ya tienes una contratación activa o pendiente de este servicio.');
        }

        DB::transaction(function () use ($request, $service): void {
            ServiceContract::create([
                'user_id' => $request->user()->id,
                'service_id' => $service->id,
                'contracted_at' => now(),
                'status' => ServiceContract::PENDING,
            ]);
        });

        return redirect()
            ->route('account.contracts.index')
            ->with('success', 'La contratación quedó pendiente. Podés pagarla cuando quieras desde esta sección.');
    }
}