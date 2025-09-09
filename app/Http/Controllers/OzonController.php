<?php

namespace app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OzonService;
use League\Uri\Http;

class OzonController extends Controller
{
    protected $ozonService;

    public function __construct(OzonService $ozonService)
    {
        $this->ozonService = $ozonService;
    }

    public function dashboard()
    {
        return view('dashboard');
    }

    public function products(Request $request)
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);

        $products = $this->ozonService->getProducts($page, $limit);

        return view('products', [
            'products' => $products['result']['items'] ?? [],
            'total' => $products['result']['total'] ?? 0,
            'page' => $page,
            'limit' => $limit
        ]);
    }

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

    public function finances(Request $request)
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 10);

        $finances = $this->ozonService->getFinances($page, $limit);

        return view('finances', [
            'transactions' => $finances['result']['operations'] ?? [],
            'page' => $page,
            'limit' => $limit
        ]);
    }
}
