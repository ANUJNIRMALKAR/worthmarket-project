<x-app-layout title="In-Person Verification (IPV) | Worth Market Research">
    <x-page-hero
        title="In-Person Verification (IPV)"
        breadcrumb="IPV"
        subtitle="Complete mandatory SEBI In-Person Verification using your registered mobile number."
    />

    <section class="bg-[#F8FAFC] py-14 sm:py-16">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-lg shadow-slate-900/5">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0A192F] via-[#1E3A8A] to-[#2563EB]"></div>

                <div class="p-7 sm:p-9">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1E3A8A]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#1E3A8A] uppercase">
                                SEBI Mandatory Verification
                            </span>
                            <h2 class="mt-1 font-heading text-2xl font-extrabold text-[#0A192F]">Proceed for IPV</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500 sm:text-sm">
                                Enter your registered mobile number to initiate your In-Person Verification session.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-3 rounded-xl border border-slate-100 bg-[#F8FAFC] p-4 sm:grid-cols-3">
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#0A192F] text-[10px] font-bold text-white">1</span>
                            <span>Registered Mobile</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#1E3A8A] text-[10px] font-bold text-white">2</span>
                            <span>Camera Access</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#2563EB] text-[10px] font-bold text-white">3</span>
                            <span>Original PAN Card</span>
                        </div>
                    </div>

                    <div id="ipv-static-msg" class="mt-5 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        In-Person Verification (IPV) session initiated (Static UI Preview).
                    </div>

                    <form onsubmit="event.preventDefault(); document.getElementById('ipv-static-msg').classList.remove('hidden');" class="mt-6 space-y-5">
                        <div>
                            <label for="ipv-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Registered Mobile Number</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </span>
                                <input
                                    id="ipv-phone"
                                    type="tel"
                                    name="phone"
                                    required
                                    placeholder="Enter 10-digit mobile number"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/60 py-3 pr-4 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"
                                >
                            </div>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1E3A8A]">
                            <span>Proceed For IPV</span>
                            <span>&rarr;</span>
                        </button>
                    </form>
                </div>

                <div class="flex items-center justify-center gap-2 border-t border-slate-100 bg-slate-50/70 px-6 py-3 text-[11px] text-slate-500">
                    <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    <span>Encrypted SEBI-compliant identity verification session.</span>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
