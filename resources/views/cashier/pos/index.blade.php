<x-cashier-layout :title="'POS'">
  @include('admin.pos._pos-ui') {{-- optional: if you extract shared UI --}}
  <div class="flex items-end justify-between mb-4">
    <div>
      <h1 class="text-2xl font-semibold">POS</h1>
      <p class="text-sm text-slate-500">Search, add to cart, checkout fast.</p>
    </div>
  </div>

  <div x-data="pos()" class="grid grid-cols-1 xl:grid-cols-12 gap-4">
    {{-- Left: product list --}}
    <div class="xl:col-span-8 rounded-2xl bg-white border p-4">
      <div class="flex flex-col md:flex-row gap-3 md:items-center md:justify-between mb-4">
        <input x-model="q" @input.debounce.250="filter()"
               class="w-full md:max-w-md rounded-xl border px-4 py-2 text-sm"
               placeholder="Search name or barcode…" />

        <select x-model="category" @change="filter()"
                class="w-full md:w-56 rounded-xl border px-3 py-2 text-sm">
          <option value="">All categories</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
        @foreach($products as $p)
          <button
            type="button"
            @click="add({ id: {{ $p->id }}, name: @js($p->name), price: {{ $p->sale_price }}, barcode: @js($p->barcode), promo: @js($p->active_promo_label ?? null) })"
            class="text-left rounded-2xl border hover:shadow-sm p-3">
            <div class="aspect-square rounded-xl bg-slate-100 mb-2 overflow-hidden">
              @if($p->image)
                <img src="{{ $p->image }}" class="h-full w-full object-cover" />
              @endif
            </div>

            <div class="font-medium leading-tight">{{ $p->name }}</div>
            <div class="text-xs text-slate-500">Barcode: {{ $p->barcode }}</div>

            <div class="mt-2 flex items-center justify-between">
              <div class="font-semibold">{{ number_format($p->sale_price,2) }}</div>
              @if(!empty($p->active_promo_label))
                <span class="text-xs rounded-full border px-2 py-1">{{ $p->active_promo_label }}</span>
              @endif
            </div>
          </button>
        @endforeach
      </div>
    </div>

    {{-- Right: cart --}}
    <div class="xl:col-span-4 rounded-2xl bg-white border p-4">
      <div class="flex items-center justify-between mb-3">
        <div class="font-semibold">Cart</div>
        <button type="button" @click="clear()" class="text-sm text-slate-600 hover:underline">Clear</button>
      </div>

      <template x-if="items.length === 0">
        <div class="text-sm text-slate-500 py-8 text-center border rounded-xl">No items yet</div>
      </template>

      <div class="space-y-2 max-h-[46vh] overflow-auto pr-1">
        <template x-for="it in items" :key="it.id">
          <div class="rounded-xl border p-3">
            <div class="flex items-start justify-between gap-2">
              <div>
                <div class="font-medium" x-text="it.name"></div>
                <div class="text-xs text-slate-500" x-text="it.barcode"></div>
                <template x-if="it.promo">
                  <div class="mt-1 text-xs inline-flex rounded-full border px-2 py-0.5" x-text="it.promo"></div>
                </template>
              </div>
              <button @click="remove(it.id)" class="text-xs text-slate-500 hover:underline">Remove</button>
            </div>

            <div class="mt-2 flex items-center justify-between">
              <div class="text-sm font-semibold" x-text="money(it.price)"></div>
              <div class="flex items-center gap-2">
                <button @click="dec(it.id)" class="w-8 h-8 rounded-lg border">-</button>
                <div class="w-8 text-center" x-text="it.qty"></div>
                <button @click="inc(it.id)" class="w-8 h-8 rounded-lg border">+</button>
              </div>
            </div>
          </div>
        </template>
      </div>

      <div class="mt-4 space-y-2 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span x-text="money(subtotal())"></span></div>

        <div class="flex justify-between items-center">
          <span class="text-slate-500">Discount</span>
          <input x-model.number="discount" type="number" min="0"
                 class="w-28 rounded-lg border px-2 py-1 text-right" />
        </div>

        <div class="flex justify-between items-center">
          <span class="text-slate-500">Tax</span>
          <input x-model.number="tax" type="number" min="0"
                 class="w-28 rounded-lg border px-2 py-1 text-right" />
        </div>

        <div class="border-t pt-3 flex justify-between text-base font-semibold">
          <span>Total</span>
          <span x-text="money(finalTotal())"></span>
        </div>
      </div>

      <div class="mt-4">
        <div class="text-sm text-slate-500 mb-2">Payment Type</div>
        <div class="grid grid-cols-3 gap-2">
          <button @click="payment='Cash'" :class="btnPay('Cash')" class="rounded-xl border py-2 text-sm">Cash</button>
          <button @click="payment='QR'"   :class="btnPay('QR')" class="rounded-xl border py-2 text-sm">QR</button>
          <button @click="payment='Card'" :class="btnPay('Card')" class="rounded-xl border py-2 text-sm">Card</button>
        </div>
      </div>

      <form method="POST" action="{{ route('admin.pos.checkout') }}" class="mt-4">
        @csrf
        <input type="hidden" name="items_json" :value="JSON.stringify(items)">
        <input type="hidden" name="discount" :value="discount">
        <input type="hidden" name="tax" :value="tax">
        <input type="hidden" name="payment_type" :value="payment">

        <button type="submit"
                :disabled="items.length===0"
                class="w-full rounded-xl bg-slate-900 text-white py-3 font-medium disabled:opacity-40">
          Complete Sale
        </button>

        <p class="mt-2 text-xs text-slate-500">
          Sale will create <b>sales</b> + <b>sale_details</b> (invoice, totals, payment type). :contentReference[oaicite:9]{index=9}
        </p>
      </form>
    </div>
  </div>

  <script>
    function pos(){
      return {
        q: '', category: '',
        items: [],
        discount: 0, tax: 0,
        payment: 'Cash',

        money(v){ return (Number(v)||0).toFixed(2); },

        add(p){
          const ex = this.items.find(x => x.id === p.id);
          if(ex){ ex.qty++; return; }
          this.items.push({ ...p, qty: 1 });
        },
        remove(id){ this.items = this.items.filter(x=>x.id!==id); },
        clear(){ this.items = []; this.discount = 0; this.tax = 0; this.payment='Cash'; },
        inc(id){ const it=this.items.find(x=>x.id===id); if(it) it.qty++; },
        dec(id){ const it=this.items.find(x=>x.id===id); if(!it) return; it.qty--; if(it.qty<=0) this.remove(id); },

        subtotal(){ return this.items.reduce((s,x)=>s + x.qty * x.price, 0); },
        finalTotal(){ return Math.max(0, this.subtotal() - (Number(this.discount)||0) + (Number(this.tax)||0)); },

        btnPay(v){
          return this.payment===v ? 'bg-slate-900 text-white border-slate-900' : 'hover:bg-slate-50';
        },
        filter(){
          // optional: you can switch to server-side filters later (recommended for real project)
        }
      }
    }
  </script>
</x-cashier-layout>
