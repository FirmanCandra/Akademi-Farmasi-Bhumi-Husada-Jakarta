<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Tendik;

class StrukturController extends Controller
{
    public function index()
    {
        return view('struktur', [
            'dosens'  => Dosen::orderBy('nama')->get(),
            'tendiks' => Tendik::orderBy('nama')->get(),
        ]);
    }
}
