<x-app-layout title="Grievance Redressal | Worth Market Research">
    <x-page-hero
        title="Grievance Redressal & Escalation Matrix"
        breadcrumb="Grievance Redressal"
        subtitle="Dedicated escalation levels for timely resolution of client queries and complaints."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="bg-[#0A192F] px-6 py-4 text-white">
                    <h2 class="font-heading text-base font-bold">Escalation Matrix</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-700 uppercase">
                            <tr>
                                <th class="px-5 py-3.5">Designation</th>
                                <th class="px-5 py-3.5">Contact Person</th>
                                <th class="px-5 py-3.5">Address</th>
                                <th class="px-5 py-3.5">Contact No.</th>
                                <th class="px-5 py-3.5">Email ID</th>
                                <th class="px-5 py-3.5">Working Hours</th>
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
            </div>
        </div>
    </section>
</x-app-layout>
