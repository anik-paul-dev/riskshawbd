<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WeatherAlert;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class WeatherController extends Controller
{
    /**
     * Display weather information.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        $location = $user->city ?? 'Dhaka';
        
        $weather = $this->getWeatherData($location);
        
        return view('weather', compact('weather'));
    }
    
    /**
     * Get weather data for a specific location.
     *
     * @param  string  $location
     * @return array
     */
    private function getWeatherData($location)
    {
        // In a real application, you would use a weather API like OpenWeatherMap
        // For now, we'll return mock data
        
        $mockWeatherData = [
            'Dhaka' => [
                'temperature' => 28,
                'description' => 'Partly Cloudy',
                'humidity' => 65,
                'wind_speed' => 12,
                'pressure' => 1013,
                'icon' => 'fa-cloud-sun',
                'location' => 'Dhaka',
            ],
            'Chittagong' => [
                'temperature' => 26,
                'description' => 'Light Rain',
                'humidity' => 78,
                'wind_speed' => 15,
                'pressure' => 1010,
                'icon' => 'fa-cloud-rain',
                'location' => 'Chittagong',
            ],
            'Rajshahi' => [
                'temperature' => 32,
                'description' => 'Sunny',
                'humidity' => 45,
                'wind_speed' => 8,
                'pressure' => 1015,
                'icon' => 'fa-sun',
                'location' => 'Rajshahi',
            ],
            'Khulna' => [
                'temperature' => 29,
                'description' => 'Cloudy',
                'humidity' => 70,
                'wind_speed' => 10,
                'pressure' => 1012,
                'icon' => 'fa-cloud',
                'location' => 'Khulna',
            ],
        ];
        
        return $mockWeatherData[$location] ?? $mockWeatherData['Dhaka'];
    }
    
    /**
     * Store weather alert.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeAlert(Request $request)
    {
        $validated = $request->validate([
            'location' => 'required|string|max:255',
            'alert_type' => 'required|in:storm,flood,heat_wave,cold_wave,other',
            'severity' => 'required|in:low,medium,high,extreme',
            'message' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);
        
        WeatherAlert::create($validated);
        
        return back()->with('success', 'Weather alert created successfully!');
    }
    
    /**
     * Display weather alerts (for admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function alerts(Request $request)
    {
        $alerts = WeatherAlert::when($request->severity, function($query, $severity) {
                return $query->where('severity', $severity);
            })
            ->when($request->location, function($query, $location) {
                return $query->where('location', 'like', '%' . $location . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.weather-alerts', compact('alerts'));
    }
    
    /**
     * Get weather forecast.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function forecast(Request $request)
    {
        $location = $request->location ?? 'Dhaka';
        $days = $request->days ?? 5;
        
        // Mock forecast data
        $forecast = [];
        for ($i = 0; $i < $days; $i++) {
            $date = now()->addDays($i);
            $forecast[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'temperature' => rand(25, 32),
                'description' => ['Sunny', 'Cloudy', 'Partly Cloudy', 'Light Rain'][rand(0, 3)],
                'icon' => ['fa-sun', 'fa-cloud', 'fa-cloud-sun', 'fa-cloud-rain'][rand(0, 3)],
            ];
        }
        
        return response()->json($forecast);
    }
    
    /**
     * Update weather data (cron job).
     *
     * @return void
     */
    public function updateWeatherData()
    {
        // This would be called by a cron job to update weather data
        // In a real application, you would fetch data from a weather API
        
        $cities = ['Dhaka', 'Chittagong', 'Rajshahi', 'Khulna', 'Sylhet', 'Barisal', 'Rangpur'];
        
        foreach ($cities as $city) {
            $weatherData = $this->getWeatherData($city);
            
            WeatherAlert::create([
                'location' => $city,
                'alert_type' => 'general',
                'severity' => 'low',
                'message' => "Current weather in {$city}: {$weatherData['description']}, {$weatherData['temperature']}°C",
                'start_time' => now(),
                'end_time' => now()->addHours(24),
            ]);
        }
    }
}