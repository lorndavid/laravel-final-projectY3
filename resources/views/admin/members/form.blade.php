<x-admin-layout :title="$customer->exists ? 'Edit Customer' : 'Create Customer'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">{{ $customer->exists ? 'Edit Customer' : 'Create Customer' }}</h1>
    <p class="text-sm text-slate-500">Customers can be attached to sales (optional). :contentReference[oaicite:18]{index=18}</p>
  </div>

  <form method="POST"
        action="{{ $customer->exists ? route('admin.members.update',$customer) : route('admin.members.store') }}"
        class="rounded-2xl bg-white border p-5 max-w-2xl">
    @csrf
    @if($customer->exists) @method('PUT') @endif

    <div class="space-y-4">
      <div>
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name',$customer->name) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm text-slate-600">Phone</label>
          <input name="phone" value="{{ old('phone',$customer->phone) }}" class="w-full rounded-xl border px-3 py-2" />
        </div>
        <div>
          <label class="text-sm text-slate-600">Email</label>
          <input name="email" value="{{ old('email',$customer->email) }}" class="w-full rounded-xl border px-3 py-2" />
        </div>
      </div>
      <div>
        <label class="text-sm text-slate-600">Address</label>
        <input name="address" value="{{ old('address',$customer->address) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>
    </div>

    <div class="mt-5 flex gap-2">
      <button class="rounded-xl bg-slate-900 text-white px-5 py-2">Save</button>
      <a href="{{ route('admin.members.index') }}" class="rounded-xl border px-5 py-2">Cancel</a>
    </div>
  </form>
</x-admin-layout>
