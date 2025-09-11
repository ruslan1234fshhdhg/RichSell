<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OzonService;

/**
 * Контроллер для работы с API Ozon
 * Обеспечивает взаимодействие между сервисом Ozon и представлениями
 */
class OzonController extends Controller
{
    protected $ozonService;

    /**
     * Конструктор контроллера
     * Внедрение зависимости сервиса Ozon через DI
     *
     * @param OzonService $ozonService Сервис для работы с API Ozon
     */
    public function __construct(OzonService $ozonService)
    {
        $this->ozonService = $ozonService;
    }

    /**
     * Отображает главную панель управления
     *
     * @return \Illuminate\View\View Представление dashboard
     */
    public function dashboard()
    {
        return view('dashboard');
    }

    /**
     * Отображает список товаров с детальной информацией
     * Поддерживает пагинацию через параметр last_id
     *
     * @param Request $request HTTP запрос с параметрами
     * @return \Illuminate\View\View Представление с списком товаров
     */
    public function products(Request $request)
    {
        $lastId = $request->get('last_id', '');
        $limit = $request->get('limit', 10);

        $products = $this->ozonService->getProducts($lastId, $limit);

        $productsWithDetails = [];
        if (!empty($products['result']['items'])) {
            foreach ($products['result']['items'] as $product) {
                $productInfo = $this->ozonService->getProductInfo($product['product_id']);
                if ($productInfo && isset($productInfo['result'])) {
                    $productsWithDetails[] = array_merge($product, $productInfo['result']);
                } else {
                    $productsWithDetails[] = $product;
                }
            }
        }

        return view('products', [
            'products' => $productsWithDetails,
            'total' => $products['result']['total'] ?? 0,
            'lastId' => $products['result']['last_id'] ?? '',
            'limit' => $limit
        ]);
    }

    /**
     * Отображает список возвратов товаров
     * Поддерживает пагинацию через параметр page
     *
     * @param Request $request HTTP запрос с параметрами
     * @return \Illuminate\View\View Представление с списком возвратов
     */
    public function returns(Request $request)
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);

        $returns = $this->ozonService->getReturns($page, $limit);

        return view('returns', [
            'returns' => $returns['result'] ?? [],
            'page' => $page,
            'limit' => $limit
        ]);
    }

    /**
     * Отображает финансовые операции
     * Поддерживает фильтрацию по дате и пагинацию
     *
     * @param Request $request HTTP запрос с параметрами
     * @return \Illuminate\View\View Представление с финансовыми операциями
     */
    public function finances(Request $request)
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 100);
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $finances = $this->ozonService->getFinances($page, $limit, $dateFrom, $dateTo);

        return view('finances', [
            'transactions' => $finances['result']['operations'] ?? [],
            'total_count' => $finances['result']['row_count'] ?? 0,
            'page_count' => $finances['result']['page_count'] ?? 1,
            'page' => $page,
            'limit' => $limit,
            'date_from' => $dateFrom,
            'date_to' => $dateTo
        ]);
    }
}
