<x-layout.app title="Mi cuenta">
    <section class="account-page" aria-labelledby="account-title">
        <header class="account-heading">
            <p class="eyebrow">Área personal</p>
            <h1 id="account-title">Mi cuenta</h1>
            <p>Actualiza tus datos de acceso y consulta tus servicios contratados.</p>
            <nav class="account-nav" aria-label="Navegación de la cuenta">
                <a class="account-nav-link is-active" href="{{ route('account.profile.edit') }}" aria-current="page">Perfil</a>
                <a class="account-nav-link" href="{{ route('account.contracts.index') }}">Mis contratos</a>
            </nav>
        </header>

        <section class="account-section" aria-labelledby="profile-form-title">
            <h2 id="profile-form-title">Datos personales</h2>

            @if ($errors->any())
                <div class="account-validation-summary" role="alert" aria-labelledby="profile-errors-title">
                    <p id="profile-errors-title">Revisa los campos marcados e intenta nuevamente.</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="account-form" action="{{ route('account.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="account-field">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                        autocomplete="name"  aria-invalid="@error('name') true @else false @enderror">
                    @error('name')<span class="account-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="account-field">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                        autocomplete="email"  aria-invalid="@error('email') true @else false @enderror">
                    @error('email')<span class="account-field-error">{{ $message }}</span>@enderror
                </div>

                <fieldset class="account-password-fields">
                    <legend>Cambiar contraseña</legend>
                    <p>Deja ambos campos vacíos para conservar tu contraseña actual.</p>
                    <div class="account-field">
                        <label for="current_password">Contraseña actual</label>
                        <input type="password" id="current_password" name="current_password"
                            autocomplete="current-password"
                            aria-invalid="@error('current_password') true @else false @enderror">
                        @error('current_password')<span class="account-field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="account-field">
                        <label for="password">Nueva contraseña</label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                            minlength="8" aria-invalid="@error('password') true @else false @enderror">
                        @error('password')<span class="account-field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="account-field">
                        <label for="password_confirmation">Confirmar nueva contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            autocomplete="new-password">
                    </div>
                </fieldset>

                <button class="button button-primary" type="submit">Guardar cambios</button>
            </form>
        </section>

        <section class="account-actions" aria-labelledby="account-actions-title">
            <h2 id="account-actions-title">Seguridad de la cuenta</h2>
            <p>Cierra tu sesión en este dispositivo o elimina permanentemente tu cuenta.</p>

            <div class="account-action-list">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="button button-outline" type="submit">Cerrar sesión</button>
                </form>

                <form class="account-delete-form" action="{{ route('account.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <h3>Eliminar cuenta</h3>
                    <p>La acción es permanente. Tus contratos asociados también se eliminarán.</p>
                    <div class="account-field">
                        <label for="delete_current_password">Contraseña actual</label>
                        <input type="password" id="delete_current_password" name="current_password"
                            autocomplete="current-password" 
                            aria-invalid="@error('current_password') true @else false @enderror">
                        @error('current_password')<span class="account-field-error">{{ $message }}</span>@enderror
                    </div>
                    <button class="account-delete-button" type="submit">Eliminar mi cuenta</button>
                </form>
            </div>
        </section>
    </section>
</x-layout.app>