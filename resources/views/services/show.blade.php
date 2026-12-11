<x-layout.app :title="$service->name">
    <article class="detail-page">
        <a class="back-link" href="{{ route('services.index') }}">&lt;- Todos los servicios</a>
        @if ($service->image)
            @php
                $serviceImage = \Illuminate\Support\Str::startsWith($service->image, ['http://', 'https://', '/'])
                    ? $service->image
                    : \Illuminate\Support\Facades\Storage::url($service->image);
            @endphp
            <figure class="article-image service-detail-image"><img src="{{ $serviceImage }}" alt="{{ $service->name }}">
            </figure>
        @endif
        <div class="detail-layout">
            <div class="detail-copy">
                <p class="eyebrow">{{ $service->style ?: 'Servicio de tatuaje' }}</p>
                <h1>{{ $service->name }}</h1>
                <p class="detail-description">{{ $service->description }}</p>
                <dl class="service-facts">
                    <div>
                        <dt>Precio base</dt>
                        <dd>{{ $service->formatted_price }}
                        </dd>
                    </div>
                    <div>
                        <dt>Duración estimada</dt>
                        <dd>{{ $service->readable_duration }}</dd>
                    </div>
                </dl>
            </div>
            <aside class="detail-aside">
                <p class="eyebrow">Equipo</p>
                <h2>Artistas</h2>
                @if ($service->tattooArtists->isEmpty())
                    <p class="muted-copy">No hay artistas asociados a este servicio todavía.</p>
                @else
                    <ul class="artist-list">
                        @foreach ($service->tattooArtists as $artist)
                            <li>{{ $artist->name }}<span>{{ $artist->specialty }}</span></li>
                        @endforeach
                    </ul>
                @endif
                @auth
                    <a class="button button-primary" href="{{ route('account.contracts.index') }}">Gestionar contratación</a>
                @else
                    <a class="button button-primary" href="{{ route('login') }}">Iniciar sesión para contratar</a>
                @endauth
                <a class="button button-outline" href="{{ route('services.index') }}">Ver otros servicios</a>
            </aside>
        </div>
    </article>
</x-layout.app>
