<x-layout.admin title="Panel de administración">
    <section class="admin-page dashboard" aria-labelledby="dashboard-title">
        <p class="eyebrow">Old Ink School / Administración</p>
        <h1 id="dashboard-title">Panel de administración</h1>
        <p class="admin-page-description">Resumen general del sitio y de las operaciones activas.</p>

        <div class="dashboard-stats" aria-label="Estadísticas generales">
            <article class="dashboard-stat">
                <p>Solicitudes pendientes</p>
                <strong>{{ $pendingAppointmentsCount }}</strong>
                <a class="text-link" href="{{ route('admin.appointments.index') }}">Ver turnos</a>
            </article>
            <article class="dashboard-stat">
                <p>Usuarios registrados</p>
                <strong>{{ $usersCount }}</strong>
                <a class="text-link" href="{{ route('admin.users.index') }}">Ver usuarios</a>
            </article>
            <article class="dashboard-stat">
                <p>Contratos activos</p>
                <strong>{{ $activeContractsCount }}</strong>
            </article>
            <article class="dashboard-stat">
                <p>Pagos aprobados</p>
                <strong>{{ $approvedPaymentsCount }}</strong>
            </article>
            <article class="dashboard-stat dashboard-stat-revenue">
                <p>Facturación aprobada</p>
                <strong>${{ number_format((float) $approvedRevenue, 0, ',', '.') }} ARS</strong>
            </article>
        </div>

        <section class="dashboard-section" aria-labelledby="contract-ranking-title">
            <h2 id="contract-ranking-title">Contratos activos por servicio</h2>
            @if ($activeContractsByService->isEmpty())
                <p class="admin-muted">Todavía no hay contratos activos asociados a servicios.</p>
            @else
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th scope="col">Servicio</th>
                                <th scope="col">Contratos activos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activeContractsByService as $ranking)
                                <tr>
                                    <th scope="row">{{ $ranking->service?->name ?? 'Servicio eliminado' }}</th>
                                    <td>{{ $ranking->active_contracts }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <nav class="dashboard-actions" aria-label="Acciones administrativas">
            <a class="button button-primary admin-dashboard-link" href="{{ route('admin.posts.index') }}">
                Administrar publicaciones
            </a>
            <a class="button button-outline admin-dashboard-link" href="{{ route('admin.services.index') }}">
                Administrar servicios
            </a>
        </nav>
    </section>
</x-layout.admin>
