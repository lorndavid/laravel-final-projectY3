<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $title ?? 'Cashier' }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">
  <div class="min-h-screen flex">
    <aside class="w-64 hidden lg:block bg-white border-r">
      @include('components.cashier-sidebar')
    </aside>

    <div class="flex-1">
      @include('components.topbar-cashier')

      <main class="p-4 lg:p-8">
        @if (session('success'))
          <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
            {{ session('success') }}
          </div>
        @endif

        {{ $slot }}
      </main>
    </div>
  </div>
</body>
</html>
