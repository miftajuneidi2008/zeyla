@php
    use App\Models\Project;
    use Illuminate\Support\Str;

    $projects = Project::query()->latest()->latest('id')->get();
@endphp

{{-- Shown only once at least one project has been added from the dashboard --}}
@if ($projects->isNotEmpty())
    <section id="projects" class="relative scroll-mt-24 bg-slate-50 py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div>
                <p class="eyebrow">Projects</p>
                <h2 class="mt-5 font-display text-4xl font-semibold tracking-[-0.03em] text-ink sm:text-5xl">Our <span class="accent text-brand-red">projects</span></h2>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                    A look at some of the systems we have designed, built and delivered.
                </p>
            </div>

            <ul class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                @foreach ($projects as $project)
                    <li class="group relative flex flex-col overflow-hidden rounded-3xl bg-white p-2 shadow-sm shadow-slate-900/[0.04] ring-1 ring-slate-900/[0.07] transition duration-500 hover:-translate-y-1 hover:shadow-2xl hover:shadow-navy/10 hover:ring-brand-teal/30 focus-within:ring-2 focus-within:ring-brand-teal">
                        <div class="overflow-hidden rounded-[1.25rem] bg-slate-100">
                            <img src="{{ $project->imageUrl() }}" alt="" width="480" height="320" loading="lazy"
                                 class="aspect-[3/2] w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>

                        <div class="flex flex-1 flex-col px-5 pb-5 pt-6">
                            <h3 class="font-display text-xl font-semibold tracking-tight text-ink">{{ $project->title }}</h3>
                            <p class="mt-2 leading-relaxed text-slate-600">{{ Str::limit($project->description, 140) }}</p>

                            {{-- Whole card is clickable through this one button, which opens the project modal --}}
                            <button type="button" data-project-open="{{ $project->id }}" aria-haspopup="dialog"
                                    class="mt-auto inline-flex cursor-pointer items-center gap-2 pt-6 text-left text-sm font-semibold text-brand-teal-dark after:absolute after:inset-0 after:content-[''] hover:text-navy focus:outline-none">
                                <span>Read more<span class="sr-only">: {{ $project->title }}</span></span>
                                <x-icon name="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-1" />
                            </button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Project detail modal. Content for each project sits in an inert <template>; js/sections/projects.js copies the chosen one into the dialog. Reuses the .svc-modal fade from services.css --}}
        <dialog id="project-modal" aria-labelledby="project-modal-title"
                class="svc-modal m-auto w-[calc(100%-1.5rem)] max-w-2xl overflow-hidden rounded-3xl bg-white p-0 text-left shadow-2xl shadow-navy/30 ring-1 ring-slate-900/10 backdrop:bg-navy-deep/60">
            <div class="relative">
                <button type="button" data-modal-close aria-label="Close"
                        class="absolute right-4 top-4 z-10 grid size-10 cursor-pointer place-items-center rounded-full bg-white/90 text-ink shadow-sm transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
                <div data-modal-body class="max-h-[88vh] overflow-y-auto overscroll-contain"></div>
            </div>
        </dialog>

        @foreach ($projects as $project)
            <template id="project-detail-{{ $project->id }}">
                <div>
                    <img src="{{ $project->imageUrl() }}" alt="" class="aspect-[3/2] w-full object-cover">
                    <div class="px-6 pb-8 pt-8 sm:px-10 sm:pb-10 sm:pt-10">
                        <p class="eyebrow">Project</p>
                        <h3 id="project-modal-title" class="mt-4 font-display text-3xl font-semibold tracking-[-0.03em] text-ink sm:text-4xl">{{ $project->title }}</h3>
                        <p class="mt-4 whitespace-pre-line text-lg leading-relaxed text-slate-600">{{ $project->description }}</p>

                        <div class="mt-8 flex flex-wrap items-center gap-3">
                            <a href="#contact" data-modal-cta
                               class="group inline-flex items-center gap-3 rounded-full bg-ink py-1.5 pl-6 pr-1.5 font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
                                Talk to us about a similar project
                                <span class="grid size-10 place-items-center rounded-full bg-white text-ink" aria-hidden="true">
                                    <x-icon name="arrow-up-right" class="size-5 transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                                </span>
                            </a>
                            <button type="button" data-modal-close
                                    class="cursor-pointer rounded-full border border-slate-300 px-6 py-3 font-semibold text-ink transition hover:border-ink/40 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        @endforeach
    </section>
@endif
