@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    <div>
        <p class="eyebrow">Dashboard</p>
        <h1 class="mt-4 font-display text-3xl font-semibold tracking-[-0.03em] text-ink sm:text-4xl">Messages</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Everything people send from the contact section of the website. Open a message to read it and reply by email.</p>
    </div>

    {{-- Numbers --}}
    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        @foreach ([['Total messages', $stats['total']], ['Unread', $stats['unread']], ['Replied', $stats['replied']]] as [$label, $value])
            <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-900/5">
                <dt class="text-sm text-slate-500">{{ $label }}</dt>
                <dd class="mt-1 font-display text-3xl font-semibold tracking-tight text-ink">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    {{-- Search --}}
    <form method="GET" action="{{ route('dashboard') }}" role="search" class="mt-8 flex flex-col gap-3 sm:flex-row">
        @if ($filter !== 'all')
            <input type="hidden" name="filter" value="{{ $filter }}">
        @endif

        <div class="relative flex-1">
            <label for="q" class="sr-only">Search messages</label>
            <x-admin.icon name="search" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-slate-400" />
            <input type="search" id="q" name="q" value="{{ $search }}" maxlength="100" autocomplete="off"
                   placeholder="Search by name, email, organization or message"
                   class="block w-full rounded-full border border-slate-300 bg-white py-3 pl-12 pr-5 text-ink shadow-sm transition placeholder:text-slate-400 focus:border-brand-teal focus:outline-none focus:ring-4 focus:ring-brand-teal/15">
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="cursor-pointer rounded-full bg-ink px-7 py-3 font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
                Search
            </button>
            @if ($search !== '')
                <a href="{{ route('dashboard', $filter === 'all' ? [] : ['filter' => $filter]) }}"
                   class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-ink transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                    Clear
                </a>
            @endif
        </div>
    </form>

    @if ($search !== '')
        <p class="mt-4 text-sm text-slate-600" role="status">
            {{ $messages->total() }} {{ \Illuminate\Support\Str::plural('result', $messages->total()) }} for
            <span class="font-semibold text-ink">&ldquo;{{ $search }}&rdquo;</span>
        </p>
    @endif

    {{-- Filters --}}
    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Filter messages">
        @foreach (['all' => 'All', 'unread' => 'Unread', 'replied' => 'Replied'] as $key => $label)
            <a href="{{ route('dashboard', array_filter(['filter' => $key === 'all' ? null : $key, 'q' => $search])) }}"
               @if ($filter === $key) aria-current="page" @endif
               class="rounded-full px-4 py-2 text-sm font-medium transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal {{ $filter === $key ? 'bg-ink text-white' : 'bg-white text-slate-600 ring-1 ring-slate-900/10 hover:text-ink' }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>

    {{-- Inbox --}}
    <ul class="mt-6 space-y-3">
        @forelse ($messages as $item)
            <li>
                <a href="{{ route('dashboard.messages.show', $item) }}"
                   class="flex items-start gap-4 rounded-2xl bg-white p-5 ring-1 ring-slate-900/5 transition hover:ring-brand-teal/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-teal/10 text-sm font-semibold text-brand-teal-dark" aria-hidden="true">
                        {{ strtoupper(mb_substr($item->name, 0, 1)) }}
                    </span>

                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="truncate text-ink {{ $item->read_at ? 'font-medium' : 'font-bold' }}">{{ $item->name }}</p>
                            @if ($item->organization)
                                <p class="truncate text-sm text-slate-500">{{ $item->organization }}</p>
                            @endif
                            @unless ($item->read_at)
                                <span class="rounded-full bg-brand-teal px-2.5 py-0.5 text-xs font-semibold text-white">New</span>
                            @endunless
                            @if ($item->replies_count > 0)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">Replied</span>
                            @endif
                        </div>
                        <p class="mt-1 truncate text-sm text-slate-500">{{ $item->email }}</p>
                        <p class="mt-2 line-clamp-2 leading-relaxed text-slate-600">{{ $item->message }}</p>
                    </div>

                    <time datetime="{{ $item->created_at->toIso8601String() }}" class="shrink-0 pt-1 text-xs text-slate-500">
                        {{ $item->created_at->diffForHumans() }}
                    </time>
                </a>
            </li>
        @empty
            <li class="rounded-2xl bg-white p-10 text-center ring-1 ring-slate-900/5">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-slate-100 text-slate-500">
                    <x-admin.icon name="inbox" class="size-6" />
                </span>
                <p class="mt-4 font-semibold text-ink">
                    @if ($search !== '')
                        No messages match &ldquo;{{ $search }}&rdquo;
                    @else
                        {{ $filter === 'all' ? 'No messages yet' : 'No '.$filter.' messages' }}
                    @endif
                </p>
                <p class="mt-1 text-slate-500">
                    @if ($search !== '')
                        Try a different word, or clear the search.
                    @else
                        {{ $filter === 'all' ? 'Messages sent from the contact section will appear here.' : 'Try another filter.' }}
                    @endif
                </p>
            </li>
        @endforelse
    </ul>

    <div class="mt-8">
        {{ $messages->links('admin.pagination') }}
    </div>
@endsection
