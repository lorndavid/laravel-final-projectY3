<header class="sticky top-0 z-10 bg-white/80 backdrop-blur border-b">
  <div class="px-4 lg:px-8 py-3 flex items-center gap-3">
    <div class="lg:hidden font-semibold">POS</div>

    <div class="flex-1 text-sm text-slate-600">
      Ready to sell ✨
    </div>

    <a href="{{ route('cashier.pos.index') }}"
       class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm">
      New Sale
    </a>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="rounded-xl border px-4 py-2 text-sm hover:bg-slate-50">
        Logout
      </button>
    </form>
  </div>
</header>
