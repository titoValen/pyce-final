<form class="admin-post-form" action="{{ $formAction }}" method="POST">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    @if ($errors->any())
        <div class="admin-validation-summary" role="alert">
            <p>Revisa los campos marcados e intenta nuevamente.</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-form-field">
        <label for="name">Nombre</label>
        <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" maxlength="255" >
        @error('name')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" rows="6" >{{ old('description', $service->description) }}</textarea>
        @error('description')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="base_price">Precio base</label>
        <input type="number" id="base_price" name="base_price" value="{{ old('base_price', $service->base_price) }}" min="0" step="0.01" >
        @error('base_price')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="estimated_duration">Duración estimada</label>
        <input type="time" id="estimated_duration" name="estimated_duration"
            value="{{ substr((string) old('estimated_duration', $service->estimated_duration), 0, 5) }}" >
        @error('estimated_duration')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="style">Estilo</label>
        <input type="text" id="style" name="style" value="{{ old('style', $service->style) }}" maxlength="255" >
        @error('style')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <fieldset class="admin-form-field admin-category-field">
        <legend>Tatuadores</legend>
        @php
            $selectedArtists = old(
                'tattoo_artists',
                $errors->any() ? [] : ($service->exists ? $service->tattooArtists->modelKeys() : []),
            );
        @endphp
        @forelse ($tattooArtists as $artist)
            <label class="admin-checkbox">
                <input type="checkbox" name="tattoo_artists[]" value="{{ $artist->id }}"
                    @checked(in_array($artist->id, $selectedArtists))>
                <span>{{ $artist->name }} — {{ $artist->specialty }}</span>
            </label>
        @empty
            <p class="admin-muted">Todavía no hay tatuadores disponibles.</p>
        @endforelse
        @error('tattoo_artists')<span class="admin-field-error">{{ $message }}</span>@enderror
        @error('tattoo_artists.*')<span class="admin-field-error">{{ $message }}</span>@enderror
    </fieldset>

    <input type="hidden" name="is_active" value="0">
    <label class="admin-checkbox admin-published-checkbox">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active))>
        <span>Servicio activo</span>
    </label>

    <div class="admin-form-actions">
        <button class="button button-primary" type="submit">
            {{ $formMethod === 'POST' ? 'Crear servicio' : 'Guardar cambios' }}
        </button>
        <a class="text-link" href="{{ route('admin.services.index') }}">Cancelar</a>
    </div>
</form>
