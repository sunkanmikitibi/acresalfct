<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class ClimateForecastSection extends Component
{
    public $current;
    public $daily;

    public function mount(): void
    {
        // Open-Meteo API for Abuja (latitude: 9.0579, longitude: 7.4951)
        $response = Http::get('https://api.open-meteo.com/v1/forecast', [
            'latitude' => 9.0579,
            'longitude' => 7.4951,
            'current' => 'temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m',
            'daily' => 'temperature_2m_max,temperature_2m_min,uv_index_max',
            'timezone' => 'Africa/Lagos',
        ]);

        $this->current = $response->json('current') ?? [];
        $this->daily = $response->json('daily') ?? [];
    }

    public function getWeatherInfo($code): array
    {
        $map = [
            0 => ['text' => 'Clear Sky', 'icon' => 'sun'],
            1 => ['text' => 'Mainly Clear', 'icon' => 'sun'],
            2 => ['text' => 'Partly Cloudy', 'icon' => 'cloud-sun'],
            3 => ['text' => 'Overcast', 'icon' => 'cloud'],
            45 => ['text' => 'Fog', 'icon' => 'cloud-fog'],
            48 => ['text' => 'Depositing Rime Fog', 'icon' => 'cloud-fog'],
            51 => ['text' => 'Light Drizzle', 'icon' => 'cloud-drizzle'],
            53 => ['text' => 'Moderate Drizzle', 'icon' => 'cloud-drizzle'],
            55 => ['text' => 'Dense Drizzle', 'icon' => 'cloud-drizzle'],
            61 => ['text' => 'Slight Rain', 'icon' => 'cloud-rain'],
            63 => ['text' => 'Moderate Rain', 'icon' => 'cloud-rain'],
            65 => ['text' => 'Heavy Rain', 'icon' => 'cloud-rain'],
            71 => ['text' => 'Slight Snow Fall', 'icon' => 'cloud-snow'],
            73 => ['text' => 'Moderate Snow Fall', 'icon' => 'cloud-snow'],
            75 => ['text' => 'Heavy Snow Fall', 'icon' => 'cloud-snow'],
            80 => ['text' => 'Slight Rain Showers', 'icon' => 'cloud-rain'],
            81 => ['text' => 'Moderate Rain Showers', 'icon' => 'cloud-rain'],
            82 => ['text' => 'Violent Rain Showers', 'icon' => 'cloud-rain'],
            95 => ['text' => 'Thunderstorm', 'icon' => 'cloud-lightning'],
            96 => ['text' => 'Thunderstorm with slight hail', 'icon' => 'cloud-lightning'],
            99 => ['text' => 'Thunderstorm with heavy hail', 'icon' => 'cloud-lightning'],
        ];

        return $map[$code] ?? ['text' => 'Unknown', 'icon' => 'cloud'];
    }

    public function render()
    {
        return view('components.climate-forecast-section');
    }
}
