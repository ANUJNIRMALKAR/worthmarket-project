import React, { useState } from 'react';
import { Copy, Check, QrCode, ShieldCheck, X } from 'lucide-react';

interface Props {
    upiId: string;
    holder: string;
}

const qrMethods = [
    { id: 'gpay-1', provider: 'Google Pay', label: 'Primary GPay Merchant QR', badge: 'Verified RA UPI' },
    { id: 'gpay-2', provider: 'Google Pay', label: 'Alternate GPay QR', badge: 'Instant Settlement' },
    { id: 'phonepe', provider: 'PhonePe', label: 'Worth Market Research PhonePe QR', badge: 'BHIM / UPI' },
];

export default function PaymentQrSection({ upiId, holder }: Props) {
    const [copied, setCopied] = useState(false);
    const [activeQr, setActiveQr] = useState<(typeof qrMethods)[number] | null>(null);

    const copyUpi = async () => {
        try {
            await navigator.clipboard.writeText(upiId);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch {
            setCopied(false);
        }
    };

    return (
        <div className="space-y-8">
            {/* Official UPI ID Card */}
            <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <div className="flex flex-col justify-between gap-6 md:flex-row md:items-center">
                    <div>
                        <span className="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            <ShieldCheck className="h-4 w-4" />
                            Official SEBI RA Payment Channel
                        </span>
                        <h2 className="mt-3 text-xl font-bold text-[#0A192F]">Official Payment UPI ID</h2>
                        <p className="mt-1 text-sm text-slate-600">
                            Account Holder: <strong className="text-[#0A192F]">{holder}</strong> • IFSC / Branch: <span className="font-mono">-NA-</span>
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <span className="font-mono text-base font-bold text-[#0A192F]">{upiId}</span>
                        <button
                            type="button"
                            onClick={copyUpi}
                            className="inline-flex items-center gap-1.5 rounded-lg bg-[#0A192F] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#1E3A8A]"
                        >
                            {copied ? <Check className="h-3.5 w-3.5 text-emerald-300" /> : <Copy className="h-3.5 w-3.5" />}
                            {copied ? 'Copied' : 'Copy UPI'}
                        </button>
                    </div>
                </div>
            </div>

            {/* QR Code Cards */}
            <div className="grid gap-6 md:grid-cols-3">
                {qrMethods.map((item) => (
                    <div
                        key={item.id}
                        className="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-[#1E3A8A]/40 hover:shadow-md"
                    >
                        <div>
                            <div className="flex items-center justify-between">
                                <span className="rounded-lg bg-[#0A192F] px-3 py-1 text-xs font-bold text-white uppercase">
                                    {item.provider}
                                </span>
                                <span className="text-xs font-medium text-slate-500">{item.badge}</span>
                            </div>
                            <h3 className="mt-4 text-base font-bold text-[#0A192F]">{item.label}</h3>
                            <p className="mt-1 font-mono text-xs text-slate-500">{upiId}</p>
                        </div>

                        <div className="mt-6 flex flex-col items-center rounded-xl border border-slate-100 bg-slate-50 p-6">
                            <QrCode className="h-24 w-24 text-[#0A192F]" strokeWidth={1.5} />
                            <button
                                type="button"
                                onClick={() => setActiveQr(item)}
                                className="mt-4 w-full rounded-xl border border-[#0A192F] bg-white px-4 py-2 text-xs font-semibold text-[#0A192F] transition hover:bg-[#0A192F] hover:text-white"
                            >
                                Click to View QR
                            </button>
                        </div>
                    </div>
                ))}
            </div>

            {/* QR Lightbox Modal */}
            {activeQr && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm">
                    <div className="w-full max-w-sm overflow-hidden rounded-2xl bg-white shadow-2xl">
                        <div className="flex items-center justify-between bg-[#0A192F] px-5 py-4 text-white">
                            <div>
                                <p className="text-xs font-semibold text-blue-300 uppercase">{activeQr.provider}</p>
                                <h3 className="text-sm font-bold">{activeQr.label}</h3>
                            </div>
                            <button
                                type="button"
                                onClick={() => setActiveQr(null)}
                                className="rounded-lg p-1 text-slate-300 hover:bg-white/10 hover:text-white"
                            >
                                <X className="h-5 w-5" />
                            </button>
                        </div>
                        <div className="flex flex-col items-center p-8 text-center">
                            <div className="rounded-2xl border-2 border-slate-200 bg-white p-6">
                                <QrCode className="h-44 w-44 text-[#0A192F]" strokeWidth={1.4} />
                            </div>
                            <p className="mt-4 font-mono text-sm font-bold text-[#0A192F]">{upiId}</p>
                            <p className="mt-1 text-xs text-slate-500">Payable to {holder}</p>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
