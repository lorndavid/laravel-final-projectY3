<x-admin-layout :title="$promotion->exists ? 'Edit Promotion' : 'Create Promotion'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">{{ $promotion->exists ? 'Edit Promotion' : 'Create Promotion' }}</h1>
    <p class="text-sm text-slate-500">Promotions show inside POS product cards. :contentReference[oaicite:11]{index=11}</p>
  </div>

  <form method="POST"
        action="{{ $promotion->exists ? route('admin.promotions.update',$promotion) : route('admin.promotions.store') }}"
        class="rounded-2xl bg-white border p-5 max-w-2xl">
    @csrf
    @if($promotion->exists) @method('PUT') @endif

    <div class="space-y-4">
      <div>
        <label class="text-sm text-slate-600">Product</label>
        <select name="product_id" class="w-full rounded-xl border px-3 py-2">
          @foreach($products as $pr)
            <option value="{{ $pr->id }}" @selected(old('product_id',$promotion->product_id)==$pr->id)>
              {{ $pr->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm text-slate-600">Type</label>
          <select name="type" class="w-full rounded-xl border px-3 py-2">
            <option value="percent" @selected(old('type',$promotion->type)=='percent')>percent</option>
            <option value="fixed" @selected(old('type',$promotion->type)=='fixed')>fixed</option>
          </select>
        </div>
        <div>
          <label class="text-sm text-slate-600">Value</label>
          <input name="value" type="number" step="0.01" min="0"
                 value="{{ old('value',$promotion->value) }}"
                 class="w-full rounded-xl border px-3 py-2" />
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="text-sm text-slate-600">Start date</label>
          <input name="start_date" type="date"
                 value="{{ old('start_date',$promotion->start_date) }}"
                 class="w-full rounded-xl border px-3 py-2" />
        </div>
        <div>
          <label class="text-sm text-slate-600">End date</label>
          <input name="end_date" type="date"
                 value="{{ old('end_date',$promotion->end_date) }}"
                 class="w-full rounded-xl border px-3 py-2" />
        </div>
      </div>

      <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active',$promotion->is_active))>
        Active
      </label>
    </div>

    <div class="mt-5 flex gap-2">
      <button class="rounded-xl bg-slate-900 text-white px-5 py-2">Save</button>
      <a href="{{ route('admin.promotions.index') }}" class="rounded-xl border px-5 py-2">Cancel</a>
    </div>
  </form>
</x-admin-layout>
