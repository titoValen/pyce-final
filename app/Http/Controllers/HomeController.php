<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use Illuminate\View\View;
/**
 * Muestra la página de inicio del sitio.
 */
class HomeController extends Controller
{
    /**
    * Presenta el estudio con los servicios y publicaciones destacados.
     */
    public function index(): View
    {
        $services = Service::where('is_active', true)
            ->take(3)
            ->get();

        $posts = Post::where('is_published', true)
            ->latest()
            ->take(3)
            ->get();

        return view('home', [
            'services' => $services,
            'posts' => $posts,
        ]);
    }
}
