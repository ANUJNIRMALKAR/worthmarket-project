@php
    $site = \App\Data\WmrData::site();
@endphp

<footer class="relative mt-12 overflow-hidden bg-gradient-to-b from-[#042F24] via-[#064E3B] to-[#022018] text-emerald-100/90">
    {{-- Subtle dot-grid accent in top-right --}}
    <div
        class="pointer-events-none absolute top-0 right-0 h-56 w-1/2 opacity-20"
        style="background-image: radial-gradient(rgba(110, 231, 183, 0.45) 1px, transparent 1px); background-size: 14px 14px; mask-image: radial-gradient(ellipse at 70% 20%, black 15%, transparent 70%); -webkit-mask-image: radial-gradient(ellipse at 70% 20%, black 15%, transparent 70%);"
    ></div>

    {{-- Top ambient emerald glow --}}
    <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-3/4 -translate-x-1/2 rounded-full bg-emerald-500/15 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 pt-9 pb-8 sm:px-6 lg:px-8">
        {{-- Top Brand & Trust Strip --}}
        <div class="flex flex-col items-start justify-between gap-6 pb-7 lg:flex-row lg:items-center">
            <div class="flex flex-wrap items-center gap-5 sm:gap-6">
                {{-- Official Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img
                        src="{{ asset('images/worth-logo.jpg') }}"
                        alt="Worth Market Research"
                        class="h-11 w-11 shrink-0 rounded-full border border-emerald-300/40 bg-white object-cover p-0.5 shadow-sm transition-transform duration-200 group-hover:scale-105"
                    />
                    <div class="leading-none">
                        <span class="block font-heading text-[17px] font-extrabold tracking-tight text-white">WORTH MARKET</span>
                        <span class="mt-1 block text-[10px] font-semibold tracking-[0.32em] text-emerald-300 uppercase">RESEARCH</span>
                    </div>
                </a>

                <div class="hidden h-8 w-px bg-white/15 sm:block"></div>

                {{-- Tagline --}}
                <div class="text-xs">
                    <p class="flex items-center gap-2 font-semibold text-white">
                        <span>Research</span>
                        <span class="h-1 w-1 rounded-full bg-emerald-400"></span>
                        <span>Analyze</span>
                        <span class="h-1 w-1 rounded-full bg-emerald-400"></span>
                        <span>Grow</span>
                    </p>
                    <p class="mt-1 text-[11px] text-emerald-200/80">
                        Your Trusted Market Research Partner &bull; SEBI RA <span class="font-mono text-white">{{ $site['sebi_ra_no'] }}</span>
                    </p>
                </div>
            </div>

            {{-- Right: Action Icons & SEBI Secure Badge --}}
            <div class="flex flex-wrap items-center gap-3.5">
                <div class="flex items-center gap-2">
                    <a
                        href="{{ $site['whatsapp_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp +91 {{ $site['phone'] }}"
                        title="Meta WhatsApp +91 {{ $site['phone'] }}"
                        class="flex h-8 w-8 items-center justify-center rounded-full border border-emerald-400/35 bg-emerald-500/15 text-[#4ADE80] transition hover:border-emerald-300/60 hover:bg-emerald-500/25 hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                        </svg>
                    </a>
                    <a
                        href="{{ route('contact') }}"
                        aria-label="Contact Us"
                        title="Email & Support"
                        class="flex h-8 w-8 items-center justify-center rounded-full border border-emerald-400/20 bg-white/5 text-emerald-100 transition hover:border-emerald-300/60 hover:bg-emerald-500/15 hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                    </a>
                    <a
                        href="tel:+91{{ $site['phone'] }}"
                        aria-label="Call Support"
                        title="Call +91 {{ $site['phone'] }}"
                        class="flex h-8 w-8 items-center justify-center rounded-full border border-emerald-400/20 bg-white/5 text-emerald-100 transition hover:border-emerald-300/60 hover:bg-emerald-500/15 hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </a>
                    <a
                        href="{{ route('research') }}"
                        aria-label="Market Research"
                        title="Market Research"
                        class="flex h-8 w-8 items-center justify-center rounded-full border border-emerald-400/20 bg-white/5 text-emerald-100 transition hover:border-emerald-300/60 hover:bg-emerald-500/15 hover:text-white"
                    >
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3v18h18"/>
                            <path d="m19 9-5 5-4-4-3 3"/>
                        </svg>
                    </a>
                </div>

                <div class="flex items-center gap-2.5 rounded-xl border border-emerald-400/30 bg-[#03261C]/90 px-3.5 py-2 shadow-xs">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500/15 text-emerald-400">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <div class="text-xs leading-tight">
                        <span class="block font-bold text-white">100% Secure</span>
                        <span class="block text-[10px] text-slate-300">SEBI Compliant</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Crisp Glowing Horizon Divider --}}
        <div class="relative h-px w-full bg-gradient-to-r from-transparent via-emerald-400/55 to-transparent">
            <div class="pointer-events-none absolute inset-x-1/4 -top-1 h-2 bg-emerald-400/15 blur-sm"></div>
        </div>

        {{-- Main Navigation Grid --}}
        <div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-12">
            {{-- Registration & Offices --}}
            <div class="lg:col-span-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-500/15 text-emerald-300">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/>
                            <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/>
                            <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/>
                            <path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>
                        </svg>
                    </span>
                    <h3 class="text-xs font-bold tracking-wider text-white uppercase">Registration &amp; Offices</h3>
                </div>

                <ul class="mt-4 space-y-2.5 text-xs text-slate-300">
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-300/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>Proprietor: <strong class="font-semibold text-white">{{ $site['proprietor'] }}</strong> ({{ $site['entity_type'] }})</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-300/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="14" x="3" y="5" rx="2"/><path d="M7 15h4"/><path d="M15 15h2"/><path d="M7 11h10"/>
                        </svg>
                        <span>SEBI RA: <span class="font-mono text-white">{{ $site['sebi_ra_no'] }}</span> <span class="text-slate-500">|</span> BSE: <span class="font-mono text-white">{{ $site['bse_enlistment'] }}</span></span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-300/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><strong class="font-medium text-slate-200">Vadodara:</strong> {{ $site['address_vadodara'] }}</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-300/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span><strong class="font-medium text-slate-200">Indore:</strong> {{ $site['address_indore'] }}</span>
                    </li>
                </ul>
            </div>

            {{-- Client Panel --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-500/15 text-emerald-300">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </span>
                    <h3 class="text-xs font-bold tracking-wider text-white uppercase">Client Panel</h3>
                </div>

                <ul class="mt-4 space-y-2 text-xs">
                    @foreach ([
                        ['route' => 'mitc', 'label' => 'MITC / Client KYC'],
                        ['route' => 'service.agreement', 'label' => 'Service Agreement'],
                        ['route' => 'risk.profile', 'label' => 'Risk Profile'],
                        ['route' => 'mismatch.signature', 'label' => 'Mismatch Signature'],
                        ['route' => 'ipv', 'label' => 'IPV Verification'],
                    ] as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="group flex items-center justify-between text-slate-300 transition hover:text-white">
                                <span>{{ $item['label'] }}</span>
                                <span class="text-slate-500 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-emerald-300">&rsaquo;</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Compliance --}}
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-500/15 text-emerald-300">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <h3 class="text-xs font-bold tracking-wider text-white uppercase">Compliance</h3>
                </div>

                <ul class="mt-4 space-y-2 text-xs">
                    @foreach ([
                        ['route' => 'complaint.board', 'label' => 'SEBI Complaint Board'],
                        ['route' => 'investor.charter', 'label' => 'Investor Charter'],
                        ['route' => 'annual.audit', 'label' => 'Annual Compliance Audit'],
                        ['route' => 'grievance.redressal', 'label' => 'Grievance Redressal'],
                        ['route' => 'legal.disclosure', 'label' => 'SEBI Disclosure'],
                    ] as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="group flex items-center justify-between text-slate-300 transition hover:text-white">
                                <span>{{ $item['label'] }}</span>
                                <span class="text-slate-500 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-emerald-300">&rsaquo;</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Policies & Support --}}
            <div class="lg:col-span-3">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg border border-emerald-400/25 bg-emerald-500/15 text-emerald-300">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/>
                        </svg>
                    </span>
                    <h3 class="text-xs font-bold tracking-wider text-white uppercase">Policies &amp; Support</h3>
                </div>

                <ul class="mt-4 space-y-2 text-xs">
                    @foreach ([
                        ['route' => 'legal.privacy', 'label' => 'Privacy Policy'],
                        ['route' => 'legal.terms', 'label' => 'Terms & Conditions'],
                        ['route' => 'legal.disclaimer', 'label' => 'Disclaimer'],
                        ['route' => 'legal.refund', 'label' => 'Refund Policy'],
                    ] as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="group flex items-center justify-between text-slate-300 transition hover:text-white">
                                <span>{{ $item['label'] }}</span>
                                <span class="text-slate-500 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-emerald-300">&rsaquo;</span>
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <button type="button" onclick="document.getElementById('myModalwmr').classList.remove('hidden')" class="group flex w-full items-center justify-between text-left text-slate-300 transition hover:text-white">
                            <span>WMR Messenger (Android)</span>
                            <span class="text-slate-500 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-emerald-300">&rsaquo;</span>
                        </button>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="group flex items-center justify-between text-slate-300 transition hover:text-white">
                            <span>Contact: <span class="font-mono text-white">{{ $site['phone'] }}</span></span>
                            <span class="text-slate-500 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-emerald-300">&rsaquo;</span>
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Right Brand Growth Motif --}}
            <div class="flex flex-col items-start justify-center border-t border-white/10 pt-6 sm:col-span-2 lg:col-span-2 lg:items-center lg:border-t-0 lg:border-l lg:border-white/10 lg:pt-0 lg:pl-6 lg:text-center">
                <svg class="h-14 w-16 text-emerald-300" viewBox="0 0 64 56" fill="none">
                    <rect x="6" y="38" width="8" height="12" rx="1.5" fill="#065F46"/>
                    <rect x="18" y="31" width="8" height="19" rx="1.5" fill="#059669"/>
                    <rect x="30" y="23" width="8" height="27" rx="1.5" fill="#10B981"/>
                    <rect x="42" y="15" width="8" height="35" rx="1.5" fill="#34D399"/>
                    <path d="M8 32C20 28 34 19 52 6" stroke="#6EE7B7" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M44 5H53V14" stroke="#6EE7B7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <p class="mt-3 font-heading text-sm leading-snug font-semibold text-white">
                    Building a Data-Driven<br>
                    Tomorrow <span class="font-bold italic text-emerald-300">Together</span>
                </p>
                <div class="mt-2 h-0.5 w-16 rounded-full bg-gradient-to-r from-transparent via-emerald-400/70 to-transparent"></div>
            </div>
        </div>
    </div>

    {{-- WMR Messenger Modal (#myModalwmr parity) --}}
    <div id="myModalwmr" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white text-slate-800 shadow-2xl">
            <div class="flex items-center justify-between bg-[#064E3B] px-6 py-4 text-white">
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-emerald-200 uppercase">Official Delivery App</p>
                    <h3 class="font-heading text-base font-bold">WMR Messenger</h3>
                </div>
                <button type="button" onclick="document.getElementById('myModalwmr').classList.add('hidden')" class="rounded-lg p-1 text-emerald-200 hover:bg-white/10 hover:text-white">✕</button>
            </div>
            <div class="space-y-4 p-6 text-xs leading-relaxed text-slate-600">
                <p>
                    <strong class="text-[#064E3B]">Remember:-</strong> Password Must Be Your First 5 Digit Mobile Number &amp; First 5 Digit PAN Number (IN CAPITAL).
                </p>
                <p>
                    <strong class="text-[#064E3B]">Kindly Note:-</strong> Currently Our WMR MESSENGER Application Is Working On Android App.
                </p>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="https://www.worthmarketresearch.com/wmr_mesenger.apk" target="_blank" rel="noopener noreferrer" class="rounded-full bg-[#059669] px-5 py-2 text-xs font-semibold text-white hover:bg-[#047857]">
                        Click To Download
                    </a>
                    <button type="button" onclick="document.getElementById('myModalwmr').classList.add('hidden')" class="rounded-full bg-[#064E3B] px-5 py-2 text-xs font-semibold text-white hover:bg-[#047857]">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Copyright & Trust Strip --}}
    <div class="relative border-t border-emerald-400/15 bg-[#02140F]/95">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-3.5 text-[11px] text-emerald-200/75 sm:px-6 md:flex-row lg:px-8">
            <p class="text-center md:text-left">
                &copy; {{ date('Y') }} {{ $site['name'] }}. All Rights Reserved.
                <span class="mx-1.5 text-emerald-700">|</span>
                Investment in securities market are subject to market risks.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4 text-[11px] text-emerald-100">
                <span class="font-heading text-xs font-extrabold tracking-widest text-white">SEBI</span>
                <span class="h-3 w-px bg-white/15"></span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/>
                    </svg>
                    Trusted Partner
                </span>
                <span class="h-3 w-px bg-white/15"></span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    Secure &amp; Compliant
                </span>
            </div>
        </div>
    </div>
</footer>
