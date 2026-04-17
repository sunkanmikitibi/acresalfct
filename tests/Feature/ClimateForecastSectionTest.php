<?php

use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ClimateForecastSectionTest extends TestCase
{
    public function test_climate_forecast_section_renders_successfully()
    {
        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'daily' => [
                    'time' => ['2026-03-27', '2026-03-28'],
                    'temperature_2m_max' => [35, 36],
                    'temperature_2m_min' => [22, 23],
                    'precipitation_sum' => [0, 1],
                ],
            ], 200),
        ]);

        Livewire::test('climate-forecast-section')
            ->assertSee('Abuja Climate Forecast')
            ->assertSee('35')
            ->assertSee('36')
            ->assertSee('0')
            ->assertSee('1');
    }
}
