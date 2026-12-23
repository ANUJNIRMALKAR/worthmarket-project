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
