<x-app-layout title="Services | Worth Market Research">
    <x-page-hero
        title="Research Services"
        breadcrumb="Services"
        subtitle="Explore all 14 SEBI-compliant research packs across MCX, Derivatives, Equity, and WMR Special segments."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Category Filter Tabs --}}
            <div class="flex flex-wrap gap-2">
                @foreach($categories as $cat)
                    <button
                        type="button"
                        data-filter-btn="{{ $cat }}"
                        class="rounded-xl border border-slate-200 px-5 py-2.5 text-xs font-bold transition {{ $cat === 'All' ? 'bg-[#0A192F] text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-100' }}"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            {{-- 14 Service Cards Grid --}}
            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $svc)
                    <div
                        data-filter-category="{{ $svc['category'] }}"
                        class="flex flex-col justify-between rounded-2xl rounded-br-[3rem] border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-[#1E3A8A]/40 hover:shadow-md"
                    >
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="rounded-lg bg-[#0A192F]/5 px-2.5 py-1 text-[11px] font-bold text-[#1E3A8A] uppercase">
                                    {{ $svc['category'] }}
                                </span>
                                <span class="font-mono text-[11px] text-slate-400">Pack #{{ $svc['id'] }}</span>
                            </div>
                            <h2 class="mt-4 font-heading text-lg font-bold text-[#0A192F]">{{ $svc['title'] }}</h2>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $svc['short_desc'] }}</p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                            <a href="{{ route('service.details', $svc['id']) }}" class="text-xs font-bold text-[#1E3A8A] hover:underline">
                                Read More →
                            </a>
                            <a href="{{ route('pricing') }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-[11px] font-semibold text-[#0A192F] hover:bg-[#0A192F] hover:text-white transition">
                                View Pricing
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
