<?php

namespace App\Services;

use App\Models\MedicineCache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MedicineService
{
    private const DEFAULT_API_BASE_URL = 'https://recruitment.rsdeltasurya.com/api/v1';
    private const CACHE_DURATION = 3600; // 1 hour
    private ?string $accessToken = null;

    /**
     * Authenticate with the external API
     */
    public function authenticate(string $email, string $password): bool
    {
        try {
            $response = Http::post($this->getApiBaseUrl() . '/auth', [
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $this->accessToken = $data['access_token'] ?? null;
                Cache::put('medicine_api_token', $this->accessToken, now()->addSeconds($data['expires_in'] ?? 86400));
                return true;
            }

            Log::error('Failed to authenticate with medicine API', $response->json());
            return false;
        } catch (\Exception $e) {
            Log::error('Error authenticating with medicine API: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all medicines from the external API
     */
    public function getMedicines(): array
    {
        if (!$this->ensureToken()) {
            Log::error('Failed to ensure token for medicine API');
            return [];
        }

        $cacheKey = 'medicines_list';
        $cached = Cache::get($cacheKey);
        if ($cached) {
            Log::info('Using cached medicines list', ['count' => count($cached)]);
            return $cached;
        }

        try {
            Log::info('Fetching medicines from API', ['url' => $this->getApiBaseUrl() . '/medicines']);
            $response = Http::withToken($this->accessToken)->get($this->getApiBaseUrl() . '/medicines');

            Log::info('Medicines API response', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body_length' => strlen($response->body())
            ]);

            if ($response->successful()) {
                $medicines = $response->json('medicines', []);
                Log::info('Medicines fetched successfully', [
                    'count' => count($medicines),
                    'first_medicine' => $medicines[0] ?? null
                ]);
                Cache::put($cacheKey, $medicines, self::CACHE_DURATION);
                return $medicines;
            }

            Log::error('Failed to fetch medicines from API', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching medicines: ' . $e->getMessage(), [
                'exception' => $e->getTraceAsString()
            ]);
            return [];
        }
    }

    /**
     * Get medicine prices for a specific medicine
     */
    public function getMedicinePrices(string $medicineId): array
    {
        if (!$this->ensureToken()) {
            Log::error('Failed to ensure token for medicine prices API');
            return [];
        }

        $cacheKey = "medicine_prices_{$medicineId}";
        $cached = Cache::get($cacheKey);
        if ($cached) {
            Log::info('Using cached medicine prices', [
                'medicine_id' => $medicineId,
                'prices_count' => count($cached)
            ]);
            return $cached;
        }

        try {
            $url = $this->getApiBaseUrl() . "/medicines/{$medicineId}/prices";
            Log::info('Fetching medicine prices from API', [
                'medicine_id' => $medicineId,
                'url' => $url
            ]);

            $response = Http::withToken($this->accessToken)->get($url);

            Log::info('Medicine prices API response', [
                'medicine_id' => $medicineId,
                'status' => $response->status(),
                'successful' => $response->successful(),
                'body_length' => strlen($response->body())
            ]);

            if ($response->successful()) {
                $prices = $response->json('prices', []);
                Log::info('Medicine prices fetched successfully', [
                    'medicine_id' => $medicineId,
                    'prices_count' => count($prices),
                    'first_price' => $prices[0] ?? null
                ]);
                Cache::put($cacheKey, $prices, self::CACHE_DURATION);
                return $prices;
            }

            Log::error("Failed to fetch prices for medicine {$medicineId}", [
                'status' => $response->status(),
                'response' => $response->json()
            ]);
            return [];
        } catch (\Exception $e) {
            Log::error("Error fetching prices for medicine {$medicineId}: " . $e->getMessage(), [
                'exception' => $e->getTraceAsString()
            ]);
            return [];
        }
    }

    /**
     * Get current price for a medicine on a specific date
     */
    public function getCurrentPrice(string $medicineId, $date = null): ?float
    {
        try {
            $date = $date ? Carbon::parse($date) : Carbon::now();
            Log::info('Getting current price for medicine', [
                'medicine_id' => $medicineId,
                'date' => $date->format('Y-m-d H:i:s')
            ]);

            $prices = $this->getMedicinePrices($medicineId);

            Log::info('Available prices for medicine', [
                'medicine_id' => $medicineId,
                'prices_count' => count($prices),
                'prices' => $prices
            ]);

            foreach ($prices as $price) {
                // Handle different date formats from API
                $startDateStr = $price['start_date']['value'] ?? $price['start_date'] ?? '';
                $endDateStr = $price['end_date']['value'] ?? $price['end_date'] ?? '';

                if (empty($startDateStr) || empty($endDateStr)) {
                    Log::warning('Invalid date format in price data', [
                        'medicine_id' => $medicineId,
                        'price' => $price
                    ]);
                    continue;
                }

                try {
                    $startDate = Carbon::parse($startDateStr);
                    $endDate = Carbon::parse($endDateStr);

                    Log::info('Checking price validity', [
                        'medicine_id' => $medicineId,
                        'requested_date' => $date->format('Y-m-d'),
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => $endDate->format('Y-m-d'),
                        'is_valid' => $date->between($startDate, $endDate),
                        'unit_price' => $price['unit_price'] ?? 0
                    ]);

                    if ($date->between($startDate, $endDate)) {
                        $finalPrice = (float) ($price['unit_price'] ?? 0);
                        Log::info('Found valid price for medicine', [
                            'medicine_id' => $medicineId,
                            'price' => $finalPrice
                        ]);
                        return $finalPrice;
                    }
                } catch (\Exception $e) {
                    Log::warning("Failed to parse dates for medicine {$medicineId}: " . $e->getMessage());
                    continue;
                }
            }

            Log::info('No valid price found for medicine', [
                'medicine_id' => $medicineId,
                'date' => $date->format('Y-m-d')
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error("Error getting current price for medicine {$medicineId}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get cached token or return null
     */
    private function getToken(): ?string
    {
        if ($this->accessToken) {
            return $this->accessToken;
        }

        $token = Cache::get('medicine_api_token');
        if ($token) {
            $this->accessToken = $token;
        }

        return $this->accessToken;
    }

    /**
     * Ensure access token is present, authenticate if needed.
     */
    private function ensureToken(): bool
    {
        if ($this->getToken()) {
            return true;
        }

        $email = env('MEDICINE_API_EMAIL', 'mlatifraldi@gmail.com');
        $password = env('MEDICINE_API_PASSWORD', '081217240058');

        if (!$email || !$password) {
            Log::error('Medicine API credentials are missing. Set MEDICINE_API_EMAIL and MEDICINE_API_PASSWORD in .env.');
            return false;
        }

        return $this->authenticate($email, $password);
    }

    /**
     * Get configured API base URL.
     */
    private function getApiBaseUrl(): string
    {
        return env('MEDICINE_API_BASE_URL', self::DEFAULT_API_BASE_URL);
    }
}
