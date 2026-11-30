@extends('layouts.admin')

@section('title', 'Message from '.$contact->name)

@section('content')
    @php
        $field = 'mt-2 block w-full rounded-xl border bg-white px-4 py-3 text-ink shadow-sm transition focus:border-brand-teal focus:outline-none focus:ring-4 focus:ring-brand-teal/15';
    @endphp

    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-teal-dark hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
        <x-admin.icon name="arrow-left" class="size-4" />
        All messages
    </a>

    {{-- The message --}}
    <article class="mt-6 rounded-3xl bg-white p-6 ring-1 ring-slate-900/5 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex items-center gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-full bg-brand-teal/10 text-base font-semibold text-brand-teal-dark" aria-hidden="true">
                    {{ strtoupper(mb_substr($contact->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <h1 class="truncate font-display text-2xl font-semibold tracking-[-0.02em] text-ink">{{ $contact->name }}</h1>
                    <p class="truncate text-slate-600">
                        <a href="mailto:{{ $contact->email }}" class="hover:text-brand-teal-dark">{{ $contact->email }}</a>
                        @if ($contact->organization)
                            <span class="text-slate-400"> &middot; </span>{{ $contact->organization }}
                        @endif
                    </p>
                </div>
            </div>
            <time datetime="{{ $contact->created_at->toIso8601String() }}" class="text-sm text-slate-500">
                {{ $contact->created_at->format('M j, Y \a\t g:i A') }}
            </time>
        </div>

        <div class="mt-6 whitespace-pre-line rounded-2xl bg-slate-50 p-5 leading-relaxed text-slate-700 ring-1 ring-slate-900/5">{{ $contact->message }}</div>
    </article>

    {{-- Replies already sent --}}
    @if ($contact->replies->isNotEmpty())
        <section class="mt-8" aria-labelledby="sent-heading">
            <h2 id="sent-heading" class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Replies sent</h2>
            <ul class="mt-4 space-y-3">
                @foreach ($contact->replies as $reply)
                    <li class="rounded-2xl bg-white p-5 ring-1 ring-slate-900/5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-semibold text-ink">{{ $reply->subject }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $reply->user?->name ?? 'Admin' }} &middot; {{ $reply->created_at->format('M j, Y \a\t g:i A') }}
                            </p>
                        </div>
                        <p class="mt-3 whitespace-pre-line leading-relaxed text-slate-600">{{ $reply->body }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Reply form --}}
    <section class="mt-8 rounded-3xl bg-white p-6 ring-1 ring-slate-900/5 sm:p-8" aria-labelledby="reply-heading">
        <h2 id="reply-heading" class="font-display text-xl font-semibold tracking-[-0.02em] text-ink">Reply by email</h2>
        <p class="mt-1 text-sm text-slate-500">Sent to {{ $contact->email }}. If they answer, the reply goes to {{ config('zeyla.email') }}.</p>

        <form method="POST" action="{{ route('dashboard.messages.reply', $contact) }}" class="mt-6 space-y-5">
            @csrf

            <div>
                <label for="subject" class="block text-sm font-medium text-ink">Subject</label>
                <input type="text" id="subject" name="subject" required maxlength="150"
                       value="{{ old('subject', 'Re: Your message to '.config('zeyla.name')) }}"
                       class="{{ $field }} @error('subject') border-red-400 @else border-slate-300 @enderror">
                @error('subject')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-ink">Your reply</label>
                <textarea id="body" name="body" rows="8" required maxlength="5000"
                          class="{{ $field }} resize-y @error('body') border-red-400 @else border-slate-300 @enderror">{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="group inline-flex cursor-pointer items-center gap-3 rounded-full bg-ink py-1.5 pl-6 pr-1.5 font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
                Send reply
                <span class="grid size-10 place-items-center rounded-full bg-white text-ink" aria-hidden="true">
                    <x-admin.icon name="send" class="size-5" />
                </span>
            </button>
        </form>
    </section>

    {{-- Delete --}}
    <form method="POST" action="{{ route('dashboard.messages.destroy', $contact) }}" class="mt-8 text-right"
          onsubmit="return confirm('Delete this message and its replies? This cannot be undone.');">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
            <x-admin.icon name="trash" class="size-4" />
            Delete message
        </button>
    </form>
@endsection
