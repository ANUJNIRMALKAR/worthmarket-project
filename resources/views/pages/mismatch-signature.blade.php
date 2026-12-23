<x-app-layout title="Mismatch Signature Upload | Worth Market Research">
    <x-page-hero
        title="Mismatch Signature Upload"
        breadcrumb="Mismatch Signature"
        subtitle="Re-upload a clear signature matching your PAN card for KYC compliance."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-lg px-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
                <h2 class="font-heading text-xl font-bold text-[#0A192F]">Re-Submit Signature</h2>
                <p class="mt-1 text-xs text-slate-600">Provide your registered mobile number and upload a clear signature image.</p>

                <div id="signature-static-msg" class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                    Updated signature staged for verification (Static UI Preview).
                </div>

                <form onsubmit="event.preventDefault(); document.getElementById('signature-static-msg').classList.remove('hidden');" class="mt-6 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Registered Mobile Number</label>
                        <input type="tel" name="phone" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Upload Signature Image (JPG / PNG)</label>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png" required class="block w-full rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-600">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-bold text-white hover:bg-[#1E3A8A] transition">
                        Upload Updated Signature
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
