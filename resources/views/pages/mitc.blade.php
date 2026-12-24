<x-app-layout title="MITC & Client KYC Onboarding | Worth Market Research">
    <x-page-hero
        title="MITC & Client KYC Onboarding"
        breadcrumb="MITC / KYC"
        subtitle="Most Important Terms and Conditions (MITC) & mandatory SEBI KYC verification form."
    />

    <section class="bg-[#F8FAFC] py-14 sm:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-lg shadow-slate-900/5">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0A192F] via-[#1E3A8A] to-[#2563EB]"></div>

                <div class="p-7 sm:p-9">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3.5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1E3A8A]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>
                            </div>
                            <div>
                                <span class="inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-[#1E3A8A] uppercase">
                                    SEBI Mandatory Onboarding
                                </span>
                                <h2 class="mt-1 font-heading text-2xl font-extrabold text-[#0A192F]">MITC &amp; Client KYC Form</h2>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 flex items-start gap-2.5 rounded-xl border border-blue-200/80 bg-blue-50/70 p-4 text-xs text-[#0A192F]">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#1E3A8A]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                        </svg>
                        <span><strong>Note:</strong> The <strong>WMR MESSENGER</strong> application runs on Android devices for real-time research call delivery.</span>
                    </div>

                    <div id="mitc-static-msg" class="mt-5 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        MITC &amp; KYC Onboarding details recorded (Static UI Preview).
                    </div>

                    <form onsubmit="event.preventDefault(); document.getElementById('mitc-static-msg').classList.remove('hidden');" class="mt-6 space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="mitc-name" class="mb-1.5 block text-xs font-semibold text-slate-700">Full Name (as per PAN)</label>
                                <input id="mitc-name" type="text" name="name" required placeholder="Enter full legal name" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                            <div>
                                <label for="mitc-father" class="mb-1.5 block text-xs font-semibold text-slate-700">Father's Name</label>
                                <input id="mitc-father" type="text" name="fathername" required placeholder="Enter father's full name" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-3">
                            <div>
                                <label for="mitc-dob" class="mb-1.5 block text-xs font-semibold text-slate-700">Date of Birth</label>
                                <input id="mitc-dob" type="date" name="dob" required class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                            <div>
                                <label for="mitc-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Registered Mobile No.</label>
                                <input id="mitc-phone" type="tel" name="phone" required placeholder="e.g. 9876543210" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                            <div>
                                <label for="mitc-pan" class="mb-1.5 block text-xs font-semibold text-slate-700">PAN Card Number</label>
                                <input id="mitc-pan" type="text" name="pancard" required placeholder="e.g. ABCDE1234F" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 font-mono text-sm uppercase text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="mitc-email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email Address</label>
                            <input id="mitc-email" type="email" name="email" required placeholder="name@example.com" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                        </div>

                        <div>
                            <label for="mitc-address" class="mb-1.5 block text-xs font-semibold text-slate-700">Permanent Address</label>
                            <textarea id="mitc-address" name="address" rows="3" required placeholder="Enter complete permanent address as per KYC documents" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"></textarea>
                        </div>

                        <div>
                            <label for="mitc-sig" class="mb-1.5 block text-xs font-semibold text-slate-700">Upload Client Signature (JPG / PNG)</label>
                            <label for="mitc-sig" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 px-6 py-5 text-center transition hover:border-[#1E3A8A] hover:bg-blue-50/30">
                                <svg class="h-7 w-7 text-[#1E3A8A]/70" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                </svg>
                                <span id="mitc-sig-label" class="mt-2 text-xs font-semibold text-slate-700">Click to upload signature image</span>
                                <span class="mt-0.5 text-[11px] text-slate-400">JPG or PNG format</span>
                                <input
                                    id="mitc-sig"
                                    type="file"
                                    name="signature"
                                    accept=".jpg,.jpeg,.png"
                                    class="sr-only"
                                    onchange="document.getElementById('mitc-sig-label').textContent = this.files[0] ? this.files[0].name : 'Click to upload signature image';"
                                >
                            </label>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1E3A8A]">
                            <span>Submit MITC &amp; KYC Details</span>
                            <span>&rarr;</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
