@php
    $site = \App\Data\WmrData::site();
@endphp

<x-app-layout title="Payment & UPI | Worth Market Research">
    <x-page-hero
        title="Payment Options"
        breadcrumb="Payment"
        subtitle="Pay securely using our official SEBI Research Analyst UPI ID or verified Google Pay / PhonePe merchant QR codes."
    />

    <section class="bg-[#F8FAFC] py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div id="wmr-payment-section" data-upi="{{ $site['upi_id'] }}" data-holder="{{ $site['upi_holder'] }}"></div>

            <div class="mt-10 rounded-2xl border border-amber-200 bg-amber-50 p-6 text-xs leading-relaxed text-amber-900">
                <strong>Important Payment Compliance Notice:</strong> Cash payments and third-party transfers are strictly
                prohibited under PMLA &amp; SEBI guidelines. After completing your UPI payment, please share the
                transaction reference with <span class="font-semibold">{{ $site['email'] }}</span> and complete your
                <a href="{{ route('mitc') }}" class="font-bold underline">MITC / KYC</a> and
                <a href="{{ route('risk.profile') }}" class="font-bold underline">Risk Profile</a>.
            </div>
        </div>
    </section>
</x-app-layout>
