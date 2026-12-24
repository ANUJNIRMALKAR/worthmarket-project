<x-app-layout title="WMR Special Holding Login | Worth Market Research">
    <section class="relative flex min-h-[78vh] items-center justify-center overflow-hidden bg-gradient-to-br from-[#04102B] via-[#0A192F] to-[#1E3A8A] px-4 py-16">
        <div
            class="pointer-events-none absolute inset-0 opacity-15"
            style="background-image: radial-gradient(rgba(147, 197, 253, 0.45) 1px, transparent 1px); background-size: 20px 20px;"
        ></div>

        <div class="relative w-full max-w-lg overflow-hidden rounded-2xl border border-white/15 bg-white shadow-2xl">
            <div class="h-1.5 w-full bg-gradient-to-r from-[#0A192F] via-[#1E3A8A] to-[#2563EB]"></div>

            <div class="p-8 sm:p-9">
                <div class="text-center">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1 text-[11px] font-bold tracking-wider text-[#1E3A8A] uppercase">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#2563EB]"></span>
                        WMR Special Holding
                    </span>
                    <h1 class="mt-3 font-heading text-2xl font-extrabold text-[#0A192F]">Client Holding Portal</h1>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500 sm:text-sm">
                        Enter your registered mobile and PAN prefixes to access holding updates.
                    </p>
                </div>

                <div id="holding-static-msg" class="mt-5 hidden rounded-xl border border-blue-200 bg-blue-50 p-3.5 text-xs font-medium text-[#0A192F]">
                    Static UI Preview: Client holding portal verification will connect to the backend in the next phase.
                </div>

                <form onsubmit="event.preventDefault(); document.getElementById('holding-static-msg').classList.remove('hidden');" class="mt-6 space-y-5">
                    <div>
                        <label for="holding-mobile" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">First 5 Digits of Mobile Number</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </span>
                            <input
                                id="holding-mobile"
                                type="text"
                                name="mobile_prefix"
                                maxlength="5"
                                pattern="[0-9]{5}"
                                required
                                placeholder="e.g. 98765"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 py-3 pr-4 pl-10 font-mono text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="holding-pan" class="mb-1.5 block text-xs font-bold tracking-wide text-slate-700 uppercase">First 5 Alphabets of PAN No. (All Capital)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                                </svg>
                            </span>
                            <input
                                id="holding-pan"
                                type="text"
                                name="pan_prefix"
                                maxlength="5"
                                pattern="[A-Z]{5}"
                                required
                                placeholder="e.g. ABCDE"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 py-3 pr-4 pl-10 font-mono text-sm uppercase text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"
                            >
                        </div>
                    </div>

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1E3A8A]">
                        <span>Access Holding Portal</span>
                        <span>&rarr;</span>
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-center gap-2 border-t border-slate-100 bg-slate-50/70 px-6 py-3 text-[11px] text-slate-500">
                <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
                <span>Protected access for active WMR Special Holding clients.</span>
            </div>
        </div>
    </section>
</x-app-layout>
