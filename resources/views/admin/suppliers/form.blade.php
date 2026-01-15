<x-admin-layout :title="$supplier->exists ? 'Edit Supplier' : 'Create Supplier'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">{{ $supplier->exists ? 'Edit Supplier' : 'Create Supplier' }}</h1>
    <p class="text-sm text-slate-500">Supplier: name, phone, address.</p>
  </div>

  <form method="POST"
        action="{{ $supplier->exists ? route('admin.suppliers.update',$supplier) : route('admin.suppliers.store') }}"
        class="rounded-2xl bg-white border p-5 max-w-2xl">
    @csrf
    @if($supplier->exists) @method('PUT') @endif

    <div class="space-y-4">
      <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name',$supplier->name) }}"
               class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Phone</label>
        <input name="phone" value="{{ old('phone',$supplier->phone) }}"
               class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Address</label>
        <input name="address" value="{{ old('address',$supplier->address) }}"
               class="w-full rounded-xl border px-3 py-2" />
      </div>
    </div>

    <div class="mt-5 flex gap-2">
      <button class="rounded-xl bg-slate-900 text-white px-5 py-2">Save</button>
      <a href="{{ route('admin.suppliers.index') }}" class="rounded-xl border px-5 py-2">Cancel</a>
    </div>
  </form>
</x-admin-layout>
