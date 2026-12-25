<x-app-layout title="Upcoming IPOs | Worth Market Research">
    <x-page-hero
        title="Upcoming IPO Watch"
        breadcrumb="Upcoming IPO"
        subtitle="Track upcoming Mainboard and SME IPO dates and price bands."
    />

    <section class="bg-[#F4FAF6] py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Upcoming IPO Schedule</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs text-slate-700 uppercase">
                            <tr>
                                <th class="px-6 py-3.5">Name</th>
                                <th class="px-6 py-3.5">Code</th>
                                <th class="px-6 py-3.5">Date of Apply</th>
                                <th class="px-6 py-3.5">Price Range</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($ipos as $ipo)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-[#0A192F]">{{ $ipo['name'] }}</td>
                                    <td class="px-6 py-4 font-mono">{{ $ipo['code'] }}</td>
                                    <td class="px-6 py-4">{{ $ipo['date'] }}</td>
                                    <td class="px-6 py-4 font-mono">{{ $ipo['price'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-500">
                                        No upcoming IPO listings scheduled at this moment. Check back soon.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
