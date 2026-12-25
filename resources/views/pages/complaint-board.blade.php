<x-app-layout title="SEBI Complaint Board | Worth Market Research">
    <x-page-hero
        title="SEBI Complaint Board"
        breadcrumb="Complaint Board"
        subtitle="Monthly and annual investor complaint disclosures as mandated by SEBI Research Analyst regulations."
    />

    <section class="bg-[#F4FAF6] py-16">
        <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
            {{-- Table 1: Current Month --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Data for the Month Ending December 2026</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 uppercase">
                            <tr>
                                <th class="px-4 py-3">Sr. No.</th>
                                <th class="px-4 py-3">Received From</th>
                                <th class="px-4 py-3">Pending Last Month</th>
                                <th class="px-4 py-3">Received</th>
                                <th class="px-4 py-3">Resolved</th>
                                <th class="px-4 py-3">Total Pending</th>
                                <th class="px-4 py-3">Pending &gt; 3 Months</th>
                                <th class="px-4 py-3">Avg. Resolution (Days)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($data['current_month'] as $row)
                                <tr>
                                    <td class="px-4 py-3 font-mono">{{ $row['sr'] }}</td>
                                    <td class="px-4 py-3 font-semibold text-[#0A192F]">{{ $row['source'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['pending_last'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['received'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['resolved'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['total_pending'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['pending_3m'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['avg_days'] }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-slate-50 font-bold text-[#0A192F]">
                                <td class="px-4 py-3" colspan="2">Grand Total</td>
                                <td class="px-4 py-3 font-mono">0</td>
                                <td class="px-4 py-3 font-mono">0</td>
                                <td class="px-4 py-3 font-mono">0</td>
                                <td class="px-4 py-3 font-mono">0</td>
                                <td class="px-4 py-3 font-mono">0</td>
                                <td class="px-4 py-3 font-mono">0</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Table 2: Monthly Trend --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Trend of Monthly Disposal of Complaints (2026)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 uppercase">
                            <tr>
                                <th class="px-4 py-3">Sr. No.</th>
                                <th class="px-4 py-3">Month</th>
                                <th class="px-4 py-3">Carried Forward</th>
                                <th class="px-4 py-3">Received</th>
                                <th class="px-4 py-3">Resolved</th>
                                <th class="px-4 py-3">Pending</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($data['monthly_trend'] as $idx => $month)
                                <tr>
                                    <td class="px-4 py-2.5 font-mono">{{ $idx + 1 }}</td>
                                    <td class="px-4 py-2.5 font-medium text-[#0A192F]">{{ $month }}</td>
                                    <td class="px-4 py-2.5 font-mono">0</td>
                                    <td class="px-4 py-2.5 font-mono">0</td>
                                    <td class="px-4 py-2.5 font-mono">0</td>
                                    <td class="px-4 py-2.5 font-mono">0</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Table 3: Annual Trend --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Trend of Annual Disposal of Complaints</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 uppercase">
                            <tr>
                                <th class="px-4 py-3">Financial Year</th>
                                <th class="px-4 py-3">Carried Forward</th>
                                <th class="px-4 py-3">Received</th>
                                <th class="px-4 py-3">Resolved</th>
                                <th class="px-4 py-3">Pending</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($data['annual_trend'] as $row)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-[#0A192F]">{{ $row['fy'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['carried'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['received'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['resolved'] }}</td>
                                    <td class="px-4 py-3 font-mono">{{ $row['pending'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
