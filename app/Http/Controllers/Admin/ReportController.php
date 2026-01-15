<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
  public function sales(Request $r){
    $q = \App\Models\Sale::query()->with('user');
    if($r->filled('from')) $q->whereDate('created_at','>=',$r->from);
    if($r->filled('to'))   $q->whereDate('created_at','<=',$r->to);
    if($r->filled('payment_type')) $q->where('payment_type',$r->payment_type);

    $sales = $q->latest()->paginate(20)->withQueryString();
    $total = (clone $q)->sum('final_total');

    return view('admin.reports.sales', compact('sales','total'));
  }

  public function stock(){
    $products = \App\Models\Product::with('category')->orderBy('qty')->paginate(20);
    return view('admin.reports.stock', compact('products'));
  }

  public function transactions(Request $r){
    $q = \App\Models\StockTransaction::query()->with(['product','user','supplier']);
    if($r->filled('type')) $q->where('type',$r->type);
    if($r->filled('from')) $q->whereDate('date','>=',$r->from);
    if($r->filled('to'))   $q->whereDate('date','<=',$r->to);

    $tx = $q->latest()->paginate(20)->withQueryString();
    return view('admin.reports.transactions', compact('tx'));
  }
}

