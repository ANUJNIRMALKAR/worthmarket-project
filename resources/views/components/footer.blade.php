@php
    $site = \App\Data\WmrData::site();
@endphp

<footer class="bg-[#0A192F] text-slate-300 border-t border-slate-800">
    <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Col 1: Contact & SEBI Registration --}}
            <div class="space-y-3 text-xs leading-relaxed">
                <h3 class="font-heading text-sm font-bold tracking-wider text-white uppercase">Contact &amp; Registration</h3>
                <p><strong class="text-white">Research Analyst:</strong> {{ $site['proprietor'] }} ({{ $site['entity_type'] }})</p>
                <p><strong class="text-white">SEBI Reg. No.:</strong> <span class="font-mono text-blue-300">{{ $site['sebi_ra_no'] }}</span> (Former IA: {{ $site['former_ia_no'] }})</p>
                <p><strong class="text-white">BSE Enlistment No.:</strong> <span class="font-mono text-blue-300">{{ $site['bse_enlistment'] }}</span></p>
                <p><strong class="text-white">Validity:</strong> {{ $site['validity'] }}</p>
                <p><strong class="text-white">Vadodara Office:</strong> {{ $site['address_vadodara'] }}</p>
                <p><strong class="text-white">Indore Office:</strong> {{ $site['address_indore'] }}</p>
                <p><strong class="text-white">SEBI Local Office:</strong> {{ $site['sebi_office'] }}</p>
                <p class="pt-1">
                    <strong class="text-white">Phone:</strong> <a href="tel:+91{{ $site['phone'] }}" class="text-blue-300 hover:underline">{{ $site['phone'] }}</a><br>
                    <strong class="text-white">Email:</strong> <a href="mailto:{{ $site['email'] }}" class="text-blue-300 hover:underline">{{ $site['email'] }}</a>
                </p>
            </div>

            {{-- Col 2: Client Panel --}}
            <div>
                <h3 class="font-heading text-sm font-bold tracking-wider text-white uppercase">Client Panel</h3>
                <ul class="mt-4 space-y-2.5 text-xs">
                    <li><a href="{{ route('mitc') }}" class="hover:text-white transition">MITC (Client KYC Onboarding)</a></li>
                    <li><a href="{{ route('service.agreement') }}" class="hover:text-white transition">Service Agreement</a></li>
                    <li><a href="{{ route('risk.profile') }}" class="hover:text-white transition">Risk Profile Assessment</a></li>
                    <li><a href="{{ route('mismatch.signature') }}" class="hover:text-white transition">Mismatch Signature Upload</a></li>
                    <li><a href="{{ route('ipv') }}" class="hover:text-white transition">In-Person Verification (IPV)</a></li>
                </ul>
            </div>

            {{-- Col 3: Quick Links --}}
            <div>
                <h3 class="font-heading text-sm font-bold tracking-wider text-white uppercase">Quick Links</h3>
                <ul class="mt-4 space-y-2.5 text-xs">
                    <li><a href="{{ route('services') }}" class="hover:text-white transition">Services Catalog</a></li>
                    <li><a href="{{ route('pricing') }}" class="hover:text-white transition">Pricing Plans</a></li>
                    <li><a href="{{ route('payment') }}" class="hover:text-white transition">Payment &amp; UPI QR</a></li>
                    <li><a href="{{ route('research') }}" class="hover:text-white transition">Past Performance (TrackSheet)</a></li>
                    <li><a href="{{ route('performance.login') }}" class="hover:text-white transition">WMR Special Holding</a></li>
                    <li><a href="{{ route('complaint.board') }}" class="hover:text-white transition">SEBI Complaint Board</a></li>
                    <li><a href="{{ route('grievance.redressal') }}" class="hover:text-white transition">Grievance Redressal</a></li>
                </ul>
            </div>

            {{-- Col 4: Subscription News & WhatsApp --}}
            <div>
                <h3 class="font-heading text-sm font-bold tracking-wider text-white uppercase">Subscription News</h3>
                <p class="mt-4 text-xs leading-relaxed text-slate-400">
                    Subscribe to our newsletter to receive important SEBI updates, market notes, and research announcements.
                </p>

                <form onsubmit="event.preventDefault(); document.getElementById('newsletter-static-msg').classList.remove('hidden');" class="mt-4 flex flex-col gap-2">
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="Enter your email address"
                        class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-3.5 py-2.5 text-xs text-white placeholder-slate-400 focus:border-blue-400 focus:outline-none"
                    >
                    <button type="submit" class="rounded-xl bg-[#2563EB] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-500">
                        Subscribe
                    </button>
                </form>

                <p id="newsletter-static-msg" class="mt-2 hidden text-xs text-emerald-400">Subscribed to Worth Market Research updates.</p>

                <div class="mt-5 flex items-center gap-3">
                    <a href="{{ $site['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-1.5 text-xs font-medium text-emerald-400 hover:border-emerald-500 transition">
                        WhatsApp Support
                    </a>
                    <a href="{{ route('contact') }}" class="rounded-lg border border-slate-700 bg-slate-900/60 px-3 py-1.5 text-xs font-medium text-blue-300 hover:border-blue-400 transition">
                        Contact Desk
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-slate-800 bg-[#061024] py-4">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} {{ $site['name'] }}. All Rights Reserved.</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('legal.privacy') }}" class="hover:text-white">Privacy Policy</a>
                <a href="{{ route('legal.terms') }}" class="hover:text-white">Terms</a>
                <a href="{{ route('legal.disclaimer') }}" class="hover:text-white">Disclaimer</a>
                <a href="{{ route('legal.refund') }}" class="hover:text-white">Refund Policy</a>
            </div>
        </div>
    </div>
</footer>
