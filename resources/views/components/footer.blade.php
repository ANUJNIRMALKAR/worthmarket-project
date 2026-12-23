@php
    $site = \App\Data\WmrData::site();
@endphp

<footer class="relative mt-8 overflow-hidden bg-gradient-to-b from-[#0B2C6B] to-[#06183D] text-slate-200">
    {{-- Top Curved Wave Accent --}}
    <div class="w-full overflow-hidden leading-none bg-white">
        <svg class="relative block h-8 w-full text-[#0B2C6B]" viewBox="0 0 1200 40" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,40 L0,15 C320,42 780,-10 1200,22 L1200,40 Z"></path>
        </svg>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Top Brand & Trust Strip (Matching Mockup Footer) --}}
        <div class="flex flex-col items-start justify-between gap-6 border-b border-white/15 pb-8 md:flex-row md:items-center">
            <div class="flex items-center gap-3">
                <svg class="h-9 w-9 shrink-0" viewBox="0 0 48 48" fill="none">
                    <path d="M6 15L14 35L22 20L29 33L40 12" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M32 12H41V21" stroke="#60A5FA" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <div class="leading-none">
                    <span class="block font-heading text-base font-extrabold tracking-tight text-white">WORTH MARKET</span>
                    <span class="mt-0.5 block text-[10px] font-bold tracking-[0.28em] text-blue-300 uppercase">RESEARCH</span>
                </div>
            </div>

            <div class="text-xs text-blue-100">
                <p class="font-semibold text-white">Research &nbsp;•&nbsp; Analyze &nbsp;•&nbsp; Grow</p>
                <p class="mt-0.5 text-blue-200/80">Your Trusted Market Research Partner • SEBI RA {{ $site['sebi_ra_no'] }}</p>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#0B2C6B] text-xs font-bold hover:bg-blue-200 transition">W</a>
                <a href="{{ route('contact') }}" aria-label="Email" class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#0B2C6B] text-xs font-bold hover:bg-blue-200 transition">@</a>
                <a href="tel:+91{{ $site['phone'] }}" aria-label="Phone" class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#0B2C6B] text-xs font-bold hover:bg-blue-200 transition">C</a>
            </div>

            <div class="flex items-center gap-2.5 rounded-xl bg-white/10 px-4 py-2 text-xs font-semibold text-white">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-400 text-[#06183D] font-bold">✓</span>
                <div>
                    <span class="block leading-tight">100% Secure</span>
                    <span class="block text-[10px] font-normal text-blue-200">SEBI Compliant</span>
                </div>
            </div>
        </div>

        {{-- Compact Regulatory & Quick Links Grid --}}
        <div class="mt-8 grid gap-8 text-xs md:grid-cols-2 lg:grid-cols-4">
            <div class="space-y-1.5 text-blue-100/90">
                <p class="font-bold text-white uppercase">Registration &amp; Offices</p>
                <p>Proprietor: <strong class="text-white">{{ $site['proprietor'] }}</strong> ({{ $site['entity_type'] }})</p>
                <p>SEBI RA: <span class="font-mono text-white">{{ $site['sebi_ra_no'] }}</span> | BSE: <span class="font-mono text-white">{{ $site['bse_enlistment'] }}</span></p>
                <p>Vadodara: {{ $site['address_vadodara'] }}</p>
                <p>Indore: {{ $site['address_indore'] }}</p>
            </div>

            <div>
                <p class="font-bold text-white uppercase">Client Panel</p>
                <ul class="mt-2.5 space-y-1.5 text-blue-100/85">
                    <li><a href="{{ route('mitc') }}" class="hover:text-white">MITC / Client KYC</a></li>
                    <li><a href="{{ route('service.agreement') }}" class="hover:text-white">Service Agreement</a></li>
                    <li><a href="{{ route('risk.profile') }}" class="hover:text-white">Risk Profile</a></li>
                    <li><a href="{{ route('mismatch.signature') }}" class="hover:text-white">Mismatch Signature</a></li>
                    <li><a href="{{ route('ipv') }}" class="hover:text-white">IPV Verification</a></li>
                </ul>
            </div>

            <div>
                <p class="font-bold text-white uppercase">Compliance</p>
                <ul class="mt-2.5 space-y-1.5 text-blue-100/85">
                    <li><a href="{{ route('complaint.board') }}" class="hover:text-white">SEBI Complaint Board</a></li>
                    <li><a href="{{ route('investor.charter') }}" class="hover:text-white">Investor Charter</a></li>
                    <li><a href="{{ route('annual.audit') }}" class="hover:text-white">Annual Compliance Audit</a></li>
                    <li><a href="{{ route('grievance.redressal') }}" class="hover:text-white">Grievance Redressal</a></li>
                    <li><a href="{{ route('legal.disclosure') }}" class="hover:text-white">SEBI Disclosure</a></li>
                </ul>
            </div>

            <div>
                <p class="font-bold text-white uppercase">Policies &amp; Support</p>
                <ul class="mt-2.5 space-y-1.5 text-blue-100/85">
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-white">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('legal.disclaimer') }}" class="hover:text-white">Disclaimer</a></li>
                    <li><a href="{{ route('legal.refund') }}" class="hover:text-white">Refund Policy</a></li>
                    <li><button type="button" onclick="document.getElementById('myModalwmr').classList.remove('hidden')" class="hover:text-white text-left">WMR Messenger (Android)</button></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Contact: {{ $site['phone'] }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    {{-- WMR Messenger Modal (#myModalwmr parity) --}}
    <div id="myModalwmr" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-xs">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white text-slate-800 shadow-2xl">
            <div class="flex items-center justify-between bg-[#0B2C6B] px-6 py-4 text-white">
                <div>
                    <p class="text-[10px] font-bold tracking-wider text-blue-200 uppercase">Official Delivery App</p>
                    <h3 class="font-heading text-base font-bold">WMR Messenger</h3>
                </div>
                <button type="button" onclick="document.getElementById('myModalwmr').classList.add('hidden')" class="rounded-lg p-1 text-blue-200 hover:bg-white/10 hover:text-white">✕</button>
            </div>
            <div class="space-y-4 p-6 text-xs leading-relaxed text-slate-600">
                <p>
                    <strong class="text-[#0B2249]">WMR Messenger</strong> is our dedicated real-time research call delivery
                    application. Please note that the WMR Messenger app currently runs only on <strong>Android</strong> devices.
                </p>
                <p>
                    For activation or login assistance after completing your <a href="{{ route('mitc') }}" class="font-semibold text-[#1D70F5] underline">MITC / KYC</a>
                    and <a href="{{ route('risk.profile') }}" class="font-semibold text-[#1D70F5] underline">Risk Profile</a>, contact our support desk on
                    <span class="font-mono font-bold text-[#0B2249]">{{ $site['phone'] }}</span> or <span class="font-semibold">{{ $site['email'] }}</span>.
                </p>
                <div class="pt-2 text-right">
                    <button type="button" onclick="document.getElementById('myModalwmr').classList.add('hidden')" class="rounded-full bg-[#0B2C6B] px-5 py-2 text-xs font-semibold text-white hover:bg-[#1D70F5]">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10 bg-[#051333] py-3.5 text-center text-[11px] text-blue-200/80">
        &copy; {{ date('Y') }} {{ $site['name'] }}. All Rights Reserved. | Investment in securities market are subject to market risks.
    </div>
</footer>
