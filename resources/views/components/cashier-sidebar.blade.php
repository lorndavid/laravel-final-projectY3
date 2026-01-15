<div class="p-5">
  <div class="mb-6">
    <div class="text-lg font-semibold">POS</div>
    <div class="text-sm text-slate-500">Cashier Panel</div>
  </div>

  <nav class="space-y-1">
    <a href="{{ route('cashier.pos.index') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-slate-100">
      POS
    </a>
    <a href="{{ route('cashier.sales.index') }}" class="block rounded-xl px-3 py-2 text-sm hover:bg-slate-100">
      My Sales
    </a>
  </nav>

  <div class="mt-8 rounded-xl border bg-slate-50 p-3 text-xs text-slate-600">
    Cashier: <span class="font-medium">{{ auth()->user()->name }}</span>
  </div>
</div>
