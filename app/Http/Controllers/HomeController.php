<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\SpotlightProgram;

class HomeController extends Controller
{
    public function index()
    {
        $beritas = Berita::orderBy('created_at', 'desc')->limit(4)->get();
        $spotlights = SpotlightProgram::with(['items.images'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        return view('home', compact('beritas', 'spotlights'));
    }
}
