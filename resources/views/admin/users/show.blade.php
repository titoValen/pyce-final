<x-layout.admin title="Detalle de usuario">
    <section class="admin-page admin-user-detail" aria-labelledby="user-title">
        <p class="eyebrow">Administración / Usuarios</p>
        <h1 id="user-title">{{ $user->name }}</h1>

        <dl class="appointment-details">
            <div>
                <dt>Correo electrónico</dt>
                <dd><a href="mailto:{{ $user->email }}">{{ $user->email }}</a></dd>
            </div>
            <div>
                <dt>Rol</dt>
                <dd>{{ $user->role === 'admin' ? 'Administrador' : 'Usuario' }}</dd>
            </div>
            <div>
                <dt>Fecha de registro</dt>
                <dd>{{ $user->created_at?->format('d/m/Y') ?? 'Sin dato' }}</dd>
            </div>
        </dl>

        <h2>Servicios contratados</h2>
        @if ($user->serviceContracts->isNotEmpty())
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th scope="col">Servicio</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($user->serviceContracts as $serviceContract)
                            <tr>
                                <th scope="row">{{ $serviceContract->service->name }}</th>
                                <td>{{ $serviceContract->contracted_at->format('d/m/Y') }}</td>
                                <td>
                                    <span
                                        class="admin-user-service-status admin-user-service-status--{{ $serviceContract->status }}">
                                        {{ match ($serviceContract->status) {
                                            'active' => 'Activo',
                                            'pending' => 'Pendiente',
                                            'cancelled' => 'Cancelado',
                                            'failed' => 'Fallido',
                                            default => ucfirst($serviceContract->status),
                                        } }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="admin-muted">Este usuario todavía no tiene servicios contratados.</p>
        @endif

        <p class="admin-form-actions admin-user-actions">
            <a class="text-link" href="{{ route('admin.users.index') }}">Volver a usuarios</a>
        </p>
    </section>
</x-layout.admin>