<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ParcelleController;
use App\Models\Parcelle;
use App\Models\ChatMessage;

Route::get('/', function () {
    // 1. Lecture automatique des données météorologiques NASA JSON
    $meteoData = [
        'temperature'   => 24.6,
        'precipitation' => -15,
        'humidite_sol'  => 28,
    ];

    $possiblePaths = [
        storage_path('app/nasa_meteo.json'),
        storage_path('app/private/nasa_meteo.json'),
        public_path('nasa_meteo.json'),
    ];

    foreach ($possiblePaths as $path) {
        if (file_exists($path) && filesize($path) > 0) {
            $decoded = json_decode(file_get_contents($path), true);
            if (is_array($decoded)) {
                $meteoData = array_merge($meteoData, $decoded);
            }
            break;
        }
    }

    // 2. Récupération des parcelles enregistrées dans MongoDB Atlas
    $parcelles = Parcelle::orderBy('created_at', 'desc')->get();

    // 3. Récupération des 20 derniers messages de l'historique du chat dans l'ordre chronologique
    $chatHistory = ChatMessage::orderBy('created_at', 'desc')
        ->take(20)
        ->get()
        ->reverse()
        ->values();

    return view('dashboard', [
        'meteo'       => $meteoData,
        'parcelles'   => $parcelles,
        'chatHistory' => $chatHistory,
    ]);
})->name('dashboard');

// Route de l'Assistant IA FieldShift
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('chatbot.ask');
Route::post('/chat', [ChatbotController::class, 'ask'])->name('chat');

// Routes CRUD des parcelles (MongoDB Atlas)
Route::post('/parcelles', [ParcelleController::class, 'store'])->name('parcelles.store');
Route::put('/parcelles/{id}', [ParcelleController::class, 'update'])->name('parcelles.update');
Route::delete('/parcelles/{id}', [ParcelleController::class, 'destroy'])->name('parcelles.destroy');