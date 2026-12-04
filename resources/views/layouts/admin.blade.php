@php
    $site = config('zeyla');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#153E75">

    <title>@yield('title', 'Dashboard') | {{ $site['name'] }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300..700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">

    {{-- Only the stylesheet: the dashboard does not need the public site's animations --}}
    @vite(['resources/css/app.css'])
</head>
<body class="bg-cloud font-sans text-slate-700 antialiased">

@auth
    @php
        $unread = \App\Models\Contact::whereNull('read_at')->count();
        $addis = now('Africa/Addis_Ababa');
        $greeting = $addis->hour < 12 ? 'Good morning' : ($addis->hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = \Illuminate\Support\Str::of(auth()->user()->name)->before(' ');
        $navItem = 'flex items-center gap-3 rounded-xl px-3.5 py-3 text-[15px] font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal-light';
    @endphp

    {{-- Mobile top bar --}}
    <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 lg:hidden">
        <a href="{{ route('dashboard') }}" aria-label="{{ $site['name'] }} dashboard"><x-logo tone="light" /></a>
        <button type="button" id="sidebar-toggle" aria-controls="sidebar" aria-expanded="false" aria-label="Open menu"
                class="grid size-11 place-items-center rounded-full text-ink transition-colors hover:bg-slate-900/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
            <x-admin.icon name="menu" class="size-6" />
        </button>
    </header>

    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-navy-deep/60 backdrop-blur-sm lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" aria-label="Dashboard"
           class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-navy-deep text-slate-300 transition-transform duration-300 lg:translate-x-0">
        <div class="flex items-center justify-between px-5 pb-2 pt-6">
            <a href="{{ route('dashboard') }}" class="rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal-light" aria-label="{{ $site['name'] }} dashboard">
                <x-logo />
            </a>
            <button type="button" id="sidebar-close" aria-label="Close menu"
                    class="grid size-10 place-items-center rounded-full text-slate-300 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal-light lg:hidden">
                <x-admin.icon name="close" class="size-5" />
            </button>
        </div>

        <p class="mt-8 px-6 text-xs font-medium uppercase tracking-[0.16em] text-slate-500">Dashboard</p>

        <nav class="mt-3 flex-1 space-y-1 px-3" aria-label="Dashboard menu">
            <a href="{{ route('dashboard') }}"
               @if (request()->routeIs('dashboard', 'dashboard.messages.*')) aria-current="page" @endif
               class="{{ $navItem }} {{ request()->routeIs('dashboard', 'dashboard.messages.*') ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                <x-admin.icon name="inbox" />
                <span class="flex-1">Messages</span>
                @if ($unread > 0)
                    <span class="grid min-w-6 place-items-center rounded-full bg-brand-teal px-2 py-0.5 text-xs font-semibold text-white">{{ $unread }}</span>
                @endif
            </a>

            <a href="{{ route('dashboard.projects.index') }}"
               @if (request()->routeIs('dashboard.projects.*')) aria-current="page" @endif
               class="{{ $navItem }} {{ request()->routeIs('dashboard.projects.*') ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                <x-admin.icon name="projects" />
                <span class="flex-1">Projects</span>
            </a>

            <a href="{{ route('dashboard.admins.index') }}"
               @if (request()->routeIs('dashboard.admins.*')) aria-current="page" @endif
               class="{{ $navItem }} {{ request()->routeIs('dashboard.admins.*') ? 'bg-white/10 text-white' : 'hover:bg-white/5 hover:text-white' }}">
                <x-admin.icon name="users" />
                <span class="flex-1">Admins</span>
            </a>

            <a href="{{ url('/') }}" target="_blank" rel="noopener"
               class="{{ $navItem }} hover:bg-white/5 hover:text-white">
                <x-admin.icon name="external" />
                <span class="flex-1">View website</span>
            </a>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3 px-2 pb-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-full bg-brand-teal text-sm font-semibold text-white" aria-hidden="true">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="{{ $navItem }} w-full cursor-pointer hover:bg-white/5 hover:text-white">
                    <x-admin.icon name="logout" />
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-72">
        {{-- Top navbar (desktop). On phones the bar above, with the menu button, takes its place --}}
        <header class="sticky top-0 z-30 hidden h-20 items-center justify-between border-b border-slate-200/80 bg-white/80 px-8 backdrop-blur-xl lg:flex">
            <div class="min-w-0">
                <p class="truncate font-display text-lg font-semibold tracking-[-0.02em] text-ink">{{ $greeting }}, {{ $firstName }}</p>
                <p class="text-sm text-slate-500">{{ $addis->format('l, F j, Y') }}</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('dashboard', ['filter' => 'unread']) }}"
                   class="relative grid size-11 place-items-center rounded-full text-slate-600 transition-colors hover:bg-slate-900/5 hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal"
                   aria-label="{{ $unread > 0 ? $unread.' unread '.\Illuminate\Support\Str::plural('message', $unread) : 'No unread messages' }}">
                    <x-admin.icon name="bell" class="size-6" />
                    @if ($unread > 0)
                        <span class="absolute right-1 top-1 grid min-w-5 place-items-center rounded-full bg-brand-red px-1.5 text-[11px] font-semibold leading-5 text-white ring-2 ring-white">{{ $unread > 99 ? '99+' : $unread }}</span>
                    @endif
                </a>

                <a href="{{ url('/') }}" target="_blank" rel="noopener"
                   class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-ink transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal xl:inline-flex">
                    <x-admin.icon name="external" class="size-4" />
                    View website
                </a>

                <span class="mx-2 h-8 w-px bg-slate-200" aria-hidden="true"></span>

                {{-- Account menu --}}
                <details id="user-menu" class="group relative">
                    <summary class="flex cursor-pointer list-none items-center gap-3 rounded-full py-1.5 pl-1.5 pr-3 transition-colors hover:bg-slate-900/5 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal [&::-webkit-details-marker]:hidden">
                        <span class="grid size-10 place-items-center rounded-full bg-brand-teal text-sm font-semibold text-white" aria-hidden="true">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden text-left leading-tight md:block">
                            <span class="block text-sm font-semibold text-ink">{{ auth()->user()->name }}</span>
                            <span class="block text-xs text-slate-500">Administrator</span>
                        </span>
                        <x-admin.icon name="chevron-down" class="size-4 text-slate-500 transition-transform group-open:rotate-180" />
                    </summary>

                    <div class="absolute right-0 top-full z-40 mt-2 w-64 rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl shadow-slate-900/10">
                        <div class="px-3 pb-3 pt-2">
                            <p class="truncate text-sm font-semibold text-ink">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                        </div>
                        <a href="{{ route('dashboard.admins.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-ink">
                            <x-admin.icon name="users" class="size-5" /> Admins
                        </a>
                        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-ink">
                            <x-admin.icon name="external" class="size-5" /> View website
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-slate-100 pt-1">
                            @csrf
                            <button type="submit" class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                                <x-admin.icon name="logout" class="size-5" /> Sign out
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </header>

        <main id="main" class="mx-auto max-w-5xl px-4 py-8 sm:px-8 lg:py-12">
            @foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-red-200 bg-red-50 text-red-800'] as $type => $classes)
                @if (session($type))
                    <div role="{{ $type === 'error' ? 'alert' : 'status' }}" class="mb-6 rounded-2xl border px-5 py-4 text-sm font-medium {{ $classes }}">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach

            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            var toggle = document.getElementById('sidebar-toggle');

            function setOpen(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                overlay.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            toggle.addEventListener('click', function () { setOpen(true); });
            document.getElementById('sidebar-close').addEventListener('click', function () { setOpen(false); });
            overlay.addEventListener('click', function () { setOpen(false); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });

            // Account menu in the top navbar: close on outside click or Esc
            var menu = document.getElementById('user-menu');
            if (menu) {
                document.addEventListener('click', function (e) { if (menu.open && !menu.contains(e.target)) menu.open = false; });
                document.addEventListener('keydown', function (e) { if (e.key === 'Escape') menu.open = false; });
            }
        })();
    </script>
@else
    {{-- Not signed in (the login page): no sidebar --}}
    <main id="main">
        @yield('content')
    </main>
@endauth

</body>
</html>
