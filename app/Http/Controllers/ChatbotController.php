<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Parcelle;
use App\Models\ChatMessage;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $userMessage = $request->input('message');
        $apiKey = env('GROQ_API_KEY');

        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'Configuration manquante : ajoutez GROQ_API_KEY dans votre fichier .env puis exécutez php artisan config:clear.'
            ], 500);
        }

        // 1. Recherche automatique du fichier météo JSON
        $possiblePaths = [
            storage_path('app/nasa_meteo.json'),
            storage_path('app/private/nasa_meteo.json'),
            public_path('nasa_meteo.json'),
            public_path('data/nasa_meteo.json'),
            resource_path('data/nasa_meteo.json'),
            base_path('nasa_meteo.json'),
        ];

        $rawJson = null;
        foreach ($possiblePaths as $path) {
            if (file_exists($path) && filesize($path) > 0) {
                $rawJson = file_get_contents($path);
                break;
            }
        }

        if (!$rawJson) {
            $globFiles = array_merge(
                glob(storage_path('app/*.json')) ?: [],
                glob(storage_path('app/private/*.json')) ?: [],
                glob(public_path('*.json')) ?: []
            );
            $globFiles = array_filter($globFiles, fn($f) => !in_array(basename($f), ['composer.json', 'package.json', 'tsconfig.json']));
            if (!empty($globFiles)) {
                $rawJson = file_get_contents(reset($globFiles));
            }
        }

        if (!$rawJson) {
            return response()->json([
                'reply' => "Fichier JSON introuvable ou vide. Placez votre fichier dans : " . storage_path('app/nasa_meteo.json')
            ], 200);
        }

        // 2. Compression et réduction intelligente du JSON pour rester sous la limite gratuite Groq (7000 tokens)
        $decoded = json_decode($rawJson, true);
        if (is_array($decoded)) {
            if (array_is_list($decoded) && count($decoded) > 30) {
                $decoded = array_slice($decoded, -30);
            }
            $meteoData = json_encode($decoded, JSON_UNESCAPED_UNICODE);
        } else {
            $meteoData = preg_replace('/\s+/', ' ', $rawJson);
        }

        if (mb_strlen($meteoData) > 14000) {
            $meteoData = mb_substr($meteoData, 0, 14000) . '... [données tronquées pour respecter la limite API]';
        }

        // 3. Récupération des parcelles réelles (avec type de sol) depuis MongoDB Atlas
        $parcellesAtlas = Parcelle::orderBy('created_at', 'desc')->get()->map(function ($p) {
            $sol = $p->type_sol ?? 'Argilo-limoneux';
            return "- {$p->nom} : {$p->superficie} ha, culture = {$p->culture}, sol = {$sol}";
        })->implode("\n");

        $contexteParcellaire = "Parcelles de référence du Domaine des Oliviers (Mornag, Tunisie) :\n"
            . "- Parcelle Nord : 12.4 ha, culture en cours = Blé dur (sol argilo-limoneux)\n"
            . "- Parcelle Sud : 15.2 ha, culture en cours = Oliviers\n"
            . "- Parcelle Est : 9.0 ha, culture en cours = Orge\n"
            . "- Parcelle Ouest : 6.2 ha, culture en cours = Jachère\n"
            . ($parcellesAtlas ? "\nParcelles supplémentaires enregistrées dans MongoDB Atlas :\n" . $parcellesAtlas . "\n" : '');

        // 4. Instructions système de l'expert agronome FieldShift
        $systemPrompt = "Tu es l'Assistant FieldShift, un expert agronome spécialisé dans l'analyse des données satellitaires NASA et la gestion de la rotation des cultures. "
            . "Réponds en français de manière claire, concise, structurée et directement exploitable sur le terrain. "
            . "Tiens compte de l'ensemble du parcellaire de l'exploitation suivant :\n\n"
            . $contexteParcellaire . "\n"
            . "Appuie-toi également sur les données météorologiques NASA JSON suivantes :\n\n"
            . $meteoData;

        try {
            $httpClient = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])->withoutVerifying()->timeout(30);

            // 5. Sélection automatique d'un modèle texte actif
            $modelsResponse = $httpClient->get('https://api.groq.com/openai/v1/models');
            $excludedKeywords = ['whisper', 'guard', 'tts', 'vision', 'orpheus', 'canopylabs', 'playai', 'distil', 'tool-use'];

            $availableModels = collect($modelsResponse->json('data', []))
                ->pluck('id')
                ->filter(function ($id) use ($excludedKeywords) {
                    foreach ($excludedKeywords as $word) {
                        if (str_contains(strtolower($id), $word)) {
                            return false;
                        }
                    }
                    return true;
                })
                ->values();

            $preferredOrder = ['openai/gpt-oss-120b', 'openai/gpt-oss-20b', 'qwen', 'llama-3.1-8b-instant', 'gemma2-9b-it', 'llama'];
            $selectedModel = null;

            foreach ($preferredOrder as $prefix) {
                $match = $availableModels->first(fn($id) => str_contains(strtolower($id), $prefix));
                if ($match) {
                    $selectedModel = $match;
                    break;
                }
            }

            $selectedModel = $selectedModel ?? $availableModels->first() ?? 'openai/gpt-oss-20b';

            // 6. Envoi de la requête optimisée
            $response = $httpClient->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => $selectedModel,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'temperature' => 0.4,
                'max_tokens' => 800,
            ]);

            if ($response->failed()) {
                $errorDetail = $response->json('error.message') ?? $response->body();
                return response()->json([
                    'reply' => 'Erreur API Groq (' . $selectedModel . ') : ' . $errorDetail
                ], $response->status());
            }

            $replyText = $response->json('choices.0.message.content');
            $cleanReply = trim($replyText ?? 'Aucune réponse générée.');

            // 7. Persistance de l'échange dans MongoDB Atlas
            ChatMessage::create(['role' => 'user', 'content' => $userMessage]);
            ChatMessage::create(['role' => 'assistant', 'content' => $cleanReply]);

            return response()->json([
                'reply' => $cleanReply
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'reply' => 'Erreur serveur Laravel : ' . $e->getMessage()
            ], 500);
        }
    }
}