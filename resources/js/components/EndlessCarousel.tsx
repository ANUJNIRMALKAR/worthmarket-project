import React, { useEffect, useState, useRef } from 'react';
import { Clock, Star, TrendingUp } from 'lucide-react';

interface ServiceItem {
    id: number;
    title: string;
    category: string;
    short_desc: string;
    medium: string;
}

interface Props {
    services: ServiceItem[];
}

const cardImages = [
    '/images/heroes/disclaimer.jpg',
    '/images/heroes/about.jpg',
    '/images/heroes/services.jpg',
    '/images/heroes/service-details.jpg',
    '/images/heroes/research.jpg',
    '/images/heroes/pricing.jpg',
    '/images/heroes/upcoming-ipo.jpg',
    '/images/heroes/risk-profile.jpg',
    '/images/heroes/complaint-board.jpg',
    '/images/heroes/annual-audit.jpg',
    '/images/heroes/investor-charter.jpg',
    '/images/heroes/privacy.jpg',
    '/images/heroes/disclosure.jpg',
    '/images/heroes/terms.jpg',
];

const imageById: Record<number, string> = {
    1: '/images/heroes/disclaimer.jpg',
    4: '/images/heroes/about.jpg',
    5: '/images/heroes/services.jpg',
    6: '/images/heroes/service-details.jpg',
    7: '/images/heroes/research.jpg',
    17: '/images/heroes/pricing.jpg',
    18: '/images/heroes/upcoming-ipo.jpg',
    19: '/images/heroes/risk-profile.jpg',
    20: '/images/heroes/complaint-board.jpg',
    21: '/images/heroes/annual-audit.jpg',
    22: '/images/heroes/investor-charter.jpg',
    23: '/images/heroes/privacy.jpg',
    27: '/images/heroes/disclosure.jpg',
    28: '/images/heroes/terms.jpg',
};

export default function EndlessCarousel({ services }: Props) {
    const items = services.length >= 5 ? services : [...services, ...services];
    const total = items.length;

    const [activeIndex, setActiveIndex] = useState(0);
    const [paused, setPaused] = useState(false);
    const touchStartX = useRef<number | null>(null);

    useEffect(() => {
        if (paused || total === 0) return;
        const timer = setInterval(() => {
            setActiveIndex((prev) => (prev + 1) % total);
        }, 5500);
        return () => clearInterval(timer);
    }, [paused, total]);

    const getCircularOffset = (index: number) => {
        let diff = index - activeIndex;
        if (diff > total / 2) diff -= total;
        if (diff < -total / 2) diff += total;
        return diff;
    };

    const handleTouchStart = (e: React.TouchEvent) => {
        touchStartX.current = e.touches[0].clientX;
        setPaused(true);
    };

    const handleTouchEnd = (e: React.TouchEvent) => {
        if (touchStartX.current === null) return;
        const delta = e.changedTouches[0].clientX - touchStartX.current;
        if (Math.abs(delta) > 40) {
            setActiveIndex((prev) =>
                delta < 0 ? (prev + 1) % total : (prev - 1 + total) % total
            );
        }
        touchStartX.current = null;
        setPaused(false);
    };

    return (
        <div
            className="relative mx-auto w-full overflow-hidden py-8 select-none"
            onMouseEnter={() => setPaused(true)}
            onMouseLeave={() => setPaused(false)}
            onTouchStart={handleTouchStart}
            onTouchEnd={handleTouchEnd}
        >
            {/* Fixed-height stage holding the 3 visible portrait cards + offscreen buffer */}
            <div className="relative mx-auto flex h-[430px] max-w-5xl items-center justify-center sm:h-[460px]">
                {items.map((svc, idx) => {
                    const offset = getCircularOffset(idx);
                    const absOffset = Math.abs(offset);

                    // Only render active, adjacent (-1, +1), and immediate buffer (-2, +2) for smooth entry/exit
                    if (absOffset > 2) return null;

                    const isCenter = offset === 0;
                    const scale = isCenter ? 1 : 0.88;
                    // Card width ~310px on mobile, ~340px on desktop + ~24px gap
                    const translateX = offset * 104; // percentage of card width
                    const zIndex = isCenter ? 30 : absOffset === 1 ? 20 : 10;
                    const opacity = absOffset === 2 ? 0 : 1;
                    const imageUrl = imageById[svc.id] || cardImages[idx % cardImages.length];

                    return (
                        <a
                            key={`${svc.id}-${idx}`}
                            href={`/service-details/${svc.id}`}
                            onClick={(e) => {
                                if (!isCenter) {
                                    e.preventDefault();
                                    setActiveIndex(idx);
                                }
                            }}
                            style={{
                                transform: `translateX(${translateX}%) scale(${scale})`,
                                zIndex,
                                opacity,
                                transition:
                                    'transform 450ms cubic-bezier(0.22, 1, 0.36, 1), opacity 350ms ease, box-shadow 450ms cubic-bezier(0.22, 1, 0.36, 1)',
                            }}
                            className={`group absolute block aspect-[3/4] w-[270px] overflow-hidden rounded-[28px] border-[6px] border-white bg-[#0A192F] sm:w-[320px] ${
                                isCenter
                                    ? 'shadow-[0_24px_48px_-12px_rgba(11,34,73,0.30)]'
                                    : 'cursor-pointer shadow-[0_12px_24px_-8px_rgba(11,34,73,0.14)]'
                            }`}
                        >
                            {/* Full-Bleed Portrait Image */}
                            <div className="relative h-full w-full overflow-hidden">
                                <img
                                    src={imageUrl}
                                    alt={svc.title}
                                    className="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />

                                {/* Top-Left Minimal Category Pill */}
                                <div className="relative z-10 flex items-center justify-between p-5">
                                    <span className="rounded-full bg-[#0A192F]/55 px-3 py-1 text-[10px] font-bold tracking-wider text-white uppercase backdrop-blur-md">
                                        {svc.category}
                                    </span>
                                    <div className="flex h-8 w-8 items-center justify-center rounded-full bg-[#0A192F]/55 text-white backdrop-blur-md">
                                        <TrendingUp className="h-4 w-4" />
                                    </div>
                                </div>

                                {/* Progressive Bottom Blur + Dark Navy Scrim */}
                                <div
                                    className="pointer-events-none absolute inset-x-0 bottom-0 h-44 backdrop-blur-md"
                                    style={{
                                        maskImage: 'linear-gradient(to top, black 35%, transparent 100%)',
                                        WebkitMaskImage: 'linear-gradient(to top, black 35%, transparent 100%)',
                                    }}
                                />
                                <div className="pointer-events-none absolute inset-x-0 bottom-0 h-48 bg-gradient-to-t from-[#051333]/95 via-[#081E4A]/55 to-transparent" />

                                {/* Bottom-Left Typography & Metadata Row (Dribbble Shot Spec) */}
                                <div className="absolute inset-x-0 bottom-0 z-10 p-6 text-left">
                                    <h3 className="font-heading text-xl font-bold leading-tight text-white sm:text-2xl">
                                        {svc.title}
                                    </h3>
                                    <p className="mt-1.5 line-clamp-2 text-xs leading-relaxed text-blue-100/85">
                                        {svc.short_desc}
                                    </p>

                                    <div className="mt-3.5 flex items-center gap-4 text-xs font-medium text-white/90">
                                        <span className="inline-flex items-center gap-1.5">
                                            <Clock className="h-3.5 w-3.5 fill-white text-[#081E4A]" />
                                            <span>Weekly / Monthly</span>
                                        </span>
                                        <span className="inline-flex items-center gap-1.5">
                                            <Star className="h-3.5 w-3.5 fill-amber-400 text-amber-400" />
                                            <span>SEBI RA</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    );
                })}
            </div>
        </div>
    );
}
