@extends('layouts.admin')

@section('title', 'Edit project')

@section('content')
    <a href="{{ route('dashboard.projects.index') }}"
       class="inline-flex items-center gap-2 rounded-full text-sm font-medium text-slate-600 transition-colors hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
        <x-admin.icon name="arrow-left" class="size-4" />
        All projects
    </a>

    <h1 class="mt-4 font-display text-3xl font-semibold tracking-[-0.03em] text-ink sm:text-4xl">Edit project</h1>

    <section class="mt-8 rounded-3xl bg-white p-6 ring-1 ring-slate-900/5 sm:p-8">
        <x-admin.projects-form :action="route('dashboard.projects.update', $project)" :project="$project" submit="Save changes" />
    </section>
@endsection
