@extends('layouts.admin')

@section('title', 'Admins')

@section('content')
    @php
        $field = 'mt-2 block w-full rounded-xl border bg-white px-4 py-3 text-ink shadow-sm transition focus:border-brand-teal focus:outline-none focus:ring-4 focus:ring-brand-teal/15';
    @endphp

    <div>
        <p class="eyebrow">Dashboard</p>
        <h1 class="mt-4 font-display text-3xl font-semibold tracking-[-0.03em] text-ink sm:text-4xl">Admins</h1>
        <p class="mt-3 max-w-2xl text-slate-600">People who can sign in to this dashboard and answer messages. Only signed-in admins can add new ones.</p>
    </div>

    {{-- Current admins --}}
    <ul class="mt-8 space-y-3">
        @foreach ($admins as $admin)
            <li class="flex items-center gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-900/5">
                <span class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-teal/10 text-sm font-semibold text-brand-teal-dark" aria-hidden="true">
                    {{ strtoupper(mb_substr($admin->name, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-ink">
                        {{ $admin->name }}
                        @if ($admin->is(auth()->user()))
                            <span class="ml-2 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">You</span>
                        @endif
                    </p>
                    <p class="truncate text-sm text-slate-500">{{ $admin->email }}</p>
                </div>

                @unless ($admin->is(auth()->user()))
                    <form method="POST" action="{{ route('dashboard.admins.destroy', $admin) }}"
                          onsubmit="return confirm('Remove {{ e($admin->name) }} from the dashboard?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                            <x-admin.icon name="trash" class="size-4" />
                            Remove
                        </button>
                    </form>
                @endunless
            </li>
        @endforeach
    </ul>

    {{-- Register a new admin --}}
    <section class="mt-10 rounded-3xl bg-white p-6 ring-1 ring-slate-900/5 sm:p-8" aria-labelledby="add-heading">
        <h2 id="add-heading" class="font-display text-xl font-semibold tracking-[-0.02em] text-ink">Register a new admin</h2>
        <p class="mt-1 text-sm text-slate-500">Share the password with them privately. They can sign in at /login right away.</p>

        <form method="POST" action="{{ route('dashboard.admins.store') }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-ink">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="off"
                       class="{{ $field }} @error('name') border-red-400 @else border-slate-300 @enderror">
                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-ink">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="off"
                       class="{{ $field }} @error('email') border-red-400 @else border-slate-300 @enderror">
                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-medium text-ink">Password</label>
                    <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                           class="{{ $field }} @error('password') border-red-400 @else border-slate-300 @enderror">
                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @else
                        <p class="mt-2 text-xs text-slate-500">At least 8 characters.</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-ink">Confirm password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password"
                           class="{{ $field }} border-slate-300">
                </div>
            </div>

            <button type="submit"
                    class="inline-flex cursor-pointer items-center rounded-full bg-ink px-7 py-3.5 font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
                Register admin
            </button>
        </form>
    </section>
@endsection
