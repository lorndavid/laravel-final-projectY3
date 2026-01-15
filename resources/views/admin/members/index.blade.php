<x-admin-layout :title="'Members / Customers'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Members / Customers</h1>
      <p class="text-sm text-slate-500">Manage customers used in sales (optional).</p>
    </div>
    <a href="{{ route('admin.members.create') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Add</a>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Name</th>
          <th class="px-4 py-3 text-left">Phone</th>
          <th class="px-4 py-3 text-left">Email</th>
          <th class="px-4 py-3 text-left">Address</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($customers as $c)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $c->name }}</td>
            <td class="px-4 py-3">{{ $c->phone ?? '-' }}</td>
            <td class="px-4 py-3">{{ $c->email ?? '-' }}</td>
            <td class="px-4 py-3">{{ $c->address ?? '-' }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a class="text-sm hover:underline" href="{{ route('admin.members.edit',$c) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.members.destroy',$c) }}">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline" onclick="return confirm('Delete customer?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $customers->links() }}</div>
</x-admin-layout>
