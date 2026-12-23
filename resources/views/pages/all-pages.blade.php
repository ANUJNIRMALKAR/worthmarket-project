<x-app-layout title="All 20 Pages Screenshot Gallery | Worth Market Research">
    <section class="border-b border-slate-200 bg-[#0B2249] py-10 text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold tracking-wider text-blue-200 uppercase">
                All-in-One Screenshot Gallery • 20 Pages
            </span>
            <h1 class="mt-3 font-heading text-3xl font-extrabold">
                Worth Market Research — All Pages Visual Board
            </h1>
            <p class="mt-1 text-sm text-blue-200">
                Real rendered screenshots of every page in your project, displayed together on one page. Click any screenshot to zoom.
            </p>
        </div>
    </section>

    @php
        $screens = [
            ['num' => '01', 'title' => 'Home Page', 'route' => '/', 'img' => '01-home.png'],
            ['num' => '02', 'title' => 'About Us & Timeline', 'route' => '/about', 'img' => '02-about.png'],
            ['num' => '03', 'title' => 'Services Catalog (14 Packs)', 'route' => '/services', 'img' => '03-services.png'],
            ['num' => '04', 'title' => 'Service Details (MCX Pack)', 'route' => '/service-details/1', 'img' => '04-service-details.png'],
            ['num' => '05', 'title' => 'Pricing Plans (15 Packs)', 'route' => '/pricing', 'img' => '05-pricing.png'],
            ['num' => '06', 'title' => 'Secure Payment Portal', 'route' => '/payment', 'img' => '06-payment.png'],
            ['num' => '07', 'title' => 'Contact Us', 'route' => '/contact', 'img' => '07-contact.png'],
            ['num' => '08', 'title' => 'Past Performance (TrackSheet)', 'route' => '/research', 'img' => '08-research.png'],
            ['num' => '09', 'title' => 'WMR Special Holding Login', 'route' => '/performance-login', 'img' => '09-performance-login.png'],
            ['num' => '10', 'title' => 'Client Panel: MITC / KYC', 'route' => '/mitc', 'img' => '10-mitc.png'],
            ['num' => '11', 'title' => 'Client Panel: Service Agreement', 'route' => '/service-agreement', 'img' => '11-service-agreement.png'],
            ['num' => '12', 'title' => 'Client Panel: Risk Profile Wizard', 'route' => '/risk-profile', 'img' => '12-risk-profile.png'],
            ['num' => '13', 'title' => 'Client Panel: Mismatch Signature', 'route' => '/mismatch-signature', 'img' => '13-mismatch-signature.png'],
            ['num' => '14', 'title' => 'Client Panel: IPV Verification', 'route' => '/ipv', 'img' => '14-ipv.png'],
            ['num' => '15', 'title' => 'SEBI Complaint Board', 'route' => '/complaint-board', 'img' => '15-complaint-board.png'],
            ['num' => '16', 'title' => 'SEBI Investor Charter', 'route' => '/investor-charter', 'img' => '16-investor-charter.png'],
            ['num' => '17', 'title' => 'Annual Compliance Audit', 'route' => '/annual-compliance-audit', 'img' => '17-annual-compliance-audit.png'],
            ['num' => '18', 'title' => 'Grievance Redressal Matrix', 'route' => '/grievance-redressal', 'img' => '18-grievance-redressal.png'],
            ['num' => '19', 'title' => 'Upcoming IPO Watch', 'route' => '/upcoming-ipo', 'img' => '19-upcoming-ipo.png'],
            ['num' => '20', 'title' => 'Legal & Policy (Privacy Policy)', 'route' => '/privacy-policy', 'img' => '20-privacy-policy.png'],
        ];
    @endphp

    <section class="bg-slate-100 py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-2">
                @foreach($screens as $s)
                    <div class="overflow-hidden rounded-2xl border border-slate-300 bg-white shadow-md">
                        <div class="flex items-center justify-between border-b border-slate-200 bg-slate-50 px-5 py-3 text-xs">
                            <div class="font-bold text-[#0B2249]">
                                <span class="mr-2 rounded bg-[#0B2C6B] px-2 py-0.5 font-mono text-[10px] text-white">{{ $s['num'] }}</span>
                                {{ $s['title'] }}
                            </div>
                            <a href="{{ url($s['route']) }}" class="font-mono font-semibold text-[#1D70F5] hover:underline">
                                {{ $s['route'] }} →
                            </a>
                        </div>
                        <a href="{{ asset('screenshots/' . $s['img']) }}" target="_blank" class="block bg-slate-50 p-3">
                            <img
                                src="{{ asset('screenshots/' . $s['img']) }}"
                                alt="{{ $s['title'] }}"
                                loading="lazy"
                                class="w-full rounded-xl border border-slate-200 shadow-xs transition hover:scale-[1.01]"
                            >
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
