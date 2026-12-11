<form class="admin-post-form" action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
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
        <label for="title">Título</label>
        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" maxlength="255" >
        @error('title')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="slug">Identificador de la dirección</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}"
            maxlength="255"  aria-describedby="slug-help">
        <small id="slug-help">Forma parte de la dirección web y debe ser único. Usa letras, números, guiones o guiones bajos.</small>
        @error('slug')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="excerpt">Extracto</label>
        <textarea id="excerpt" name="excerpt" rows="3" maxlength="255" >{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <div class="admin-form-field">
        <label for="image">Imagen de portada</label>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
        <small>Formatos JPG, PNG o WebP; máximo 5 MB.</small>
        @error('image')<span class="admin-field-error">{{ $message }}</span>@enderror

        @if ($post->image)
            @php
                $postImage = \Illuminate\Support\Str::startsWith($post->image, ['http://', 'https://', '/'])
                    ? $post->image
                    : \Illuminate\Support\Facades\Storage::url($post->image);
            @endphp
            <figure class="admin-post-image">
                <img src="{{ $postImage }}" alt="Imagen actual de {{ $post->title }}">
                <figcaption>Imagen actual</figcaption>
            </figure>
            <label class="admin-checkbox">
                <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                <span>Quitar imagen actual</span>
            </label>
        @endif
    </div>

    <div class="admin-form-field">
        <label for="content">Contenido</label>
        <textarea id="content" name="content" rows="12" >{{ old('content', $post->content) }}</textarea>
        @error('content')<span class="admin-field-error">{{ $message }}</span>@enderror
    </div>

    <fieldset class="admin-form-field admin-category-field">
        <legend>Categorías</legend>
        @php
            $selectedCategories = old(
                'categories',
                $post->exists ? $post->categories->modelKeys() : [],
            );
        @endphp
        @forelse ($categories as $category)
            <label class="admin-checkbox">
                <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                    @checked(in_array($category->id, $selectedCategories))>
                <span>{{ $category->name }}</span>
            </label>
        @empty
            <p class="admin-muted">Todavía no hay categorías disponibles.</p>
        @endforelse
        @error('categories')<span class="admin-field-error">{{ $message }}</span>@enderror
        @error('categories.*')<span class="admin-field-error">{{ $message }}</span>@enderror
    </fieldset>

    <label class="admin-checkbox admin-published-checkbox">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))>
        <span>Publicado</span>
    </label>

    <div class="admin-form-actions">
        <button class="button button-primary" type="submit">
            {{ $formMethod === 'POST' ? 'Crear publicación' : 'Guardar cambios' }}
        </button>
        <a class="text-link" href="{{ route('admin.posts.index') }}">Cancelar</a>
    </div>
</form>
