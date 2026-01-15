<x-admin-layout :title="'Dashboard'">
  <div class="mb-6">
    <h1 class="text-2xl font-semibold">Dashboard</h1>
    <p class="text-slate-500 text-sm">Overview: sales, stock, attendance.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
    @include('components.stat-card', ['label'=>'Today Sales', 'value'=>$kpi['today_sales'] ?? '$0'])
    @include('components.stat-card', ['label'=>'Orders Today', 'value'=>$kpi['orders_today'] ?? '0'])
    @include('components.stat-card', ['label'=>'Low Stock', 'value'=>$kpi['low_stock'] ?? '0'])
    @include('components.stat-card', ['label'=>'Attendance Today', 'value'=>$kpi['attendance_today'] ?? '0'])
  </div>

  <div class="mt-6 grid grid-cols-1 xl:grid-cols-2 gap-4">
    <div class="rounded-2xl bg-white border p-5">
      <div class="flex items-center justify-between mb-3">
        <div class="font-semibold">Recent Sales</div>
        <a class="text-sm text-slate-600 hover:underline" href="{{ route('admin.reports.sales') }}">View report</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="text-slate-500">
            <tr class="border-b">
              <th class="py-2 text-left">Invoice</th>
              <th class="py-2 text-left">Payment</th>
              <th class="py-2 text-right">Final</th>
              <th class="py-2 text-left">Time</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentSales ?? [] as $s)
              <tr class="border-b last:border-0">
                <td class="py-2 font-medium">{{ $s->invoice_number }}</td>
                <td class="py-2">{{ $s->payment_type }}</td>
                <td class="py-2 text-right">{{ number_format($s->final_total,2) }}</td>
                <td class="py-2 text-slate-500">{{ $s->created_at->format('d M H:i') }}</td>
              </tr>
            @empty
              <tr><td class="py-6 text-slate-500" colspan="4">No sales yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="rounded-2xl bg-white border p-5">
      <div class="flex items-center justify-between mb-3">
        <div class="font-semibold">Low Stock</div>
        <a class="text-sm text-slate-600 hover:underline" href="{{ route('admin.reports.stock') }}">Stock report</a>
      </div>
      <div class="space-y-2">
        @forelse($lowStockProducts ?? [] as $p)
          <div class="flex items-center justify-between rounded-xl border px-3 py-2">
            <div>
              <div class="font-medium">{{ $p->name }}</div>
              <div class="text-xs text-slate-500">Barcode: {{ $p->barcode }}</div>
            </div>
            <div class="text-sm font-semibold">{{ $p->qty }}</div>
          </div>
        @empty
          <div class="text-slate-500 text-sm">No low stock items 🎉</div>
        @endforelse
      </div>
    </div>
  </div>
</x-admin-layout>
