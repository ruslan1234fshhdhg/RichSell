<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OzonService
{
    protected $clientId;
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->clientId = config('ozon.client_id');
        $this->apiKey = config('ozon.api_key');
        $this->baseUrl = config('ozon.base_url');
    }

    public function makeRequest($endpoint, $data = [])
    {
        try {
            $response = Http::withHeaders([
                'Client-Id' => $this->clientId,
                'Api-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . $endpoint, $data);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Ozon API Error: ' . $e->getMessage());
            return null;
        }
    }

    public function getProducts($page = 1, $limit = 10)
    {
        return $this->makeRequest('/v3/product/list', [
            'page' => $page,
            'page_size' => $limit
        ]);
    }

    public function getReturns($page = 1, $limit = 10)
    {
        return $this->makeRequest('/v1/returns', [
            'page' => $page,
            'page_size' => $limit
        ]);
    }

    public function getFinances($page = 1, $limit = 10)
    {
        return $this->makeRequest('/v1/finance/transaction/list', [
            'page' => $page,
            'page_size' => $limit,
            'filter' => [
                'date' => [
                    'from' => now()->subDays(30)->toISOString(),
                    'to' => now()->toISOString()
                ]
            ]
        ]);
    }
}
