<x-app-layout title="Risk Profile Assessment | Worth Market Research">
    <x-page-hero
        title="Client Risk Profile"
        breadcrumb="Risk Profile"
        subtitle="3-Step Risk Assessment Wizard classifying suitability into Low (10–15), Medium (16–25), or High (26+) Risk."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div
                id="wmr-risk-wizard"
                data-questions='@json($questions)'
                data-services='@json($services)'
            ></div>
        </div>
    </section>
</x-app-layout>
