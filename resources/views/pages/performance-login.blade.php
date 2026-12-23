<x-app-layout title="WMR Special Holding Login | Worth Market Research">
    <section class="flex min-h-[75vh] items-center justify-center bg-gradient-to-br from-[#0A192F] to-[#1E3A8A] px-4 py-16">
        <div class="w-full max-w-md rounded-2xl border border-white/15 bg-white p-8 shadow-2xl">
            <div class="text-center">
                <span class="inline-block rounded-lg bg-[#0A192F] px-3 py-1 text-[11px] font-bold tracking-wider text-white uppercase">
                    WMR Special Holding
                </span>
                <h1 class="mt-3 font-heading text-2xl font-extrabold text-[#0A192F]">Client Holding Portal</h1>
                <p class="mt-1 text-xs text-slate-500">Enter your registered mobile and PAN prefixes to access holding updates.</p>
            </div>

            <div id="holding-static-msg" class="mt-4 hidden rounded-xl border border-blue-200 bg-blue-50 p-3.5 text-xs font-medium text-[#0A192F]">
                Static UI Preview: Client holding portal verification will connect to the backend in the next phase.
            </div>

            <form onsubmit="event.preventDefault(); document.getElementById('holding-static-msg').classList.remove('hidden');" class="mt-6 space-y-4">
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700 uppercase">First 5 Digits of Mobile Number</label>
                    <input type="text" name="mobile_prefix" maxlength="5" pattern="[0-9]{5}" required placeholder="e.g. 98765" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm focus:border-[#1E3A8A] focus:outline-none">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold text-slate-700 uppercase">First 5 Alphabets of PAN No. (All Capital)</label>
                    <input type="text" name="pan_prefix" maxlength="5" pattern="[A-Z]{5}" required placeholder="e.g. ABCDE" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm uppercase focus:border-[#1E3A8A] focus:outline-none">
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-bold text-white hover:bg-[#1E3A8A] transition">
                    Access Holding Portal
                </button>
            </form>
        </div>
    </section>
</x-app-layout>
