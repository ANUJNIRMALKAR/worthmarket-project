<x-app-layout :title="$service['title'] . ' | Worth Market Research'">
    <x-page-hero
        :title="'Service : ' . $service['title']"
        :breadcrumb="$service['title']"
        :subtitle="$service['short_desc']"
    />

    <section class="bg-[#F4FAF6] py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 lg:col-span-8">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <span class="rounded-lg bg-[#0A192F]/5 px-3 py-1 text-xs font-bold text-[#1E3A8A] uppercase">
                        {{ $service['category'] }} Segment
                    </span>
                    <h2 class="mt-4 font-heading text-2xl font-extrabold text-[#0A192F]">Service Features</h2>
                    <ul class="mt-4 space-y-3 text-sm text-slate-700">
                        @foreach($service['features'] as $feat)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#1E3A8A]"></span>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8">
                    <h3 class="font-heading text-lg font-bold text-[#0A192F]">Medium of Calls</h3>
                    <p class="mt-2 text-sm text-slate-600">{{ $service['medium'] }}</p>

                    <h3 class="mt-6 font-heading text-lg font-bold text-[#0A192F]">Sample Call Format</h3>
                    <div class="mt-2 rounded-xl border border-slate-200 bg-[#0A192F] p-4 font-mono text-xs text-blue-200">
                        {{ $service['sample_call'] }}
                    </div>
                </div>
            </div>

            <div class="space-y-6 lg:col-span-4">
                @if($pricing)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="font-heading text-lg font-bold text-[#0A192F]">Subscription Pricing</h3>
                        <p class="mt-1 text-xs text-slate-500">All prices in INR</p>
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between border-b border-slate-100 pb-2">
                                <dt class="text-slate-600">Weekly (5 Days)*</dt>
                                <dd class="font-mono font-bold text-[#0A192F]">{{ $pricing['weekly'] }}</dd>
                            </div>
                            <div class="flex justify-between border-b border-slate-100 pb-2">
                                <dt class="text-slate-600">Monthly</dt>
                                <dd class="font-mono font-bold text-[#0A192F]">{{ $pricing['monthly'] }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-600">Quarterly</dt>
                                <dd class="font-mono font-bold text-[#1E3A8A]">{{ $pricing['quarterly'] }}</dd>
                            </div>
                        </dl>
                        <div class="mt-6 grid gap-2.5">
                            <a href="{{ route('payment') }}" class="rounded-xl bg-[#0A192F] px-4 py-3 text-center text-xs font-bold text-white hover:bg-[#1E3A8A] transition">
                                Proceed to Payment
                            </a>
                            <a href="{{ route('risk.profile') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-center text-xs font-semibold text-[#0A192F] hover:bg-slate-50 transition">
                                Complete Risk Profile First
                            </a>
                        </div>
                    </div>
                @endif

                <div class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="text-sm font-bold text-[#0A192F] uppercase">Related Services</h3>
                    <div class="mt-4 space-y-2.5">
                        @foreach($related as $rel)
                            <a href="{{ route('service.details', $rel['id']) }}" class="block rounded-xl border border-slate-100 bg-slate-50 px-4 py-2.5 text-xs font-semibold text-[#0A192F] hover:border-[#1E3A8A]/40 transition">
                                {{ $rel['title'] }} →
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
