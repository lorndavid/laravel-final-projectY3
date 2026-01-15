<x-admin-layout :title="'Categories'">
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">Categories</h1>
      <p class="text-sm text-slate-500">Manage product categories (id, name). :contentReference[oaicite:15]{index=15}</p>
    </div>

    <a href="{{ route('admin.categories.create') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">Add</a>
  </div>

  <div class="rounded-2xl bg-white border overflow-hidden">
    <table class="w-full text-sm">
      <thead class="text-slate-500 bg-slate-50">
        <tr>
          <th class="px-4 py-3 text-left">ID</th>
          <th class="px-4 py-3 text-left">Name</th>
          <th class="px-4 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($categories as $c)
          <tr class="border-t">
            <td class="px-4 py-3">{{ $c->id }}</td>
            <td class="px-4 py-3 font-medium">{{ $c->name }}</td>
            <td class="px-4 py-3 text-right space-x-2">
              <a class="text-sm hover:underline" href="{{ route('admin.categories.edit', $c) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.categories.destroy', $c) }}">
                @csrf @method('DELETE')
                <button class="text-sm text-red-600 hover:underline"
                        onclick="return confirm('Delete this category?')">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $categories->links() }}</div>
</x-admin-layout>
