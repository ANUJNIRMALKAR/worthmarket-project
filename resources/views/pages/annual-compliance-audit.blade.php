<x-app-layout title="Annual Compliance Audit | Worth Market Research">
    <x-page-hero
        title="Annual Compliance Audit"
        breadcrumb="Annual Compliance Audit"
        subtitle="Annual SEBI Research Analyst compliance audit status across financial years."
    />

    <section class="bg-[#F4FAF6] py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Compliance Audit Status Report</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs text-slate-700 uppercase">
                            <tr>
                                <th class="px-6 py-3.5">Financial Year</th>
                                <th class="px-6 py-3.5">Compliance Audit Status</th>
                                <th class="px-6 py-3.5">Remarks, if any</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($audits as $row)
                                <tr>
                                    <td class="px-6 py-4 font-semibold text-[#0A192F]">{{ $row['fy'] }}</td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-mono text-xs text-slate-500">{{ $row['remarks'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
