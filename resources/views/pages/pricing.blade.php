<x-app-layout title="Pricing Plans | Worth Market Research">
    <x-page-hero
        title="Our Pricing"
        breadcrumb="Pricing"
        subtitle="Transparent INR subscription plans across Equity, Derivatives, MCX, and WMR Special research packs."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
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
                <p class="text-xs text-slate-500">*Weekly plans are applicable only for new clients (5 trading days).</p>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($plans as $plan)
                    <div
                        data-filter-category="{{ $plan['category'] }}"
                        class="flex flex-col justify-between overflow-hidden rounded-2xl rounded-br-[3rem] border border-slate-200 bg-white shadow-xs transition hover:border-[#1E3A8A]/40 hover:shadow-md"
                    >
                        <div>
                            <div class="bg-[#0A192F] px-6 py-4 text-white">
                                <span class="text-[10px] font-bold tracking-wider text-blue-300 uppercase">{{ $plan['category'] }}</span>
                                <h2 class="mt-1 font-heading text-base font-bold">{{ $plan['title'] }}</h2>
                            </div>
                            <dl class="divide-y divide-slate-100 px-6 py-2 text-sm">
                                <div class="flex items-center justify-between py-3.5">
                                    <dt class="text-xs font-medium text-slate-600">Weekly* (5 Days)</dt>
                                    <dd class="font-mono font-bold text-[#0A192F]">{{ $plan['weekly'] }}</dd>
                                </div>
                                <div class="flex items-center justify-between py-3.5">
                                    <dt class="text-xs font-medium text-slate-600">Monthly</dt>
                                    <dd class="font-mono font-bold text-[#0A192F]">{{ $plan['monthly'] }}</dd>
                                </div>
                                <div class="flex items-center justify-between py-3.5">
                                    <dt class="text-xs font-medium text-slate-600">Quarterly</dt>
                                    <dd class="font-mono text-base font-extrabold text-[#1E3A8A]">{{ $plan['quarterly'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="border-t border-slate-100 bg-slate-50 px-6 py-4 flex items-center justify-between gap-3">
                            <a href="{{ route('payment') }}" class="flex-1 rounded-xl bg-[#0A192F] px-4 py-2.5 text-center text-xs font-bold text-white hover:bg-[#1E3A8A] transition">
                                Pay via UPI / QR
                            </a>
                            <a href="{{ route('contact') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-[#0A192F] hover:bg-slate-100 transition">
                                Enquire
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
