@props(['title', 'breadcrumb' => null, 'subtitle' => null, 'image' => null])

@php
    $routeName = request()->route()?->getName() ?? '';
    $defaultImages = [
        'about' => 'images/heroes/about.jpg',
        'services' => 'images/heroes/services.jpg',
        'service.details' => 'images/heroes/service-details.jpg',
        'pricing' => 'images/heroes/pricing.jpg',
        'research' => 'images/heroes/research.jpg',
        'upcoming.ipo' => 'images/heroes/upcoming-ipo.jpg',
        'mitc' => 'images/heroes/mitc.jpg',
        'service.agreement' => 'images/heroes/service-agreement.jpg',
        'risk.profile' => 'images/heroes/risk-profile.jpg',
        'mismatch.signature' => 'images/heroes/mismatch-signature.jpg',
        'ipv' => 'images/heroes/ipv.jpg',
        'complaint.board' => 'images/heroes/complaint-board.jpg',
        'investor.charter' => 'images/heroes/investor-charter.jpg',
        'annual.audit' => 'images/heroes/annual-audit.jpg',
        'grievance.redressal' => 'images/heroes/grievance-redressal.jpg',
        'legal.disclosure' => 'images/heroes/disclosure.jpg',
        'legal.privacy' => 'images/heroes/privacy.jpg',
        'legal.terms' => 'images/heroes/terms.jpg',
        'legal.disclaimer' => 'images/heroes/disclaimer.jpg',
        'legal.refund' => 'images/heroes/refund.jpg',
        'contact' => 'images/heroes/contact.jpg',
    ];
    $bgImage = $image ?? asset($defaultImages[$routeName] ?? 'images/heroes/about.jpg');
@endphp

<section class="relative overflow-hidden border-b border-slate-200 py-16 sm:py-20">
    {{-- Full-Visibility Page-Specific Background Image (Ready for dynamic CMS/DB binding later) --}}
    <img
        src="{{ $bgImage }}"
        alt="{{ $title }}"
        class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
    />

    {{-- Subtle Scrim Only for Text Legibility (Keeps Background Image Vivid & Clear) --}}
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#04102B]/65 via-[#04102B]/35 to-[#04102B]/15"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-[#04102B]/45 px-3.5 py-1 text-[11px] font-bold text-white backdrop-blur-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                    Worth Market Research &bull; SEBI RA INH000025841
                </span>
                <h1 class="mt-3.5 font-heading text-3xl font-extrabold tracking-tight text-white drop-shadow-sm sm:text-4xl">
                    {{ $title }}
                </h1>
                @if($subtitle)
                    <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-white/95 drop-shadow-xs">{{ $subtitle }}</p>
                @endif
            </div>
            @if($breadcrumb)
                <nav class="shrink-0 rounded-full border border-white/30 bg-[#04102B]/45 px-4 py-1.5 text-xs font-semibold text-white backdrop-blur-sm">
                    <a href="{{ route('home') }}" class="transition hover:text-sky-300">Home</a>
                    <span class="mx-2 text-white/60">/</span>
                    <span class="text-sky-200">{{ $breadcrumb }}</span>
                </nav>
            @endif
        </div>
    </div>
</section>
