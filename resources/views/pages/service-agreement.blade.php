<x-app-layout title="Service Agreement | Worth Market Research">
    <x-page-hero
        title="Service Agreement"
        breadcrumb="Service Agreement"
        subtitle="Look up and download your executed SEBI Research Analyst Service Agreement."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-lg px-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
                <h2 class="font-heading text-xl font-bold text-[#0A192F]">Service Agreement Lookup</h2>
                <p class="mt-1 text-xs text-slate-600">Enter your registered mobile number to retrieve your agreement.</p>

                <div id="agreement-static-msg" class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                    Service Agreement lookup preview ready for your registered mobile number.
                </div>

                <form onsubmit="event.preventDefault(); document.getElementById('agreement-static-msg').classList.remove('hidden');" class="mt-6 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Registered Mobile Number</label>
                        <input type="tel" name="phone" required placeholder="Enter 10-digit mobile number" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-bold text-white hover:bg-[#1E3A8A] transition">
                        Fetch Service Agreement
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
