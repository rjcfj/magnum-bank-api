<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use App\Models\Marca;
use App\Jobs\ProcessaModeloFipeJob;

class ProcessaMarcaFipeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $marca;

    public function __construct(array $marca)
    {
        $this->marca = $marca;
    }

    public function handle()
    {
        try {
            Log::info("▶️ Iniciando processamento da marca: {$this->marca['nome']} ({$this->marca['codigo']})");

            // Salva ou recupera a marca
            $marcaModel = Marca::firstOrCreate(
                ['codigo' => $this->marca['codigo']],
                ['nome' => $this->marca['nome']]
            );

            Log::info("✅ Marca salva/recuperada: {$marcaModel->nome} (id={$marcaModel->id})");

            // Chama API para buscar modelos dessa marca
            $client = new Client();
            $url = "https://parallelum.com.br/fipe/api/v1/carros/marcas/{$this->marca['codigo']}/modelos";

            $response = $client->get($url, [
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);

            $data = json_decode($response->getBody(), true);

            if (!isset($data['modelos'])) {
                Log::warning("⚠️ Nenhum modelo encontrado para marca {$this->marca['nome']}");
                return;
            }

            foreach ($data['modelos'] as $modelo) {
                ProcessaModeloFipeJob::dispatch($modelo, $marcaModel->id);
            }

            Log::info("📦 Modelos enfileirados para a marca {$this->marca['nome']} (total: " . count($data['modelos']) . ")");
        } catch (\Exception $e) {
            Log::error("❌ Erro no job ProcessaMarcaFipeJob: " . $e->getMessage(), [
                'marca' => $this->marca
            ]);

            // Deixa o job falhar e ir para a tabela failed_jobs
            throw $e;
        }
    }
}
