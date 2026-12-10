<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductClick;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Fungsi pembantu untuk mengumpulkan data laporan agar tidak duplikasi kode.
     */
    private function getReportData()
    {
        return [
            'date' => Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y'),
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalClicks' => ProductClick::count(),
            'allProducts' => Product::with('category')->orderBy('click_count', 'desc')->get(),
            'topProducts' => DB::table('products')
                ->join('product_clicks', 'products.id', '=', 'product_clicks.product_id')
                ->select('products.title', DB::raw('count(product_clicks.id) as total'))
                ->whereMonth('product_clicks.created_at', Carbon::now()->month)
                ->whereYear('product_clicks.created_at', Carbon::now()->year)
                ->groupBy('products.id', 'products.title')
                ->orderByDesc('total')
                ->orderBy('products.title')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Menampilkan pratinjau laporan di browser.
     */
    public function index()
    {
        $data = $this->getReportData();
        return view('report', $data);
    }

    /**
     * Menghasilkan file PDF untuk diunduh.
     */
    public function download()
    {
        $data = $this->getReportData();
        
        $pdf = Pdf::loadView('report-pdf', $data)->setPaper('a4', 'portrait');
        return $pdf->download('Laporan-Affiliate-' . date('Y-m-d') . '.pdf');
    }
}
