<?php

namespace App\Services;

use App\Models\MedicineCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MedicineService
{
    private const API_BASE_URL = 'http://recruitment.rsdeltasurya.com/api/v1';
    private const CACHE_DURATION = 3600; // 1 hour
    private ?string $accessToken = null;

    /**
     * Authenticate with the external API
     */
    public function authenticate(string $email, string $password): bool
    {
        try {
            $response = Http::post(self::API_BASE_URL . '/auth', [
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
        $token = $this->getToken();
        if (!$token) {
            return [];
        }

        $cacheKey = 'medicines_list';
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        try {
            $response = Http::withToken($token)->get(self::API_BASE_URL . '/medicines');

            if ($response->successful()) {
                $medicines = $response->json('medicines', []);
                Cache::put($cacheKey, $medicines, self::CACHE_DURATION);
                return $medicines;
            }

            Log::error('Failed to fetch medicines from API', $response->json());
            return [];
        } catch (\Exception $e) {
            Log::error('Error fetching medicines: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get medicine prices for a specific medicine
     */
    public function getMedicinePrices(string $medicineId): array
    {
        $token = $this->getToken();
        if (!$token) {
            return [];
        }

        $cacheKey = "medicine_prices_{$medicineId}";
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        try {
            $response = Http::withToken($token)->get(
                self::API_BASE_URL . "/medicines/{$medicineId}/prices"
            );

            if ($response->successful()) {
                $prices = $response->json('prices', []);
                Cache::put($cacheKey, $prices, self::CACHE_DURATION);
                return $prices;
            }

            Log::error("Failed to fetch prices for medicine {$medicineId}", $response->json());
            return [];
        } catch (\Exception $e) {
            Log::error("Error fetching prices for medicine {$medicineId}: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get current price for a medicine on a specific date
     */
    public function getCurrentPrice(string $medicineId, ?\DateTime $date = null): ?float
    {
        $date = $date ?? now();
        $prices = $this->getMedicinePrices($medicineId);

        foreach ($prices as $price) {
            $startDate = \DateTime::createFromFormat('Y-m-d', $price['start_date']['value'] ?? '');
            $endDate = \DateTime::createFromFormat('Y-m-d', $price['end_date']['value'] ?? '');

            if ($startDate && $endDate && $date >= $startDate && $date <= $endDate) {
                return (float) $price['unit_price'];
            }
        }

        return null;
    }

    /**
     * Get cached token or return null
     */
    private function getToken(): ?string
    {
        return Cache::get('medicine_api_token');
    }
}
