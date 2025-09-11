<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Сервис для работы с API Ozon
 * Предоставляет методы для взаимодействия с товарами, возвратами и финансовыми операциями
 */
class OzonService
{
    protected $clientId;
    protected $apiKey;
    protected $baseUrl;

    /**
     * Конструктор сервиса
     * Инициализирует учетные данные из конфигурации приложения
     */
    public function __construct()
    {
        $this->clientId = config('ozon.client_id');
        $this->apiKey = config('ozon.api_key');
        $this->baseUrl = config('ozon.base_url');
    }

    /**
     * Выполняет запрос к API Ozon
     *
     * @param string $endpoint API endpoint
     * @param array $data Данные для запроса
     * @param string $method HTTP метод (post/get)
     * @return array|null Ответ API или null при ошибке
     */
    public function makeRequest($endpoint, $data = [], $method = 'post')
    {
        try {
            $response = Http::withHeaders([
                'Client-Id' => $this->clientId,
                'Api-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->{$method}($this->baseUrl . $endpoint, $data);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Ozon API Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Получает список товаров
     *
     * @param string $lastId Идентификатор последнего товара для пагинации
     * @param int $limit Количество товаров на странице
     * @return array|null Список товаров или null при ошибке
     */
    public function getProducts($lastId = '', $limit = 10)
    {
        $params = [
            'filter' => ['visibility' => 'ALL'],
            'last_id' => $lastId,
            'limit' => $limit
        ];
        $cacheKey = 'ozon_products_' . md5(serialize($params));

        return Cache::remember($cacheKey, 900, function () use ($params) {
            return $this->makeRequest('/v3/product/list', $params, 'post');
        });
    }

    /**
     * Получает информацию о конкретном товаре
     *
     * @param int $productId Идентификатор товара
     * @return array|null Информация о товаре или null при ошибке
     */
    public function getProductInfo($productId)
    {
        $params = ['product_id' => $productId];
        $cacheKey = 'ozon_product_info_' . $productId;

        return Cache::remember($cacheKey, 900, function () use ($params) {
            return $this->makeRequest('/v2/product/info', $params, 'post');
        });
    }

    /**
     * Получает список возвратов
     *
     * @param int $page Номер страницы
     * @param int $limit Количество возвратов на странице
     * @return array|null Список возвратов или null при ошибке
     */
    public function getReturns($page = 1, $limit = 10)
    {
        $params = [
            'page' => $page,
            'page_size' => $limit
        ];
        $cacheKey = 'ozon_returns_' . md5(serialize($params));

        return Cache::remember($cacheKey, 900, function () use ($params) {
            return $this->makeRequest('/v1/returns', $params, 'post');
        });
    }

    /**
     * Получает финансовые операции
     *
     * @param int $page Номер страницы
     * @param int $limit Количество операций на странице
     * @param string|null $dateFrom Начальная дата периода (формат ISO)
     * @param string|null $dateTo Конечная дата периода (формат ISO)
     * @return array|null Список финансовых операций или null при ошибке
     */
    public function getFinances($page = 1, $limit = 100, $dateFrom = null, $dateTo = null)
    {
        // Устанавливаем период по умолчанию - последние 30 дней
        if (!$dateFrom) {
            $dateFrom = now()->subDays(30)->toISOString();
        }
        if (!$dateTo) {
            $dateTo = now()->toISOString();
        }

        $params = [
            'filter' => [
                'date' => [
                    'from' => $dateFrom,
                    'to' => $dateTo
                ],
                'operation_type' => [],
                'posting_number' => "",
                'transaction_type' => "all"
            ],
            'page' => $page,
            'page_size' => $limit
        ];
        $cacheKey = 'ozon_finances_' . md5(serialize($params));

        return Cache::remember($cacheKey, 900, function () use ($params) {
            return $this->makeRequest('/v3/finance/transaction/list', $params, 'post');
        });
    }
}
