<x-admin-layout :title="'Transactions Report'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Transactions Report</h1>
      <p class="text-sm text-slate-500">Stock movements: in / out / sale / return / broken. :contentReference[oaicite:22]{index=22}</p>
    </div>

    <form class="flex flex-wrap items-center gap-2">
      <select name="type" class="rounded-xl border px-3 py-2 text-sm">
        <option value="">All types</option>
        @foreach(['in','out','sale','return','broken'] as $t)
          <option value="{{ $t }}" @selected(request('type')===$t)>{{ $t }}</option>
        @endforeach
      </select>
      <input type="date" name="from" value="{{ request('from') }}" class="rounded-xl border px-3 py-2 text-sm">
      <input type="date" name="to" value="{{ request('to') }}" class="rounded-xl border px-3 py-2 text-sm">
      <button class="rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">Apply</button>
    </form>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Date</th>
          <th class="px-4 py-3 text-left">Type</th>
          <th class="px-4 py-3 text-left">Product</th>
          <th class="px-4 py-3 text-right">Qty</th>
          <th class="px-4 py-3 text-left">User</th>
          <th class="px-4 py-3 text-left">Supplier</th>
        </tr>
      </thead>
      <tbody>
        @foreach($tx as $t)
          <tr class="border-t">
            <td class="px-4 py-3">{{ $t->date }}</td>
            <td class="px-4 py-3 font-medium">{{ $t->type }}</td>
            <td class="px-4 py-3">{{ $t->product->name ?? '-' }}</td>
            <td class="px-4 py-3 text-right">{{ $t->qty }}</td>
            <td class="px-4 py-3">{{ $t->user->name ?? '-' }}</td>
            <td class="px-4 py-3">{{ $t->supplier->name ?? '-' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $tx->links() }}</div>
</x-admin-layout>
