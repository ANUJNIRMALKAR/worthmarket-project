@php
    $site = \App\Data\WmrData::site();
@endphp

{{-- Sticky White Fintech Navbar --}}
<header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/95 backdrop-blur-md">
    <div class="border-b border-white/10 bg-[#04102B] py-1.5 text-xs text-slate-200">
        <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" class="block">
            <span class="inline-flex items-center gap-6">
                <span>
                    Call: <a href="tel:+91{{ $site['phone'] }}" class="font-mono font-semibold text-sky-300 hover:underline">+91 {{ $site['phone'] }}</a>
                </span>
                <span class="text-slate-500">|</span>
                <span>
                    Email: <a href="mailto:{{ $site['email'] }}" class="font-semibold text-sky-300 hover:underline">{{ $site['email'] }}</a>
                </span>
            </span>
        </marquee>
    </div>

    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        {{-- Left: Custom W-Chart Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
            <svg class="h-10 w-10 shrink-0" viewBox="0 0 48 48" fill="none">
                <path d="M6 15L14 35L22 20L29 33L40 12" stroke="#0B2C6B" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M32 12H41V21" stroke="#1D70F5" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14 35L22 20L29 33" stroke="#1D70F5" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="leading-none">
                <span class="block font-heading text-base font-extrabold tracking-tight text-[#0B2249]">
                    WORTH MARKET
                </span>
                <span class="mt-0.5 block text-[10px] font-bold tracking-[0.28em] text-[#1D70F5] uppercase">
                    RESEARCH
                </span>
            </div>
        </a>

        {{-- Center: Clean Nav Links --}}
        <nav class="hidden lg:flex items-center gap-1.5 text-[13px] font-semibold text-slate-600">
            <a href="{{ route('home') }}" class="px-3 py-1.5 transition {{ request()->routeIs('home') ? 'border-b-2 border-[#1D70F5] text-[#0B2249] font-bold' : 'hover:text-[#0B2249]' }}">
                Home
            </a>
            <a href="{{ route('about') }}" class="px-3 py-1.5 transition {{ request()->routeIs('about') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                About
            </a>

            {{-- Services Dropdown --}}
            <div class="relative group">
                <a href="{{ route('services') }}" class="inline-flex items-center gap-1 px-3 py-1.5 transition {{ request()->routeIs('services*') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                    Services
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>
                <div class="invisible absolute left-0 top-full w-56 pt-2 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                    <div class="rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('services') }}" class="block rounded-xl px-3 py-2 text-xs font-semibold text-[#0B2249] hover:bg-blue-50">All 14 Research Packs</a>
                        <a href="{{ route('research') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-slate-600 hover:bg-blue-50 hover:text-[#0B2249]">Past Performance (TrackSheet)</a>
                        <a href="{{ route('upcoming.ipo') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-slate-600 hover:bg-blue-50 hover:text-[#0B2249]">Upcoming IPO Watch</a>
                    </div>
                </div>
            </div>

            <a href="{{ route('pricing') }}" class="px-3 py-1.5 transition {{ request()->routeIs('pricing') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                Plans
            </a>
            <a href="{{ route('payment') }}" class="px-3.5 py-1.5 transition {{ request()->routeIs('payment') ? 'rounded-full bg-[#1D70F5] text-white shadow-sm' : 'hover:text-[#0B2249]' }}">
                Payment
            </a>

            {{-- Client & Compliance Dropdown --}}
            <div class="relative group">
                <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 hover:text-[#0B2249]">
                    Compliance
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="invisible absolute right-0 top-full w-64 pt-2 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                    <div class="max-h-[75vh] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <div class="px-3 py-1 text-[10px] font-bold tracking-wider text-slate-400 uppercase">Client Panel</div>
                        <a href="{{ route('mitc') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">MITC / Client KYC</a>
                        <a href="{{ route('service.agreement') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Service Agreement</a>
                        <a href="{{ route('risk.profile') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Risk Profile Wizard</a>
                        <a href="{{ route('mismatch.signature') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Mismatch Signature</a>
                        <a href="{{ route('ipv') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">IPV Verification</a>
                        <div class="my-1.5 border-t border-slate-100"></div>
                        <div class="px-3 py-1 text-[10px] font-bold tracking-wider text-slate-400 uppercase">SEBI Disclosures</div>
                        <a href="{{ route('complaint.board') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Complaint Board</a>
                        <a href="{{ route('investor.charter') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Investor Charter</a>
                        <a href="{{ route('annual.audit') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Annual Compliance Audit</a>
                        <a href="{{ route('grievance.redressal') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Grievance Redressal</a>
                        <a href="{{ route('legal.disclosure') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">SEBI Disclosure</a>
                        <a href="{{ route('legal.trading') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Trading Principles</a>
                        <a href="{{ route('legal.aml') }}" class="block rounded-xl px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Anti-Money Laundering</a>
                    </div>
                </div>
            </div>

            <a href="{{ route('contact') }}" class="px-3 py-1.5 transition {{ request()->routeIs('contact') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                Contact
            </a>
        </nav>

        {{-- Right: Login & Get Started Pill Buttons --}}
        <div class="flex items-center gap-2.5">
            <a href="{{ route('performance.login') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-4 py-1.5 text-xs font-bold text-[#0B2249] transition hover:border-[#1D70F5] hover:text-[#1D70F5]">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                Login
            </a>
            <a href="{{ route('risk.profile') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-[#1D70F5] to-[#0B3B8C] px-4 py-1.5 text-xs font-bold text-white shadow-sm transition hover:opacity-95">
                Get Started →
            </a>

            <button id="mobile-menu-toggle" type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-[#0B2249] lg:hidden" aria-label="Toggle Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobile-menu-drawer" class="hidden border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
        <div class="grid gap-1 text-sm font-medium text-slate-700">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">Home</a>
            <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">About</a>
            <a href="{{ route('services') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">Services</a>
            <a href="{{ route('pricing') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">Plans / Pricing</a>
            <a href="{{ route('payment') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">Payment</a>
            <a href="{{ route('contact') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">Contact</a>
            <div class="my-2 border-t border-slate-100 pt-2 text-xs font-bold text-[#0B2249] uppercase">Client Panel &amp; Compliance</div>
            <a href="{{ route('mitc') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-blue-50">MITC / KYC</a>
            <a href="{{ route('risk.profile') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-blue-50">Risk Profile</a>
            <a href="{{ route('service.agreement') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-blue-50">Service Agreement</a>
            <a href="{{ route('complaint.board') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-blue-50">Complaint Board</a>
            <a href="{{ route('investor.charter') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-blue-50">Investor Charter</a>
            <a href="{{ route('performance.login') }}" class="rounded-lg px-3 py-1.5 text-xs font-bold text-[#1D70F5]">Client Holding Login</a>
        </div>
    </div>
</header>
