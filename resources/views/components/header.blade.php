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

        {{-- Center: Exact Nav Links & Dropdowns --}}
        <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1.5 text-[11px] xl:text-xs font-semibold text-slate-600 whitespace-nowrap">
            <a href="{{ route('home') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('home') ? 'border-b-2 border-[#1D70F5] text-[#0B2249] font-bold' : 'hover:text-[#0B2249]' }}">
                HOME
            </a>
            <a href="{{ route('about') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('about') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                ABOUT
            </a>
            <a href="{{ route('services') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('services*') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                SERVICES
            </a>
            <a href="{{ route('pricing') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('pricing') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                PRICING
            </a>
            <a href="{{ route('payment') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('payment') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                PAYMENT
            </a>
            <a href="{{ route('complaint.board') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('complaint.board') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                COMPLAINT BOARD
            </a>
            <a href="{{ route('investor.charter') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('investor.charter') ? 'rounded-full bg-[#1D70F5] text-white shadow-xs' : 'hover:text-[#0B2249]' }}">
                INVESTOR CHARTER
            </a>

            {{-- CLIENT PANEL Dropdown --}}
            <div class="relative group">
                <button type="button" class="inline-flex items-center gap-1 px-2 xl:px-2.5 py-1.5 transition hover:text-[#0B2249]">
                    CLIENT PANEL
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="invisible absolute left-0 top-full z-50 w-56 pt-2 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                    <div class="rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('mitc') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">MITC</a>
                        <a href="{{ route('service.agreement') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">SERVICE AGREEMENT</a>
                        <a href="{{ route('risk.profile') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">RISK PROFILE</a>
                        <a href="{{ route('mismatch.signature') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Mismatch Signature</a>
                        <a href="{{ route('ipv') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">IPV</a>
                    </div>
                </div>
            </div>

            {{-- MORE Dropdown --}}
            <div class="relative group">
                <button type="button" class="inline-flex items-center gap-1 px-2 xl:px-2.5 py-1.5 transition hover:text-[#0B2249]">
                    MORE
                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="invisible absolute right-0 top-full z-50 w-80 pt-2 opacity-0 transition-all group-hover:visible group-hover:opacity-100">
                    <div class="max-h-[75vh] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <a href="{{ route('contact') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">CONTACT</a>
                        <a href="{{ route('legal.privacy') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">PRIVACY POLICY</a>
                        <a href="{{ route('legal.terms') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">TERMS &amp; CONDITIONS</a>
                        <a href="{{ route('legal.disclaimer') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">DISCLAIMER</a>
                        <a href="{{ route('legal.refund') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">REFUND-POLICY</a>
                        <a href="{{ route('legal.trading') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">TRADING PRINCIPLES OF OUR RECOMMENDATIONS</a>
                        <a href="{{ route('legal.disclosure') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">DISCLOSURE</a>
                        <a href="{{ route('investor.charter') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">INVESTOR CHARTER</a>
                        <a href="{{ route('annual.audit') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">ANNUAL COMPLIANCE AUDIT</a>
                        <a href="{{ route('legal.aml') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">ANTI MONEY LAUNDERING</a>
                        <a href="{{ route('upcoming.ipo') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">UPCOMING IPO</a>
                        <a href="{{ route('grievance.redressal') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">Grievance Redressal / Escalation Matrix</a>
                        <a href="{{ route('performance.login') }}" class="block rounded-xl px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-blue-50 hover:text-[#0B2249]">WMR SPECIAL HOLDING</a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Right: Mobile Menu Button --}}
        <div class="flex items-center gap-2.5 lg:hidden">
            <button id="mobile-menu-toggle" type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-[#0B2249]" aria-label="Toggle Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div id="mobile-menu-drawer" class="hidden max-h-[80vh] overflow-y-auto border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
        <div class="grid gap-1 text-xs font-semibold text-slate-700">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">HOME</a>
            <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">ABOUT</a>
            <a href="{{ route('services') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">SERVICES</a>
            <a href="{{ route('pricing') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">PRICING</a>
            <a href="{{ route('payment') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">PAYMENT</a>
            <a href="{{ route('complaint.board') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">COMPLAINT BOARD</a>
            <a href="{{ route('investor.charter') }}" class="rounded-lg px-3 py-2 hover:bg-blue-50">INVESTOR CHARTER</a>

            <div class="mt-2 border-t border-slate-100 pt-2 text-[11px] font-bold text-[#0B2249] uppercase">CLIENT PANEL</div>
            <a href="{{ route('mitc') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">MITC</a>
            <a href="{{ route('service.agreement') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">SERVICE AGREEMENT</a>
            <a href="{{ route('risk.profile') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">RISK PROFILE</a>
            <a href="{{ route('mismatch.signature') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">Mismatch Signature</a>
            <a href="{{ route('ipv') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">IPV</a>

            <div class="mt-2 border-t border-slate-100 pt-2 text-[11px] font-bold text-[#0B2249] uppercase">MORE</div>
            <a href="{{ route('contact') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">CONTACT</a>
            <a href="{{ route('legal.privacy') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">PRIVACY POLICY</a>
            <a href="{{ route('legal.terms') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">TERMS &amp; CONDITIONS</a>
            <a href="{{ route('legal.disclaimer') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">DISCLAIMER</a>
            <a href="{{ route('legal.refund') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">REFUND-POLICY</a>
            <a href="{{ route('legal.trading') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">TRADING PRINCIPLES OF OUR RECOMMENDATIONS</a>
            <a href="{{ route('legal.disclosure') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">DISCLOSURE</a>
            <a href="{{ route('investor.charter') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">INVESTOR CHARTER</a>
            <a href="{{ route('annual.audit') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">ANNUAL COMPLIANCE AUDIT</a>
            <a href="{{ route('legal.aml') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">ANTI MONEY LAUNDERING</a>
            <a href="{{ route('upcoming.ipo') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">UPCOMING IPO</a>
            <a href="{{ route('grievance.redressal') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">Grievance Redressal / Escalation Matrix</a>
            <a href="{{ route('performance.login') }}" class="rounded-lg px-3 py-1.5 hover:bg-blue-50">WMR SPECIAL HOLDING</a>
        </div>
    </div>
</header>
