<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
    <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-slate-950/50 md:hidden"></div>

    <aside data-sidebar class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-slate-950 text-slate-300 transition-transform duration-200 md:translate-x-0">
        <div class="flex h-18 items-center gap-3 border-b border-white/10 px-6">
            <span class="grid size-9 place-items-center rounded-xl bg-indigo-500 text-sm font-bold text-white">L</span>
            <span class="text-base font-semibold tracking-wide text-white">{{ config('app.name', 'Laravel') }}<span class="font-normal text-slate-400"> Admin</span></span>
        </div>

        <div class="px-5 pb-2 pt-7 text-[10px] font-bold uppercase tracking-[.18em] text-slate-500">Workspace</div>
        <nav class="space-y-1 px-3" aria-label="Main navigation">
            <a href="{{ route('dashboard') }}" @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white',
                'bg-indigo-500 text-white shadow-lg shadow-indigo-950/20 hover:bg-indigo-500' => request()->routeIs('dashboard'),
            ]) @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                Overview
            </a>
            <a href="{{ route('items.index') }}" @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white',
                'bg-indigo-500 text-white shadow-lg shadow-indigo-950/20 hover:bg-indigo-500' => request()->routeIs('items.*'),
            ]) @if (request()->routeIs('items.*')) aria-current="page" @endif>
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 12.2V21M8 5.3l8 4.6"/></svg>
                Master Barang
            </a>
            <a href="{{ route('qr-code.index') }}" @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white',
                'bg-indigo-500 text-white shadow-lg shadow-indigo-950/20 hover:bg-indigo-500' => request()->routeIs('qr-code.*'),
            ]) @if (request()->routeIs('qr-code.*')) aria-current="page" @endif>
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2M18 20h2"/></svg>
                Generator QR Code
            </a>
            <a href="#account" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.7-3.1 3.4-5 7-5s6.3 1.9 7 5"/></svg>
                Account profile
            </a>
            <a href="#security" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><path d="M12 14v3"/></svg>
                Security
            </a>
            <a href="#support" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition hover:bg-white/10 hover:text-white">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.6 9a2.5 2.5 0 1 1 4.2 1.8c-1.1 1-1.8 1.2-1.8 2.7M12 17.2v.1"/></svg>
                Help & support
            </a>
        </nav>

        <div class="mt-auto border-t border-white/10 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-white/5 p-3">
                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-indigo-400/20 text-sm font-semibold text-indigo-200">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </aside>

    <div class="min-h-screen md:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-7">
            <div class="flex items-center gap-3">
                <button type="button" data-sidebar-toggle class="grid size-10 place-items-center rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 md:hidden" aria-label="Open navigation">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <p class="text-xs font-medium text-slate-400">Workspace / <span class="text-slate-600">@yield('breadcrumb', 'Dashboard')</span></p>
                    <p class="text-sm font-semibold text-slate-800">@yield('title', 'Dashboard')</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden text-sm text-slate-500 sm:block">Signed in as <span class="font-medium text-slate-700">{{ auth()->user()->name }}</span></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Sign out</button>
                </form>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-7 lg:px-10">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">{{ session('status') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
