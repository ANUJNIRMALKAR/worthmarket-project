<x-app-layout :title="$page['title'] . ' | Worth Market Research'">
    <x-page-hero
        :title="$page['title']"
        :breadcrumb="$page['title']"
        :subtitle="$page['subtitle']"
    />

    <section class="bg-[#F4FAF6] py-16">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6">
            @foreach($page['sections'] as $section)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                    <h2 class="font-heading text-lg font-bold text-[#0A192F]">{{ $section['heading'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ $section['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
