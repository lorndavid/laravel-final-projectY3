<x-admin-layout :title="$product->exists ? 'Edit Product' : 'Create Product'">
  <div class="mb-4">
    <h1 class="text-2xl font-semibold">{{ $product->exists ? 'Edit Product' : 'Create Product' }}</h1>
    <p class="text-sm text-slate-500">Barcode must be unique.</p>
  </div>

  <form
    method="POST"
    enctype="multipart/form-data"
    action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}"
    class="rounded-2xl bg-white border p-5 max-w-3xl"
  >
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="text-sm text-slate-600">Category</label>
        <select name="category_id" class="w-full rounded-xl border px-3 py-2">
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id',$product->category_id)==$c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-600">Supplier</label>
        <select name="supplier_id" class="w-full rounded-xl border px-3 py-2">
          @foreach($suppliers as $s)
            <option value="{{ $s->id }}" @selected(old('supplier_id',$product->supplier_id)==$s->id)>{{ $s->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Name</label>
        <input name="name" value="{{ old('name',$product->name) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Barcode</label>
        <input name="barcode" value="{{ old('barcode',$product->barcode) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Qty</label>
        <input type="number" min="0" name="qty" value="{{ old('qty',$product->qty ?? 0) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Cost Price</label>
        <input type="number" step="0.01" min="0" name="cost_price" value="{{ old('cost_price',$product->cost_price) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div>
        <label class="text-sm text-slate-600">Sale Price</label>
        <input type="number" step="0.01" min="0" name="sale_price" value="{{ old('sale_price',$product->sale_price) }}" class="w-full rounded-xl border px-3 py-2" />
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-600">Image</label>
        <input type="file" name="image" class="w-full rounded-xl border px-3 py-2" />
        @if($product->image)
          <p class="text-xs text-slate-500 mt-2">Current: {{ $product->image }}</p>
        @endif
      </div>
    </div>

    <div class="mt-5 flex gap-2">
      <button class="rounded-xl bg-slate-900 text-white px-5 py-2">Save</button>
      <a href="{{ route('admin.products.index') }}" class="rounded-xl border px-5 py-2">Cancel</a>
    </div>
  </form>
</x-admin-layout>
