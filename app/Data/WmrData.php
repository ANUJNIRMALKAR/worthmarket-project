<?php

namespace App\Data;

class WmrData
{
    public static function site(): array
    {
        return [
            'name' => 'Worth Market Research',
            'tagline' => 'SEBI Registered Research Analyst',
            'proprietor' => 'Ayusman Das',
            'entity_type' => 'INDIVIDUAL',
            'sebi_ra_no' => 'INH000025841',
            'former_ia_no' => 'INA000013651',
            'bse_enlistment' => '7032',
            'validity' => 'IA: July 19, 2019 – July 28, 2026 | RA: April 09, 2026 – Till Perpetual',
            'phone' => '8821882200',
            'helpline' => '+91-7089789789',
            'email' => 'support@worthmarketresearch.com',
            'upi_id' => 'worthmarket.ra@validboi',
            'upi_holder' => 'WORTH MARKET RESEARCH',
            'sebi_office' => 'SEBI Local Office (WRO Ahmedabad), Western Regional Office, Unit No. 002, Ground Floor, Sakar I, Near Gandhigram Railway Station, Opp. Nehru Bridge, Ashram Road, Ahmedabad - 380009, Gujarat',
            'address_vadodara' => 'Gorwa, Vadodara, Gujarat - 390016',
            'address_indore' => 'Mahalaxmi Nagar, Indore, Madhya Pradesh - 452010',
            'whatsapp_url' => 'https://api.whatsapp.com/send/?phone=917089789789&text=Hello%20Worth%20Market%20Research',
            'ticker_notice' => 'IMPORTANT SEBI NOTICE: Worth Market Research does NOT offer any profit/loss sharing, demat handling, or guaranteed return services. Beware of impersonators. Report any suspicious communication immediately on +91-7089789789. Investment in securities market are subject to market risks. Read all the related documents carefully before investing.',
        ];
    }

    public static function services(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'mcx-pack',
                'title' => 'MCX PACK',
                'category' => 'MCX',
                'featured' => true,
                'short_desc' => 'Intraday and positional research calls across Gold, Silver, Crude Oil, Natural Gas, and Base Metals on MCX.',
                'medium' => 'Calls will be given only on MESSENGER/SMS — India: All GSM & CDMA Networks Covered (Application supported on Android Device only).',
                'features' => [
                    'In this pack we will provide you 0-2 calls in a day (It may vary according to Market).',
                    'Each call consists of 2 targets and 1 Stop loss.',
                    'Coverage across Bullion (Gold/Silver), Energy (Crude/NG), and Base Metals.',
                    'Proper follow-ups and Market News Updates.',
                ],
                'sample_call' => 'BUY MCX CRUDEOIL FUT ABOVE 6150 TARGETS 6210 , 6260 STOPLOSS 6095',
            ],
            [
                'id' => 4,
                'slug' => 'stock-cash',
                'title' => 'STOCK CASH',
                'category' => 'Equity',
                'featured' => true,
                'short_desc' => 'Our Intraday Cash service for NSE traders who trade in cash Market, providing timely recommendations in Intraday Cash.',
                'medium' => 'Calls will be given only on MESSENGER/SMS — India: All GSM & CDMA Networks Covered (Application supported on Android Device only).',
                'features' => [
                    'In this pack we will provide you 0-2 calls in a day (It may vary according to Market).',
                    'Each call consists of 2 targets and 1 Stop loss.',
                    'Proper follow-ups and Market News Updates.',
                ],
                'sample_call' => 'BUY ADFFOODS ABOVE 242.5 TARGETS 247.3 , 249.7 STOPLOSS 237.7',
            ],
            [
                'id' => 5,
                'slug' => 'stock-future-premium',
                'title' => 'STOCK FUTURE PREMIUM',
                'category' => 'Equity',
                'featured' => true,
                'short_desc' => 'Intraday Future enables you to trade in a futures contract with an intraday perspective, squared off by day end.',
                'medium' => 'Calls will be given only on MESSENGER/SMS — India: All GSM & CDMA Networks Covered (Application supported on Android Device only).',
                'features' => [
                    'In this pack we will provide you 0-2 calls in a day (It may vary according to Market).',
                    'Each call consists of 2 targets and 1 Stop loss.',
                    'Maximum 2 open positions at a time.',
                    'Proper follow-ups and Market News Updates.',
                    'Active client support from 9:00 AM to 6:30 PM.',
                ],
                'sample_call' => 'BUY BPCL FUTURE (EXPIRY MONTH) ABOVE 291 TARGET 293, 295, SL 289',
            ],
            [
                'id' => 6,
                'slug' => 'index',
                'title' => 'INDEX',
                'category' => 'Derivative',
                'featured' => true,
                'short_desc' => 'Especially designed for traders and investors who want to deal in Nifty and Bank Nifty Index Option trading.',
                'medium' => 'Calls will be given only on MESSENGER/SMS — India: All GSM & CDMA Networks Covered (Application supported on Android Device only).',
                'features' => [
                    'In this pack we will provide you 0-2 calls in a day (It may vary according to Market) of Nifty or Bank Nifty Index.',
                    'Each call consists of 2 targets and 1 Stop loss.',
                    'Proper follow-ups and Market News Updates.',
                    'Active client support from 9:00 AM to 6:30 PM.',
                ],
                'sample_call' => 'BUY NIFTY 14000 CE MAR ABOVE 72 TARGET 114/137 STOPLOSS 52',
            ],
            [
                'id' => 7,
                'slug' => 'stock-option-premium',
                'title' => 'STOCK OPTION PREMIUM',
                'category' => 'Derivative',
                'featured' => true,
                'short_desc' => 'The Option call & put derivative strategy providing 0-2 intraday calls in Stock Options.',
                'medium' => 'Calls will be given only on MESSENGER/SMS — India: All GSM & CDMA Networks Covered (Application supported on Android Device only).',
                'features' => [
                    'In this pack we will provide you 0-2 calls in a day (It may vary according to Market).',
                    'Each call consists of 2 targets and 1 Stop loss.',
                    'Proper follow-ups and Market News Updates.',
                    'Active client support from 9:00 AM to 6:30 PM.',
                ],
                'sample_call' => 'BUY INFY 1540 CALL MAR ABOVE 16 TARGETS 18 , 19 STOP LOSS 14.',
            ],
            [
                'id' => 17,
                'slug' => 'wmr-special-cash',
                'title' => 'WMR SPECIAL CASH',
                'category' => 'WMR',
                'featured' => true,
                'short_desc' => 'Exclusively designed for traders who wish to trade with fewer trades in a month based on technical/fundamental analysis.',
                'medium' => 'Calls will be given only on MESSENGER/SMS — India: All GSM & CDMA Networks Covered (Application supported on Android Device only).',
                'features' => [
                    'In this pack we will provide you 2-3 calls in a week (It may vary according to market).',
                    'Each call consists of 2 targets and 1 Stop loss.',
                    'Proper follow-ups and Market News Updates.',
                    'Domestic and Global Market position Overview.',
                ],
                'sample_call' => 'BUY TATASTEEL ABOVE 310 TARGETS 320 , 330 STOPLOSS 305',
            ],
            [
                'id' => 22,
                'slug' => 'wmr-equity-holding',
                'title' => 'WMR EQUITY HOLDING',
                'category' => 'Equity',
                'featured' => false,
                'short_desc' => 'Medium-to-long-term wealth-building equity delivery ideas backed by fundamental balance-sheet research.',
                'medium' => 'Calls will be given on MESSENGER/SMS & Email Report (Application supported on Android Device only).',
                'features' => [
                    'Fundamental equity picks for 3–12 month horizon.',
                    'Earnings growth, ROE, and valuation screening.',
                    'Entry accumulation zones and target bands.',
                    'Quarterly earnings review notes.',
                ],
                'sample_call' => 'ACCUMULATE NSE HDFCBANK EQ IN 1620-1650 ZONE TGT 1880 SL 1510',
            ],
            [
                'id' => 27,
                'slug' => 'stock-market-learning',
                'title' => 'STOCK MARKET LEARNING',
                'category' => 'Equity',
                'featured' => false,
                'short_desc' => 'Structured educational modules on technical analysis, risk management, and market psychology via WhatsApp file.',
                'medium' => 'STOCK MARKET LEARNING THROUGH WHATSAPP FILE (Digital Study Material / PDF Modules).',
                'features' => [
                    'Beginner-to-intermediate market structure curriculum.',
                    'Candlestick patterns, support/resistance & trend analysis.',
                    'Position sizing & Stop Loss discipline frameworks.',
                    'Self-paced digital PDF & chart examples.',
                ],
                'sample_call' => 'Educational Course Module — No Live Trading Calls Included',
            ],
            [
                'id' => 18,
                'slug' => 'wmr-special-future',
                'title' => 'WMR SPECIAL FUTURE',
                'category' => 'WMR',
                'featured' => false,
                'short_desc' => 'Exclusive positional Stock Futures research for experienced traders with higher capital allocation.',
                'medium' => 'Calls will be given only on MESSENGER/SMS (Application supported on Android Device only).',
                'features' => [
                    'Selective high-conviction Futures setups.',
                    'Multi-day trend capture with trailing SL.',
                    'Rollover & expiry guidance.',
                ],
                'sample_call' => 'BUY NSE SBIN FUT ABOVE 815 TGT 845 / 870 SL 792',
            ],
            [
                'id' => 19,
                'slug' => 'wmr-special-option',
                'title' => 'WMR SPECIAL OPTION',
                'category' => 'WMR',
                'featured' => false,
                'short_desc' => 'Targeted event & momentum Stock Option strategies with disciplined risk-reward ratios.',
                'medium' => 'Calls will be given only on MESSENGER/SMS (Application supported on Android Device only).',
                'features' => [
                    'High-momentum breakout option setups.',
                    'Defined maximum risk per trade.',
                    'Active target & trailing exit updates.',
                ],
                'sample_call' => 'BUY ICICIBANK 1280 CE ABOVE 26 TGT 36 / 44 SL 19',
            ],
            [
                'id' => 20,
                'slug' => 'wmr-special-mcx',
                'title' => 'WMR SPECIAL MCX',
                'category' => 'WMR',
                'featured' => false,
                'short_desc' => 'Specialized MCX Gold, Silver & Crude Oil positional and evening-session research calls.',
                'medium' => 'Calls will be given only on MESSENGER/SMS (Application supported on Android Device only).',
                'features' => [
                    'US session & inventory-data aligned MCX calls.',
                    'Focus on high-liquidity Bullion & Energy contracts.',
                    'Strict risk management levels.',
                ],
                'sample_call' => 'BUY MCX GOLDM FUT ABOVE 75400 TGT 75950 / 76300 SL 75050',
            ],
            [
                'id' => 21,
                'slug' => 'wmr-special-index',
                'title' => 'WMR SPECIAL INDEX',
                'category' => 'WMR',
                'featured' => false,
                'short_desc' => 'Institutional-style Nifty & Bank Nifty directional and hedged index strategies.',
                'medium' => 'Calls will be given only on MESSENGER/SMS (Application supported on Android Device only).',
                'features' => [
                    'Nifty, Bank Nifty & FinNifty directional setups.',
                    'Clear entry, target & hedge/SL levels.',
                    'Live market adjustment alerts.',
                ],
                'sample_call' => 'BUY BANKNIFTY 51800 PE ABOVE 260 TGT 330 / 390 SL 210',
            ],
            [
                'id' => 23,
                'slug' => 'wmr-short-term-option-holding-stocks',
                'title' => 'WMR SHORT TERM OPTION HOLDING STOCKS',
                'category' => 'WMR',
                'featured' => false,
                'short_desc' => 'Short-term 2–5 day positional option holding ideas capturing swing breakouts in stocks.',
                'medium' => 'Calls will be given only on MESSENGER/SMS (Application supported on Android Device only).',
                'features' => [
                    '2–5 day swing option setups.',
                    'Monthly expiry strike selection to minimize decay.',
                    'Structured exit alerts.',
                ],
                'sample_call' => 'BUY LT 3600 CE (MONTHLY) ABOVE 68 TGT 95 / 115 SL 48',
            ],
            [
                'id' => 28,
                'slug' => 'wmr-combo-service',
                'title' => 'WMR COMBO SERVICE',
                'category' => 'WMR',
                'featured' => false,
                'short_desc' => 'All-in-one multi-segment research subscription covering Equity Cash, Futures, Options, Index, and MCX.',
                'medium' => 'Calls will be given on MESSENGER/SMS with Priority Support (Application supported on Android Device only).',
                'features' => [
                    'Access across Equity, Derivatives, Index & MCX segments.',
                    'Unified daily market outlook & multi-asset diversification.',
                    'Priority client desk assistance.',
                ],
                'sample_call' => 'Multi-Segment Research Alerts Across All Active Packs',
            ],
        ];
    }

    public static function pricingPlans(): array
    {
        return [
            ['service_id' => 4, 'title' => 'STOCK CASH', 'category' => 'Equity', 'weekly' => '₹2,999', 'monthly' => '₹7,999', 'quarterly' => '₹19,999'],
            ['service_id' => 99, 'title' => 'STOCK CASH PREMIUM', 'category' => 'Equity', 'weekly' => '₹4,999', 'monthly' => '₹12,999', 'quarterly' => '₹32,999'],
            ['service_id' => 22, 'title' => 'WMR EQUITY HOLDING', 'category' => 'Equity', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹19,999'],
            ['service_id' => 5, 'title' => 'STOCK FUTURE PREMIUM', 'category' => 'Equity', 'weekly' => '₹5,999', 'monthly' => '₹14,999', 'quarterly' => '₹38,999'],
            ['service_id' => 6, 'title' => 'INDEX', 'category' => 'Derivative', 'weekly' => '₹4,999', 'monthly' => '₹12,999', 'quarterly' => '₹32,999'],
            ['service_id' => 7, 'title' => 'STOCK OPTION PREMIUM', 'category' => 'Derivative', 'weekly' => '₹5,499', 'monthly' => '₹14,999', 'quarterly' => '₹37,999'],
            ['service_id' => 1, 'title' => 'MCX PACK', 'category' => 'MCX', 'weekly' => '₹4,999', 'monthly' => '₹12,999', 'quarterly' => '₹32,999'],
            ['service_id' => 17, 'title' => 'WMR SPECIAL CASH', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹62,500'],
            ['service_id' => 18, 'title' => 'WMR SPECIAL FUTURE', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹62,500'],
            ['service_id' => 19, 'title' => 'WMR SPECIAL OPTION', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹62,500'],
            ['service_id' => 20, 'title' => 'WMR SPECIAL MCX', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹62,500'],
            ['service_id' => 21, 'title' => 'WMR SPECIAL INDEX', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹62,500'],
            ['service_id' => 23, 'title' => 'WMR SHORT TERM OPTION HOLDING STOCKS', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => 'NA', 'quarterly' => '₹49,999'],
            ['service_id' => 27, 'title' => 'STOCK MARKET LEARNING', 'category' => 'Equity', 'weekly' => 'NA', 'monthly' => '₹9,999', 'quarterly' => '₹19,999'],
            ['service_id' => 28, 'title' => 'WMR COMBO SERVICE', 'category' => 'WMR', 'weekly' => 'NA', 'monthly' => '₹59,999', 'quarterly' => '₹1,49,999'],
        ];
    }

    public static function testimonials(): array
    {
        return [
            ['name' => 'Arti C. Patel', 'role' => 'TRADER', 'quote' => 'Clear entry and stop-loss levels helped me bring discipline to my intraday equity trades. Support on WMR Messenger is prompt and transparent.'],
            ['name' => 'POONAM RANI', 'role' => 'BANKER CUM TRADER', 'quote' => 'As a banker, I needed structured positional & BTST calls I could track easily. Worth Market Research fits my schedule well.'],
            ['name' => 'SHOYEB ALI', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'SEBI compliance aur transparent research calls ne mujhe trading mein discipline sikhaya. Timely updates aur clear stop-loss milta hai.'],
            ['name' => 'ANUP SIKDAR', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'Their risk profiling and transparent SEBI compliance process gave me confidence from day one. No false promises, only structured research.'],
            ['name' => 'Vaibhav Mittal', 'role' => 'IT PROFESSIONAL', 'quote' => 'Working in IT leaves limited screen time. WMR Messenger alerts with exact Entry, Target, and SL make execution effortless.'],
            ['name' => 'ROHAN GOLCHHA', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'Stock Future Premium calls are selective and backed by momentum rather than random tips.'],
            ['name' => 'RITESH MADAN', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'MCX Crude Oil and Gold levels are well-timed around evening sessions with realistic targets and strict stop-loss discipline.'],
            ['name' => 'MANISHA GOYAL', 'role' => 'TRADER', 'quote' => 'The Equity research notes explain both the technical levels and market outlook clearly.'],
            ['name' => 'RAJEEV M PILLAI', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'Index and Stock Option calls come with exact strike prices and timely exit alerts, which makes execution smooth.'],
            ['name' => 'GOPAL GUJAR', 'role' => 'SERVICE MAN CUM TRADER', 'quote' => 'Onboarding with MITC, Risk Profile, and IPV was systematic and gave me complete clarity on my risk appetite.'],
            ['name' => 'MANISHA GOYAL', 'role' => 'TRADER', 'quote' => 'WMR Special Cash positional picks helped me avoid emotional over-trading and focus on quality setups.'],
            ['name' => 'JAVED ALAM', 'role' => 'TRADER', 'quote' => 'Natural Gas and Silver calls come with well-defined stop losses, which protects capital during volatile sessions.'],
            ['name' => 'RAJESH KUMAR', 'role' => 'TRADER', 'quote' => 'I appreciate their strict adherence to SEBI guidelines and clean UPI billing without any misleading promises.'],
            ['name' => 'RISHBH SAKARE', 'role' => 'STUDENT CUM TRADER', 'quote' => 'Their Stock Market Learning modules gave me a solid foundation in price action and risk-reward ratios.'],
            ['name' => 'DEEPANWITA DAS', 'role' => 'TRADER', 'quote' => 'Stock Cash intraday levels are easy to follow and timely updates on WMR Messenger make exit management simple.'],
            ['name' => 'RAJANI KUMAR BOMPADA', 'role' => 'IT PROFESSIONAL CUM TRADER', 'quote' => 'Quarterly plans offer great consistency and the support team is always reachable on the official helpline.'],
            ['name' => 'Vrushali Pingale', 'role' => 'IT PROFESSIONAL CUM TRADER', 'quote' => 'Nifty and Bank Nifty expiry-day setups are crisp with clear entry zones and realistic targets.'],
            ['name' => 'Vinod Savant', 'role' => 'PROFESSIONAL CUM TRADER', 'quote' => 'Transparent grievance redressal and proper documentation set Worth Market Research apart from unregistered tipsters.'],
            ['name' => 'Hitendra dange', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'BTST equity calls work well with my business hours and come with clear pre-market guidance.'],
            ['name' => 'RAJESH SHAH', 'role' => 'ARMY PERSONEL', 'quote' => 'Disciplined risk-defined calls and transparent support make it easy to stay consistent even with a busy schedule.'],
            ['name' => 'RITU ATTRI', 'role' => 'HOUSE WIFE CUM TRADER', 'quote' => 'Every recommendation carries clear risk boundaries, reinforcing disciplined position sizing.'],
            ['name' => 'Hathiram Banoth', 'role' => 'IT PROFESSIONAL CUM TRADER', 'quote' => 'WMR Short Term Option Holding ideas capture multi-day breakouts without unnecessary intraday noise.'],
            ['name' => 'Virendra Oberoi', 'role' => 'BUSINESSMAN CUM TRADER', 'quote' => 'WMR Combo Service gives unified visibility across Equity, Index, and MCX segments.'],
            ['name' => 'Snehlata Meshram', 'role' => 'BUSINESS WOMAN CUM TRADER', 'quote' => 'Consistent follow-up messages when targets are achieved or stop-loss is trailed make a big difference.'],
        ];
    }

    public static function riskQuestions(): array
    {
        return [
            ['q' => '1. What is your age group?', 'options' => ['Above 55 Years' => 1, '36 – 55 Years' => 2, '18 – 35 Years' => 3]],
            ['q' => '2. What is your primary source of income?', 'options' => ['Pension / Fixed Income' => 1, 'Salaried' => 2, 'Business / Trading' => 3]],
            ['q' => '3. What is your annual income bracket?', 'options' => ['Below ₹5 Lakhs' => 1, '₹5 Lakhs – ₹15 Lakhs' => 2, 'Above ₹15 Lakhs' => 3]],
            ['q' => '4. How many dependents rely on your income?', 'options' => ['4 or more' => 1, '2 – 3' => 2, '0 – 1' => 3]],
            ['q' => '5. What percentage of your net worth are you allocating to trading?', 'options' => ['More than 50%' => 1, '20% – 50%' => 2, 'Less than 20%' => 3]],
            ['q' => '6. How many years of stock/commodity market experience do you have?', 'options' => ['Less than 1 Year' => 1, '1 – 3 Years' => 2, 'More than 3 Years' => 3]],
            ['q' => '7. What is your primary investment objective?', 'options' => ['Capital Preservation' => 1, 'Balanced Growth' => 2, 'Aggressive Capital Appreciation' => 3]],
            ['q' => '8. How would you react to a 15% drawdown in your trading capital?', 'options' => ['Exit immediately' => 1, 'Hold and review' => 2, 'Treat as normal market volatility' => 3]],
            ['q' => '9. Which market segments are you comfortable trading?', 'options' => ['Equity Delivery only' => 1, 'Equity Cash & Index' => 2, 'Futures, Options & MCX' => 3]],
            ['q' => '10. What is your preferred holding horizon?', 'options' => ['Long Term (> 6 months)' => 1, 'Positional / Swing (Days–Weeks)' => 2, 'Intraday / Active' => 3]],
            ['q' => '11. How stable is your monthly cash flow / income?', 'options' => ['Variable / Uncertain' => 1, 'Moderately Stable' => 2, 'Highly Stable' => 3]],
            ['q' => '12. Do you maintain an emergency fund covering 6+ months of expenses?', 'options' => ['No' => 1, 'Partially' => 2, 'Yes, fully covered' => 3]],
            ['q' => '13. What is your familiarity with Futures & Options leverage?', 'options' => ['No prior knowledge' => 1, 'Basic understanding' => 2, 'Experienced in F&O' => 3]],
            ['q' => '14. How strictly do you follow predefined Stop Loss levels?', 'options' => ['Find it difficult' => 1, 'Follow most of the time' => 2, 'Always follow strictly' => 3]],
            ['q' => '15. What is your total investable / trading capital?', 'options' => ['Below ₹1 Lakh' => 1, '₹1 Lakh – ₹5 Lakhs' => 2, 'Above ₹5 Lakhs' => 3]],
            ['q' => '16. Have you traded MCX Commodities (Gold, Silver, Crude) before?', 'options' => ['Never' => 1, 'Occasionally' => 2, 'Regularly' => 3]],
            ['q' => '17. How much time can you dedicate to monitoring market alerts daily?', 'options' => ['Less than 30 mins' => 1, '1 – 2 hours' => 2, 'Full market hours' => 3]],
            ['q' => '18. What is your expectation of annual return vs risk?', 'options' => ['Moderate, low volatility' => 1, 'Balanced risk-reward' => 2, 'High return with high risk' => 3]],
            ['q' => '19. Do you currently have any existing loans or high-interest liabilities?', 'options' => ['Significant liabilities' => 1, 'Moderate EMI' => 2, 'No major liabilities' => 3]],
            ['q' => '20. Do you understand that market research carries no guaranteed returns?', 'options' => ['Need clarification' => 1, 'Yes, understood' => 2, 'Yes, fully accept market risks' => 3]],
        ];
    }

    public static function complaintData(): array
    {
        return [
            'current_month' => [
                ['sr' => 1, 'source' => 'Directly from Investors', 'pending_last' => 0, 'received' => 0, 'resolved' => 0, 'total_pending' => 0, 'pending_3m' => 0, 'avg_days' => 0],
                ['sr' => 2, 'source' => 'SEBI (SCORES)', 'pending_last' => 0, 'received' => 0, 'resolved' => 0, 'total_pending' => 0, 'pending_3m' => 0, 'avg_days' => 0],
                ['sr' => 3, 'source' => 'Other Sources (if any)', 'pending_last' => 0, 'received' => 0, 'resolved' => 0, 'total_pending' => 0, 'pending_3m' => 0, 'avg_days' => 0],
            ],
            'monthly_trend' => [
                'January 2026', 'February 2026', 'March 2026', 'April 2026',
                'May 2026', 'June 2026', 'July 2026', 'August 2026',
                'September 2026', 'October 2026', 'November 2026', 'December 2026',
            ],
            'annual_trend' => [
                ['fy' => '2024 – 2025', 'carried' => 0, 'received' => 0, 'resolved' => 0, 'pending' => 0],
                ['fy' => '2025 – 2026', 'carried' => 0, 'received' => 0, 'resolved' => 0, 'pending' => 0],
                ['fy' => '2026 – 2027', 'carried' => 0, 'received' => 0, 'resolved' => 0, 'pending' => 0],
            ],
        ];
    }

    public static function legalPages(): array
    {
        return [
            'privacy-policy' => [
                'title' => 'Privacy Policy',
                'subtitle' => 'Data Protection & Client Confidentiality',
                'sections' => [
                    ['heading' => 'Information We Collect', 'body' => 'Worth Market Research collects personal identification and KYC details (Name, Father\'s Name, Date of Birth, Address, Mobile Number, Email, PAN Card, Bank Proof, and Signature) solely to fulfill SEBI Research Analyst regulatory compliance, Risk Profiling, and Service Agreement execution.'],
                    ['heading' => 'How We Use Your Data', 'body' => 'Your information is used to verify identity (IPV / KYC), assess risk suitability, deliver subscribed research alerts via WMR Messenger/SMS, and maintain statutory records required under SEBI (Research Analysts) Regulations, 2014.'],
                    ['heading' => 'Data Security & Non-Disclosure', 'body' => 'We do not sell, rent, or trade client personal data to third-party marketers. Disclosures are made only when mandated by SEBI, stock exchanges, or statutory authorities under applicable Indian law.'],
                ],
            ],
            'terms-and-conditions' => [
                'title' => 'Terms & Conditions',
                'subtitle' => 'Service Terms & Client Responsibilities',
                'sections' => [
                    ['heading' => 'Scope of Research Services', 'body' => 'All research recommendations provided by Worth Market Research (SEBI Reg. No. INH000025841) are strictly informational and advisory in nature. Clients retain full discretion and responsibility for executing trades in their own demat/trading accounts.'],
                    ['heading' => 'No Guaranteed Returns', 'body' => 'Investments in the securities and commodity markets are subject to market risks. Worth Market Research does not offer guaranteed profits, profit/loss sharing, or demat account handling services.'],
                    ['heading' => 'NDNC & Communication Consent', 'body' => 'By submitting your contact details or subscribing to our services, you authorize Worth Market Research to send research alerts, onboarding updates, and compliance communications via SMS, WMR Messenger, email, or phone, overriding DND/NDNC preferences where applicable for transactional/service messages.'],
                ],
            ],
            'disclaimer' => [
                'title' => 'Disclaimer',
                'subtitle' => 'SEBI Statutory Risk Disclosure',
                'sections' => [
                    ['heading' => 'Market Risk Warning', 'body' => 'Investment in securities market are subject to market risks. Read all the related documents carefully before investing. Registration granted by SEBI and certification from NISM in no way guarantee performance of the intermediary or provide any assurance of returns to investors.'],
                    ['heading' => 'Anti-Fraud Notice', 'body' => 'Worth Market Research and its Proprietor Ayusman Das never ask for your trading login credentials, OTPs, or profit-sharing arrangements. All subscription payments must be made strictly to the official UPI ID (worthmarket.ra@validboi) or verified bank channels listed on the Payment page.'],
                ],
            ],
            'refund-policy' => [
                'title' => 'Refund & Cancellation Policy',
                'subtitle' => 'Transparent Subscription Terms',
                'sections' => [
                    ['heading' => 'All Sales Final (Subject to SEBI Guidelines)', 'body' => 'Subscription fees paid for research packs are generally non-refundable once the service is activated and research deliverables are dispatched. Clients are advised to review sample calls, risk profile suitability, and pack details prior to payment.'],
                    ['heading' => 'SEBI Cancellation & Pro-Rata Rules', 'body' => 'Where required under applicable SEBI Research Analyst regulations or in cases of verified duplicate/erroneous transactions, any eligible refund is processed strictly in accordance with SEBI circulars and after deducting applicable taxes and utilized service days.'],
                ],
            ],
            'trading-principles' => [
                'title' => 'Trading Principles of Recommendations',
                'subtitle' => 'Research Methodology & Risk Discipline',
                'sections' => [
                    ['heading' => 'Technical & Fundamental Discipline', 'body' => 'Every recommendation is backed by price-action structure, volume/Open Interest confirmation, or fundamental catalysts, accompanied by predefined Entry, Target, and Stop Loss levels.'],
                    ['heading' => 'Capital & Risk Management', 'body' => 'Traders are advised never to over-leverage a single position, always adhere to the recommended Stop Loss, and align pack selection with their Risk Profile score (Low, Medium, or High).'],
                ],
            ],
            'disclosure' => [
                'title' => 'SEBI Disclosure Document',
                'subtitle' => 'Disclosures under SEBI (Research Analysts) Regulations, 2014',
                'sections' => [
                    ['heading' => 'Research Analyst Details', 'body' => 'Name: Ayusman Das (Proprietor, Worth Market Research) | Category: Individual Research Analyst | SEBI Registration No.: INH000025841 | Former IA Reg. No.: INA000013651 | BSE Enlistment No.: 7032.'],
                    ['heading' => 'Conflict of Interest & Holdings', 'body' => 'Neither the Research Analyst nor its associates hold any financial interest or actual/beneficial ownership of 1% or more in the subject companies at the time of publication of research reports, unless explicitly disclosed. No compensation is received from subject companies.'],
                ],
            ],
            'anti-money-laundering' => [
                'title' => 'Anti-Money Laundering (PMLA) Policy',
                'subtitle' => 'Prevention of Money Laundering Act Compliance',
                'sections' => [
                    ['heading' => 'KYC & Source Verification', 'body' => 'In accordance with PMLA guidelines and SEBI directives, Worth Market Research enforces mandatory PAN verification, KYC documentation, bank proof validation, and In-Person Verification (IPV) prior to onboarding clients.'],
                    ['heading' => 'Prohibition of Cash & Third-Party Payments', 'body' => 'Cash payments and unverified third-party transfers are strictly prohibited. All subscription fees must originate from the client\'s own verified bank account via UPI or banking channels.'],
                ],
            ],
        ];
    }
}
