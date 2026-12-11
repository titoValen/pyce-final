<x-layout.app :title="$post->title">
    <article class="article-page">
        <a class="back-link" href="{{ route('blog.index') }}">&lt;- Volver al blog</a>
        <header class="article-header">
            <p class="eyebrow">Publicado el {{ $post->created_at->format('d/m/Y') }}</p>
            <h1>{{ $post->title }}</h1>
            @if ($post->categories->isNotEmpty())
                <div class="category-list" aria-label="Categorías">
                    @foreach ($post->categories as $category)
                        <a href="{{ route('blog.category', $category->slug) }}">{{ $category->name }}</a>
                    @endforeach
                </div>
            @endif
        </header>
        @if ($post->image)
            @php
                $postImage = \Illuminate\Support\Str::startsWith($post->image, ['http://', 'https://', '/'])
                    ? $post->image
                    : \Illuminate\Support\Facades\Storage::url($post->image);
            @endphp
            <figure class="article-image"><img src="{{ $postImage }}" alt="{{ $post->title }}"></figure>
        @endif
        @if ($post->excerpt)
            <p class="article-extract">{{ $post->excerpt }}</p>
        @endif
        <div class="article-content">{{ $post->content }}</div>
    </article>
</x-layout.app>
