@php
    use Illuminate\Support\Facades\Cache;

    // Read each inline SVG once and cache it (in local dev, read fresh so edits show)
    $svg = fn (string $file) => app()->isLocal()
        ? file_get_contents(public_path('images/services/' . $file))
        : Cache::rememberForever('svc-svg-' . $file, fn () => file_get_contents(public_path('images/services/' . $file)));

    $groups = collect(config('zeyla.services'))->groupBy('category');
@endphp

{{-- Negative top margin: the section starts behind the hero's rounded bottom corners --}}
<section id="services" class="relative scroll-mt-24 bg-white pb-24 pt-24 lg:pb-32 lg:pt-32">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div data-services-head class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">Services</p>
                <h2 class="mt-5 font-display text-4xl font-semibold tracking-[-0.03em] text-ink sm:text-5xl">What we <span class="accent text-brand-red">do</span></h2>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                    Five services, one team. Use what you need now and add more as your organization grows.
                </p>
            </div>
            <a href="#contact" class="group inline-flex shrink-0 items-center gap-2 font-semibold text-ink transition-colors hover:text-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                Ask about a service
                <x-icon name="arrow-right" class="size-5 transition-transform duration-300 group-hover:translate-x-1" />
            </a>
        </div>

        <div class="mt-16 space-y-16">
            @foreach ($groups as $category => $services)
                <div>
                    <div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-4">
                        <h3 class="flex items-baseline gap-4 font-display text-xl font-semibold tracking-tight text-ink">
                            <span class="text-sm font-medium tabular-nums text-brand-teal-dark">{{ sprintf('%02d', $loop->iteration) }}</span>
                            {{ $category }}
                        </h3>
                        <span class="text-sm text-slate-500">{{ $services->count() }} services</span>
                    </div>

                    <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                        @foreach ($services as $service)
                            <li id="service-{{ $service['slug'] }}"
                                class="svc group relative flex scroll-mt-28 flex-col overflow-hidden rounded-3xl bg-white p-2 shadow-sm shadow-slate-900/[0.04] ring-1 ring-slate-900/[0.07] transition duration-500 hover:-translate-y-1 hover:shadow-2xl hover:shadow-navy/10 hover:ring-brand-teal/30 focus-within:ring-2 focus-within:ring-brand-teal">

                                <div class="overflow-hidden rounded-[1.25rem] bg-linear-to-b from-slate-50 to-slate-100/70" aria-hidden="true">
                                    <div class="svc-art">
                                        {{-- SVGs are inlined so their parts can animate. For a real photo, use a .jpg/.webp filename in config/zeyla.php --}}
                                        @if (str_ends_with($service['image'], '.svg'))
                                            {!! $svg($service['image']) !!}
                                        @else
                                            <img src="{{ asset('images/services/' . $service['image']) }}" alt="" width="480" height="320" loading="lazy" class="aspect-[3/2] w-full object-cover">
                                        @endif
                                    </div>
                                </div>

                                <div class="flex flex-1 flex-col px-5 pb-5 pt-6">
                                    <h4 class="font-display text-xl font-semibold tracking-tight text-ink">{{ $service['name'] }}</h4>
                                    <p class="mt-2 leading-relaxed text-slate-600">{{ $service['description'] }}</p>

                                    <p class="mt-4 flex items-start gap-2.5 text-[15px] font-medium leading-snug text-navy">
                                        <span class="mt-px grid size-5 shrink-0 place-items-center rounded-full bg-brand-teal/10 text-brand-teal-dark" aria-hidden="true">
                                            <x-icon name="check" class="size-3 stroke-[2.5]" />
                                        </span>
                                        {{ $service['outcome'] }}
                                    </p>

                                    {{-- Whole card is clickable through this one button, which opens the service modal --}}
                                    <button type="button" data-service-open="{{ $service['slug'] }}" aria-haspopup="dialog"
                                       class="mt-auto inline-flex cursor-pointer items-center gap-2 pt-6 text-left text-sm font-semibold text-brand-teal-dark after:absolute after:inset-0 after:content-[''] hover:text-navy focus:outline-none">
                                        <span>See about this service<span class="sr-only">: {{ $service['name'] }}</span></span>
                                        <x-icon name="arrow-right" class="size-4 transition-transform duration-300 group-hover:translate-x-1" />
                                    </button>
                                </div>

                                <span class="svc-spot pointer-events-none absolute inset-0" aria-hidden="true"></span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
    {{-- Service detail modal. Content for each service sits in an inert <template>; js/sections/services.js copies the chosen one into the dialog --}}
    <dialog id="service-modal" aria-labelledby="service-modal-title"
            class="svc-modal m-auto w-[calc(100%-1.5rem)] max-w-2xl overflow-hidden rounded-3xl bg-white p-0 text-left shadow-2xl shadow-navy/30 ring-1 ring-slate-900/10 backdrop:bg-navy-deep/60">
        <div class="relative">
            <button type="button" data-modal-close aria-label="Close"
                    class="absolute right-4 top-4 z-10 grid size-10 cursor-pointer place-items-center rounded-full bg-slate-100 text-ink transition-colors hover:bg-slate-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div data-modal-body class="max-h-[88vh] overflow-y-auto overscroll-contain"></div>
        </div>
    </dialog>

    @foreach (config('zeyla.services') as $service)
        <template id="svc-detail-{{ $service['slug'] }}">
            <div class="px-6 pb-8 pt-8 sm:px-10 sm:pb-10 sm:pt-10">
                <p class="eyebrow">{{ $service['category'] }}</p>
                <h3 id="service-modal-title" class="mt-4 pr-10 font-display text-3xl font-semibold tracking-[-0.03em] text-ink sm:text-4xl">{{ $service['name'] }}</h3>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">{{ $service['details']['overview'] }}</p>

                <h4 class="mt-8 text-xs font-semibold uppercase tracking-[0.16em] text-brand-teal-dark">What is included</h4>
                <ul class="mt-4 space-y-3">
                    @foreach ($service['details']['includes'] as $item)
                        <li class="flex items-start gap-3 leading-snug text-slate-700">
                            <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-brand-teal/10 text-brand-teal-dark" aria-hidden="true">
                                <x-icon name="check" class="size-3 stroke-[2.5]" />
                            </span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>

                <div class="mt-8 grid gap-4 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-900/[0.06] sm:grid-cols-2 sm:gap-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Best for</p>
                        <p class="mt-2 leading-snug text-ink">{{ $service['details']['best_for'] }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">The result</p>
                        <p class="mt-2 leading-snug text-ink">{{ $service['outcome'] }}</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#contact" data-modal-cta
                       class="group inline-flex items-center gap-3 rounded-full bg-ink py-1.5 pl-6 pr-1.5 font-semibold text-white transition-colors hover:bg-brand-teal-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-teal focus-visible:ring-offset-2">
                        Talk to us about this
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
        </template>
    @endforeach
</section>
