<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::query()->orderBy('nama');

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        return response()->json($query->get());
    }

    public function show(string $slug)
    {
        $kategori = Kategori::where('slug', $slug)->firstOrFail();

        return response()->json($kategori);
    }
}