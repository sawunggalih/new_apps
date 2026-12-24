@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('content')
    @php($user = auth()->user())

    <section id="overview" class="scroll-mt-24">
        <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="mb-2 text-sm font-semibold text-indigo-600">Your workspace</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Welcome back, {{ $user->name }}</h1>
                <p class="mt-2 text-sm text-slate-500">Here is an overview of your account and workspace.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                <span class="size-1.5 rounded-full bg-emerald-500"></span>
                Account active
            </span>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Account status</p>
                        <p class="mt-3 text-2xl font-bold text-slate-900">Active</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Your account is ready to use.</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Member since</p>
                        <p class="mt-3 text-2xl font-bold text-slate-900">{{ $user->created_at?->format('M d, Y') ?? 'Today' }}</p>
                    </div>
                    <span class="grid size-11 place-items-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M7.5 3v4M16.5 3v4M3.5 10h17"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">The date your account was created.</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                <div class="flex items-start justify-between">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-500">Email address</p>
                        <p class="mt-3 truncate text-lg font-bold text-slate-900">{{ $user->email }}</p>
                    </div>
                    <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-xs text-slate-400">Used to sign in and recover your account.</p>
            </article>
        </div>
    </section>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_1fr]">
        <section id="account" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Account profile</h2>
                    <p class="mt-1 text-sm text-slate-500">Your personal account information.</p>
                </div>
                <span class="grid size-11 place-items-center rounded-full bg-indigo-100 font-semibold text-indigo-700">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            </div>

            <dl class="mt-6 divide-y divide-slate-100">
                <div class="grid gap-1 py-4 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Full name</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ $user->name }}</dd>
                </div>
                <div class="grid gap-1 py-4 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Email address</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ $user->email }}</dd>
                </div>
                <div class="grid gap-1 py-4 sm:grid-cols-[150px_1fr] sm:gap-4">
                    <dt class="text-sm text-slate-500">Member since</dt>
                    <dd class="text-sm font-semibold text-slate-800">{{ $user->created_at?->format('F j, Y') ?? 'Today' }}</dd>
                </div>
            </dl>
        </section>

        <div class="space-y-6">
            <section id="security" class="scroll-mt-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="grid size-10 place-items-center rounded-xl bg-violet-50 text-violet-600">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><path d="M12 14v3"/></svg>
                </span>
                <h2 class="mt-4 text-base font-bold text-slate-900">Account security</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Use a unique password and sign out when you finish using a shared device.</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-5">
                    @csrf
                    <button type="submit" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">Sign out securely <span aria-hidden="true">→</span></button>
                </form>
            </section>

            <section id="support" class="scroll-mt-24 rounded-2xl border border-indigo-100 bg-indigo-50 p-6">
                <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Need help?</p>
                <h2 class="mt-2 text-base font-bold text-slate-900">We are here for you</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">If you have questions about your account, contact your workspace administrator.</p>
            </section>
        </div>
    </div>
@endsection
