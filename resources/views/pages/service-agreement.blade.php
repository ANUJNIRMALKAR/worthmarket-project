<x-app-layout title="Service Agreement | Worth Market Research">
    <x-page-hero
        title="Service Agreement"
        breadcrumb="Service Agreement"
        subtitle="Look up and download your executed SEBI Research Analyst Service Agreement."
    />

    <section class="bg-[#F8FAFC] py-14 sm:py-16">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-lg shadow-slate-900/5">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0A192F] via-[#1E3A8A] to-[#2563EB]"></div>

                <div class="p-7 sm:p-9">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1E3A8A]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#1E3A8A] uppercase">
                                Executed Advisory Contract
                            </span>
                            <h2 class="mt-1 font-heading text-2xl font-extrabold text-[#0A192F]">Service Agreement Lookup</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500 sm:text-sm">
                                Enter your registered mobile number to retrieve and download your executed SEBI Research Analyst agreement.
                            </p>
                        </div>
                    </div>

                    <div id="agreement-static-msg" class="mt-5 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        Service Agreement lookup preview ready for your registered mobile number.
                    </div>

                    <form onsubmit="event.preventDefault(); document.getElementById('agreement-static-msg').classList.remove('hidden');" class="mt-6 space-y-5">
                        <div>
                            <label for="agreement-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Registered Mobile Number</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </span>
                                <input
                                    id="agreement-phone"
                                    type="tel"
                                    name="phone"
                                    required
                                    placeholder="Enter 10-digit mobile number"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/60 py-3 pr-4 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"
                                >
                            </div>
                        </div>
                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1E3A8A]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                            <span>Fetch Service Agreement</span>
                        </button>
                    </form>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-4 border-t border-slate-100 bg-slate-50/70 px-6 py-3 text-[11px] text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        Digitally Timestamped
                    </span>
                    <span class="text-slate-300">|</span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg class="h-3.5 w-3.5 text-[#1E3A8A]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        SEBI RA Compliant Record
                    </span>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
