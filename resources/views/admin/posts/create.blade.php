<x-layout.admin title="Crear publicación">
    <section class="admin-page" aria-labelledby="post-form-title">
        <p class="eyebrow">Administración / Publicaciones</p>
        <h1 id="post-form-title">Crear publicación</h1>
        <p class="admin-page-description">Completa los datos de la publicación. El identificador de la dirección debe ser único.</p>
        @include('admin.posts._form', [
            'formAction' => route('admin.posts.store'),
            'formMethod' => 'POST',
        ])
    </section>
</x-layout.admin>
