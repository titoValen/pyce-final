<x-layout.app title="Solicitar turno">
    <section class="page-intro">
        <p class="eyebrow">Old Ink School / Estudio</p>
        <h1>Solicitar un turno</h1>
        <p>Envía el servicio y una fecha tentativa. El estudio revisará la disponibilidad y se pondrá en contacto para confirmar el turno.</p>
    </section>

    <section class="appointment-form" aria-label="Formulario de agendamiento de cita">
        <form action="{{ route('appointments.store') }}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="appointment-errors" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group form-group-wide">
                <label for="service_id">Servicio</label>
                <select name="service_id" id="service_id" >
                    <option value="">Selecciona un servicio</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                            {{ $service->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="requested_for">Fecha y hora</label>
                <input type="datetime-local" name="requested_for" id="requested_for"
                    value="{{ old('requested_for') }}" >
            </div>

            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" maxlength="255" >
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" maxlength="255" >
            </div>

            <div class="form-group">
                <label for="phone">Teléfono</label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" maxlength="20" >
            </div>

            <div class="form-group form-group-wide">
                <label for="message">Mensaje (opcional)</label>
                <textarea name="message" id="message" maxlength="255">{{ old('message') }}</textarea>
            </div>

            <button class="button button-primary appointment-submit" type="submit">Enviar solicitud de turno</button>
        </form>
    </section>

</x-layout.app>
