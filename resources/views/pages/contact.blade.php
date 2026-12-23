@php
    $site = \App\Data\WmrData::site();
@endphp

<x-app-layout title="Contact Us | Worth Market Research">
    <x-page-hero
        title="Contact Us"
        breadcrumb="Contact"
        subtitle="Reach our compliance, onboarding, or client support desk in Vadodara and Indore."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left: 7-Field Contact Form --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-7">
                <h2 class="font-heading text-xl font-bold text-[#0A192F]">Send Us a Message</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Terms &amp; Conditions: By submitting this form, you consent to receive service calls and SMS updates from Worth Market Research.
                </p>

                <div id="contact-static-msg" class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                    Thank you for contacting Worth Market Research. Our compliance &amp; support desk will reach out shortly.
                </div>

                <form onsubmit="event.preventDefault(); document.getElementById('contact-static-msg').classList.remove('hidden');" class="mt-6 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">First Name</label>
                            <input type="text" name="fname" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Last Name</label>
                            <input type="text" name="lname" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Your Email</label>
                            <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Your Mobile No.</label>
                            <input type="tel" name="phone" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Your City</label>
                            <input type="text" name="city" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-slate-700">Your Subject</label>
                            <input type="text" name="subject" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Message</label>
                        <textarea name="message" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#1E3A8A]">
                        Submit Your Form
                    </button>
                </form>
            </div>

            {{-- Right: Navy Contact Info Card --}}
            <div class="rounded-2xl bg-[#0A192F] p-8 text-white shadow-sm lg:col-span-5 flex flex-col justify-between">
                <div class="space-y-6">
                    <div>
                        <span class="text-xs font-bold tracking-widest text-blue-300 uppercase">Worth Contact Us</span>
                        <h2 class="mt-2 font-heading text-2xl font-extrabold">Official Desk &amp; Offices</h2>
                    </div>

                    <div class="space-y-4 text-sm text-slate-300">
                        <div>
                            <p class="text-xs font-bold text-white uppercase">Vadodara Office</p>
                            <p class="mt-1">{{ $site['address_vadodara'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white uppercase">Indore Office</p>
                            <p class="mt-1">{{ $site['address_indore'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white uppercase">Phone &amp; Helpline</p>
                            <p class="mt-1 font-mono text-blue-200">{{ $site['phone'] }} / {{ $site['helpline'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-white uppercase">Support Email</p>
                            <p class="mt-1 text-blue-200">{{ $site['email'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 rounded-xl border border-white/15 bg-white/5 p-4 text-xs text-blue-100">
                    SEBI RA Reg. No.: <strong class="font-mono">{{ $site['sebi_ra_no'] }}</strong><br>
                    BSE Enlistment No.: <strong class="font-mono">{{ $site['bse_enlistment'] }}</strong>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
