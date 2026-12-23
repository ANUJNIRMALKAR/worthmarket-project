<x-app-layout>
    {{-- Hero Section (White & Navy Institutional Fintech) --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#0A192F] via-[#0F294A] to-[#1E3A8A] text-white">
        <div class="absolute inset-0 opacity-15" style="background-image: radial-gradient(#93C5FD 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-24">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-blue-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    SEBI REGISTERED RESEARCH ANALYST • INH000025841
                </div>
                <h1 class="mt-5 font-heading text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-[3.25rem] lg:leading-[1.12]">
                    Disciplined Market Research for <span class="text-blue-300">Active Traders &amp; Investors</span>
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-blue-100/90">
                    Worth Market Research delivers structured, risk-managed research recommendations across
                    Equity Cash, Stock Futures, Options, Nifty/Bank Nifty Index, and MCX Commodities — backed by
                    strict SEBI compliance and transparent onboarding.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('services') }}" class="rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-[#0A192F] shadow-lg transition hover:bg-blue-50">
                        Explore Research Packs
                    </a>
                    <a href="{{ route('risk.profile') }}" class="rounded-xl border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-xs transition hover:bg-white/20">
                        Complete Risk Profile →
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur-md shadow-2xl">
                    <div class="flex items-center justify-between border-b border-white/15 pb-4">
                        <div>
                            <p class="text-[11px] font-semibold tracking-wider text-blue-200 uppercase">Regulatory Credentials</p>
                            <h2 class="mt-0.5 text-lg font-bold text-white">Worth Market Research</h2>
                        </div>
                        <span class="rounded-lg bg-emerald-500/20 px-2.5 py-1 text-xs font-bold text-emerald-300">VERIFIED RA</span>
                    </div>

                    <dl class="mt-5 space-y-3 text-xs">
                        <div class="flex justify-between gap-4 border-b border-white/10 pb-2.5">
                            <dt class="text-blue-200">Proprietor</dt>
                            <dd class="font-semibold text-white">Ayusman Das (Individual)</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-white/10 pb-2.5">
                            <dt class="text-blue-200">SEBI RA Registration</dt>
                            <dd class="font-mono font-bold text-blue-200">INH000025841</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-white/10 pb-2.5">
                            <dt class="text-blue-200">Former IA Registration</dt>
                            <dd class="font-mono font-semibold text-white">INA000013651</dd>
                        </div>
                        <div class="flex justify-between gap-4 border-b border-white/10 pb-2.5">
                            <dt class="text-blue-200">BSE Enlistment No.</dt>
                            <dd class="font-mono font-bold text-white">7032</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-blue-200">Official UPI ID</dt>
                            <dd class="font-mono font-semibold text-emerald-300">worthmarket.ra@validboi</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- Who We Are --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-6">
                <span class="text-xs font-bold tracking-widest text-[#1E3A8A] uppercase">Who We Are</span>
                <h2 class="mt-2 font-heading text-3xl font-extrabold text-[#0A192F]">
                    Transparent, Research-Driven Trading Advisory
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600">
                    Worth Market Research is a SEBI-registered Research Analyst firm providing actionable recommendations
                    across <strong>Commodity (MCX), Stock Futures, Options, Index, and Equity Cash</strong> segments —
                    spanning Intraday, Positional, BTST, and STBT setups.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Every client onboarding follows mandatory KYC, MITC acceptance, Risk Profiling, and In-Person
                    Verification (IPV) so your trading segment aligns with your capital and risk appetite.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="rounded-xl bg-[#0A192F] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#1E3A8A] transition">
                        Read About Us
                    </a>
                    <a href="{{ route('investor.charter') }}" class="rounded-xl border border-slate-300 px-5 py-2.5 text-xs font-semibold text-[#0A192F] hover:bg-slate-50 transition">
                        Investor Charter
                    </a>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-6">
                @foreach([
                    ['title' => '14+ Research Packs', 'desc' => 'Dedicated segments for Equity Cash, Futures, Options, Index & MCX.'],
                    ['title' => 'Defined Risk Levels', 'desc' => 'Every call specifies exact Entry, Target 1/2, and strict Stop Loss.'],
                    ['title' => 'SEBI Compliant KYC', 'desc' => 'Full MITC, Risk Profiling, Service Agreement & IPV onboarding.'],
                    ['title' => 'WMR Messenger Alerts', 'desc' => 'Real-time call delivery and live follow-up updates during market hours.'],
                ] as $card)
                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-5">
                        <h3 class="text-sm font-bold text-[#0A192F]">{{ $card['title'] }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-600">{{ $card['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured 6 Services --}}
    <section class="border-y border-slate-200 bg-[#F8FAFC] py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <span class="text-xs font-bold tracking-widest text-[#1E3A8A] uppercase">Our Services</span>
                    <h2 class="mt-2 font-heading text-3xl font-extrabold text-[#0A192F]">Featured Research Packs</h2>
                </div>
                <a href="{{ route('services') }}" class="text-xs font-bold text-[#1E3A8A] hover:underline">
                    View All 14 Services →
                </a>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $svc)
                    <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-[#1E3A8A]/40 hover:shadow-md">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="rounded-lg bg-[#0A192F]/5 px-2.5 py-1 text-[11px] font-bold text-[#1E3A8A] uppercase">
                                    {{ $svc['category'] }}
                                </span>
                                <span class="font-mono text-[11px] text-slate-400">ID #{{ $svc['id'] }}</span>
                            </div>
                            <h3 class="mt-4 font-heading text-lg font-bold text-[#0A192F]">{{ $svc['title'] }}</h3>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ $svc['short_desc'] }}</p>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
                            <a href="{{ route('service.details', $svc['id']) }}" class="text-xs font-bold text-[#1E3A8A] hover:underline">
                                View Pack Details →
                            </a>
                            <a href="{{ route('pricing') }}" class="text-xs font-medium text-slate-500 hover:text-[#0A192F]">
                                Pricing
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Client Testimonials --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <span class="text-xs font-bold tracking-widest text-[#1E3A8A] uppercase">Client Feedback</span>
                <h2 class="mt-2 font-heading text-3xl font-extrabold text-[#0A192F]">What Traders &amp; Investors Say</h2>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($testimonials as $t)
                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6">
                        <p class="text-xs leading-relaxed text-slate-700">"{{ $t['quote'] }}"</p>
                        <div class="mt-4 border-t border-slate-200 pt-3">
                            <p class="text-xs font-bold text-[#0A192F]">{{ $t['name'] }}</p>
                            <p class="text-[11px] font-medium text-[#1E3A8A]">{{ $t['role'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Bottom CTA Band --}}
    <section class="bg-[#0A192F] py-14 text-white">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="font-heading text-2xl font-extrabold">Ready to Start with SEBI-Compliant Research?</h2>
                <p class="mt-1 text-sm text-blue-200">Complete your Risk Profile or review our transparent INR pricing plans.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('pricing') }}" class="rounded-xl bg-white px-5 py-3 text-xs font-bold text-[#0A192F] hover:bg-blue-50 transition">
                    View Pricing Plans
                </a>
                <a href="{{ route('contact') }}" class="rounded-xl border border-white/30 px-5 py-3 text-xs font-semibold text-white hover:bg-white/10 transition">
                    Contact Support
                </a>
            </div>
        </div>
    </section>
</x-app-layout>
