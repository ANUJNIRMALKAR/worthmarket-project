<x-app-layout>
    {{-- Ice-Blue & Navy Fintech Hero Banner with Rising Chart Graphic --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#F4F9FF] via-[#E5F0FF] to-[#CBE0FF] py-14 sm:py-16">
        {{-- Bottom-Right Curved Navy Wave + Rising Bar Chart Graphic --}}
        <svg class="pointer-events-none absolute right-0 bottom-0 h-32 w-full text-[#0B3B8C]" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,120 L0,105 C420,115 940,40 1440,5 L1440,120 Z" opacity="0.12" />
            <path d="M520,120 C880,110 1160,55 1440,15 L1440,120 Z" opacity="0.95" />
        </svg>
        <svg class="pointer-events-none absolute right-8 bottom-8 hidden h-56 w-56 text-[#1D70F5]/20 lg:block" viewBox="0 0 220 220" fill="none">
            <rect x="20" y="150" width="22" height="50" rx="5" fill="currentColor" />
            <rect x="54" y="125" width="22" height="75" rx="5" fill="currentColor" />
            <rect x="88" y="95" width="22" height="105" rx="5" fill="currentColor" />
            <rect x="122" y="65" width="22" height="135" rx="5" fill="currentColor" />
            <rect x="156" y="38" width="22" height="162" rx="5" fill="currentColor" />
            <path d="M18 138 L188 18 M164 18 H188 V42" stroke="#1D70F5" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" opacity="0.65" />
        </svg>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-white px-4 py-1.5 text-xs font-semibold text-[#0B2249] shadow-2xs">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    SEBI Registered Research Analyst • INH000025841
                </span>

                <h1 class="mt-5 font-heading text-4xl font-extrabold tracking-tight text-[#0B2249] sm:text-5xl">
                    Disciplined. Research. <span class="text-[#1D70F5]">Transparent.</span>
                </h1>

                <p class="mt-4 max-w-lg text-base leading-relaxed text-slate-600">
                    Actionable Equity Cash, Futures, Options, Index, and MCX Commodity research backed by strict SEBI compliance and risk-managed levels.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('services') }}" class="inline-flex items-center gap-2 rounded-full bg-[#0B2C6B] px-6 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-[#1D70F5]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Explore Research Packs →
                    </a>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 rounded-full border border-[#0B2C6B]/20 bg-white px-6 py-3 text-sm font-semibold text-[#0B2249] shadow-2xs transition hover:border-[#1D70F5] hover:text-[#1D70F5]">
                        <svg class="h-4 w-4 text-[#1D70F5]" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        View Pricing Plans
                    </a>
                </div>
            </div>

            {{-- Right Regulatory Credentials Card --}}
            <div class="lg:col-span-6">
                <div class="mx-auto max-w-md rounded-3xl border border-white/70 bg-white/90 p-6 shadow-[0_20px_50px_rgb(11,44,107,0.14)] backdrop-blur-md">
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-4">
                        <div>
                            <p class="text-[11px] font-bold tracking-wider text-[#1D70F5] uppercase">Regulatory Credentials</p>
                            <h2 class="mt-0.5 font-heading text-lg font-extrabold text-[#0B2249]">Worth Market Research</h2>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            VERIFIED
                        </span>
                    </div>

                    <dl class="mt-4 space-y-3 text-xs">
                        <div class="flex justify-between gap-3 border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Proprietor</dt>
                            <dd class="font-bold text-[#0B2249]">Ayusman Das (Individual)</dd>
                        </div>
                        <div class="flex justify-between gap-3 border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">SEBI RA Reg. No.</dt>
                            <dd class="font-mono font-bold text-[#1D70F5]">INH000025841</dd>
                        </div>
                        <div class="flex justify-between gap-3 border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">Former IA Reg. No.</dt>
                            <dd class="font-mono font-semibold text-[#0B2249]">INA000013651</dd>
                        </div>
                        <div class="flex justify-between gap-3 border-b border-slate-100 pb-2.5">
                            <dt class="text-slate-500">BSE Enlistment No.</dt>
                            <dd class="font-mono font-bold text-[#0B2249]">7032</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-500">Official UPI ID</dt>
                            <dd class="font-mono font-bold text-emerald-700">worthmarket.ra@validboi</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Dribbble-Style Endless Carousel (3-Card Center-Scaled Step-and-Dwell Loop) --}}
    <section class="bg-[#F4F5F7] py-12 border-y border-slate-200/70">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <div class="mx-auto flex max-w-2xl items-center justify-center gap-4">
                    <div class="h-px flex-1 bg-slate-300/80"></div>
                    <h2 class="font-heading text-2xl font-extrabold text-[#0B2249] sm:text-3xl">
                        Choose Your Research Segment
                    </h2>
                    <div class="h-px flex-1 bg-slate-300/80"></div>
                </div>
                <p class="mt-2 text-sm text-slate-500">
                    Explore our 14 SEBI-compliant advisory packs across MCX, Equity, Futures &amp; Options
                </p>
            </div>

            <div id="wmr-endless-carousel" data-services='@json($services)'></div>

            <div class="mt-2 text-center">
                <a href="{{ route('services') }}" class="text-xs font-bold text-[#1D70F5] hover:underline">
                    View All 14 Research Packs →
                </a>
            </div>
        </div>
    </section>

    {{-- Bottom 2-Card Split: Mandatory Client Onboarding + Client Testimonials with Verified Rating --}}
    <section class="bg-white pb-10">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left: SEBI Compliance Onboarding Card --}}
            <div class="flex flex-col justify-between gap-6 rounded-2xl border border-blue-100 bg-[#F3F8FF] p-6 sm:flex-row sm:items-center lg:col-span-6">
                <div class="flex items-start gap-4 sm:max-w-xs">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white text-[#1D70F5] shadow-xs">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold tracking-wider text-[#1D70F5] uppercase">SEBI Compliance</span>
                        <h3 class="mt-0.5 font-heading text-lg font-extrabold text-[#0B2249]">
                            Mandatory Client Onboarding
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">
                            We never offer guaranteed returns or profit sharing. Complete your KYC and Risk Profile before subscribing.
                        </p>
                    </div>
                </div>

                <div class="hidden h-24 w-px bg-blue-200/80 sm:block"></div>

                <ul class="space-y-2.5 text-xs font-semibold text-[#0B2249] shrink-0">
                    <li><a href="{{ route('mitc') }}" class="flex items-center gap-2 hover:text-[#1D70F5]"><span class="text-[#1D70F5]">✓</span> Complete MITC &amp; KYC</a></li>
                    <li><a href="{{ route('risk.profile') }}" class="flex items-center gap-2 hover:text-[#1D70F5]"><span class="text-[#1D70F5]">✓</span> Take Risk Profile Quiz</a></li>
                    <li><a href="{{ route('service.agreement') }}" class="flex items-center gap-2 hover:text-[#1D70F5]"><span class="text-[#1D70F5]">✓</span> Verify Service Agreement</a></li>
                    <li><a href="{{ route('ipv') }}" class="flex items-center gap-2 hover:text-[#1D70F5]"><span class="text-[#1D70F5]">✓</span> Complete IPV Verification</a></li>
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
                            <div data-rev-item="{{ $idx }}" class="rounded-xl border border-slate-100 bg-[#F8FAFC] p-3 {{ $idx >= 2 ? 'hidden' : '' }}">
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
