import React, { useMemo, useState } from 'react';
import { CheckCircle2, ClipboardList, Download, Upload, AlertTriangle } from 'lucide-react';

interface Question {
    q: string;
    options: Record<string, number>;
}

interface ServiceItem {
    id: number;
    title: string;
}

interface Props {
    questions: Question[];
    services: ServiceItem[];
}

export default function RiskProfileWizard({ questions, services }: Props) {
    const [activeTab, setActiveTab] = useState<1 | 2 | 3>(1);
    const [answers, setAnswers] = useState<Record<number, number>>({});
    const [fullName, setFullName] = useState('');
    const [phone, setPhone] = useState('');
    const [selectedService, setSelectedService] = useState(services[0]?.title || 'STOCK CASH');
    const [uploaded, setUploaded] = useState(false);

    const totalScore = useMemo(() => {
        return Object.values(answers).reduce((sum, val) => sum + val, 0);
    }, [answers]);

    const answeredCount = Object.keys(answers).length;

    const riskCategory = useMemo(() => {
        if (answeredCount === 0) return { label: 'Not Calculated', color: 'text-slate-600 bg-slate-100 border-slate-200' };
        if (totalScore <= 15) return { label: 'Low Risk', color: 'text-emerald-800 bg-emerald-50 border-emerald-200' };
        if (totalScore <= 25) return { label: 'Medium Risk', color: 'text-amber-800 bg-amber-50 border-amber-200' };
        return { label: 'High Risk', color: 'text-rose-800 bg-rose-50 border-rose-200' };
    }, [answeredCount, totalScore]);

    const handleDownloadSummary = () => {
        const text = [
            'WORTH MARKET RESEARCH - CLIENT RISK PROFILE SUMMARY',
            `Client Name: ${fullName || 'N/A'}`,
            `Mobile: ${phone || 'N/A'}`,
            `Selected Service: ${selectedService}`,
            `Questions Answered: ${answeredCount}/${questions.length}`,
            `Total Risk Score: ${totalScore}`,
            `Risk Classification: ${riskCategory.label}`,
            'SEBI Reg. No: INH000025841 | BSE Enlistment: 7032',
        ].join('\n');

        const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'wmr-risk-profile-summary.txt';
        a.click();
        URL.revokeObjectURL(url);
    };

    return (
        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            {/* Stepper Tabs */}
            <div className="grid grid-cols-1 border-b border-slate-200 bg-slate-50 sm:grid-cols-3">
                {[
                    { step: 1 as const, label: '1. Form for Risk Profile', icon: ClipboardList },
                    { step: 2 as const, label: '2. Upload Risk Profile', icon: Upload },
                    { step: 3 as const, label: '3. Download Summary', icon: Download },
                ].map(({ step, label, icon: Icon }) => {
                    const active = activeTab === step;
                    return (
                        <button
                            key={step}
                            type="button"
                            onClick={() => setActiveTab(step)}
                            className={`flex items-center justify-center gap-2.5 border-b-2 px-5 py-4 text-sm font-semibold transition ${
                                active
                                    ? 'border-[#0A192F] bg-white text-[#0A192F]'
                                    : 'border-transparent text-slate-600 hover:bg-slate-100 hover:text-[#0A192F]'
                            }`}
                        >
                            <Icon className="h-4 w-4" />
                            {label}
                        </button>
                    );
                })}
            </div>

            <div className="p-6 sm:p-8">
                {/* Live Score Banner */}
                <div className="mb-8 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center">
                    <div>
                        <p className="text-xs font-semibold tracking-wider text-slate-500 uppercase">
                            Risk Assessment Score ({answeredCount}/{questions.length} answered)
                        </p>
                        <p className="mt-1 font-mono text-2xl font-bold text-[#0A192F]">
                            {totalScore} <span className="text-sm font-normal text-slate-500">pts</span>
                        </p>
                    </div>
                    <div className="flex items-center gap-3">
                        <span className="text-xs text-slate-500">Low: 10–15 • Medium: 16–25 • High: 26+</span>
                        <span className={`rounded-full border px-3.5 py-1 text-xs font-bold ${riskCategory.color}`}>
                            {riskCategory.label}
                        </span>
                    </div>
                </div>

                {activeTab === 1 && (
                    <div className="space-y-6">
                        <div className="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label className="mb-1.5 block text-xs font-semibold text-slate-700 uppercase">Full Name</label>
                                <input
                                    type="text"
                                    value={fullName}
                                    onChange={(e) => setFullName(e.target.value)}
                                    placeholder="Enter your full name"
                                    className="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none"
                                />
                            </div>
                            <div>
                                <label className="mb-1.5 block text-xs font-semibold text-slate-700 uppercase">Mobile Number</label>
                                <input
                                    type="tel"
                                    value={phone}
                                    onChange={(e) => setPhone(e.target.value)}
                                    placeholder="10-digit mobile"
                                    className="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none"
                                />
                            </div>
                            <div>
                                <label className="mb-1.5 block text-xs font-semibold text-slate-700 uppercase">Intended Service</label>
                                <select
                                    value={selectedService}
                                    onChange={(e) => setSelectedService(e.target.value)}
                                    className="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#1E3A8A] focus:outline-none"
                                >
                                    {services.map((s) => (
                                        <option key={s.id} value={s.title}>
                                            {s.title}
                                        </option>
                                    ))}
                                </select>
                            </div>
                        </div>

                        <div className="space-y-4">
                            {questions.map((item, idx) => (
                                <div key={idx} className="rounded-xl border border-slate-200 p-4">
                                    <p className="text-sm font-semibold text-[#0A192F]">{item.q}</p>
                                    <div className="mt-3 grid gap-2.5 sm:grid-cols-3">
                                        {Object.entries(item.options).map(([label, pts]) => {
                                            const selected = answers[idx] === pts;
                                            return (
                                                <label
                                                    key={label}
                                                    className={`flex cursor-pointer items-center gap-2.5 rounded-lg border px-3 py-2 text-sm transition ${
                                                        selected
                                                            ? 'border-[#0A192F] bg-[#0A192F]/5 font-medium text-[#0A192F]'
                                                            : 'border-slate-200 text-slate-700 hover:bg-slate-50'
                                                    }`}
                                                >
                                                    <input
                                                        type="radio"
                                                        name={`q_${idx}`}
                                                        checked={selected}
                                                        onChange={() => setAnswers((prev) => ({ ...prev, [idx]: pts }))}
                                                        className="accent-[#0A192F]"
                                                    />
                                                    <span>{label}</span>
                                                </label>
                                            );
                                        })}
                                    </div>
                                </div>
                            ))}
                        </div>

                        <div className="flex justify-end">
                            <button
                                type="button"
                                onClick={() => setActiveTab(2)}
                                className="rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1E3A8A]"
                            >
                                Save &amp; Proceed to Upload →
                            </button>
                        </div>
                    </div>
                )}

                {activeTab === 2 && (
                    <div className="space-y-6">
                        <div className="grid gap-6 sm:grid-cols-2">
                            <div className="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6">
                                <h3 className="text-sm font-bold text-[#0A192F]">Bank Proof / Cancelled Cheque</h3>
                                <p className="mt-1 text-xs text-slate-500">Upload PDF, JPG, or PNG (Max 5MB)</p>
                                <input type="file" accept=".pdf,.jpg,.jpeg,.png" className="mt-4 block w-full text-sm text-slate-600" />
                            </div>
                            <div className="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6">
                                <h3 className="text-sm font-bold text-[#0A192F]">Client Signature</h3>
                                <p className="mt-1 text-xs text-slate-500">Clear signature on white paper (JPG/PNG)</p>
                                <input type="file" accept=".jpg,.jpeg,.png" className="mt-4 block w-full text-sm text-slate-600" />
                            </div>
                        </div>

                        {uploaded && (
                            <div className="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                                <CheckCircle2 className="h-5 w-5" />
                                Documents staged for compliance verification. Proceed to Step 3 to download your Risk Profile copy.
                            </div>
                        )}

                        <div className="flex justify-between">
                            <button
                                type="button"
                                onClick={() => setActiveTab(1)}
                                className="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                            >
                                ← Back to Questionnaire
                            </button>
                            <button
                                type="button"
                                onClick={() => {
                                    setUploaded(true);
                                    setActiveTab(3);
                                }}
                                className="rounded-xl bg-[#0A192F] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1E3A8A]"
                            >
                                Submit &amp; Continue →
                            </button>
                        </div>
                    </div>
                )}

                {activeTab === 3 && (
                    <div className="space-y-6 text-center">
                        <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#0A192F]/10 text-[#0A192F]">
                            {answeredCount < questions.length ? <AlertTriangle className="h-7 w-7 text-amber-600" /> : <CheckCircle2 className="h-7 w-7 text-emerald-600" />}
                        </div>
                        <div>
                            <h3 className="text-lg font-bold text-[#0A192F]">Your Risk Profile Summary</h3>
                            <p className="mt-1 text-sm text-slate-600">
                                Classification: <strong>{riskCategory.label}</strong> (Score: {totalScore} pts)
                            </p>
                        </div>
                        <button
                            type="button"
                            onClick={handleDownloadSummary}
                            className="inline-flex items-center gap-2 rounded-xl bg-[#0A192F] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1E3A8A]"
                        >
                            <Download className="h-4 w-4" />
                            Download Risk Profile Copy
                        </button>
                    </div>
                )}
            </div>
        </div>
    );
}
