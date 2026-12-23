import React, { useState } from 'react';
import {
    Landmark,
    Smartphone,
    Wallet,
    CreditCard,
    Copy,
    Check,
    QrCode,
    X,
    Megaphone,
    CheckCircle2,
    Headphones,
    Phone,
    Mail,
} from 'lucide-react';

interface Props {
    upiId: string;
    holder: string;
}

type MethodId = 'bank' | 'upi' | 'wallet' | 'card';

export default function PaymentQrSection({ upiId, holder }: Props) {
    const [copied, setCopied] = useState(false);
    const [activeMethod, setActiveMethod] = useState<MethodId | null>(null);

    const copyUpi = async () => {
        try {
            await navigator.clipboard.writeText(upiId);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch {
            setCopied(false);
        }
    };

    const methods: {
        id: MethodId;
        title: string;
        desc: string;
        cta: string;
        icon: React.ReactNode;
    }[] = [
        {
            id: 'bank',
            title: 'Bank Transfer',
            desc: 'Direct bank transfer to our verified account',
            cta: 'View Details →',
            icon: <Landmark className="h-7 w-7 text-[#1D70F5]" />,
        },
        {
            id: 'upi',
            title: 'UPI Payment',
            desc: 'Pay instantly using any UPI app',
            cta: 'Pay Now →',
            icon: <Smartphone className="h-7 w-7 text-[#1D70F5]" />,
        },
        {
            id: 'wallet',
            title: 'Digital Wallet',
            desc: 'Pay with Paytm, PhonePe, Google Pay & more',
            cta: 'Pay Now →',
            icon: <Wallet className="h-7 w-7 text-[#1D70F5]" />,
        },
        {
            id: 'card',
            title: 'Debit / Credit Card',
            desc: 'Secure payment via verified channels',
            cta: 'Pay Now →',
            icon: <CreditCard className="h-7 w-7 text-[#1D70F5]" />,
        },
    ];

    return (
        <div id="payment-methods" className="space-y-12">
            {/* Section Title with Flanking Lines */}
            <div className="text-center">
                <div className="mx-auto flex max-w-2xl items-center justify-center gap-4">
                    <div className="h-px flex-1 bg-slate-200" />
                    <h2 className="font-heading text-2xl font-extrabold text-[#0B2249] sm:text-3xl">
                        Choose Your Payment Method
                    </h2>
                    <div className="h-px flex-1 bg-slate-200" />
                </div>
                <p className="mt-2 text-sm text-slate-500">
                    Select the most convenient and secure option for you
                </p>
            </div>

            {/* 4-Column Payment Method Cards */}
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {methods.map((item) => (
                    <div
                        key={item.id}
                        className="flex flex-col items-center justify-between rounded-2xl border border-slate-200/90 bg-white p-7 text-center shadow-[0_8px_30px_rgb(11,34,73,0.05)] transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-[0_14px_35px_rgb(29,112,245,0.12)]"
                    >
                        <div>
                            <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#EFF6FF]">
                                {item.icon}
                            </div>
                            <h3 className="mt-5 font-heading text-lg font-bold text-[#0B2249]">
                                {item.title}
                            </h3>
                            <p className="mt-2 text-xs leading-relaxed text-slate-500">
                                {item.desc}
                            </p>
                        </div>

                        <button
                            type="button"
                            onClick={() => setActiveMethod(item.id)}
                            className="mt-6 rounded-full bg-[#0B2C6B] px-6 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-[#1D70F5]"
                        >
                            {item.cta}
                        </button>
                    </div>
                ))}
            </div>

            {/* Bottom 2-Card Split: Important Payment Notice + Need Help */}
            <div className="grid gap-6 lg:grid-cols-12">
                {/* Left: Important Payment Notice */}
                <div className="flex flex-col justify-between gap-6 rounded-2xl border border-blue-100 bg-[#F3F8FF] p-6 sm:flex-row sm:items-center lg:col-span-7">
                    <div className="flex items-start gap-4 sm:max-w-xs">
                        <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white text-[#1D70F5] shadow-xs">
                            <Megaphone className="h-6 w-6" />
                        </div>
                        <div>
                            <h3 className="font-heading text-base font-bold text-[#0B2249]">
                                Important Payment Notice
                            </h3>
                            <p className="mt-1 text-xs leading-relaxed text-slate-600">
                                Please follow the required service agreement and payment instructions before
                                transferring funds. Ensure correct details for a successful transaction.
                            </p>
                        </div>
                    </div>

                    <div className="hidden h-20 w-px bg-blue-200/80 sm:block" />

                    <ul className="space-y-2.5 text-xs font-medium text-[#0B2249]">
                        <li className="flex items-center gap-2">
                            <CheckCircle2 className="h-4 w-4 shrink-0 text-[#1D70F5]" />
                            <span>Use only official payment methods</span>
                        </li>
                        <li className="flex items-center gap-2">
                            <CheckCircle2 className="h-4 w-4 shrink-0 text-[#1D70F5]" />
                            <span>Verify account details</span>
                        </li>
                        <li className="flex items-center gap-2">
                            <CheckCircle2 className="h-4 w-4 shrink-0 text-[#1D70F5]" />
                            <span>Keep payment receipt for reference</span>
                        </li>
                    </ul>
                </div>

                {/* Right: Need Help? */}
                <div className="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-5">
                    <div className="space-y-2.5">
                        <div className="flex items-center gap-2.5">
                            <div className="flex h-9 w-9 items-center justify-center rounded-full bg-[#EFF6FF] text-[#1D70F5]">
                                <Headphones className="h-4 w-4" />
                            </div>
                            <div>
                                <h3 className="font-heading text-base font-bold text-[#0B2249]">Need Help?</h3>
                                <p className="text-[11px] text-slate-500">Our support team is here to assist you.</p>
                            </div>
                        </div>

                        <div className="space-y-1 text-xs text-slate-700">
                            <p className="flex items-center gap-2 font-mono font-semibold text-[#0B2249]">
                                <Phone className="h-3.5 w-3.5 text-[#1D70F5]" />
                                +91 8821882200
                            </p>
                            <p className="flex items-center gap-2">
                                <Mail className="h-3.5 w-3.5 text-[#1D70F5]" />
                                support@worthmarketresearch.com
                            </p>
                        </div>

                        <a
                            href="/contact"
                            className="inline-block rounded-full bg-[#1D70F5] px-5 py-2 text-xs font-semibold text-white shadow-xs transition hover:bg-[#0B2C6B]"
                        >
                            Contact Us →
                        </a>
                    </div>

                    <div className="hidden sm:flex h-24 w-24 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-[#EFF6FF] to-[#DBEAFE] text-[#0B2C6B]">
                        <Headphones className="h-12 w-12" strokeWidth={1.5} />
                    </div>
                </div>
            </div>

            {/* Interactive Payment Details / QR Modal */}
            {activeMethod && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
                    <div className="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl">
                        <div className="flex items-center justify-between bg-[#0B2C6B] px-6 py-4 text-white">
                            <div>
                                <p className="text-[11px] font-semibold text-blue-200 uppercase">Official Payment Channel</p>
                                <h3 className="font-heading text-base font-bold">
                                    {methods.find((m) => m.id === activeMethod)?.title}
                                </h3>
                            </div>
                            <button
                                type="button"
                                onClick={() => setActiveMethod(null)}
                                className="rounded-lg p-1 text-blue-200 hover:bg-white/10 hover:text-white"
                            >
                                <X className="h-5 w-5" />
                            </button>
                        </div>

                        <div className="space-y-5 p-6 text-center">
                            <div className="mx-auto inline-flex rounded-2xl border-2 border-slate-200 bg-slate-50 p-5">
                                <QrCode className="h-36 w-36 text-[#0B2249]" strokeWidth={1.4} />
                            </div>

                            <div className="rounded-xl border border-blue-100 bg-[#F3F8FF] p-4">
                                <p className="text-[11px] font-semibold text-slate-500 uppercase">Official UPI ID</p>
                                <div className="mt-1.5 flex items-center justify-center gap-2">
                                    <span className="font-mono text-sm font-bold text-[#0B2249]">{upiId}</span>
                                    <button
                                        type="button"
                                        onClick={copyUpi}
                                        className="inline-flex items-center gap-1 rounded-full bg-[#0B2C6B] px-3 py-1 text-[11px] font-semibold text-white hover:bg-[#1D70F5]"
                                    >
                                        {copied ? <Check className="h-3 w-3 text-emerald-300" /> : <Copy className="h-3 w-3" />}
                                        {copied ? 'Copied' : 'Copy'}
                                    </button>
                                </div>
                                <p className="mt-2 text-xs text-slate-600">
                                    Account Holder: <strong>{holder}</strong>
                                </p>
                            </div>

                            <p className="text-[11px] text-slate-500">
                                After payment, share your transaction reference with{' '}
                                <span className="font-semibold text-[#0B2249]">support@worthmarketresearch.com</span>.
                            </p>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
