@php
    $site = \App\Data\WmrData::site();
@endphp

{{-- Sticky Soft-Green Fintech Navbar --}}
<header class="sticky top-0 z-40 border-b border-emerald-200/70 bg-[#F2F9F5]/95 backdrop-blur-md">
    <div class="border-b border-emerald-900/30 bg-[#042F24] py-1.5 text-xs text-emerald-50">
        <marquee behavior="scroll" direction="left" scrollamount="5" onmouseover="this.stop();" onmouseout="this.start();" class="block">
            <span class="inline-flex items-center gap-6">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 fill-[#25D366]" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.47 0 .11 5.36.11 11.95c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.9 11.9 0 0 0 5.83 1.49h.01c6.59 0 11.95-5.36 11.95-11.95 0-3.19-1.24-6.19-3.5-8.43Zm-8.46 18.36h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.7.97.99-3.6-.24-.37a9.9 9.9 0 0 1-1.52-5.29c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.9a9.84 9.84 0 0 1 2.9 7.01c0 5.46-4.44 9.89-9.93 9.89Zm5.43-7.41c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35Z"/></svg>
                    WhatsApp: <a href="tel:+91{{ $site['phone'] }}" class="font-mono font-semibold text-[#4ADE80] hover:underline">+91 {{ $site['phone'] }}</a>
                </span>
                <span class="text-emerald-700">|</span>
                <span>
                    Email: <a href="mailto:{{ $site['email'] }}" class="font-semibold text-emerald-300 hover:underline">{{ $site['email'] }}</a>
                </span>
            </span>
        </marquee>
    </div>

    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-1 sm:px-6 lg:px-8">
        {{-- Left: Official Worth Market Logo + Name --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
            <div class="h-16 w-16 sm:h-[74px] sm:w-[74px] shrink-0 overflow-hidden rounded-full border border-emerald-200 bg-white shadow-2xs transition-transform duration-200 group-hover:scale-105">
                <img
                    src="{{ asset('images/worth-logo.jpg') }}"
                    alt="Worth Market Research"
                    class="h-full w-full object-contain"
                />
            </div>
            <div class="leading-none">
                <span class="block font-heading text-base font-extrabold tracking-tight text-[#064E3B]">
                    WORTH MARKET
                </span>
                <span class="mt-0.5 block text-[10px] font-bold tracking-[0.28em] text-[#059669] uppercase">
                    RESEARCH
                </span>
            </div>
        </a>

        {{-- Center: Exact Nav Links & Dropdowns --}}
        <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1.5 text-[11px] xl:text-xs font-semibold text-slate-700 whitespace-nowrap">
            <a href="{{ route('home') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('home') ? 'border-b-2 border-[#059669] text-[#064E3B] font-bold' : 'hover:text-[#064E3B]' }}">
                HOME
            </a>
            <a href="{{ route('about') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('about') ? 'rounded-full bg-[#047857] text-white shadow-xs' : 'hover:text-[#064E3B]' }}">
                ABOUT
            </a>
            <a href="{{ route('services') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('services*') ? 'rounded-full bg-[#047857] text-white shadow-xs' : 'hover:text-[#064E3B]' }}">
                SERVICES
            </a>
            <a href="{{ route('pricing') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('pricing') ? 'rounded-full bg-[#047857] text-white shadow-xs' : 'hover:text-[#064E3B]' }}">
                PRICING
            </a>
            <a href="{{ route('payment') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('payment') ? 'rounded-full bg-[#047857] text-white shadow-xs' : 'hover:text-[#064E3B]' }}">
                PAYMENT
            </a>
            <a href="{{ route('complaint.board') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('complaint.board') ? 'rounded-full bg-[#047857] text-white shadow-xs' : 'hover:text-[#064E3B]' }}">
                COMPLAINT BOARD
            </a>
            <a href="{{ route('investor.charter') }}" class="px-2 xl:px-2.5 py-1.5 transition {{ request()->routeIs('investor.charter') ? 'rounded-full bg-[#047857] text-white shadow-xs' : 'hover:text-[#064E3B]' }}">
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
