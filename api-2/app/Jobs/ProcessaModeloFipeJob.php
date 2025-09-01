<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\Veiculo;

class ProcessaModeloFipeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $modelo;
    public $marcaId;

    public function __construct(array $modelo, int $marcaId)
    {
        $this->modelo = $modelo;
        $this->marcaId = $marcaId;
    }

    public function handle()
    {
        try {
            Log::info("➡️ Salvando modelo {$this->modelo['nome']} da marca_id={$this->marcaId}");

            Veiculo::updateOrCreate(
                ['codigo' => $this->modelo['codigo'], 'marca_id' => $this->marcaId],
                ['modelo' => $this->modelo['nome']]
            );

            Log::info("✅ Modelo salvo: {$this->modelo['nome']} (marca_id={$this->marcaId})");
        } catch (\Exception $e) {
            Log::error("❌ Erro ao salvar modelo {$this->modelo['codigo']}: " . $e->getMessage(), [
                'marca_id' => $this->marcaId,
                'modelo' => $this->modelo
            ]);

            throw $e;
        }
    }
}
