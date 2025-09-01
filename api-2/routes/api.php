<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Jobs\ProcessaMarcaFipeJob;

Route::post('/marcas', function (Request $request) {
    $marca = $request->all();
    ProcessaMarcaFipeJob::dispatch($marca);
    return response()->json(['message' => 'Marca recebida e enviada para processamento']);
});
