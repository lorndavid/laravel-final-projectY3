<x-admin-layout :title="$position->exists ? 'Edit Position' : 'Create Position'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">{{ $position->exists ? 'Edit Position' : 'Create Position' }}</h1>
    <p class="text-sm text-slate-500">Position has name + base salary. </p>
  </div>

  <form method="POST"
        action="{{ $position->exists ? route('admin.positions.update',$position) : route('admin.positions.store') }}"
        class="rounded-2xl bg-white border p-5 max-w-2xl">
    @csrf
    @if($position->exists) @method('PUT') @endif

    <div class="space-y-4">
      <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name',$position->name) }}"
               class="w-full rounded-xl border px-3 py-2" placeholder="e.g. Cashier" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Base Salary</label>
        <input type="number" step="0.01" min="0"
               name="base_salary" value="{{ old('base_salary',$position->base_salary ?? 0) }}"
               class="w-full rounded-xl border px-3 py-2" placeholder="e.g. 300.00" />
      </div>
    </div>

    <div class="mt-5 flex gap-2">
      <button class="rounded-xl bg-slate-900 text-white px-5 py-2">Save</button>
      <a href="{{ route('admin.positions.index') }}" class="rounded-xl border px-5 py-2">Cancel</a>
    </div>
  </form>
</x-admin-layout>
