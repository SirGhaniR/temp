<!DOCTYPE html> <html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — PPLG</title>
    @vite(['resources/css/app.css'])
  </head>
  <body class="min-h-screen bg-ink text-brand-soft antialiased">

    <input class="peer sr-only" id="admin-sidebar-toggle" type="checkbox">

    <div class="flex min-h-screen">

      <aside
        class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full border-r border-border/60 bg-ink transition-transform peer-checked:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="flex h-full flex-col">

          <div class="border-b border-border/60 px-5 py-5">
            <a class="flex items-center gap-3" href="{{ route('admin.index') }}">
              <img class="h-9 w-auto" src="{{ asset('images/logo.png') }}" alt="PPLG">
              <span class="text-sm font-medium text-white">Admin</span>
            </a>
          </div>

          <nav class="flex-1 overflow-y-auto p-3">
            @php
              $items = [
                  ['route' => 'admin.index', 'match' => 'admin.index', 'label' => 'Dashboard'],
                  ['route' => 'admin.stats.index', 'match' => 'admin.stats.*', 'label' => 'Stats'],
                  ['route' => 'admin.why-choose.index', 'match' => 'admin.why-choose.*', 'label' => 'Why Choose'],
                  ['route' => 'admin.curriculum.index', 'match' => 'admin.curriculum.*', 'label' => 'Curriculum Cards'],
                  [
                      'route' => 'admin.curriculum-table.index',
                      'match' => 'admin.curriculum-table.*',
                      'label' => 'Curriculum Table',
                  ],
                  ['route' => 'admin.timeline.index', 'match' => 'admin.timeline.*', 'label' => 'Timeline'],
                  ['route' => 'admin.partners.index', 'match' => 'admin.partners.*', 'label' => 'Partners'],
              ];
            @endphp

            <ul class="space-y-1">
              @foreach ($items as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <li>
                  <a class="block rounded-lg px-3 py-2 text-sm transition
                                          {{ $active ? 'bg-white/6 text-white' : 'text-muted hover:bg-white/3 hover:text-white' }}"
                    href="{{ route($item['route']) }}">
                    {{ $item['label'] }}
                  </a>
                </li>
              @endforeach
            </ul>
          </nav>

          <div class="border-t border-border/60 p-3">
            <a class="block rounded-lg px-3 py-2 text-xs text-muted transition hover:text-white"
              href="{{ route('home') }}">
              ← Back to site
            </a>
            <div class="mt-2 flex items-center justify-between px-3 text-[11px] text-muted">
              <span class="truncate">{{ auth()->user()->email }}</span>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="hover:text-white">Log out</button>
              </form>
            </div>
          </div>
        </div>
      </aside>

      <label class="fixed inset-0 z-30 hidden bg-black/50 peer-checked:block lg:hidden"
        for="admin-sidebar-toggle"></label>

      <div class="flex min-w-0 flex-1 flex-col">

        <header
          class="sticky top-0 z-20 flex items-center justify-between border-b border-border/60 bg-ink/80 px-4 py-3 backdrop-blur lg:hidden">
          <label class="text-white" for="admin-sidebar-toggle" aria-label="Toggle sidebar">
            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
              stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
          </label>
          <span class="text-sm font-medium text-white">Admin</span>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-xs text-muted hover:text-white">Log out</button>
          </form>
        </header>

        <main class="flex-1 px-4 py-8 sm:px-8">
          @if (session('status'))
            <div class="mb-6 rounded-lg border border-green-500/30 bg-green-500/10 px-4 py-2 text-sm text-green-300">
              {{ session('status') }}
            </div>
          @endif

          @yield('content')
        </main>
      </div>
    </div>

  </body>
</html>
