<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected $apiKey;
    protected $baseUrl;
    protected $accountType;

    public function __construct()
    {
        $this->apiKey = env('RAJAONGKIR_API_KEY');
        $this->accountType = env('RAJAONGKIR_ACCOUNT_TYPE', 'starter');
        
        $baseUrls = [
            'starter' => 'https://rajaongkir.komerce.id/api/starter/',
            'basic' => 'https://rajaongkir.komerce.id/api/basic/',
            'pro' => 'https://rajaongkir.komerce.id/api/pro/',
        ];
        
        $this->baseUrl = $baseUrls[$this->accountType] ?? $baseUrls['starter'];
        
        if (!$this->apiKey) {
            Log::warning('RajaOngkir API Key not set in .env file');
        }
    }

    /**
     * GET PROVINSI DARI RAJA ONGKIR
     */
    public function getProvinces()
    {
        // Cek cache terlebih dahulu
        $cacheKey = 'rajaongkir_provinces';
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }
        
        // Cek apakah API Key tersedia
        if (!$this->apiKey) {
            Log::error('RajaOngkir API Key is missing');
            return [];
        }
        
        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey
            ])->timeout(10)->get($this->baseUrl . 'province');
            
            // Log response untuk debugging
            Log::info('RajaOngkir Province Response Status: ' . $response->status());
            
            if ($response->successful()) {
                $body = $response->json();
                
                // Cek apakah ada key 'rajaongkir' dan 'results'
                if (isset($body['rajaongkir']) && isset($body['rajaongkir']['results'])) {
                    $data = $body['rajaongkir']['results'];
                    Cache::put($cacheKey, $data, 86400); // cache 24 jam
                    return $data;
                } else {
                    Log::error('RajaOngkir response format unexpected: ' . json_encode($body));
                    return [];
                }
            }
            
            Log::error('RajaOngkir API Error: ' . $response->body());
            return [];
            
        } catch (\Exception $e) {
            Log::error('RajaOngkir Exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * GET KOTA BERDASARKAN PROVINSI
     */
    public function getCities($provinceId = null)
    {
        $cacheKey = 'rajaongkir_cities_' . ($provinceId ?? 'all');
        
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }
        
        if (!$this->apiKey) {
            Log::error('RajaOngkir API Key is missing');
            return [];
        }
        
        try {
            $url = $this->baseUrl . 'city';
            if ($provinceId) {
                $url .= '?province=' . $provinceId;
            }
            
            $response = Http::withHeaders([
                'key' => $this->apiKey
            ])->timeout(10)->get($url);
            
            if ($response->successful()) {
                $body = $response->json();
                
                if (isset($body['rajaongkir']) && isset($body['rajaongkir']['results'])) {
                    $data = $body['rajaongkir']['results'];
                    Cache::put($cacheKey, $data, 86400);
                    return $data;
                }
                
                return [];
            }
            
            Log::error('RajaOngkir API Error getting cities: ' . $response->body());
            return [];
            
        } catch (\Exception $e) {
            Log::error('RajaOngkir Exception getting cities: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * CEK ONGKOS KIRIM UNTUK SATU KURIR
     */
    public function checkOngkir($originCityId, $destinationCityId, $weight, $courier = 'jne')
    {
        if (!$this->apiKey) {
            Log::error('RajaOngkir API Key is missing');
            return [];
        }
        
        try {
            $response = Http::withHeaders([
                'key' => $this->apiKey
            ])->timeout(10)->post($this->baseUrl . 'cost', [
                'origin' => $originCityId,
                'destination' => $destinationCityId,
                'weight' => $weight,
                'courier' => $courier
            ]);
            
            if ($response->successful()) {
                $body = $response->json();
                
                if (isset($body['rajaongkir']['results']) && !empty($body['rajaongkir']['results'])) {
                    return $body['rajaongkir']['results'][0]['costs'] ?? [];
                }
            }
            
            Log::error('RajaOngkir checkOngkir error: ' . $response->body());
            return [];
            
        } catch (\Exception $e) {
            Log::error('RajaOngkir Exception checking ongkir: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * CEK ONGKIR DARI SEMUA KURIR (JNE, TIKI, POS)
     */
    public function checkAllCouriers($originCityId, $destinationCityId, $weight)
    {
        $couriers = ['jne', 'tiki', 'pos'];
        $results = [];
        
        foreach ($couriers as $courier) {
            $costs = $this->checkOngkir($originCityId, $destinationCityId, $weight, $courier);
            foreach ($costs as $cost) {
                if (isset($cost['cost'][0]['value'])) {
                    $results[] = [
                        'courier' => strtoupper($courier),
                        'service' => $cost['service'] ?? '-',
                        'description' => $cost['description'] ?? '-',
                        'cost' => (int) $cost['cost'][0]['value'],
                        'etd' => $cost['cost'][0]['etd'] ?? '-',
                    ];
                }
            }
        }
        
        return $results;
    }
}