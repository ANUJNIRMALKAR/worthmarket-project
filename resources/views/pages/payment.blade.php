@php
    $site = \App\Data\WmrData::site();
@endphp

<x-app-layout title="Secure Payment Portal | Worth Market Research">
    {{-- Ice-Blue & Navy Fintech Hero Banner (Matching Reference Image) --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#F4F9FF] via-[#E5F0FF] to-[#CBE0FF] py-14 sm:py-16">
        {{-- Bottom-Right Curved Navy Wave --}}
        <svg class="pointer-events-none absolute right-0 bottom-0 h-28 w-full text-[#0B3B8C]" viewBox="0 0 1440 120" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,120 L0,105 C420,115 940,40 1440,5 L1440,120 Z" opacity="0.12" />
            <path d="M520,120 C880,110 1160,55 1440,15 L1440,120 Z" opacity="0.95" />
        </svg>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left Content --}}
            <div class="lg:col-span-6">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/80 bg-white px-4 py-1.5 text-xs font-semibold text-[#0B2249] shadow-2xs">
                    <span class="flex h-4 w-4 items-center justify-center rounded-full bg-[#0B2C6B] text-[9px] text-white">🔒</span>
                    Secure Payment Portal
                </span>

                <h1 class="mt-5 font-heading text-4xl font-extrabold tracking-tight text-[#0B2249] sm:text-5xl">
                    Simple. Secure. <span class="text-[#1D70F5]">Transparent.</span>
                </h1>

                <p class="mt-4 max-w-lg text-base leading-relaxed text-slate-600">
                    Complete your subscription payment through our verified and trusted SEBI-compliant payment channels.
                </p>

                <div class="mt-7">
                    <a href="#payment-methods" class="inline-flex items-center gap-2 rounded-full bg-[#0B2C6B] px-7 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-[#1D70F5]">
                        Choose Payment Method ↓
                    </a>
                </div>
            </div>

            {{-- Right 3D-Style Vector Fintech Illustration --}}
            <div class="flex justify-center lg:col-span-6 lg:justify-end">
                <svg class="w-full max-w-md drop-shadow-xl" viewBox="0 0 460 280" fill="none">
                    {{-- Background Rising Chart Bars --}}
                    <rect x="35" y="190" width="18" height="45" rx="4" fill="#BFDBFE" opacity="0.7" />
                    <rect x="62" y="165" width="18" height="70" rx="4" fill="#93C5FD" opacity="0.7" />
                    <rect x="89" y="140" width="18" height="95" rx="4" fill="#60A5FA" opacity="0.6" />
                    <rect x="370" y="120" width="20" height="100" rx="4" fill="#93C5FD" opacity="0.45" />
                    <rect x="398" y="95" width="20" height="125" rx="4" fill="#60A5FA" opacity="0.45" />
                    <path d="M335 120 L430 45 M412 45 H430 V63" stroke="#60A5FA" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" opacity="0.7"/>

                    {{-- Navy Credit/Bank Card --}}
                    <g transform="rotate(-12 260 110)">
                        <rect x="200" y="45" width="175" height="112" rx="14" fill="url(#cardGrad)" />
                        <rect x="218" y="88" width="26" height="20" rx="4" fill="#FBBF24" />
                        <path d="M342 75 C348 82 348 92 342 99 M350 70 C358 80 358 94 350 104" stroke="#93C5FD" stroke-width="2.5" stroke-linecap="round"/>
                    </g>

                    {{-- Shield with Padlock --}}
                    <path d="M180 42 L245 64 V124 C245 166 216 196 180 212 C144 196 115 166 115 124 V64 L180 42 Z" fill="url(#shieldGrad)" stroke="#FFFFFF" stroke-width="5"/>
                    <rect x="160" y="114" width="40" height="34" rx="7" fill="#FFFFFF" />
                    <path d="M168 114 V103 C168 95 192 95 192 103 V114" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" />
                    <circle cx="180" cy="129" r="4" fill="#0B2C6B" />

                    {{-- Payment Secure Receipt --}}
                    <g transform="rotate(8 340 175)">
                        <rect x="290" y="115" width="108" height="126" rx="12" fill="#FFFFFF" />
                        <circle cx="344" cy="148" r="16" fill="#1D70F5" />
                        <path d="M337 148 L342 153 L352 143" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />
                        <text x="344" y="185" text-anchor="middle" fill="#0B2249" font-size="13" font-weight="700" font-family="sans-serif">Payment</text>
                        <text x="344" y="201" text-anchor="middle" fill="#1D70F5" font-size="13" font-weight="700" font-family="sans-serif">Secure</text>
                    </g>

                    <defs>
                        <linearGradient id="shieldGrad" x1="115" y1="42" x2="245" y2="212" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#2563EB" />
                            <stop offset="100%" stop-color="#0B2C6B" />
                        </linearGradient>
                        <linearGradient id="cardGrad" x1="200" y1="45" x2="375" y2="157" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#1D4ED8" />
                            <stop offset="100%" stop-color="#081E4A" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </div>
    </section>

    {{-- Main Payment Methods & Notice Section --}}
    <section class="bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div id="wmr-payment-section" data-upi="{{ $site['upi_id'] }}" data-holder="{{ $site['upi_holder'] }}"></div>
        </div>
    </section>
</x-app-layout>
