<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactMessageController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/chat', function (Request $request) {
    $validated = $request->validate([
        'message' => ['required', 'string', 'max:1000'],
        'sender' => ['nullable', 'string', 'max:100'],
    ]);

    try {
        $response = Http::timeout(30)->post(
            rtrim(config('services.rasa.url'), '/') . '/webhooks/rest/webhook',
            [
                'sender' => $validated['sender'] ?? 'portfolio-visitor',
                'message' => $validated['message'],
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'error' => 'Chatbot service unavailable.'
            ], 502);
        }

        return response()->json($response->json());

    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        return response()->json([
            'error' => 'Could not connect to the chatbot.'
        ], 502);
    }
});

Route::post('/contact', [ContactMessageController::class, 'store'])
    ->name('contact.store');