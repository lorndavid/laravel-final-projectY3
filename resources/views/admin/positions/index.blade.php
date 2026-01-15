<x-admin-layout :title="'Positions'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Positions</h1>
      <p class="text-sm text-slate-500">Manage positions (name, base salary). </p>
    </div>
    <a href="{{ route('admin.positions.create') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Add</a>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Name</th>
          <th class="px-4 py-3 text-right">Base Salary</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($positions as $p)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $p->name }}</td>
            <td class="px-4 py-3 text-right">{{ number_format($p->base_salary, 2) }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a class="text-sm hover:underline" href="{{ route('admin.positions.edit',$p) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.positions.destroy',$p) }}">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline"
                        onclick="return confirm('Delete position?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $positions->links() }}</div>
</x-admin-layout>
