<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::with('product')->latest()->paginate(15);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.promotions.form', ['promotion'=>new Promotion(), 'products'=>$products]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:percent,fixed',
            'value'      => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'is_active'  => 'sometimes|boolean',
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? false);

        Promotion::create($data);
        return redirect()->route('admin.promotions.index')->with('success','Promotion created');
    }

    public function edit(Promotion $promotion)
    {
        $products = Product::orderBy('name')->get();
        return view('admin.promotions.form', compact('promotion','products'));
    }

    public function update(Request $r, Promotion $promotion)
    {
        $data = $r->validate([
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:percent,fixed',
            'value'      => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'is_active'  => 'sometimes|boolean',
        ]);

        $data['is_active'] = (bool)($data['is_active'] ?? false);

        $promotion->update($data);
        return redirect()->route('admin.promotions.index')->with('success','Promotion updated');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return back()->with('success','Promotion deleted');
    }
}
