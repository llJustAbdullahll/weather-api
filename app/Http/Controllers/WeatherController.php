<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    public function getWeather($city)
    {
        $cacheKey = 'weather_' . strtolower($city);

        $weatherData = Cache::get($cacheKey);

        // Return cached data if available.
        if ($weatherData) {
            return response()->json([
                'Message' => 'success',
                'weatherData' => $weatherData
            ], 200);
        }

        // Fetch weather data from the Visual Crossing Weather API
        try {
            
            $apiKey = config('services.weather.api_key');
            $url = "https://weather.visualcrossing.com/VisualCrossingWebServices/rest/services/timeline/{$city}?unitGroup=metric&key={$apiKey}";

            $response = Http::get($url);
            
            if($response->failed()) {
                return response()->json(['error' => 'Failed to fetch weather data'], $response->status());
            }

            $weatherData = $response->json();

            Cache::put($cacheKey, $weatherData, now()->addHour());

            return response()->json([
                'Message' => 'success',
                'weatherData' => $weatherData
            ], 200);
        }
        catch (\Exception $e) {
             return response()->json([
                'Message' => 'Error processing request:' . $e->getMessage()
            ], 500);
        }
    }
}
