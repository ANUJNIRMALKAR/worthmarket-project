<x-app-layout title="Past Performance & TrackSheet | Worth Market Research">
    <x-page-hero
        title="Past Performance & TrackSheet"
        breadcrumb="Past Performance"
        subtitle="Verify your contact details to access historical research TrackSheets."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-xl px-4 sm:px-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xs">
                <h2 class="font-heading text-xl font-bold text-[#0A192F]">TrackSheet Verification</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Enter your registered details below to request/download the historical TrackSheet.
                </p>

                <div id="research-static-msg" class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                    Verification complete. Your Past Performance TrackSheet request has been prepared.
                </div>

                <form onsubmit="event.preventDefault(); document.getElementById('research-static-msg').classList.remove('hidden');" class="mt-6 space-y-4">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Full Name</label>
                        <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Mobile Number</label>
                        <input type="tel" name="phone" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Email Address</label>
                        <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-bold text-white hover:bg-[#1E3A8A] transition">
                        Verify &amp; Download TrackSheet
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-app-layout>
