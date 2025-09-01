<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Jobs\ProcessaMarcaFipeJob;

class EnviaMarcaParaFilaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $marca;

    /**
     * Create a new job instance.
     */
    public function __construct($marca)
    {
        $this->marca = $marca;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Envia marca para fila da API-2
        ProcessaMarcaFipeJob::dispatch($this->marca);
    }
}
