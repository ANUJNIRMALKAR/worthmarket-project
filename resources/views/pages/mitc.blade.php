<x-app-layout title="MITC & Client KYC Onboarding | Worth Market Research">
    <x-page-hero
        title="MITC & Client KYC Onboarding"
        breadcrumb="MITC / KYC"
        subtitle="Most Important Terms and Conditions (MITC) & mandatory SEBI KYC verification form."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <div class="mb-6 rounded-xl border border-blue-200 bg-blue-50/70 p-4 text-xs text-[#0A192F]">
                    <strong>Note:</strong> The <strong>WMR MESSENGER</strong> application runs on Android devices for real-time research call delivery.
                </div>

                <div id="mitc-static-msg" class="mb-6 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                    MITC &amp; KYC Onboarding details recorded (Static UI Preview).
                </div>

                <form onsubmit="event.preventDefault(); document.getElementById('mitc-static-msg').classList.remove('hidden');" class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Full Name (as per PAN)</label>
                            <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Father's Name</label>
                            <input type="text" name="fathername" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Date of Birth</label>
                            <input type="date" name="dob" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Registered Mobile No.</label>
                            <input type="tel" name="phone" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">PAN Card Number</label>
                            <input type="text" name="pancard" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm uppercase focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Email Address</label>
                        <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Permanent Address</label>
                        <textarea name="address" rows="3" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Upload Client Signature (JPG / PNG)</label>
                        <input type="file" name="signature" accept=".jpg,.jpeg,.png" class="block w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-600">
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-bold text-white hover:bg-[#1E3A8A] transition">
                        Submit MITC &amp; KYC Details
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
