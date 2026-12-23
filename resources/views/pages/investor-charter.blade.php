<x-app-layout title="Investor Charter | Worth Market Research">
    <x-page-hero
        title="Investor Charter – Research Analyst"
        breadcrumb="Investor Charter"
        subtitle="SEBI Investor Charter for Research Analysts (INH000025841)."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6">
            @foreach([
                ['title' => 'A. Vision and Mission Statements for Investors', 'items' => [
                    'Vision: Invest with knowledge & safety.',
                    'Mission: Every investor should be able to invest in right investment products based on their needs, manage and monitor them to meet their goals, access reports and enjoy financial wellness.',
                ]],
                ['title' => 'B. Details of Business Transacted by the Research Analyst', 'items' => [
                    'To publish research reports based on the research activities of the Research Analyst.',
                    'To provide an independent unbiased view on securities.',
                    'To offer unbiased recommendations, disclosing the financial interests in recommended securities.',
                    'To provide research recommendations based on analysis of publicly available information and known observations.',
                    'To conduct audit annually and ensure strict adherence to SEBI (Research Analysts) Regulations, 2014.',
                ]],
                ['title' => 'C. Details of Services Provided to Investors', 'items' => [
                    'Onboarding of clients with KYC, MITC, and Risk Profiling.',
                    'Disclosure to clients of any actual or potential conflicts of interest.',
                    'Distribution of research reports and recommendations to clients without discrimination.',
                    'Maintaining confidentiality of report/recommendations until made public.',
                ]],
                ['title' => 'D. Details of Grievance Redressal Mechanism', 'items' => [
                    'Investors can lodge complaints directly with the Research Analyst at support@worthmarketresearch.com or +91-7089789789.',
                    'If unresolved within 21 days, investors may escalate to SEBI SCORES (https://scores.sebi.gov.in) or SMART ODR (https://smartodr.in).',
                ]],
                ['title' => 'E. Expectations from Investors (Responsibilities)', 'items' => [
                    'Always deal with SEBI-registered Research Analysts and verify registration details on the SEBI website.',
                    'Never share trading login credentials, demat passwords, or OTPs with anyone.',
                    'Do not fall prey to guaranteed-return or profit-sharing schemes. Make all fee payments strictly through official banking/UPI channels.',
                ]],
            ] as $block)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                    <h2 class="font-heading text-lg font-bold text-[#0A192F]">{{ $block['title'] }}</h2>
                    <ul class="mt-4 space-y-2.5 text-sm leading-relaxed text-slate-700">
                        @foreach($block['items'] as $item)
                            <li class="flex items-start gap-2.5">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[#1E3A8A]"></span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
