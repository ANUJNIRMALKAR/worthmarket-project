<x-app-layout>
    {{-- Hero Banner: Centered Welcome Title over Full-Bleed Background --}}
    <section class="relative flex min-h-[420px] items-center justify-center overflow-hidden border-b border-slate-200 py-20 sm:min-h-[480px] sm:py-24">
        <img
            src="{{ asset('images/heroes/home-hero.jpg') }}"
            alt="Worth Market Research"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
        />
        <div class="pointer-events-none absolute inset-0 bg-[#042F24]/60"></div>

        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <h1 class="font-heading text-3xl font-extrabold tracking-tight text-white uppercase drop-shadow-sm sm:text-5xl">
                Welcome To Worth Market Research
            </h1>
            <p class="mt-4 text-sm font-semibold tracking-[0.2em] text-emerald-300 uppercase drop-shadow-xs sm:text-base">
                SEBI Registered Research Analyst
            </p>
        </div>
    </section>

    {{-- Dribbble-Style Endless Carousel (3-Card Center-Scaled Step-and-Dwell Loop) --}}
    <section class="border-y border-emerald-200/70 bg-[#ECF7F1] py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="mx-auto flex max-w-2xl items-center justify-center gap-4">
                    <div class="h-px flex-1 bg-emerald-200/90"></div>
                    <h2 class="font-heading text-2xl font-extrabold text-[#064E3B] sm:text-3xl">
                        Choose Your Research Segment
                    </h2>
                    <div class="h-px flex-1 bg-emerald-200/90"></div>
                </div>
                <p class="mt-2 text-sm text-slate-600">
                    Explore our 14 SEBI-compliant advisory packs across MCX, Equity, Futures &amp; Options
                </p>
            </div>

            <div id="wmr-endless-carousel" data-services='@json($services)'></div>

            <div class="mt-2 text-center">
                <a href="{{ route('services') }}" class="text-xs font-bold text-[#047857] hover:underline">
                    View All 14 Research Packs →
                </a>
            </div>
        </div>
    </section>

    {{-- Bottom 2-Card Split: Mandatory Client Onboarding + Client Testimonials with Verified Rating --}}
    <section class="border-t border-emerald-200/70 bg-[#F4FAF6] py-14 sm:py-16">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left: SEBI Compliance Onboarding Card --}}
            <div class="flex flex-col justify-between gap-6 rounded-2xl border border-emerald-200/80 bg-white p-6 shadow-xs sm:flex-row sm:items-center lg:col-span-6">
                <div class="flex items-start gap-4 sm:max-w-xs">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-[#047857] shadow-2xs">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold tracking-wider text-[#047857] uppercase">SEBI Compliance</span>
                        <h3 class="mt-0.5 font-heading text-lg font-extrabold text-[#064E3B]">
                            Mandatory Client Onboarding
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            We never offer guaranteed returns or profit sharing. Complete your KYC and Risk Profile before subscribing.
                        </p>
                    </div>
                </div>

                <div class="hidden h-24 w-px bg-emerald-200/80 sm:block"></div>

                <ul class="space-y-2.5 text-xs font-semibold text-[#064E3B] shrink-0">
                    <li><a href="{{ route('mitc') }}" class="flex items-center gap-2 hover:text-[#047857]"><span class="text-[#059669]">✓</span> Complete MITC &amp; KYC</a></li>
                    <li><a href="{{ route('risk.profile') }}" class="flex items-center gap-2 hover:text-[#047857]"><span class="text-[#059669]">✓</span> Take Risk Profile Quiz</a></li>
                    <li><a href="{{ route('service.agreement') }}" class="flex items-center gap-2 hover:text-[#047857]"><span class="text-[#059669]">✓</span> Verify Service Agreement</a></li>
                    <li><a href="{{ route('ipv') }}" class="flex items-center gap-2 hover:text-[#047857]"><span class="text-[#059669]">✓</span> Complete IPV Verification</a></li>
                </ul>
            </div>

            {{-- Right: Client Testimonials Card with Verified Avatar & 24-Review Switcher --}}
            <div class="flex flex-col justify-between gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:flex-row sm:items-center lg:col-span-6">
                <div class="space-y-3 flex-1">
                    <div class="flex items-center justify-between">
                        <h3 class="font-heading text-base font-extrabold text-[#0B2249]">Client Testimonials ({{ count($testimonials) }})</h3>
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="wmr-rev-prev" class="rounded-full border border-slate-200 px-2.5 py-0.5 text-[11px] font-bold text-[#0B2249] hover:bg-blue-50">‹</button>
                            <button type="button" id="wmr-rev-next" class="rounded-full border border-slate-200 px-2.5 py-0.5 text-[11px] font-bold text-[#0B2249] hover:bg-blue-50">›</button>
                        </div>
                    </div>
                    <div id="wmr-rev-list" class="space-y-2.5">
                        @foreach($testimonials as $idx => $t)
                            <div data-rev-item="{{ $idx }}" class="rounded-xl border border-slate-100 bg-[#F4FAF6] p-3 {{ $idx >= 2 ? 'hidden' : '' }}">
                                <p class="text-[11px] italic leading-relaxed text-slate-600">"{{ $t['quote'] }}"</p>
                                <p class="mt-1 text-[11px] font-bold text-[#0B2249]">
                                    — {{ $t['name'] }} <span class="font-medium text-[#1D70F5]">({{ $t['role'] }})</span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex shrink-0 flex-col items-center justify-center rounded-2xl border border-blue-100 bg-[#F3F8FF] px-5 py-4 text-center">
                    <span class="text-[10px] font-bold text-[#1D70F5] uppercase">★ Verified Reviews</span>
                    <div class="mt-2.5 flex h-14 w-14 items-center justify-center rounded-full bg-[#0B2C6B] text-white shadow-sm">
                        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="mt-2.5 flex gap-0.5 text-amber-400 text-xs">
                        <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                    </div>
                    <span class="mt-1 text-[10px] font-semibold text-slate-500">Trusted by Traders</span>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('[data-rev-item]');
            const prev = document.getElementById('wmr-rev-prev');
            const next = document.getElementById('wmr-rev-next');
            if (!items.length || !prev || !next) return;
            let page = 0;
            const totalPages = Math.ceil(items.length / 2);
            const render = () => {
                items.forEach((el, i) => {
                    el.classList.toggle('hidden', i < page * 2 || i >= page * 2 + 2);
                });
            };
            prev.addEventListener('click', () => { page = (page - 1 + totalPages) % totalPages; render(); });
            next.addEventListener('click', () => { page = (page + 1) % totalPages; render(); });
        });
    </script>
</x-app-layout>
