<x-admin-layout :title="'Products'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Products</h1>
      <p class="text-sm text-slate-500">Manage products (barcode unique, prices, qty, image).</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Add</a>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Product</th>
          <th class="px-4 py-3 text-left">Category</th>
          <th class="px-4 py-3 text-left">Supplier</th>
          <th class="px-4 py-3 text-left">Barcode</th>
          <th class="px-4 py-3 text-right">Price</th>
          <th class="px-4 py-3 text-right">Qty</th>
          <th class="px-4 py-3 text-left">Promo</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
          <tr class="border-t">
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 overflow-hidden">
                  @if($p->image)
                    <img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-cover" />
                  @endif
                </div>
                <div>
                  <div class="font-medium">{{ $p->name }}</div>
                  <div class="text-xs text-slate-500">Cost: {{ number_format($p->cost_price,2) }}</div>
                </div>
              </div>
            </td>
            <td class="px-4 py-3">{{ $p->category->name ?? '-' }}</td>
            <td class="px-4 py-3">{{ $p->supplier->name ?? '-' }}</td>
            <td class="px-4 py-3">{{ $p->barcode }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($p->sale_price,2) }}</td>
            <td class="px-4 py-3 text-right {{ $p->qty <= 5 ? 'text-red-600 font-semibold' : '' }}">{{ $p->qty }}</td>
            <td class="px-4 py-3 text-xs">{{ $p->active_promo_label ?? '-' }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a class="text-sm hover:underline" href="{{ route('admin.products.edit',$p) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.products.destroy',$p) }}">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline" onclick="return confirm('Delete product?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $products->links() }}</div>
</x-admin-layout>
