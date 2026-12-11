<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestiona las operaciones administrativas de publicaciones.
 */
class PostController extends Controller
{
    /** Lista las publicaciones y sus categorías. */
    public function index(): View
    {
        return view('admin.posts.index', [
            'posts' => Post::with('categories')->latest()->paginate(10),
        ]);
    }

    /** Muestra el formulario para crear una publicación. */
    public function create(): View
    {
        return view('admin.posts.create', [
            'post' => new Post(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Valida y almacena una publicación nueva. */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules(), $this->validationMessages());
        $categoryIds = $validated['categories'] ?? [];
        $image = $validated['image'] ?? null;
        unset($validated['categories'], $validated['image'], $validated['remove_image']);

        if ($image) {
            $validated['image'] = $image->store('posts', 'public');
        }

        $post = Post::create([
            ...$validated,
            'is_published' => $request->boolean('is_published'),
            'user_id' => $request->user()->id,
        ]);
        $post->categories()->sync($categoryIds);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Publicación creada correctamente.');
    }

    /** Muestra el formulario de edición de una publicación. */
    public function edit(Post $post): View
    {
        $post->load('categories');

        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Valida y actualiza una publicación existente. */
    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate(
            $this->validationRules($post),
            $this->validationMessages(),
        );
        $categoryIds = $validated['categories'] ?? [];
        $image = $validated['image'] ?? null;
        $removeImage = $request->boolean('remove_image');
        $previousImage = $post->image;
        unset($validated['categories'], $validated['image'], $validated['remove_image']);

        if ($image) {
            $validated['image'] = $image->store('posts', 'public');
        } elseif ($removeImage) {
            $validated['image'] = null;
        }

        $post->update([
            ...$validated,
            'is_published' => $request->boolean('is_published'),
        ]);
        $post->categories()->sync($categoryIds);

        if (($image || $removeImage) && $this->isStoredImage($previousImage)) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Publicación actualizada correctamente.');
    }

    /** Elimina una publicación. */
    public function destroy(Post $post): RedirectResponse
    {
        $image = $post->image;
        $post->delete();

        if ($this->isStoredImage($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Publicación eliminada correctamente.');
    }

    /**
    * Reglas de validación para los campos editables de la publicación.
     *
    * @param Post|null $post Publicación excluida de la regla de slug único.
     * @return array<string, array<int, string|\Illuminate\Validation\Rules\Unique>>
     */
    private function validationRules(?Post $post = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'alpha_dash',
                'max:255',
                Rule::unique('posts', 'slug')->ignore($post?->id),
            ],
            'excerpt' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_image' => ['sometimes', 'boolean'],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ];
    }

    /**
    * Mensajes de validación en español.
     *
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'title.required' => 'El título es obligatorio.',
            'title.string' => 'El título debe ser texto.',
            'title.max' => 'El título no puede superar los :max caracteres.',
            'slug.required' => 'El identificador de la dirección es obligatorio.',
            'slug.alpha_dash' => 'El identificador solo puede contener letras, números, guiones y guiones bajos.',
            'slug.max' => 'El identificador no puede superar los :max caracteres.',
            'slug.unique' => 'Ya existe una publicación con ese identificador.',
            'excerpt.required' => 'El extracto es obligatorio.',
            'excerpt.string' => 'El extracto debe ser texto.',
            'excerpt.max' => 'El extracto no puede superar los :max caracteres.',
            'content.required' => 'El contenido es obligatorio.',
            'content.string' => 'El contenido debe ser texto.',
            'image.image' => 'El archivo seleccionado debe ser una imagen.',
            'image.mimes' => 'La imagen debe estar en formato JPG, PNG o WebP.',
            'image.max' => 'La imagen no puede superar los 5 MB.',
            'remove_image.boolean' => 'La opción para quitar la imagen no es válida.',
            'categories.array' => 'Las categorías seleccionadas no son válidas.',
            'categories.*.integer' => 'Una de las categorías seleccionadas no es válida.',
            'categories.*.exists' => 'Una de las categorías seleccionadas no existe.',
        ];
    }

    private function isStoredImage(?string $image): bool
    {
        return $image !== null && ! Str::startsWith($image, ['http://', 'https://', '/']);
    }
}
