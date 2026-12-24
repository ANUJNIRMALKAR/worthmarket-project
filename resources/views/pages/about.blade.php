<x-app-layout title="About Us | Worth Market Research">
    <x-page-hero
        title="About Worth Market Research"
        breadcrumb="Company History"
        subtitle="SEBI-Registered Research Analyst (INH000025841) committed to disciplined market research and transparent client onboarding."
    />

    <section class="bg-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl border border-slate-200/90 bg-white shadow-lg shadow-slate-900/5">
                {{-- Top: Upward-Moving Vertical Carousel --}}
                <div
                    id="about-vertical-carousel"
                    class="relative overflow-hidden bg-gradient-to-br from-[#04102B] via-[#0B2C6B] to-[#1D4ED8] text-white"
                >
                    {{-- Subtle decorative radial glow --}}
                    <div class="pointer-events-none absolute -top-20 -right-20 h-64 w-64 rounded-full bg-sky-400/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>

                    <div class="relative h-[340px] sm:h-[245px] overflow-hidden">
                        <div
                            id="about-vertical-track"
                            class="transition-transform duration-700 ease-in-out will-change-transform"
                            style="transform: translateY(0%);"
                        >
                            {{-- Slide 1 --}}
                            <div class="flex h-[340px] sm:h-[245px] flex-col justify-center gap-4 px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:px-10 pr-14 sm:pr-16">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-bold tracking-wider uppercase backdrop-blur-xs">
                                            <span class="h-1.5 w-1.5 rounded-full bg-sky-300"></span>
                                            Slide 1 • Research Desk
                                        </span>
                                        <span class="rounded-full bg-blue-500/30 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-blue-100">
                                            INH000025841
                                        </span>
                                    </div>
                                    <h3 class="mt-3 font-heading text-xl font-extrabold tracking-tight sm:text-2xl">
                                        SEBI Registered Research Analyst
                                    </h3>
                                    <p class="mt-2 max-w-xl text-xs leading-relaxed text-blue-100/90 sm:text-sm">
                                        Disciplined technical &amp; fundamental calls across Equity Cash, Stock Futures, Stock Options, Index, and MCX Commodity markets.
                                    </p>
                                </div>
                                <div class="relative h-32 w-full shrink-0 overflow-hidden rounded-2xl border border-white/25 bg-white/10 p-1 shadow-2xl backdrop-blur-xs sm:h-44 sm:w-72 lg:w-80">
                                    <img
                                        src="{{ asset('images/heroes/annual-audit.jpg') }}"
                                        alt="Financial Research Analyst Reviewing Market Data"
                                        class="h-full w-full rounded-xl object-cover object-top"
                                    />
                                </div>
                            </div>

                            {{-- Slide 2 --}}
                            <div class="flex h-[340px] sm:h-[245px] flex-col justify-center gap-4 px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:px-10 pr-14 sm:pr-16">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-bold tracking-wider uppercase backdrop-blur-xs">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                                            Slide 2 • Client First
                                        </span>
                                        <span class="rounded-full bg-blue-500/30 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-blue-100">
                                            Verified Onboarding
                                        </span>
                                    </div>
                                    <h3 class="mt-3 font-heading text-xl font-extrabold tracking-tight sm:text-2xl">
                                        Transparent KYC &amp; Risk Profiling
                                    </h3>
                                    <p class="mt-2 max-w-xl text-xs leading-relaxed text-blue-100/90 sm:text-sm">
                                        Mandatory MITC, Risk Assessment, Service Agreement, and IPV before onboarding so every client receives suitable research.
                                    </p>
                                </div>
                                <div class="relative h-32 w-full shrink-0 overflow-hidden rounded-2xl border border-white/25 bg-white/10 p-1 shadow-2xl backdrop-blur-xs sm:h-44 sm:w-72 lg:w-80">
                                    <img
                                        src="{{ asset('images/heroes/complaint-board.jpg') }}"
                                        alt="Market Research & Compliance Desk"
                                        class="h-full w-full rounded-xl object-cover object-center"
                                    />
                                </div>
                            </div>

                            {{-- Slide 3 --}}
                            <div class="flex h-[340px] sm:h-[245px] flex-col justify-center gap-4 px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:px-10 pr-14 sm:pr-16">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[10px] font-bold tracking-wider uppercase backdrop-blur-xs">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span>
                                            Slide 3 • Risk Discipline
                                        </span>
                                        <span class="rounded-full bg-blue-500/30 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-blue-100">
                                            BSE Enlistment 7032
                                        </span>
                                    </div>
                                    <h3 class="mt-3 font-heading text-xl font-extrabold tracking-tight sm:text-2xl">
                                        Structured Entry, Target &amp; Stop-Loss
                                    </h3>
                                    <p class="mt-2 max-w-xl text-xs leading-relaxed text-blue-100/90 sm:text-sm">
                                        Actionable, timely research levels designed to eliminate guesswork and support consistent, risk-managed trading decisions.
                                    </p>
                                </div>
                                <div class="relative h-32 w-full shrink-0 overflow-hidden rounded-2xl border border-white/25 bg-white/10 p-1 shadow-2xl backdrop-blur-xs sm:h-44 sm:w-72 lg:w-80">
                                    <img
                                        src="{{ asset('images/heroes/research.jpg') }}"
                                        alt="Equity & Index Technical Research Terminal"
                                        class="h-full w-full rounded-xl object-cover object-center"
                                    />
                                </div>
                            </div>
                        </div>

                        {{-- Vertical slide indicators (right side) --}}
                        <div class="absolute top-1/2 right-4 sm:right-5 z-10 flex -translate-y-1/2 flex-col items-center gap-2">
                            <button type="button" data-slide-dot="0" aria-label="Show slide 1" class="h-6 w-1.5 rounded-full bg-white transition-all duration-300"></button>
                            <button type="button" data-slide-dot="1" aria-label="Show slide 2" class="h-2.5 w-1.5 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/75"></button>
                            <button type="button" data-slide-dot="2" aria-label="Show slide 3" class="h-2.5 w-1.5 rounded-full bg-white/40 transition-all duration-300 hover:bg-white/75"></button>
                        </div>
                    </div>
                </div>

                {{-- Bottom: Overview Content --}}
                <div class="border-t border-slate-200/80 bg-white p-7 sm:p-10">
                    <div class="grid items-end gap-8 lg:grid-cols-12">
                        <div class="lg:col-span-8">
                            <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-blue-50/80 px-3 py-1 text-[11px] font-bold tracking-widest text-[#1E3A8A] uppercase">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]"></span>
                                Overview
                            </span>
                            <h2 class="mt-3 font-heading text-2xl font-extrabold text-[#0A192F] sm:text-3xl">
                                We are providing services to our valuable customers
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                                Led by Proprietor <strong class="text-[#0A192F]">Ayusman Das</strong> (Individual Research Analyst, SEBI Reg. No.
                                <span class="font-mono font-semibold text-[#0A192F]">INH000025841</span>, Former IA
                                <span class="font-mono font-semibold text-[#0A192F]">INA000013651</span>, BSE Enlistment No.
                                <span class="font-mono font-semibold text-[#0A192F]">7032</span>), Worth Market Research serves
                                active traders and investors across India with Equity Cash, Stock Futures, Stock Options, Index, and
                                MCX Commodity research.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200/80 bg-[#F8FAFC] p-4 lg:col-span-4">
                            <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Verified Registrations</p>
                            <div class="mt-2.5 space-y-2 text-xs">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-500">SEBI RA</span>
                                    <span class="font-mono font-bold text-[#0A192F]">INH000025841</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 border-t border-slate-200/70 pt-2">
                                    <span class="text-slate-500">Former IA</span>
                                    <span class="font-mono font-semibold text-[#1E3A8A]">INA000013651</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 border-t border-slate-200/70 pt-2">
                                    <span class="text-slate-500">BSE Enlistment</span>
                                    <span class="font-mono font-bold text-[#0A192F]">7032</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                (() => {
                    const carousel = document.getElementById('about-vertical-carousel');
                    const track = document.getElementById('about-vertical-track');
                    if (!carousel || !track) return;

                    const dots = Array.from(carousel.querySelectorAll('[data-slide-dot]'));
                    const total = dots.length;
                    let current = 0;
                    let timer = null;

                    const goTo = (index) => {
                        current = (index + total) % total;
                        track.style.transform = `translateY(-${(current * 100) / total}%)`;
                        dots.forEach((dot, i) => {
                            if (i === current) {
                                dot.classList.remove('h-2.5', 'bg-white/40');
                                dot.classList.add('h-6', 'bg-white');
                            } else {
                                dot.classList.remove('h-6', 'bg-white');
                                dot.classList.add('h-2.5', 'bg-white/40');
                            }
                        });
                    };

                    const start = () => {
                        stop();
                        timer = setInterval(() => goTo(current + 1), 6000);
                    };

                    const stop = () => {
                        if (timer) {
                            clearInterval(timer);
                            timer = null;
                        }
                    };

                    dots.forEach((dot, idx) => {
                        dot.addEventListener('click', () => {
                            goTo(idx);
                            start();
                        });
                    });

                    carousel.addEventListener('mouseenter', stop);
                    carousel.addEventListener('mouseleave', start);

                    start();
                })();
            </script>

            <div class="relative mt-16 overflow-hidden rounded-3xl border border-slate-200/80 bg-gradient-to-b from-[#F8FAFC] via-white to-[#F8FAFC]/60 px-6 py-12 sm:px-10 sm:py-14">
                {{-- Subtle decorative background glow --}}
                <div class="pointer-events-none absolute -top-24 left-1/2 h-64 w-96 -translate-x-1/2 rounded-full bg-blue-100/50 blur-3xl"></div>

                <div class="relative mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-blue-50/80 px-3.5 py-1 text-[11px] font-bold tracking-widest text-[#1E3A8A] uppercase">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]"></span>
                        Timeline History
                    </span>
                    <h2 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0A192F] sm:text-4xl">
                        Our Core Pillars
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 sm:text-base">
                        The foundational principles guiding our research methodology, client onboarding, and long-term market discipline.
                    </p>
                </div>

                @php
                    $pillars = [
                        [
                            'number' => '01',
                            'badge' => 'Vision',
                            'title' => 'Trusted Research Standard',
                            'description' => 'To set a benchmark for ethical, SEBI-compliant market research where every recommendation is backed by technical/fundamental rigor and honest risk disclosure.',
                            'highlight' => 'SEBI-Compliant Rigor',
                            'bar' => 'from-[#0A192F] to-[#1E3A8A]',
                            'badgeBg' => 'bg-[#0A192F] text-white',
                            'iconBg' => 'bg-[#0A192F]/10 text-[#0A192F] group-hover:bg-[#0A192F] group-hover:text-white',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />',
                        ],
                        [
                            'number' => '02',
                            'badge' => 'Mission',
                            'title' => 'Disciplined Execution',
                            'description' => "To empower retail and HNI traders with timely entry, target, and stop-loss levels while matching services to each client's verified Risk Profile.",
                            'highlight' => 'Risk-Profile Matched',
                            'bar' => 'from-[#1E3A8A] to-[#2563EB]',
                            'badgeBg' => 'bg-[#1E3A8A] text-white',
                            'iconBg' => 'bg-[#1E3A8A]/10 text-[#1E3A8A] group-hover:bg-[#1E3A8A] group-hover:text-white',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />',
                        ],
                        [
                            'number' => '03',
                            'badge' => 'Goal',
                            'title' => 'Long-Term Consistency',
                            'description' => 'To eliminate emotional trading and speculative noise by combining structured risk management with continuous client education and transparent support.',
                            'highlight' => 'Structured Discipline',
                            'bar' => 'from-[#2563EB] to-[#3B82F6]',
                            'badgeBg' => 'bg-[#2563EB] text-white',
                            'iconBg' => 'bg-[#2563EB]/10 text-[#2563EB] group-hover:bg-[#2563EB] group-hover:text-white',
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />',
                        ],
                    ];
                @endphp

                <div class="relative mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($pillars as $pillar)
                        <article class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-950/5">
                            {{-- Top accent gradient bar --}}
                            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $pillar['bar'] }} opacity-80 transition-opacity duration-300 group-hover:opacity-100"></div>

                            {{-- Subtle watermark number --}}
                            <span class="pointer-events-none absolute top-4 right-5 font-mono text-4xl font-bold tracking-tighter text-slate-100 transition-colors duration-300 group-hover:text-blue-50">
                                {{ $pillar['number'] }}
                            </span>

                            <div>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition-colors duration-300 {{ $pillar['iconBg'] }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            {!! $pillar['icon'] !!}
                                        </svg>
                                    </div>
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold tracking-wider uppercase shadow-2xs {{ $pillar['badgeBg'] }}">
                                        {{ $pillar['badge'] }}
                                    </span>
                                </div>

                                <h3 class="mt-5 font-heading text-xl font-bold text-[#0A192F] transition-colors duration-200 group-hover:text-[#1E3A8A]">
                                    {{ $pillar['title'] }}
                                </h3>

                                <p class="mt-2.5 text-sm leading-relaxed text-slate-600">
                                    {{ $pillar['description'] }}
                                </p>
                            </div>

                            <div class="mt-6 flex items-center gap-2 border-t border-slate-100 pt-4 text-xs font-semibold text-slate-500">
                                <svg class="h-4 w-4 shrink-0 text-[#2563EB]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span>{{ $pillar['highlight'] }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
