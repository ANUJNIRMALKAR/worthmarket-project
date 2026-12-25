<x-app-layout title="Services | Worth Market Research">
    <x-page-hero
        title="Research Services"
        breadcrumb="Services"
        subtitle="Explore all 14 SEBI-compliant research packs across MCX, Derivatives, Equity, and WMR Special segments."
    />

    <section class="bg-[#F4FAF6] py-14 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Filter Toolbar --}}
            <div class="flex flex-col gap-4 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <p class="text-[11px] font-bold tracking-widest text-[#1E3A8A] uppercase">Research Segments</p>
                    <h2 class="mt-0.5 font-heading text-lg font-extrabold text-[#0A192F]">
                        {{ count($services) }} SEBI-Compliant Advisory Packs
                    </h2>
                </div>

                {{-- Category Filter Tabs --}}
                <div class="flex flex-wrap gap-1.5 rounded-xl bg-slate-100/80 p-1">
                    @foreach($categories as $cat)
                        <button
                            type="button"
                            data-filter-btn="{{ $cat }}"
                            class="rounded-lg px-4 py-2 text-xs font-bold transition {{ $cat === 'All' ? 'bg-[#0A192F] text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-100' }}"
                        >
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>

            @php
                $categoryThemes = [
                    'MCX' => [
                        'bar' => 'from-amber-500 to-orange-500',
                        'badge' => 'border-amber-200 bg-amber-50 text-amber-800',
                        'iconBg' => 'bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />',
                    ],
                    'Equity' => [
                        'bar' => 'from-[#0A192F] to-[#1E3A8A]',
                        'badge' => 'border-blue-200 bg-blue-50 text-[#1E3A8A]',
                        'iconBg' => 'bg-blue-50 text-[#1E3A8A] group-hover:bg-[#0A192F] group-hover:text-white',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />',
                    ],
                    'Derivative' => [
                        'bar' => 'from-[#1E3A8A] to-[#2563EB]',
                        'badge' => 'border-indigo-200 bg-indigo-50 text-indigo-800',
                        'iconBg' => 'bg-indigo-50 text-indigo-700 group-hover:bg-[#1E3A8A] group-hover:text-white',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />',
                    ],
                    'WMR' => [
                        'bar' => 'from-emerald-600 to-teal-500',
                        'badge' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
                        'iconBg' => 'bg-emerald-50 text-emerald-700 group-hover:bg-emerald-600 group-hover:text-white',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />',
                    ],
                ];
            @endphp

            {{-- 14 Service Cards Grid --}}
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $svc)
                    @php
                        $theme = $categoryThemes[$svc['category']] ?? $categoryThemes['Equity'];
                        $previewFeatures = array_slice($svc['features'] ?? [], 0, 2);
                    @endphp
                    <article
                        data-filter-category="{{ $svc['category'] }}"
                        class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-6 shadow-xs transition-all duration-300 hover:-translate-y-1 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/5"
                    >
                        {{-- Top segment accent bar --}}
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $theme['bar'] }} opacity-85 transition-opacity group-hover:opacity-100"></div>

                        <div>
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl transition-colors duration-300 {{ $theme['iconBg'] }}">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            {!! $theme['icon'] !!}
                                        </svg>
                                    </div>
                                    <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold tracking-wider uppercase {{ $theme['badge'] }}">
                                        {{ $svc['category'] }}
                                    </span>
                                </div>
                                <span class="rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-semibold text-slate-500">
                                    Pack #{{ $svc['id'] }}
                                </span>
                            </div>

                            <h3 class="mt-4 font-heading text-lg font-extrabold tracking-tight text-[#0A192F] transition-colors group-hover:text-[#1E3A8A]">
                                {{ $svc['title'] }}
                            </h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-[13px]">
                                {{ $svc['short_desc'] }}
                            </p>

                            @if(count($previewFeatures) > 0)
                                <ul class="mt-4 space-y-2 rounded-xl border border-slate-100 bg-[#F4FAF6] p-3.5">
                                    @foreach($previewFeatures as $feat)
                                        <li class="flex items-start gap-2 text-[11px] leading-snug text-slate-600">
                                            <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            <span class="line-clamp-2">{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                            <a href="{{ route('service.details', $svc['id']) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1E3A8A] transition hover:text-[#2563EB]">
                                <span>Read Details</span>
                                <span class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                            </a>
                            <a href="{{ route('pricing') }}" class="rounded-xl bg-[#0A192F] px-3.5 py-2 text-[11px] font-semibold text-white shadow-2xs transition hover:bg-[#1E3A8A]">
                                View Pricing
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
