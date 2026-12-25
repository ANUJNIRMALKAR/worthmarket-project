@php
    $site = \App\Data\WmrData::site();
@endphp

<div
    id="wmr-splash"
    aria-hidden="true"
    class="fixed inset-0 z-[9999] flex flex-col items-center justify-center bg-gradient-to-b from-[#03221A] via-[#053B2D] to-[#021A14] px-6 text-white transition-opacity duration-500 ease-out"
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

    {{-- Minimal Bars + Progress Line Only --}}
    <div class="flex flex-col items-center gap-3">
        <div class="flex h-6 items-end gap-1.5">
            <span class="w-1.5 rounded-t bg-[#065F46] wmr-bar-1"></span>
            <span class="w-1.5 rounded-t bg-[#059669] wmr-bar-2"></span>
            <span class="w-1.5 rounded-t bg-[#10B981] wmr-bar-3"></span>
            <span class="w-1.5 rounded-t bg-[#34D399] wmr-bar-4"></span>
        </div>

        <div class="h-[2px] w-44 overflow-hidden rounded-full bg-white/15">
            <div class="h-full rounded-full bg-gradient-to-r from-[#059669] via-[#34D399] to-emerald-100 wmr-splash-progress"></div>
        </div>
    </div>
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
            splash.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                splash.style.display = 'none';
            }, 500);
        };

        const timer = setTimeout(dismiss, 2000);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                clearTimeout(timer);
                dismiss();
            }
        }, { once: true });
    })();
</script>
