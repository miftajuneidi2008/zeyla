@props(['action', 'project' => null, 'submit' => 'Save'])

@php
    $field = 'mt-2 block w-full rounded-xl border bg-white px-4 py-3 text-ink shadow-sm transition focus:border-brand-teal focus:outline-none focus:ring-4 focus:ring-brand-teal/15';
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @if ($project)
        @method('PUT')
    @endif

    <div>
        <label for="title" class="block text-sm font-medium text-ink">Project title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $project?->title) }}" required maxlength="150" autocomplete="off"
               class="{{ $field }} @error('title') border-red-400 @else border-slate-300 @enderror">
        @error('title')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-ink">Image</label>
        @if ($project)
            <img src="{{ $project->imageUrl() }}" alt="" class="mt-2 aspect-[3/2] w-full max-w-xs rounded-2xl object-cover ring-1 ring-slate-900/10">
        @endif
        <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp" @required(! $project)
               class="{{ $field }} @error('image') border-red-400 @else border-slate-300 @enderror file:mr-4 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand-teal/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-teal-dark">
        @error('image')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @else
            <p class="mt-2 text-xs text-slate-500">
                JPG, PNG or WebP, up to 4 MB.@if ($project) Leave empty to keep the current image.@endif
            </p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-ink">Description</label>
        <textarea id="description" name="description" rows="7" required maxlength="5000"
                  class="{{ $field }} @error('description') border-red-400 @else border-slate-300 @enderror">{{ old('description', $project?->description) }}</textarea>
        @error('description')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @else
            <p class="mt-2 text-xs text-slate-500">Visitors see the first lines on the card and the full text after clicking Read more.</p>
        @enderror
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit"
                class="inline-flex cursor-pointer items-center rounded-full bg-ink px-7 py-3.5 font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
            {{ $submit }}
        </button>
        @if ($project)
            <a href="{{ route('dashboard.projects.index') }}"
               class="rounded-full border border-slate-300 bg-white px-6 py-3 font-semibold text-ink transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                Cancel
            </a>
        @endif
    </div>
</form>
