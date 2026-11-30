<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchNasaMeteo extends Command
{
    protected $signature = 'nasa:fetch';
    protected $description = 'Télécharge les données agro-climatiques NASA POWER pour Mornag, Tunisie';

    public function handle()
    {
        $url = 'https://power.larc.nasa.gov/api/temporal/daily/point';
        $response = Http::withoutVerifying()->timeout(30)->get($url, [
            'parameters' => 'T2M,PRECTOTCORR,GWETTOP',
            'community'  => 'AG',
            'longitude'  => 10.29,
            'latitude'   => 36.68,
            'start'      => now()->subDays(14)->format('Ymd'),
            'end'        => now()->subDays(2)->format('Ymd'),
            'format'     => 'JSON',
        ]);

        if ($response->failed()) {
            $this->error('Échec de connexion à NASA POWER.');
            return 1;
        }

        $data = $response->json('properties.parameter', []);
        $temps = array_filter($data['T2M'] ?? [], fn($v) => $v > -900);
        $rains = array_filter($data['PRECTOTCORR'] ?? [], fn($v) => $v > -900);
        $moist = array_filter($data['GWETTOP'] ?? [], fn($v) => $v > -900);

        $payload = [
            'temperature'   => !empty($temps) ? round(end($temps), 1) : 24.6,
            'precipitation' => !empty($rains) ? round(array_sum($rains), 1) : 0,
            'humidite_sol'  => !empty($moist) ? round(end($moist) * 100) : 28,
            'updated_at'    => now()->toDateTimeString(),
            'historique'    => $data,
        ];

        file_put_contents(storage_path('app/nasa_meteo.json'), json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info('Données NASA POWER mises à jour dans storage/app/nasa_meteo.json.');
        return 0;
    }
}