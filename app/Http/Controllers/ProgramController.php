<?php

namespace App\Http\Controllers;

use App\Models\SpotlightProgram;

class ProgramController extends Controller
{
    public function show(string $slug)
    {
        $program = SpotlightProgram::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Optionally: inject 3 program lain untuk sidebar
        $others = SpotlightProgram::where('is_active', true)
            ->where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('programs.show', compact('program', 'others'));
    }
}
