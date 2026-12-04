@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
    <div>
        <p class="eyebrow">Dashboard</p>
        <h1 class="mt-4 font-display text-3xl font-semibold tracking-[-0.03em] text-ink sm:text-4xl">Projects</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Projects we have delivered. They appear in the &ldquo;Our projects&rdquo; section of the website as soon as you add them.</p>
    </div>

    {{-- Current projects --}}
    <ul class="mt-8 space-y-3">
        @forelse ($projects as $project)
            <li class="flex flex-col gap-4 rounded-2xl bg-white p-4 ring-1 ring-slate-900/5 sm:flex-row sm:items-center">
                <img src="{{ $project->imageUrl() }}" alt="" loading="lazy"
                     class="aspect-[3/2] w-full shrink-0 rounded-xl bg-slate-100 object-cover sm:w-40">

                <div class="min-w-0 flex-1">
                    <p class="truncate font-semibold text-ink">{{ $project->title }}</p>
                    <p class="mt-1 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $project->description }}</p>
                </div>

                <div class="flex shrink-0 items-center gap-1">
                    <a href="{{ route('dashboard.projects.edit', $project) }}"
                       class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-brand-teal-dark transition-colors hover:bg-brand-teal/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('dashboard.projects.destroy', $project) }}"
                          onsubmit="return confirm('Delete &quot;{{ e($project->title) }}&quot;? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex cursor-pointer items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400">
                            <x-admin.icon name="trash" class="size-4" />
                            Delete
                        </button>
                    </form>
                </div>
            </li>
        @empty
            <li class="rounded-2xl bg-white p-10 text-center ring-1 ring-slate-900/5">
                <span class="mx-auto grid size-12 place-items-center rounded-full bg-slate-100 text-slate-500">
                    <x-admin.icon name="projects" class="size-6" />
                </span>
                <p class="mt-4 font-semibold text-ink">No projects yet</p>
                <p class="mt-1 text-slate-500">Add your first project below and it will show on the website.</p>
            </li>
        @endforelse
    </ul>

    {{-- Add a project --}}
    <section class="mt-10 rounded-3xl bg-white p-6 ring-1 ring-slate-900/5 sm:p-8" aria-labelledby="add-heading">
        <h2 id="add-heading" class="font-display text-xl font-semibold tracking-[-0.02em] text-ink">Add a project</h2>
        <p class="mt-1 text-sm text-slate-500">A title, an image and a description are all you need.</p>

        <div class="mt-6">
            <x-admin.projects-form :action="route('dashboard.projects.store')" submit="Add project" />
        </div>
    </section>
@endsection
