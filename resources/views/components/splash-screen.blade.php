@php
    $site = \App\Data\WmrData::site();
@endphp

<div
    id="wmr-splash"
    aria-hidden="true"
    class="fixed inset-0 z-[9999] flex flex-col items-center justify-center overflow-hidden bg-gradient-to-b from-[#04102B] via-[#06183D] to-[#030B1E] px-6 text-white transition-all duration-700 ease-out"
>
    {{-- Skip only on internal same-site navigation (always show on Home, direct entry, or browser reload) --}}
    <script>
        (() => {
            const navEntry = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
            const isReload = navEntry && navEntry.type === 'reload';
            const isHome = @json(request()->routeIs('home'));
            const sameOriginReferrer = document.referrer && document.referrer.startsWith(window.location.origin);

            if (!isHome && !isReload && sameOriginReferrer && sessionStorage.getItem('wmr_splash_seen') === '1') {
                document.getElementById('wmr-splash').style.display = 'none';
            }
        })();
    </script>

    {{-- Subtle architectural dot-grid & ambient glow --}}
    <div
        class="pointer-events-none absolute inset-0 opacity-20"
        style="background-image: radial-gradient(rgba(147, 197, 253, 0.35) 1px, transparent 1px); background-size: 24px 24px; mask-image: radial-gradient(circle at 50% 45%, black 10%, transparent 68%); -webkit-mask-image: radial-gradient(circle at 50% 45%, black 10%, transparent 68%);"
    ></div>
    <div class="pointer-events-none absolute top-1/2 left-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-500/15 blur-3xl"></div>

    {{-- Centerpiece --}}
    <div class="relative flex flex-col items-center text-center">
        {{-- Animated W-Chart Logo --}}
        <div class="relative flex h-20 w-20 items-center justify-center rounded-2xl border border-white/15 bg-white/5 shadow-2xl backdrop-blur-xs">
            <svg class="h-12 w-12" viewBox="0 0 48 48" fill="none">
                <path
                    d="M6 15L14 35L22 20L29 33L40 12"
                    stroke="#FFFFFF"
                    stroke-width="4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="wmr-splash-line"
                />
                <path
                    d="M32 12H41V21"
                    stroke="#38BDF8"
                    stroke-width="4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="wmr-splash-arrow"
                />
            </svg>
        </div>

        {{-- Brand Title --}}
        <div class="mt-6 wmr-splash-fade">
            <h1 class="font-heading text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                WORTH MARKET
            </h1>
            <p class="mt-1 text-[11px] font-bold tracking-[0.38em] text-sky-400 uppercase">
                RESEARCH
            </p>
        </div>

        {{-- Tagline --}}
        <p class="mt-4 flex items-center gap-2.5 text-xs font-medium text-slate-300 wmr-splash-fade-delay">
            <span>Research</span>
            <span class="h-1 w-1 rounded-full bg-sky-400"></span>
            <span>Analyze</span>
            <span class="h-1 w-1 rounded-full bg-sky-400"></span>
            <span>Grow</span>
        </p>

        {{-- Rising Market Bars + Progress Line --}}
        <div class="mt-7 flex flex-col items-center gap-3 wmr-splash-fade-delay">
            <div class="flex h-6 items-end gap-1.5">
                <span class="w-1.5 rounded-t bg-[#1E3A8A] wmr-bar-1"></span>
                <span class="w-1.5 rounded-t bg-[#2563EB] wmr-bar-2"></span>
                <span class="w-1.5 rounded-t bg-[#3B82F6] wmr-bar-3"></span>
                <span class="w-1.5 rounded-t bg-[#38BDF8] wmr-bar-4"></span>
            </div>

            <div class="h-[2px] w-44 overflow-hidden rounded-full bg-white/10">
                <div class="h-full rounded-full bg-gradient-to-r from-[#2563EB] via-[#38BDF8] to-white wmr-splash-progress"></div>
            </div>

            <div class="flex items-center gap-2 font-mono text-[10px] tracking-wider text-slate-400 uppercase">
                <span>SEBI RA {{ $site['sebi_ra_no'] }}</span>
                <span class="text-slate-600">|</span>
                <span>BSE {{ $site['bse_enlistment'] }}</span>
            </div>
        </div>
    </div>

    {{-- Subtle Skip Button --}}
    <button
        type="button"
        id="wmr-splash-skip"
        class="absolute bottom-7 rounded-full border border-white/15 bg-white/5 px-4 py-1.5 text-[11px] font-medium text-slate-300 transition hover:border-sky-400/40 hover:bg-white/10 hover:text-white"
    >
        Skip Intro &rarr;
    </button>
</div>

<script>
    (() => {
        const splash = document.getElementById('wmr-splash');
        if (!splash || splash.style.display === 'none') return;

        let dismissed = false;
        const dismiss = () => {
            if (dismissed) return;
            dismissed = true;
            sessionStorage.setItem('wmr_splash_seen', '1');
            splash.classList.add('opacity-0', '-translate-y-2', 'pointer-events-none');
            setTimeout(() => {
                splash.style.display = 'none';
            }, 700);
        };

        const timer = setTimeout(dismiss, 2200);

        const skipBtn = document.getElementById('wmr-splash-skip');
        if (skipBtn) {
            skipBtn.addEventListener('click', () => {
                clearTimeout(timer);
                dismiss();
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                clearTimeout(timer);
                dismiss();
            }
        }, { once: true });
    })();
</script>
