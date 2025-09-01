<?php

namespace App\Http\Controllers;

use App\Models\Veiculo;
use App\Models\Marca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VeiculoController extends Controller
{
    // 1.7 - Buscar veículos por marca (com cache Redis)
    public function porMarca(Marca $marca)
    {
        $cacheKey = "veiculos:marca:{$marca->id}";

        $veiculos = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($marca) {
            return Veiculo::where('marca_id', $marca->id)
                ->select('id', 'codigo', 'modelo', 'observacoes')
                ->orderBy('modelo')
                ->get();
        });

        return response()->json([
            'marca' => [
                'id' => $marca->id,
                'codigo' => $marca->codigo,
                'nome' => $marca->nome,
            ],
            'total' => $veiculos->count(),
            'data' => $veiculos
        ]);
    }

    // 1.8 - Atualizar veículo (limpa cache da marca correspondente)
    public function update(Request $request, Veiculo $veiculo)
    {
        $validated = $request->validate([
            'modelo' => 'required|string|max:255',
            'observacoes' => 'nullable|string|max:500',
        ]);

        $veiculo->update($validated);

        // limpa cache da marca e das marcas (caso precise mostrar de novo)
        Cache::forget("veiculos:marca:{$veiculo->marca_id}");
        Cache::forget("marcas:all");

        return response()->json([
            'message' => 'Veículo atualizado com sucesso',
            'data' => $veiculo
        ]);
    }
}
