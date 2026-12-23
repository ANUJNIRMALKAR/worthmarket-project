<?php

use App\Http\Controllers\WorthMarketController;
use Illuminate\Support\Facades\Route;

// Core Public Pages (Static UI Only)
Route::get('/', [WorthMarketController::class, 'home'])->name('home');
Route::get('/about', [WorthMarketController::class, 'about'])->name('about');
Route::get('/services', [WorthMarketController::class, 'services'])->name('services');
Route::get('/service-details/{id}', [WorthMarketController::class, 'serviceDetails'])->name('service.details');
Route::get('/pricing', [WorthMarketController::class, 'pricing'])->name('pricing');
Route::get('/payment', [WorthMarketController::class, 'payment'])->name('payment');
Route::get('/contact', [WorthMarketController::class, 'contact'])->name('contact');

// Past Performance & Holding Portal (Static UI)
Route::get('/research', [WorthMarketController::class, 'research'])->name('research');
Route::get('/performance-login', [WorthMarketController::class, 'performanceLogin'])->name('performance.login');

// Client Panel (Static UI)
Route::get('/mitc', [WorthMarketController::class, 'mitc'])->name('mitc');
Route::get('/service-agreement', [WorthMarketController::class, 'serviceAgreement'])->name('service.agreement');
Route::get('/risk-profile', [WorthMarketController::class, 'riskProfile'])->name('risk.profile');
Route::get('/mismatch-signature', [WorthMarketController::class, 'mismatchSignature'])->name('mismatch.signature');
Route::get('/ipv', [WorthMarketController::class, 'ipv'])->name('ipv');

// SEBI Compliance & Regulatory Pages (Static UI)
Route::get('/complaint-board', [WorthMarketController::class, 'complaintBoard'])->name('complaint.board');
Route::get('/investor-charter', [WorthMarketController::class, 'investorCharter'])->name('investor.charter');
Route::get('/annual-compliance-audit', [WorthMarketController::class, 'annualComplianceAudit'])->name('annual.audit');
Route::get('/grievance-redressal', [WorthMarketController::class, 'grievanceRedressal'])->name('grievance.redressal');
Route::get('/upcoming-ipo', [WorthMarketController::class, 'upcomingIpo'])->name('upcoming.ipo');

// Legal & Policy Pages (Static UI)
Route::get('/privacy-policy', [WorthMarketController::class, 'legal'])->defaults('slug', 'privacy-policy')->name('legal.privacy');
Route::get('/terms-and-conditions', [WorthMarketController::class, 'legal'])->defaults('slug', 'terms-and-conditions')->name('legal.terms');
Route::get('/disclaimer', [WorthMarketController::class, 'legal'])->defaults('slug', 'disclaimer')->name('legal.disclaimer');
Route::get('/refund-policy', [WorthMarketController::class, 'legal'])->defaults('slug', 'refund-policy')->name('legal.refund');
Route::get('/trading-principles', [WorthMarketController::class, 'legal'])->defaults('slug', 'trading-principles')->name('legal.trading');
Route::get('/disclosure', [WorthMarketController::class, 'legal'])->defaults('slug', 'disclosure')->name('legal.disclosure');
Route::get('/anti-money-laundering', [WorthMarketController::class, 'legal'])->defaults('slug', 'anti-money-laundering')->name('legal.aml');

// All-in-One UI Artboard Showcase
Route::get('/all-pages', [WorthMarketController::class, 'allPages'])->name('all.pages');

// Legacy .php URL Compatibility Redirects (Exact URL Parity with worthmarketresearch.com)
Route::redirect('/index.php', '/', 301);
Route::redirect('/about.php', '/about', 301);
Route::redirect('/services.php', '/services', 301);
Route::redirect('/pricing.php', '/pricing', 301);
Route::redirect('/pricing_table.php', '/pricing', 301);
Route::redirect('/payment.php', '/payment', 301);
Route::redirect('/contact.php', '/contact', 301);
Route::redirect('/complaintdata.php', '/complaint-board', 301);
Route::redirect('/content.php', '/investor-charter', 301);
Route::redirect('/mitc.php', '/mitc', 301);
Route::redirect('/service-agreement.php', '/service-agreement', 301);
Route::redirect('/riskprofile.php', '/risk-profile', 301);
Route::redirect('/mismatch_signature.php', '/mismatch-signature', 301);
Route::redirect('/ipv.php', '/ipv', 301);
Route::redirect('/research.php', '/research', 301);
Route::redirect('/performancelogin.php', '/performance-login', 301);
Route::get('/service-details.php', function (\Illuminate\Http\Request $request) {
    $id = (int) $request->query('id', 1);
    return redirect()->route('service.details', ['id' => $id], 301);
});
