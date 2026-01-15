<x-admin-layout :title="'Employees'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Employees</h1>
      <p class="text-sm text-slate-500">Manage employees (position, phone, email, start date). </p>
    </div>
    <a href="{{ route('admin.employees.create') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Add</a>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">Employee</th>
          <th class="px-4 py-3 text-left">Position</th>
          <th class="px-4 py-3 text-left">Phone</th>
          <th class="px-4 py-3 text-left">Email</th>
          <th class="px-4 py-3 text-left">Start Date</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($employees as $e)
          <tr class="border-t">
            <td class="px-4 py-3 font-medium">{{ $e->name }}</td>
            <td class="px-4 py-3">{{ $e->position->name ?? '-' }}</td>
            <td class="px-4 py-3">{{ $e->phone ?? '-' }}</td>
            <td class="px-4 py-3">{{ $e->email ?? '-' }}</td>
            <td class="px-4 py-3">{{ $e->start_date ?? '-' }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a class="text-sm hover:underline" href="{{ route('admin.employees.edit',$e) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.employees.destroy',$e) }}">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline"
                        onclick="return confirm('Delete employee?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $employees->links() }}</div>
</x-admin-layout>
