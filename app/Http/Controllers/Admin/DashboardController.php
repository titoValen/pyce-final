<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppointmentRequest;
use App\Models\MercadoPagoPayment;
use App\Models\ServiceContract;
use App\Models\User;
use Illuminate\View\View;

/**
 * Gestiona la página principal del área administrativa.
 */
class DashboardController extends Controller
{
    /**
    * Muestra el panel con el contador de solicitudes pendientes.
     */
    public function index(): View
    {
        $activeContractsByService = ServiceContract::query()
            ->selectRaw('service_id, COUNT(*) as active_contracts')
            ->where('status', ServiceContract::ACTIVE)
            ->groupBy('service_id')
            ->with('service')
            ->orderByDesc('active_contracts')
            ->get();

        $approvedPayments = MercadoPagoPayment::query()
            ->where('status', MercadoPagoPayment::APPROVED)
            ->get();

        return view('admin.dashboard', [
            'pendingAppointmentsCount' => AppointmentRequest::where(
                'status',
                AppointmentRequest::PENDING,
            )->count(),
            'usersCount' => User::count(),
            'activeContractsCount' => ServiceContract::where(
                'status',
                ServiceContract::ACTIVE,
            )->count(),
            'approvedPaymentsCount' => $approvedPayments->count(),
            'approvedRevenue' => $approvedPayments->sum('amount'),
            'activeContractsByService' => $activeContractsByService,
        ]);
    }
}
