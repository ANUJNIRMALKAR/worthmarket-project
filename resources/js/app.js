import React from 'react';
import { createRoot } from 'react-dom/client';
import DisclaimerModal from './components/DisclaimerModal';
import RiskProfileWizard from './components/RiskProfileWizard';
import PaymentQrSection from './components/PaymentQrSection';
import EndlessCarousel from './components/EndlessCarousel';

// Mount Endless Carousel on Home Page
const carouselEl = document.getElementById('wmr-endless-carousel');
if (carouselEl) {
    const services = JSON.parse(carouselEl.dataset.services || '[]');
    createRoot(carouselEl).render(React.createElement(EndlessCarousel, { services }));
}

// Mount SEBI Disclaimer Modal
const disclaimerEl = document.getElementById('wmr-disclaimer-modal');
if (disclaimerEl) {
    createRoot(disclaimerEl).render(React.createElement(DisclaimerModal));
}

// Mount Interactive Risk Profile Wizard
const riskEl = document.getElementById('wmr-risk-wizard');
if (riskEl) {
    const questions = JSON.parse(riskEl.dataset.questions || '[]');
    const services = JSON.parse(riskEl.dataset.services || '[]');
    createRoot(riskEl).render(React.createElement(RiskProfileWizard, { questions, services }));
}

// Mount Payment QR & UPI Copy Section
const paymentEl = document.getElementById('wmr-payment-section');
if (paymentEl) {
    const upiId = paymentEl.dataset.upi || 'worthmarket.ra@validboi';
    const holder = paymentEl.dataset.holder || 'WORTH MARKET RESEARCH';
    createRoot(paymentEl).render(React.createElement(PaymentQrSection, { upiId, holder }));
}

// Mobile Navigation Toggle & Category Filter Tabs
document.addEventListener('DOMContentLoaded', () => {
    const mobileBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu-drawer');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Category filter tabs for Services & Pricing pages
    const filterButtons = document.querySelectorAll('[data-filter-btn]');
    const filterItems = document.querySelectorAll('[data-filter-category]');

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-filter-btn') || 'All';

            filterButtons.forEach((b) => {
                b.classList.remove('bg-[#0A192F]', 'text-white', 'shadow-sm');
                b.classList.add('bg-white', 'text-slate-700', 'hover:bg-slate-100');
            });
            btn.classList.remove('bg-white', 'text-slate-700', 'hover:bg-slate-100');
            btn.classList.add('bg-[#0A192F]', 'text-white', 'shadow-sm');

            filterItems.forEach((item) => {
                const cat = item.getAttribute('data-filter-category');
                if (target === 'All' || cat === target) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    });
});
