@php
  $items = [
    ['label'=>'Dashboard', 'href'=>route('admin.dashboard')],
    ['label'=>'POS', 'href'=>route('admin.pos.index')],
    ['label'=>'Products', 'href'=>route('admin.products.index')],
    ['label'=>'Categories', 'href'=>route('admin.categories.index')],
    ['label'=>'Promotions', 'href'=>route('admin.promotions.index')],
    ['label'=>'Suppliers', 'href'=>route('admin.suppliers.index')],
    ['label'=>'Members', 'href'=>route('admin.members.index')],
    ['label'=>'Employees', 'href'=>route('admin.employees.index')],
    ['label'=>'Positions', 'href'=>route('admin.positions.index')],
    ['label'=>'Attendance', 'href'=>route('admin.attendances.index')],
    ['label'=>'Sales Report', 'href'=>route('admin.reports.sales')],
    ['label'=>'Stock Report', 'href'=>route('admin.reports.stock')],
    ['label'=>'Transactions Report', 'href'=>route('admin.reports.transactions')],
  ];
@endphp

<div class="p-5">
  <div class="mb-6">
    <div class="text-lg font-semibold">Sale Management</div>
    <div class="text-sm text-slate-500">Admin Panel</div>
  </div>

  <nav class="space-y-1">
    @foreach($items as $it)
      <a href="{{ $it['href'] }}"
         class="block rounded-xl px-3 py-2 text-sm hover:bg-slate-100">
        {{ $it['label'] }}
      </a>
    @endforeach
  </nav>

  <div class="mt-8 rounded-xl border bg-slate-50 p-3 text-xs text-slate-600">
    Logged in as <span class="font-medium">{{ auth()->user()->name }}</span>
  </div>
</div>
