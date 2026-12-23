@php
    $site = \App\Data\WmrData::site();
@endphp

{{-- Top Navy Utility Bar --}}
<div class="bg-[#0A192F] text-slate-200 border-b border-white/10">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
            <a href="tel:+91{{ $site['phone'] }}" class="inline-flex items-center gap-1.5 font-medium text-white hover:text-blue-300 transition">
                <span>Call:</span>
                <span class="font-mono">{{ $site['phone'] }}</span>
            </a>
            <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-1.5 text-slate-300 hover:text-white transition">
                <span>Email:</span>
                <span>{{ $site['email'] }}</span>
            </a>
        </div>
        <div class="flex items-center gap-3 text-[11px] text-blue-200">
            <span class="rounded bg-white/10 px-2 py-0.5 font-mono font-semibold text-white">
                SEBI RA: {{ $site['sebi_ra_no'] }}
            </span>
            <span class="hidden sm:inline text-slate-300">
                BSE Enlistment: <strong class="font-mono text-white">{{ $site['bse_enlistment'] }}</strong>
            </span>
        </div>
    </div>
</div>

{{-- Sticky White Navbar --}}
<header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-md shadow-xs">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0A192F] text-white font-heading font-extrabold text-sm tracking-tight shadow-sm group-hover:bg-[#1E3A8A] transition">
                WMR
            </div>
            <div class="leading-tight">
                <span class="block font-heading text-base font-extrabold text-[#0A192F] tracking-tight">
                    WORTH MARKET
                </span>
                <span class="block text-[10px] font-semibold tracking-widest text-[#1E3A8A] uppercase">
                    Research Analyst
                </span>
            </div>
        </a>

        {{-- Desktop Navigation (9 Top-Level Items) --}}
        <nav class="hidden lg:flex items-center gap-1 text-xs font-semibold tracking-wide text-slate-700">
            <a href="{{ route('home') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('home') ? 'text-[#0A192F] bg-slate-100' : '' }}">HOME</a>
            <a href="{{ route('about') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('about') ? 'text-[#0A192F] bg-slate-100' : '' }}">ABOUT</a>
            <a href="{{ route('services') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('services*') ? 'text-[#0A192F] bg-slate-100' : '' }}">SERVICES</a>
            <a href="{{ route('pricing') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('pricing') ? 'text-[#0A192F] bg-slate-100' : '' }}">PRICING</a>
            <a href="{{ route('payment') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('payment') ? 'text-[#0A192F] bg-slate-100' : '' }}">PAYMENT</a>
            <a href="{{ route('complaint.board') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('complaint.board') ? 'text-[#0A192F] bg-slate-100' : '' }}">COMPLAINT BOARD</a>
            <a href="{{ route('investor.charter') }}" class="rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F] {{ request()->routeIs('investor.charter') ? 'text-[#0A192F] bg-slate-100' : '' }}">INVESTOR CHARTER</a>

            {{-- CLIENT PANEL Dropdown --}}
            <div class="relative group">
                <button type="button" class="inline-flex items-center gap-1 rounded-lg px-2.5 py-2 hover:bg-slate-100 hover:text-[#0A192F]">
                    CLIENT PANEL
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="invisible absolute right-0 top-full w-56 pt-1 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                    <div class="rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl">
                        <a href="{{ route('mitc') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">MITC / Client KYC</a>
                        <a href="{{ route('service.agreement') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Service Agreement</a>
                        <a href="{{ route('risk.profile') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Risk Profile</a>
                        <a href="{{ route('mismatch.signature') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Mismatch Signature</a>
                        <a href="{{ route('ipv') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">IPV Verification</a>
                    </div>
                </div>
            </div>

            {{-- MORE Dropdown (13 Items) --}}
            <div class="relative group">
                <button type="button" class="inline-flex items-center gap-1 rounded-lg bg-[#0A192F] px-3 py-2 text-white hover:bg-[#1E3A8A] transition">
                    MORE
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="invisible absolute right-0 top-full w-64 pt-1 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                    <div class="max-h-[75vh] overflow-y-auto rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl">
                        <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Contact Us</a>
                        <a href="{{ route('legal.privacy') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Privacy Policy</a>
                        <a href="{{ route('legal.terms') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Terms &amp; Conditions</a>
                        <a href="{{ route('legal.disclaimer') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Disclaimer</a>
                        <a href="{{ route('legal.refund') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Refund Policy</a>
                        <a href="{{ route('legal.trading') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Trading Principles</a>
                        <a href="{{ route('legal.disclosure') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">SEBI Disclosure Document</a>
                        <a href="{{ route('investor.charter') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Investor Charter</a>
                        <a href="{{ route('annual.audit') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Annual Compliance Audit</a>
                        <a href="{{ route('legal.aml') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Anti-Money Laundering (PMLA)</a>
                        <a href="{{ route('upcoming.ipo') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Upcoming IPO</a>
                        <a href="{{ route('grievance.redressal') }}" class="block rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-100 hover:text-[#0A192F]">Grievance Redressal</a>
                        <a href="{{ route('performance.login') }}" class="block rounded-lg px-3 py-2 text-xs font-semibold text-[#1E3A8A] hover:bg-blue-50">WMR Special Holding Login</a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Mobile Hamburger --}}
        <button id="mobile-menu-toggle" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200 p-2 text-[#0A192F] lg:hidden" aria-label="Toggle Menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobile-menu-drawer" class="hidden border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
        <div class="grid gap-1 text-sm font-medium text-slate-700">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Home</a>
            <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">About</a>
            <a href="{{ route('services') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Services</a>
            <a href="{{ route('pricing') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Pricing</a>
            <a href="{{ route('payment') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Payment</a>
            <a href="{{ route('complaint.board') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Complaint Board</a>
            <a href="{{ route('investor.charter') }}" class="rounded-lg px-3 py-2 hover:bg-slate-100">Investor Charter</a>
            <div class="my-2 border-t border-slate-100 pt-2 text-xs font-bold text-[#0A192F] uppercase">Client Panel</div>
            <a href="{{ route('mitc') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">MITC / KYC</a>
            <a href="{{ route('service.agreement') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Service Agreement</a>
            <a href="{{ route('risk.profile') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Risk Profile</a>
            <a href="{{ route('mismatch.signature') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Mismatch Signature</a>
            <a href="{{ route('ipv') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">IPV</a>
            <div class="my-2 border-t border-slate-100 pt-2 text-xs font-bold text-[#0A192F] uppercase">Compliance &amp; More</div>
            <a href="{{ route('contact') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Contact Us</a>
            <a href="{{ route('research') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Past Performance (TrackSheet)</a>
            <a href="{{ route('grievance.redressal') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Grievance Redressal</a>
            <a href="{{ route('annual.audit') }}" class="rounded-lg px-3 py-1.5 text-xs hover:bg-slate-100">Annual Compliance Audit</a>
            <a href="{{ route('performance.login') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-[#1E3A8A] hover:bg-blue-50">WMR Special Holding Login</a>
        </div>
    </div>
</header>

{{-- Compliance Marquee Ticker --}}
<div class="overflow-hidden bg-[#0F294A] py-2 text-xs text-blue-100 border-b border-white/10">
    <div class="wmr-marquee-track gap-12 whitespace-nowrap">
        <span>{{ $site['ticker_notice'] }}</span>
        <span aria-hidden="true">{{ $site['ticker_notice'] }}</span>
    </div>
</div>
