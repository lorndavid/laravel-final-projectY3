<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::latest()->paginate(15);
        return view('cashier.sales.index', compact('sales'));
    }

    public function store(Request $request)
    {
        $items = json_decode($request->input('items_json', '[]'), true);

        if (!is_array($items) || count($items) === 0) {
            return back()->with('success', 'Cart is empty.');
        }

        return DB::transaction(function () use ($request, $items) {

            $subtotal = 0;
            foreach ($items as $it) {
                $subtotal += ((int)$it['qty']) * ((float)$it['price']);
            }

            $discount = (float) $request->input('discount', 0);
            $tax      = (float) $request->input('tax', 0);
            $final    = max(0, $subtotal - $discount + $tax);

            $sale = Sale::create([
                'user_id'       => auth()->id(),
                'customer_id'   => null, // PDF says nullable for members :contentReference[oaicite:12]{index=12}
                'invoice_number'=> 'INV-'.now()->format('Ymd').'-'.Str::upper(Str::random(5)),
                'total_amount'  => $subtotal,
                'discount'      => $discount,
                'tax'           => $tax,
                'final_total'   => $final,
                'payment_type'  => $request->input('payment_type', 'Cash'),
            ]);

            foreach ($items as $it) {
                $product = Product::lockForUpdate()->findOrFail($it['id']);

                // update stock qty (products.qty) :contentReference[oaicite:13]{index=13}
                $qty = (int)$it['qty'];
                $product->qty = max(0, $product->qty - $qty);
                $product->save();

                SaleDetail::create([
                    'sale_id'   => $sale->id,
                    'product_id'=> $product->id,
                    'qty'       => $qty,
                    'price'     => (float)$it['price'],
                    'subtotal'  => $qty * (float)$it['price'],
                ]);

                // log stock_transactions (type sale) :contentReference[oaicite:14]{index=14}
                StockTransaction::create([
                    'product_id'  => $product->id,
                    'user_id'     => auth()->id(),
                    'supplier_id' => null,
                    'type'        => 'sale',
                    'qty'         => $qty,
                    'date'        => now()->toDateString(),
                ]);
            }

            return redirect()->route('admin.pos.index')->with('success', 'Sale completed: '.$sale->invoice_number);
        });
    }
}
