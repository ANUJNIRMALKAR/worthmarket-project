<?php

namespace App\Http\Controllers;

use App\Data\WmrData;

class WorthMarketController extends Controller
{
    public function home()
    {
        $services = WmrData::services();
        $testimonials = WmrData::testimonials();
        return view('pages.home', compact('services', 'testimonials'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        $services = WmrData::services();
        $categories = ['All', 'MCX', 'Derivative', 'Equity', 'WMR'];
        return view('pages.services', compact('services', 'categories'));
    }

    public function serviceDetails(int $id)
    {
        $services = collect(WmrData::services());
        $service = $services->firstWhere('id', $id) ?? $services->first();
        $pricing = collect(WmrData::pricingPlans())->firstWhere('service_id', $service['id']);
        $related = $services->where('id', '!=', $service['id'])->take(3)->values()->all();

        return view('pages.service-details', compact('service', 'pricing', 'related'));
    }

    public function pricing()
    {
        $plans = WmrData::pricingPlans();
        $categories = ['All', 'MCX', 'Derivative', 'Equity', 'WMR'];
        return view('pages.pricing', compact('plans', 'categories'));
    }

    public function payment()
    {
        return view('pages.payment');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function complaintBoard()
    {
        $data = WmrData::complaintData();
        return view('pages.complaint-board', compact('data'));
    }

    public function investorCharter()
    {
        return view('pages.investor-charter');
    }

    public function annualComplianceAudit()
    {
        $audits = [
            ['fy' => 'FY 2020-21', 'status' => 'Conducted', 'remarks' => '-NA-'],
            ['fy' => 'FY 2021-22', 'status' => 'Conducted', 'remarks' => '-NA-'],
            ['fy' => 'FY 2022-23', 'status' => 'Conducted', 'remarks' => '-NA-'],
            ['fy' => 'FY 2023-24', 'status' => 'Conducted', 'remarks' => '-NA-'],
            ['fy' => 'FY 2024-25', 'status' => 'Conducted', 'remarks' => '-NA-'],
        ];
        return view('pages.annual-compliance-audit', compact('audits'));
    }

    public function grievanceRedressal()
    {
        $matrix = [
            ['designation' => 'Customer Care', 'name' => 'Ayusman Das', 'address' => '614-MR-3 Mahalaxmi Nagar, Indore, Madhya Pradesh, 452010', 'contact' => '91 7089789789', 'email' => 'Worthmarketresearch.ra@gmail.com', 'hours' => 'Mon-Sat 09AM – 05 PM'],
            ['designation' => 'Head of Customer Care', 'name' => 'Ayusman Das', 'address' => '614-MR-3 Mahalaxmi Nagar, Indore, Madhya Pradesh, 452010', 'contact' => '91 7089789789', 'email' => 'Worthmarketresearch.ra@gmail.com', 'hours' => 'Mon-Sat 09AM – 05 PM'],
            ['designation' => 'Compliance Officer', 'name' => 'Ayusman Das', 'address' => '614-MR-3 Mahalaxmi Nagar, Indore, Madhya Pradesh, 452010', 'contact' => '91 7089789789', 'email' => 'Worthmarketresearch.ra@gmail.com', 'hours' => 'Mon-Sat 09AM – 05 PM'],
            ['designation' => 'CEO', 'name' => '–', 'address' => '–', 'contact' => '–', 'email' => '–', 'hours' => '–'],
            ['designation' => 'Principal Officer', 'name' => 'Ayusman Das', 'address' => '614-MR-3 Mahalaxmi Nagar, Indore, Madhya Pradesh, 452010', 'contact' => '91 7089789789', 'email' => 'Worthmarketresearch.ra@gmail.com', 'hours' => 'Mon-Sat 09AM – 05 PM'],
        ];
        return view('pages.grievance-redressal', compact('matrix'));
    }

    public function upcomingIpo()
    {
        $ipos = [];
        return view('pages.upcoming-ipo', compact('ipos'));
    }

    public function research()
    {
        return view('pages.research');
    }

    public function performanceLogin()
    {
        return view('pages.performance-login');
    }

    public function mitc()
    {
        return view('pages.mitc');
    }

    public function serviceAgreement()
    {
        return view('pages.service-agreement');
    }

    public function riskProfile()
    {
        $questions = WmrData::riskQuestions();
        $services = WmrData::services();
        return view('pages.risk-profile', compact('questions', 'services'));
    }

    public function mismatchSignature()
    {
        return view('pages.mismatch-signature');
    }

    public function ipv()
    {
        return view('pages.ipv');
    }

    public function legal(string $slug)
    {
        $pages = WmrData::legalPages();
        abort_unless(isset($pages[$slug]), 404);
        $page = $pages[$slug];
        return view('pages.legal-page', compact('page', 'slug'));
    }

    public function allPages()
    {
        return view('pages.all-pages', [
            'site' => WmrData::site(),
            'services' => WmrData::services(),
            'plans' => WmrData::pricingPlans(),
            'testimonials' => WmrData::testimonials(),
            'questions' => WmrData::riskQuestions(),
            'complaints' => WmrData::complaintData(),
            'legalPages' => WmrData::legalPages(),
        ]);
    }
}
