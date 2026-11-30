@extends('layouts.admin')

@section('title', 'Sign in')

@section('content')
    <div class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-4 py-12">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(40rem_28rem_at_15%_10%,rgba(37,99,235,0.14),transparent_65%),radial-gradient(34rem_26rem_at_90%_95%,rgba(215,38,61,0.10),transparent_65%)]" aria-hidden="true"></div>

        <div class="w-full max-w-md">
            <div class="mb-8 flex justify-center">
                <a href="{{ url('/') }}" class="rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal" aria-label="{{ config('zeyla.name') }} home">
                    <x-logo tone="light" />
                </a>
            </div>

            <div class="rounded-3xl bg-white p-8 shadow-xl shadow-slate-900/5 ring-1 ring-slate-900/5 sm:p-10">
                <h1 class="font-display text-3xl font-semibold tracking-[-0.03em] text-ink">Sign in</h1>
                <p class="mt-2 text-slate-600">Dashboard access for the {{ config('zeyla.name') }} team.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-ink">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               class="mt-2 block w-full rounded-xl border bg-white px-4 py-3 text-ink shadow-sm transition focus:border-brand-teal focus:outline-none focus:ring-4 focus:ring-brand-teal/15 @error('email') border-red-400 @else border-slate-300 @enderror">
                        @error('email')
                            <p id="email-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-ink">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                               class="mt-2 block w-full rounded-xl border bg-white px-4 py-3 text-ink shadow-sm transition focus:border-brand-teal focus:outline-none focus:ring-4 focus:ring-brand-teal/15 @error('password') border-red-400 @else border-slate-300 @enderror">
                        @error('password')
                            <p id="password-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-brand-teal focus:ring-brand-teal">
                        Keep me signed in
                    </label>

                    <button type="submit"
                            class="w-full cursor-pointer rounded-full bg-ink px-6 py-3.5 text-base font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
                        Sign in
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                <a href="{{ url('/') }}" class="font-medium text-brand-teal-dark hover:text-ink">&larr; Back to website</a>
            </p>
        </div>
    </div>
@endsection
