@props(['title', 'breadcrumb' => null, 'subtitle' => null])

<section class="relative overflow-hidden bg-gradient-to-br from-[#0A192F] via-[#0F294A] to-[#1E3A8A] py-14 text-white">
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#93C5FD 1px, transparent 1px); background-size: 24px 24px;"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold tracking-wider text-blue-200 uppercase">
                    Worth Market Research • SEBI RA INH000025841
                </span>
                <h1 class="mt-3 font-heading text-3xl font-extrabold tracking-tight sm:text-4xl">
                    {{ $title }}
                </h1>
                @if($subtitle)
                    <p class="mt-2 max-w-2xl text-sm text-blue-100/90">{{ $subtitle }}</p>
                @endif
            </div>
            @if($breadcrumb)
                <nav class="text-xs font-medium text-blue-200">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <span class="mx-2">/</span>
                    <span class="text-white">{{ $breadcrumb }}</span>
                </nav>
            @endif
        </div>
    </div>
</section>
