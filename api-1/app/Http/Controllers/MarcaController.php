<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Support\Facades\Cache;

class MarcaController extends Controller
{
    // 1.6 - Buscar marcas armazenadas no banco (com cache Redis)
    public function index()
    {
        $cacheKey = "marcas:all";

        $marcas = Cache::remember($cacheKey, now()->addMinutes(60), function () {
            return Marca::select('id', 'codigo', 'nome')
                ->orderBy('nome')
                ->get();
        });

        return response()->json([
            'total' => $marcas->count(),
            'data' => $marcas
        ]);
    }
}

