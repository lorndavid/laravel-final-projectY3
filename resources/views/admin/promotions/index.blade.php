<x-admin-layout :title="'Promotions'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Promotions</h1>
      <p class="text-sm text-slate-500">Attach discount rules to products.</p>
    </div>
    <a href="{{ route('admin.promotions.create') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Add</a>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Product</th>
          <th class="px-4 py-3 text-left">Type</th>
          <th class="px-4 py-3 text-right">Value</th>
          <th class="px-4 py-3 text-left">Range</th>
          <th class="px-4 py-3 text-left">Active</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($promotions as $p)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $p->product->name ?? '-' }}</td>
            <td class="px-4 py-3">{{ $p->type }}</td>
            <td class="px-4 py-3 text-right">{{ $p->value }}</td>
            <td class="px-4 py-3">{{ $p->start_date }} → {{ $p->end_date }}</td>
            <td class="px-4 py-3">
              <span class="text-xs rounded-full border px-2 py-1 {{ $p->is_active ? '' : 'text-slate-500' }}">
                {{ $p->is_active ? 'Yes' : 'No' }}
              </span>
            </td>
            <td class="px-4 py-3 text-right space-x-2">
              <a class="text-sm hover:underline" href="{{ route('admin.promotions.edit',$p) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.promotions.destroy',$p) }}">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline" onclick="return confirm('Delete promotion?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $promotions->links() }}</div>
</x-admin-layout>
