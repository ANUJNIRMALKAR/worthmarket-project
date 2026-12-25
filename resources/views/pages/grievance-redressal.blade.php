<x-app-layout title="Grievance Redressal | Worth Market Research">
    <x-page-hero
        title="Grievance Redressal & Escalation Matrix"
        breadcrumb="Grievance Redressal"
        subtitle="Dedicated escalation levels for timely resolution of client queries and complaints."
    />

    <section class="bg-[#F4FAF6] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Grievance Redressal / Escalation Matrix</h2>
                    <p class="mt-0.5 text-xs text-blue-200">If you have a grievance, you can reach out to our Support Team for assistance.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 uppercase">
                            <tr>
                                <th class="px-5 py-3.5">Details of designation</th>
                                <th class="px-5 py-3.5">Contact Person Name</th>
                                <th class="px-5 py-3.5">Address where the physical address location</th>
                                <th class="px-5 py-3.5">Contact No.</th>
                                <th class="px-5 py-3.5">Email-ID</th>
                                <th class="px-5 py-3.5">Working hours when complainant can call</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($matrix as $row)
                                <tr>
                                    <td class="px-5 py-4 font-bold text-[#0A192F]">{{ $row['designation'] }}</td>
                                    <td class="px-5 py-4 font-medium">{{ $row['name'] }}</td>
                                    <td class="px-5 py-4">{{ $row['address'] }}</td>
                                    <td class="px-5 py-4 font-mono">{{ $row['contact'] }}</td>
                                    <td class="px-5 py-4">{{ $row['email'] }}</td>
                                    <td class="px-5 py-4">{{ $row['hours'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="space-y-2.5 border-t border-slate-100 bg-slate-50/70 px-6 py-5 text-xs leading-relaxed text-slate-600">
                    <p>
                        The abovementioned details would facilitate the complainants to approach the concerned RA before filing complaint to SEBI.
                        For more details go to:
                        <a href="https://www.bseindia.com/markets/MarketInfo/DispNewNoticesCirculars.aspx?page=20241209-41" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1E3A8A] underline break-all">
                            BSE Circular 20241209-41
                        </a>
                    </p>
                    <p>We aim to resolve all grievances within <strong>21 working days</strong> from the date of receipt.</p>
                    <p>
                        If your grievance is not resolved within this timeframe, you can escalate it to SEBI's SCORES Platform:
                        <a href="https://scores.sebi.gov.in" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1E3A8A] underline">scores.sebi.gov.in</a>.
                    </p>
                    <p>
                        In case you are unsatisfied with the resolution provided through our support or the SCORES platform, you can access the Online Dispute Resolution (ODR) Portal:
                        <a href="https://smartodr.in" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#1E3A8A] underline">smartodr.in</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
