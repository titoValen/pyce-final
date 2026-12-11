<x-layout.app title="Inicio">
    <section class="home-hero">
        <div class="hero-copy">
            <p class="eyebrow">Estudio de tatuajes</p>
            <h1>Old Ink <span>School</span></h1>
            <p class="hero-description">Diseño personalizado y servicios de tatuaje.</p>
            <a class="button button-primary" href="{{ route('services.index') }}">Explorar servicios <span
                    aria-hidden="true">-&gt;</span></a>
        </div>
        <div class="hero-art" aria-hidden="true">
            <span class="hero-art-kicker">TINTA / DISEÑO</span>
            <span class="hero-art-title">Old<br>Ink</span>
            <span class="hero-art-caption">SCHOOL</span>
        </div>
    </section>

    <section class="content-section" aria-labelledby="services-heading">
        <div class="section-heading">
            <div>
                <p class="eyebrow">El estudio</p>
                <h2 id="services-heading">Servicios</h2>
            </div>
            <a class="text-link" href="{{ route('services.index') }}">Ver todos <span
                    aria-hidden="true">-&gt;</span></a>
        </div>
        <div class="service-grid">
            @forelse ($services as $service)
                <article class="service-card">
                    @if ($service->image)
                        @php
                            $serviceImage = \Illuminate\Support\Str::startsWith($service->image, [
                                'http://',
                                'https://',
                                '/',
                            ])
                                ? $service->image
                                : \Illuminate\Support\Facades\Storage::url($service->image);
                        @endphp
                        <img class="service-card-image" src="{{ $serviceImage }}" alt="{{ $service->name }}">
                    @endif
                    <div class="service-card-mark" aria-hidden="true">
                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="mark-rule"></span>
                    </div>
                    <p class="eyebrow">{{ $service->style ?: 'Servicio de tatuaje' }}</p>
                    <h3>{{ $service->name }}</h3>
                    <p class="card-copy">{{ \Illuminate\Support\Str::limit($service->description, 135) }}</p>
                    <p class="service-card-meta">{{ $service->formatted_price }} · {{ $service->readable_duration }}</p>
                    <a class="text-link" href="{{ route('services.show', $service->id) }}">Ver servicio <span
                            aria-hidden="true">-&gt;</span></a>
                </article>
            @empty
                <p class="empty-state">No hay servicios disponibles por el momento.</p>
            @endforelse
        </div>
    </section>

    <section class="content-section content-section-blog" aria-labelledby="journal-heading">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Lecturas del estudio</p>
                <h2 id="journal-heading">Últimas publicaciones</h2>
            </div>
            <a class="text-link" href="{{ route('blog.index') }}">Ir al blog <span aria-hidden="true">-&gt;</span></a>
        </div>
        <div class="post-grid">
            @forelse ($posts as $post)
                <article class="post-card">
                    <a class="post-card-media" href="{{ route('blog.show', $post->slug) }}"
                        aria-label="Leer {{ $post->title }}">
                        @if ($post->image)
                            @php
                                $postImage = \Illuminate\Support\Str::startsWith($post->image, [
                                    'http://',
                                    'https://',
                                    '/',
                                ])
                                    ? $post->image
                                    : \Illuminate\Support\Facades\Storage::url($post->image);
                            @endphp
                            <img src="{{ $postImage }}" alt="{{ $post->title }}">
                        @else
                            <span class="post-artwork" aria-hidden="true"><span>Old
                                    Ink</span><b>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</b></span>
                        @endif
                    </a>
                    <div class="post-card-body">
                        <p class="eyebrow">{{ $post->created_at->format('d/m/Y') }}</p>
                        <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                        <p class="card-copy">{{ $post->excerpt }}</p>
                        <a class="text-link" href="{{ route('blog.show', $post->slug) }}">Leer artículo <span
                                aria-hidden="true">-&gt;</span></a>
                    </div>
                </article>
            @empty
                <p class="empty-state">Todavía no hay publicaciones.</p>
            @endforelse
        </div>
    </section>
</x-layout.app>
