@php
    $site = \App\Data\WmrData::site();
@endphp

<x-app-layout title="Contact Us | Worth Market Research">
    <x-page-hero
        title="Contact Us"
        breadcrumb="Contact"
        subtitle="Reach our compliance, onboarding, or client support desk in Vadodara and Indore."
    />

    <section class="bg-[#F4FAF6] py-14 sm:py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Left: 7-Field Contact Form --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-lg shadow-slate-900/5 lg:col-span-7">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0A192F] via-[#1E3A8A] to-[#2563EB]"></div>

                <div class="p-6 sm:p-8">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-[#1E3A8A]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-heading text-xl font-extrabold text-[#0A192F]">Send Us a Message</h2>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Terms &amp; Conditions: By submitting this form, you consent to receive service calls and SMS updates from Worth Market Research.
                            </p>
                        </div>
                    </div>

                    <div id="contact-static-msg" class="mt-5 hidden rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs font-medium text-emerald-800">
                        Thank you for contacting Worth Market Research. Our compliance &amp; support desk will reach out shortly.
                    </div>

                    <form onsubmit="event.preventDefault(); document.getElementById('contact-static-msg').classList.remove('hidden');" class="mt-6 space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-fname" class="mb-1.5 block text-xs font-semibold text-slate-700">First Name</label>
                                <input id="contact-fname" type="text" name="fname" required placeholder="First name" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                            <div>
                                <label for="contact-lname" class="mb-1.5 block text-xs font-semibold text-slate-700">Last Name</label>
                                <input id="contact-lname" type="text" name="lname" required placeholder="Last name" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-email" class="mb-1.5 block text-xs font-semibold text-slate-700">Your Email</label>
                                <input id="contact-email" type="email" name="email" required placeholder="name@example.com" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                            <div>
                                <label for="contact-phone" class="mb-1.5 block text-xs font-semibold text-slate-700">Your Mobile No.</label>
                                <input id="contact-phone" type="tel" name="phone" required placeholder="e.g. 9876543210" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="contact-city" class="mb-1.5 block text-xs font-semibold text-slate-700">Your City</label>
                                <input id="contact-city" type="text" name="city" required placeholder="e.g. Mumbai" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                            <div>
                                <label for="contact-subject" class="mb-1.5 block text-xs font-semibold text-slate-700">Your Subject</label>
                                <input id="contact-subject" type="text" name="subject" required placeholder="How can we help?" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="contact-msg" class="mb-1.5 block text-xs font-semibold text-slate-700">Message</label>
                            <textarea id="contact-msg" name="message" rows="4" required placeholder="Write your message here..." class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#1E3A8A] focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:outline-none"></textarea>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1E3A8A]">
                            <span>Submit Your Form</span>
                            <span>&rarr;</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right: Navy Contact Info Card --}}
            <div class="flex flex-col justify-between rounded-2xl bg-gradient-to-b from-[#04102B] via-[#0A192F] to-[#0F294A] p-8 text-white shadow-lg lg:col-span-5">
                <div class="space-y-6">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 text-[10px] font-bold tracking-widest text-sky-300 uppercase">
                            Worth Contact Us
                        </span>
                        <h2 class="mt-3 font-heading text-2xl font-extrabold">Official Desk &amp; Offices</h2>
                    </div>

                    <div class="space-y-4 text-sm text-slate-300">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-sky-300">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-white uppercase">Vadodara Office</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-300">{{ $site['address_vadodara'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-sky-300">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-white uppercase">Indore Office</p>
                                <p class="mt-0.5 text-xs leading-relaxed text-slate-300">{{ $site['address_indore'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#25D366] text-white">
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.47 0 .11 5.36.11 11.95c0 2.11.55 4.17 1.6 5.98L0 24l6.23-1.63a11.9 11.9 0 0 0 5.83 1.49h.01c6.59 0 11.95-5.36 11.95-11.95 0-3.19-1.24-6.19-3.5-8.43Zm-8.46 18.36h-.01a9.9 9.9 0 0 1-5.05-1.38l-.36-.22-3.7.97.99-3.6-.24-.37a9.9 9.9 0 0 1-1.52-5.29c0-5.46 4.44-9.9 9.91-9.9 2.65 0 5.14 1.03 7.01 2.9a9.84 9.84 0 0 1 2.9 7.01c0 5.46-4.44 9.89-9.93 9.89Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-white uppercase">Meta WhatsApp &amp; Helpline</p>
                                <p class="mt-0.5 font-mono text-xs text-[#4ADE80]">
                                    <a href="tel:+91{{ $site['phone'] }}" class="hover:underline">+91 {{ $site['phone'] }}</a>
                                    <span class="mx-1 text-slate-400">/</span>
                                    <span class="text-sky-200">{{ $site['helpline'] }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-sky-300">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-white uppercase">Support Email</p>
                                <p class="mt-0.5 text-xs text-sky-200">{{ $site['email'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 rounded-xl border border-white/15 bg-white/5 p-4 text-xs leading-relaxed text-blue-100">
                    SEBI RA Reg. No.: <strong class="font-mono text-white">{{ $site['sebi_ra_no'] }}</strong><br>
                    BSE Enlistment No.: <strong class="font-mono text-white">{{ $site['bse_enlistment'] }}</strong>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
