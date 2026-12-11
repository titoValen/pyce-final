<x-layout.admin title="Usuarios">
    <section class="admin-page" aria-labelledby="users-title">
        <div class="admin-page-heading">
            <div>
                <p class="eyebrow">Administración / Cuentas</p>
                <h1 id="users-title">Usuarios</h1>
                <p>Consulta las cuentas y sus servicios contratados.</p>
            </div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo electrónico</th>
                        <th scope="col">Rol</th>
                        <th scope="col">Contrataciones</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <th scope="row">{{ $user->name }}</th>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role === 'admin' ? 'Administrador' : 'Usuario' }}</td>
                            <td>{{ $user->service_contracts_count }}</td>
                            <td>
                                <a class="text-link" href="{{ route('admin.users.show', $user) }}">Ver detalle</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="admin-empty" colspan="5">Todavía no hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <nav class="pagination" aria-label="Paginación de usuarios">
                @if ($users->onFirstPage())
                    <span class="pagination-disabled" aria-disabled="true">Anterior</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}">Anterior</a>
                @endif
                <span class="pagination-status">Página {{ $users->currentPage() }} de {{ $users->lastPage() }}</span>
                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}">Siguiente</a>
                @else
                    <span class="pagination-disabled" aria-disabled="true">Siguiente</span>
                @endif
            </nav>
        @endif
    </section>
</x-layout.admin>