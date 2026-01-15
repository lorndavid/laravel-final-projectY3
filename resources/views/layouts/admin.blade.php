<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $title ?? 'Admin' }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900">
  <div class="min-h-screen flex">
    {{-- Sidebar --}}
    <aside class="w-64 hidden lg:block bg-white border-r">
      @include('components.sidebar')
    </aside>

    <div class="flex-1">
      {{-- Topbar --}}
      @include('components.topbar')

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
