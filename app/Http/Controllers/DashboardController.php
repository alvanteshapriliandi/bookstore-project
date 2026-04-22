<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flower;

class DashboardController extends Controller
{
    public function __invoke () {
        $totalFlowers = Flower::count();
        $totalStock = Flower::sum('stock');
        $avgPrice = (int) Flower::avg('price');
        $lowStockCount = Flower::where('stock', '<=', 10)->count();

        $latestFlowers = Flower::latest()
            ->take(8)
            ->get(['name', 'price', 'stock', 'created_at']);

        $topStockFlowers = Flower::orderByDesc('stock')
            ->take(5)
            ->get(['name', 'stock']);

        return view('dashboard', compact(
            'totalFlowers',
            'totalStock',
            'avgPrice',
            'lowStockCount',
            'latestFlowers',
            'topStockFlowers'
        ));
    }
}
