<x-layout.app title="Crear cuenta">
    <section class="auth-page" aria-labelledby="register-title">
        <div class="auth-card">
            <p class="eyebrow">Old Ink School</p>
            <h1 id="register-title">Crear cuenta</h1>
            <p class="auth-description">Regístrate para tener una cuenta en el estudio.</p>

            @if ($errors->any())
                <div class="auth-alert" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="auth-form" action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        autocomplete="name" maxlength="255"  aria-invalid="@error('name') true @else false @enderror">
                    @error('name')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        autocomplete="email" maxlength="255"  aria-invalid="@error('email') true @else false @enderror">
                    @error('email')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" name="password" id="password" autocomplete="new-password"
                        minlength="8"  aria-invalid="@error('password') true @else false @enderror">
                    @error('password')<span class="admin-field-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        autocomplete="new-password" minlength="8" >
                </div>

                <button class="button button-primary auth-submit" type="submit">Crear cuenta</button>
            </form>

            <a class="text-link auth-back-link" href="{{ route('login') }}">Ya tengo una cuenta</a>
        </div>
    </section>
</x-layout.app>