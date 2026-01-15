<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $kpi = [
            'today_sales'     => Sale::whereDate('created_at', $today)->sum('final_total'),
            'orders_today'    => Sale::whereDate('created_at', $today)->count(),
            'low_stock'       => Product::where('qty', '<=', 5)->count(),
            'attendance_today'=> 0, // fill later from Attendance model :contentReference[oaicite:8]{index=8}
        ];

        $recentSales = Sale::latest()->take(8)->get();
        $lowStockProducts = Product::where('qty', '<=', 5)->latest()->take(8)->get();

        return view('admin.dashboard', compact('kpi', 'recentSales', 'lowStockProducts'));
    }
}
