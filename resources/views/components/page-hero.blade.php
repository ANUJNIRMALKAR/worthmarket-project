@props(['title', 'breadcrumb' => null, 'subtitle' => null])

<section class="relative overflow-hidden bg-gradient-to-br from-[#F2F7FF] via-[#E5F0FF] to-[#CCE1FF] py-12 border-b border-blue-100">
    {{-- Bottom-Right Navy Wave --}}
    <svg class="pointer-events-none absolute right-0 bottom-0 h-28 w-2/3 text-[#0B3B8C]" viewBox="0 0 800 120" preserveAspectRatio="none" fill="currentColor">
        <path d="M180 120 C400 110 560 40 800 0 L800 120 Z" opacity="0.12"/>
        <path d="M360 120 C540 105 680 60 800 25 L800 120 Z" opacity="0.9"/>
    </svg>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-white px-3.5 py-1 text-[11px] font-bold text-[#0B2249] shadow-2xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#1D70F5]"></span>
                    Worth Market Research • SEBI RA INH000025841
                </span>
                <h1 class="mt-3 font-heading text-3xl font-extrabold tracking-tight text-[#0B2249] sm:text-4xl">
                    {{ $title }}
                </h1>
                @if($subtitle)
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">{{ $subtitle }}</p>
                @endif
            </div>
            @if($breadcrumb)
                <nav class="rounded-full bg-white/90 px-4 py-1.5 text-xs font-semibold text-slate-600 shadow-2xs shrink-0">
                    <a href="{{ route('home') }}" class="hover:text-[#1D70F5]">Home</a>
                    <span class="mx-2 text-slate-400">/</span>
                    <span class="text-[#0B2249]">{{ $breadcrumb }}</span>
                </nav>
            @endif
        </div>
    </div>
</section>
