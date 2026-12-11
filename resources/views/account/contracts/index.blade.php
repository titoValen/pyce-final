<x-layout.app title="Mis contratos">
    <section class="account-page" aria-labelledby="contracts-title">
        <header class="account-heading">
            <p class="eyebrow">Área personal</p>
            <h1 id="contracts-title">Mis contratos</h1>
            <p>Consulta el estado de los servicios asociados a tu cuenta. Contratar o pagar un servicio no agenda un
                turno; solicita una fecha tentativa desde Turnos.</p>
            <nav class="account-nav" aria-label="Navegación de la cuenta">
                <a class="account-nav-link" href="{{ route('account.profile.edit') }}">Perfil</a>
                <a class="account-nav-link is-active" href="{{ route('account.contracts.index') }}"
                    aria-current="page">Mis contratos</a>
            </nav>
        </header>

        <section class="account-contract-create" aria-labelledby="contract-create-title">
            <h2 id="contract-create-title">Contratar un servicio</h2>
            <p>Podés dejar la contratación pendiente y pagarla después desde esta página. La contratación no reserva una
                fecha de turno.</p>

            @if ($errors->has('service_id'))
                <p class="account-field-error" role="alert">{{ $errors->first('service_id') }}</p>
            @endif

            @if ($availableServices->isEmpty())
                <p class="account-muted">No hay servicios disponibles para contratar en este momento.</p>
            @else
                <form action="{{ route('account.contracts.reserve') }}" method="POST" class="account-reserve-form">
                    @csrf
                    <div class="account-field">
                        <label for="service_id">Servicio</label>
                        <select id="service_id" name="service_id" >
                            <option value="">Seleccioná un servicio</option>
                            @foreach ($availableServices as $service)
                                <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                    {{ $service->name }} — ${{ number_format((float) $service->base_price, 0, ',', '.') }} ARS
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button class="button button-primary" type="submit">Dejar pago pendiente</button>
                </form>
            @endif
        </section>

        @if ($contracts->isEmpty())
            <section class="account-empty" aria-labelledby="contracts-empty-title">
                <h2 id="contracts-empty-title">Todavía no tienes contratos</h2>
                <p>Cuando contrates un servicio, aparecerá en esta sección. Para coordinar una fecha, envía una solicitud desde Turnos; el estudio debe confirmarla.</p>
                <a class="button button-outline" href="{{ route('services.index') }}">Ver servicios</a>
            </section>
        @else
            <div class="account-contract-list">
                @foreach ($contracts as $contract)
                    <article class="account-contract" aria-labelledby="contract-title-{{ $contract->id }}">
                        <div class="account-contract-heading">
                            <div>
                                <p class="eyebrow">Contratación #{{ $contract->id }}</p>
                                <h2 id="contract-title-{{ $contract->id }}">{{ $contract->service->name }}</h2>
                            </div>
                            @php
                                $statusLabels = [
                                    'active' => 'Activo',
                                    'cancelled' => 'Cancelado',
                                    'pending' => 'Pendiente',
                                    'failed' => 'Pago rechazado',
                                ];
                            @endphp
                            <span class="account-contract-status is-{{ \Illuminate\Support\Str::slug($contract->status) }}">
                                {{ $statusLabels[$contract->status] ?? ucfirst($contract->status) }}
                            </span>
                        </div>
                        <dl class="account-contract-facts">
                            <div>
                                <dt>Fecha de contratación</dt>
                                <dd>{{ $contract->contracted_at?->format('d/m/Y') ?? 'Sin dato' }}</dd>
                            </div>
                            @if ($contract->mercadoPagoPayment)
                                <div>
                                    <dt>Importe</dt>
                                    <dd>${{ number_format((float) $contract->mercadoPagoPayment->amount, 0, ',', '.') }} ARS</dd>
                                </div>
                                <div>
                                    <dt>Estado del pago</dt>
                                    <dd>{{ ucfirst($contract->mercadoPagoPayment->status) }}</dd>
                                </div>
                            @endif
                        </dl>
                        @if ($contract->status === \App\Models\ServiceContract::PENDING)
                            <form action="{{ route('account.contracts.pay', $contract) }}" method="POST"
                                class="account-contract-actions">
                                @csrf
                                <button class="button button-primary" type="submit">Pagar ahora con Mercado Pago</button>
                            </form>
                        @elseif ($contract->status === \App\Models\ServiceContract::ACTIVE)
                            <form action="{{ route('account.contracts.cancel', $contract->id) }}" method="POST"
                                class="account-contract-actions">
                                @csrf
                                @method('DELETE')
                                <button class="account-cancel-button" type="submit">Cancelar contratación</button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>

            {{ $contracts->links() }}
        @endif

        <p class="account-service-link"><a class="text-link" href="{{ route('services.index') }}">Explorar servicios</a>
        </p>
    </section>
</x-layout.app>