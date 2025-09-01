<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Jobs\ProcessaMarcaFipeJob;

class FipeCargaController extends Controller
{
    public function cargaInicial()
    {
        $client = new Client();
        $token = env('FIPE_TOKEN');

        try {
            $response = $client->get('https://parallelum.com.br/fipe/api/v1/carros/marcas', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                ]
            ]);
            $marcas = json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Falha ao buscar marcas FIPE',
                'details' => $e->getMessage()
            ], 500);
        }

        // Envia cada marca como um job individual
        foreach ($marcas as $marca) {
            ProcessaMarcaFipeJob::dispatch($marca);
        }

        return response()->json([
            'message' => 'Carga inicial enviada para processamento',
            'total' => count($marcas)
        ]);
    }
}
