<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
  public function index() {
    $products = Product::with(['category','supplier','promotion'])->latest()->paginate(12);
    return view('admin.products.index', compact('products'));
  }

  public function create() {
    $categories = Category::orderBy('name')->get();
    $suppliers = Supplier::orderBy('name')->get();
    return view('admin.products.form', ['product'=>new Product(), 'categories'=>$categories, 'suppliers'=>$suppliers]);
  }

  public function store(Request $r) {
    $data = $r->validate([
      'category_id'=>'required|exists:categories,id',
      'supplier_id'=>'required|exists:suppliers,id',
      'name'=>'required|string|max:255',
      'barcode'=>'required|string|max:255|unique:products,barcode',
      'cost_price'=>'required|numeric|min:0',
      'sale_price'=>'required|numeric|min:0',
      'qty'=>'required|integer|min:0',
      'image'=>'nullable|image|max:2048',
    ]);

    if($r->hasFile('image')){
      $data['image'] = $r->file('image')->store('products','public');
    }

    Product::create($data);
    return redirect()->route('admin.products.index')->with('success','Product created');
  }

  public function edit(Product $product) {
    $categories = Category::orderBy('name')->get();
    $suppliers = Supplier::orderBy('name')->get();
    return view('admin.products.form', compact('product','categories','suppliers'));
  }

  public function update(Request $r, Product $product) {
    $data = $r->validate([
      'category_id'=>'required|exists:categories,id',
      'supplier_id'=>'required|exists:suppliers,id',
      'name'=>'required|string|max:255',
      'barcode'=>'required|string|max:255|unique:products,barcode,'.$product->id,
      'cost_price'=>'required|numeric|min:0',
      'sale_price'=>'required|numeric|min:0',
      'qty'=>'required|integer|min:0',
      'image'=>'nullable|image|max:2048',
    ]);

    if($r->hasFile('image')){
      $data['image'] = $r->file('image')->store('products','public');
    }

    $product->update($data);
    return redirect()->route('admin.products.index')->with('success','Product updated');
  }

  public function destroy(Product $product) {
    $product->delete();
    return back()->with('success','Product deleted');
  }
}
