<x-app-layout title="Mismatch Signature Upload | Worth Market Research">
    <x-page-hero
        title="Mismatch Signature Upload"
        breadcrumb="Mismatch Signature"
        subtitle="Re-upload a clear signature matching your PAN card for KYC compliance."
    />

    <section class="bg-[#F4FAF6] py-14 sm:py-16">
        <div class="mx-auto max-w-2xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-lg shadow-slate-900/5">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0A192F] via-[#1E3A8A] to-[#2563EB]"></div>

                <div class="p-7 sm:p-9">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1E3A8A]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </div>
                        <div>
                            <span class="inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#1E3A8A] uppercase">
                                KYC Verification
                            </span>
                            <h2 class="mt-1 font-heading text-2xl font-extrabold text-[#0A192F]">Re-Submit Signature</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500 sm:text-sm">
                                Provide your registered mobile number and upload a clear signature matching your PAN card.
                            </p>
                        </div>
                    </div>

                    <div id="signature-static-msg" class="mt-5 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        Updated signature staged for verification (Static UI Preview).
                    </div>

                    <form onsubmit="event.preventDefault(); document.getElementById('signature-static-msg').classList.remove('hidden');" class="mt-6 space-y-5">
                        <div>
                            <label for="sig-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Registered Mobile Number</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </span>
                                <input
                                    id="sig-phone"
                                    type="tel"
                                    name="phone"
                                    required
                                    placeholder="Enter 10-digit mobile number"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50/60 py-3 pr-4 pl-10 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="sig-file" class="mb-1.5 block text-xs font-semibold text-slate-700">Upload Signature Image (JPG / PNG)</label>
                            <label for="sig-file" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 px-6 py-6 text-center transition hover:border-[#1E3A8A] hover:bg-blue-50/30">
                                <svg class="h-8 w-8 text-[#1E3A8A]/70" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                                <span id="sig-file-label" class="mt-2 text-xs font-semibold text-slate-700">Click to select signature image</span>
                                <span class="mt-1 text-[11px] text-slate-400">Clear signature on white paper • JPG or PNG</span>
                                <input
                                    id="sig-file"
                                    type="file"
                                    name="image"
                                    accept=".jpg,.jpeg,.png"
                                    required
                                    class="sr-only"
                                    onchange="document.getElementById('sig-file-label').textContent = this.files[0] ? this.files[0].name : 'Click to select signature image';"
                                >
                            </label>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1E3A8A]">
                            <span>Upload Updated Signature</span>
                            <span>&rarr;</span>
                        </button>
                    </form>
                </div>

                <div class="flex items-center justify-center gap-2 border-t border-slate-100 bg-slate-50/70 px-6 py-3 text-[11px] text-slate-500">
                    <svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span>Signature is matched strictly against your PAN verification record.</span>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
