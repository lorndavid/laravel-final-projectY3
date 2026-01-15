<x-admin-layout :title="'Stock Report'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">Stock Report</h1>
    <p class="text-sm text-slate-500">Current quantity in stock (products.qty). :contentReference[oaicite:21]{index=21}</p>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Product</th>
          <th class="px-4 py-3 text-left">Category</th>
          <th class="px-4 py-3 text-right">Qty</th>
          <th class="px-4 py-3 text-right">Cost</th>
          <th class="px-4 py-3 text-right">Valuation</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
            <td class="px-4 py-3">{{ $p->category->name ?? '-' }}</td>
            <td class="px-4 py-3 text-right {{ $p->qty <= 5 ? 'text-red-600 font-semibold' : '' }}">{{ $p->qty }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($p->cost_price,2) }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($p->cost_price * $p->qty,2) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $products->links() }}</div>
</x-admin-layout>
