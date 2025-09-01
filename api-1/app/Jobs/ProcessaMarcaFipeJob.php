<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProcessaMarcaFipeJob implements ShouldQueue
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
        // Este job só será processado na API-2

        foreach ($this->marca as $value) {
            Log::info('Processando marca Job 1:', $this->marca);
        }
    }
}
