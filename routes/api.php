<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/crypto/listings', function () {
    $response = Http::withHeaders([
        'X-CMC_PRO_API_KEY' => env('CMC_KEY'),
    ])->get('https://pro-api.coinmarketcap.com/v1/cryptocurrency/listings/latest', [
        'limit' => 15,      // cuántas monedas traer
        'convert' => 'USD', // moneda de referencia
    ]);

    return response()->json($response->json());
});

