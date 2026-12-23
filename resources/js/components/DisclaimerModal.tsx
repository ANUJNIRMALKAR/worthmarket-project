import React, { useEffect, useState } from 'react';
import { ShieldAlert, X, CheckCircle2 } from 'lucide-react';

export default function DisclaimerModal() {
    const [open, setOpen] = useState(false);

    useEffect(() => {
        const accepted = sessionStorage.getItem('wmr_disclaimer_accepted');
        if (!accepted) {
            setOpen(true);
        }
    }, []);

    const handleAccept = () => {
        sessionStorage.setItem('wmr_disclaimer_accepted', '1');
        setOpen(false);
    };

    if (!open) return null;

    return (
        <div
            className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-labelledby="wmr-disclaimer-title"
        >
            <div className="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl">
                <div className="flex items-center justify-between bg-[#0A192F] px-6 py-4 text-white">
                    <div className="flex items-center gap-3">
                        <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500/20 text-blue-300">
                            <ShieldAlert className="h-5 w-5" />
                        </div>
                        <div>
                            <h2 id="wmr-disclaimer-title" className="text-base font-bold tracking-wide uppercase">
                                SEBI Statutory Disclaimer
                            </h2>
                            <p className="text-xs text-slate-300">
                                Worth Market Research • SEBI RA Reg. No. INH000025841
                            </p>
                        </div>
                    </div>
                    <button
                        type="button"
                        onClick={handleAccept}
                        aria-label="Close disclaimer"
                        className="rounded-lg p-1.5 text-slate-300 transition hover:bg-white/10 hover:text-white"
                    >
                        <X className="h-5 w-5" />
                    </button>
                </div>

                <div className="max-h-[65vh] space-y-4 overflow-y-auto px-6 py-5 text-sm leading-relaxed text-slate-700">
                    <div className="rounded-xl border border-amber-200 bg-amber-50/70 p-4 text-slate-800">
                        <p className="font-semibold text-amber-900">Important Investor Notice (English):</p>
                        <p className="mt-1">
                            Investment in securities market are subject to market risks. Read all the related documents
                            carefully before investing. Worth Market Research does <strong>NOT</strong> provide any
                            guaranteed returns, profit/loss sharing, or demat account handling services. Report any
                            suspicious claims immediately to{' '}
                            <a href="mailto:support@worthmarketresearch.com" className="font-semibold text-[#1E3A8A] underline">
                                support@worthmarketresearch.com
                            </a>{' '}
                            or call <span className="font-mono font-semibold">+91-7089789789</span>.
                        </p>
                    </div>

                    <div className="rounded-xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                        <p className="font-semibold text-[#0A192F]">महत्वपूर्ण सूचना (Hindi):</p>
                        <p className="mt-1">
                            प्रतिभूति बाजार में निवेश बाजार जोखिमों के अधीन है। निवेश करने से पहले सभी संबंधित दस्तावेजों
                            को ध्यानपूर्वक पढ़ें। Worth Market Research किसी भी प्रकार की गारंटीड रिटर्न, प्रॉफिट-शेयरिंग या
                            डीमैट अकाउंट हैंडलिंग सेवा प्रदान नहीं करता है।
                        </p>
                    </div>

                    <p className="text-xs text-slate-500">
                        Registration granted by SEBI and certification from NISM in no way guarantee performance of the
                        intermediary or provide any assurance of returns to investors.
                    </p>
                </div>

                <div className="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <a href="/pricing" className="text-xs font-semibold text-[#1E3A8A] hover:underline">
                        View Official Pricing &amp; Packs →
                    </a>
                    <button
                        type="button"
                        onClick={handleAccept}
                        className="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0A192F] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1E3A8A]"
                    >
                        <CheckCircle2 className="h-4 w-4 text-blue-300" />
                        Accept &amp; Continue
                    </button>
                </div>
            </div>
        </div>
    );
}
