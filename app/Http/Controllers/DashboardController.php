<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductClick;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $start = $today->copy()->subDays(6);
        $daily = ProductClick::whereBetween('created_at', [$start, $today->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')->pluck('total', 'day');

        $days = collect(range(0, 6))->map(function ($offset) use ($start, $daily) {
            $date = $start->copy()->addDays($offset);
            return ['label' => $date->locale('id')->translatedFormat('d M'), 'clicks' => (int) $daily->get($date->toDateString(), 0)];
        });
        $monthly = DB::table('product_clicks')
            ->join('products', 'products.id', '=', 'product_clicks.product_id')
            ->whereBetween('product_clicks.created_at', [$today->copy()->startOfMonth(), $today->copy()->endOfMonth()]);
        $topProducts = (clone $monthly)->select('products.id', 'products.title', 'products.image')
            ->selectRaw('COUNT(*) as total')->groupBy('products.id', 'products.title', 'products.image')
            ->orderByDesc('total')->orderBy('products.title')->limit(5)->get();
        $topCategories = (clone $monthly)->join('categories', 'categories.id', '=', 'products.category_id')
            ->select('categories.name')->selectRaw('COUNT(*) as total')->groupBy('categories.name')
            ->orderByDesc('total')->orderBy('categories.name')->limit(5)->get();
        $stale = Product::with('category')->where('updated_at', '<', now()->subDays(7))->oldest('updated_at');
        return view('dashboard', [
            'days' => $days, 'topProducts' => $topProducts, 'topCategories' => $topCategories,
            'monthClicks' => $monthly->count(), 'reviewCount' => (clone $stale)->count(),
            'reviewProducts' => $stale->limit(5)->get(), 'totalProducts' => Product::count(),
            'totalCategories' => Category::count(), 'totalClicks' => ProductClick::count(),
            'clicksToday' => $days->last()['clicks'],
        ]);
    }
}
