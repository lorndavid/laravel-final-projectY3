<x-admin-layout :title="'Sales Report'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Sales Report</h1>
      <p class="text-sm text-slate-500">Filter by date range & payment type.</p>
    </div>

    <form class="flex flex-wrap items-center gap-2">
      <input type="date" name="from" value="{{ request('from') }}" class="rounded-xl border px-3 py-2 text-sm">
      <input type="date" name="to" value="{{ request('to') }}" class="rounded-xl border px-3 py-2 text-sm">
      <select name="payment_type" class="rounded-xl border px-3 py-2 text-sm">
        <option value="">All payments</option>
        @foreach(['Cash','QR','Card'] as $p)
          <option value="{{ $p }}" @selected(request('payment_type')===$p)>{{ $p }}</option>
        @endforeach
      </select>
      <button class="rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">Apply</button>
    </form>
  </div>

  <div class="rounded-2xl bg-white border p-4 mb-4">
    <div class="text-sm text-slate-500">Total (final_total)</div>
    <div class="text-2xl font-semibold">{{ number_format($total,2) }}</div>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Invoice</th>
          <th class="px-4 py-3 text-left">Cashier</th>
          <th class="px-4 py-3 text-left">Payment</th>
          <th class="px-4 py-3 text-right">Subtotal</th>
          <th class="px-4 py-3 text-right">Discount</th>
          <th class="px-4 py-3 text-right">Tax</th>
          <th class="px-4 py-3 text-right">Final</th>
          <th class="px-4 py-3 text-left">Time</th>
        </tr>
      </thead>
      <tbody>
        @foreach($sales as $s)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $s->invoice_number }}</td>
            <td class="px-4 py-3">{{ $s->user->name ?? '-' }}</td>
            <td class="px-4 py-3">{{ $s->payment_type }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($s->total_amount,2) }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($s->discount,2) }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($s->tax,2) }}</td>
            <td class="px-4 py-3 text-right font-semibold">{{ number_format($s->final_total,2) }}</td>
            <td class="px-4 py-3 text-slate-500">{{ $s->created_at->format('d M Y H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $sales->links() }}</div>
</x-admin-layout>
