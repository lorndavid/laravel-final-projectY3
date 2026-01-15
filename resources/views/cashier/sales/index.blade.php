<x-cashier-layout :title="'My Sales'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">My Sales</h1>
    <p class="text-sm text-slate-500">Invoice history (cashier view).</p>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Invoice</th>
          <th class="px-4 py-3 text-left">Payment</th>
          <th class="px-4 py-3 text-right">Final</th>
          <th class="px-4 py-3 text-left">Date</th>
        </tr>
      </thead>
      <tbody>
        @foreach($sales as $s)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $s->invoice_number }}</td>
            <td class="px-4 py-3">{{ $s->payment_type }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($s->final_total, 2) }}</td>
            <td class="px-4 py-3 text-slate-500">{{ $s->created_at->format('d M Y H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $sales->links() }}</div>
</x-cashier-layout>
