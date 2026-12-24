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
            'validity' => 'July 19, 2019 - Till 28 Jul 2026 , RA - 09 Apr 2026 - Till Perpetual',
            'phone' => '8821882200',
            'helpline' => '+91-7089789789',
            'email' => 'support@worthmarketresearch.com',
            'upi_id' => 'worthmarket.ra@validboi',
            'upi_holder' => 'WORTH MARKET RESEARCH',
            'sebi_office' => 'Western Regional Office (WRO), SEBI Bhavan, Western Regional Office, Panchvati 1st Lane, Gulbai Tekra Road, Ahmedabad - 380006, Gujarat',
            'address_vadodara' => '21/476, OM FLAT, NEW IPCL ROAD, BHAILAL MARRIAGE HALL, GORWA, VADODARA, Gujarat, 390016',
            'address_indore' => '614-MR-3 Mahalaxmi Nagar, Indore, Madhya Pradesh, 452010',
            'whatsapp_url' => 'https://api.whatsapp.com/send/?phone=917089789789&text=Hello%20Worth%20Market%20Research',
            'ticker_notice' => "KINDLY NOTE THAT WORTH MARKET RESEARCH INVESTMENT ADVISOR Don't PROVIDE ANY PROFIT / LOSS SHARING SERVICES, GUARANTEED PROFIT SERVICES & SERVICES WHICH ARE NOT MENTIONED IN OUR WEBSITE. IF ANY PERSON TRIES TO SELL ANY SUCH SERVICE, PLEASE CALL ON (+91)-7089789789. INVESTMENT IN STOCK/ COMMODITY/ CURRENCY MARKETS IS SUBJECT TO MARKET RISK. WE SUGGEST YOU TO EVALUATE YOUR OWN CREDIT RISK BEFORE OPTING ANY OF OUR SERVICES.",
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
                    ['heading' => 'Our Commitment to Privacy', 'body' => 'We understand and respect your privacy, and we are committed to protecting it. In order to provide transparency and clarity on how we collect and use your information, we have created this notice which outlines our online information practices and your options for providing and managing that information.'],
                    ['heading' => 'Security & Confidentiality', 'body' => 'Protecting your privacy and data is extremely important to us. We take measures to ensure the security and confidentiality of any information shared with us. We will only use personally identifiable information for the purposes to which you have consented. However, we cannot guarantee the security of your information 100%, despite our efforts to protect it. Any information you transmit to us through our online services is done at your own risk.'],
                    ['heading' => 'Use of Personal Information', 'body' => 'In addition of the services we provide to you, we may also use your personal information such as your mobile number and email address to send you newsletters, surveys, contest information, or updates on any new services that we believe may be beneficial to you. By subscribing to our services, you agree to allow Ayusman Das Proprietor of Worth Market Research to use your personal information for these purposes.'],
                    ['heading' => 'Inquiry & Communication Consent (DND Override)', 'body' => "By submitting the 'Inquiry form' on this website or through any other means, including social media, you are providing your consent to allow us to contact you via phone call, SMS, or WhatsApp on the number provided by you. Even if your mobile number is registered on the National 'Do Not Disturb' registry, you agree to receive communication from us. We appreciate your trust in us and assure you that we will always respect your privacy."],
                ],
            ],
            'terms-and-conditions' => [
                'title' => 'Terms & Conditions',
                'subtitle' => 'Terms and Conditions of Use',
                'sections' => [
                    ['heading' => 'Acceptance of Terms', 'body' => 'This section contains the Terms and Conditions of Use of this Web site. By accessing this Web site and any of its pages, you agreed to these Terms and Conditions. You also agree that Worth Market Research can modify or alter the Terms and Conditions of the use of this service without any liability/as per regulator direction.'],
                    ['heading' => 'Limitation of Liability', 'body' => 'Worth Market Research shall not be liable for any misrepresentation, falsification, and deception or for any lack of availability of services through the Web site, even if the same are advertised for on the Web site. No judgment or warranty or representation is made with respect to the accuracy, timeliness, or suitability of the content of other services or sites Worth Market Research shall not be responsible therefore.'],
                    ['heading' => 'Downloads & Content Restrictions', 'body' => 'Worth Market Research shall not be liable if the Customer downloads any information from this Web site. Further, Worth Market Research shall not be liable if the Customer makes a copy, modifies, uploads, downloads, other notices or legends contained in any such information or otherwise distributes any service or content from this Web site.'],
                    ['heading' => 'Service Modifications & Registration', 'body' => 'Worth Market Research reserves the right at any time and from time to time to modify or discontinue, temporarily or permanently, the Service (or any part thereof) with or without notice at any time. You agreed that Worth Market Research shall not be liable to you or to any third party for any modification, suspension or discontinuance of the Service. Registration: In order to use Worth Market Research Services, you must have to provide with certain personal information.'],
                ],
            ],
            'disclaimer' => [
                'title' => 'Disclaimer',
                'subtitle' => 'SEBI Statutory Risk Disclosure',
                'sections' => [
                    ['heading' => 'Registration & Market Risk', 'body' => 'Ayusman Das Proprietor of Worth Market Research, is a registered SEBI Research Analyst (Registration No. INH000025841) under the SEBI (Research Analysts) Regulations, 2014. Investment in securities market are subject to market risks. Read all the related documents carefully before investing. The securities quoted are for illustration only and are not recommendatory. Registration granted by SEBI and certification from NISM in no way guarantee performance of the intermediary or provide any assurance of returns to investors.'],
                    ['heading' => 'Scope of Business & Independence', 'body' => 'Ayusman Das Proprietor of Worth Market Research owns the website https://www.worthmarketresearch.com/ ("website/ Ayusman Das Proprietor of Worth Market Research "). Ayusman Das Proprietor of Worth Market Research makes research-based recommendations on various opportunities in the Indian equity market for the short and long term. We have never been suspended or barred from doing business by SEBI or any other authority, nor has SEBI ever cancelled our certificate of registration. The firm does not provide merchant banking, investment banking, investment adviser, or brokerage services. We have not partnered with any third-party intermediaries for execution or distribution services. As a result, we receive no compensation for execution or distribution services. Please see the individual recommendation reports for information on ownership, material conflicts of interest, and compensation received.'],
                    ['heading' => 'Accuracy, Intellectual Property & Website Disclaimer', 'body' => "The recommendations should not be interpreted as a solicitation of an offer to purchase or sell any security in a jurisdiction where doing so would be against the law. Regarding the accuracy, timeliness, or completeness of the information (including news, pricing, statistics, analysis, and the like) offered through our website, Ayusman Das Proprietor of Worth Market Research makes no representation, warranty, or guarantee. This website's original writing, including but not limited to the design, text, and images, are protected as intellectual property and may not be used in whole or in part in any way without prior written approval."],
                    ['heading' => 'Performance Data & Analyst Certification', 'body' => 'The information and data on https://www.worthmarketresearch.com/ including but not limited to recommendations, past performance, stock ratings, and research rationale, are provided solely for educational and illustrative purposes. Past performance is not indicative of future results, and the performance of worthmarketresearch.com services is subject to market risk. The analysts/representatives for various Research recommendations certify that all information/material therein accurately reflects their personal opinions about the subject company or companies and their securities. Registration granted by SEBI, enlistment as RA with Exchange and certification from NISM in no way guarantee performance of the intermediary or provide any assurance of returns to investors.'],
                ],
            ],
            'refund-policy' => [
                'title' => 'Refund Policy',
                'subtitle' => 'Transparent Subscription & Cancellation Terms',
                'sections' => [
                    ['heading' => 'All Sales Final', 'body' => "All sales are final, and we do not offer refunds for the paid period of services already availed by the client. Complaints or dissatisfaction regarding the quality of services during the paid period shall not entitle the client to any refund or compensation. It is important to understand that we do not provide a 100% guarantee on our calls."],
                    ['heading' => 'SEBI Pro-Rata Cancellation Guidelines', 'body' => "As per SEBI guidelines, if a client requests to cancel the subscription, a refund shall only be issued for the unused portion of the subscription period. The refund will be calculated on a pro-rata basis, deducting the charges for the services already availed, including applicable taxes and administrative fees. Refunds will not be provided for the period of services already availed, irrespective of the client's satisfaction with the recommendations or the outcome of trades."],
                    ['heading' => 'Before Making a Payment', 'body' => 'Always remember Trading/Investment in Securities Markets are always subjected to Market Risk. We strongly recommend that before making a payment, our visitors, and potential clients, please: Read all information about our services and support given to our clients; Read our Terms and Conditions; Read our Privacy Policy and Refund Policy. There is no refund possible in any case whatsoever. Kindly make the payment after reading all terms and conditions, disclaimers and refund policy. If you still have any query, contact us on: (+91) 7089 789 789 or mail us: support@worthmarketresearch.com'],
                ],
            ],
            'trading-principles' => [
                'title' => 'Trading Principles of Our Recommendations',
                'subtitle' => 'Before trading on the recommendation provided by Worth Market Research, you must follow Trading Principles & Strategies',
                'sections' => [
                    ['heading' => 'STRICTLY FOLLOW STOP LOSS', 'body' => 'No matter what so happen. Whoever says, predict and influences you, strictly follow your stop loss which has been decided or given on MOBILE application - WMR MESSENGER before entering trade. Stop loss is the most important rule of Professional Trading. It is mandatory while trading.'],
                    ['heading' => "DON'T TRADE ON TELEPHONIC CALLS, EXCEPT SERVICES YOU HAVE SUBSCRIBED FOR", 'body' => 'Several times, we have noticed Clients trade on calls which have not be given through our WMR MESSENGER/ Mobile Application, we request not to do the same always as there might be miss-communication during pronunciation of company name. Request to trade as per Mobile Application only.'],
                    ['heading' => 'TRADE IN EACH AND EVERY RECOMMENDATION & EXACTLY AS PER LEVELS PROVIDED BY US', 'body' => "Do not execute the trade if mentioned rates/prices are not available till the time you observe. In case of any doubts and small confusion please call us, our expert will help you out for the same. Please don't hesitate to call us and discuss the strategies as it is most important. You pay us for that and we appreciate to serve our customers."],
                    ['heading' => 'DO EQUAL INVESTMENT IN ALL TRADING CALLS', 'body' => 'Maintain Uniform strategies for whole month, just like if you have started trading with 2 lots then maintain the same for whole month (if started with 1 lot then same lot always). We would like to request you not to change your lot size for whole month. No matter scripts are different. All scripts should have to trade in Equal Lots for whole month.'],
                    ['heading' => 'REFRESH YOUR MOBILE AND KEEP TRUST', 'body' => 'Please refresh your mobile (Switch Off and On) & Keep active internet connection before market opens. Login our Application Every Trading Day and Minimise.'],
                ],
            ],
            'disclosure' => [
                'title' => 'Disclosure',
                'subtitle' => 'Prepared in accordance with SEBI (Research Analyst) Regulations, 2014',
                'sections' => [
                    ['heading' => 'History, Present Business and Background', 'body' => 'For the purpose of this Disclosure Document, Research Analyst is Ayusman Das Proprietor of Worth Market Research (hereinafter referred as "Research Entity"). Ayusman Das Proprietor of Worth Market Research is registered with SEBI as Research Analyst with registration no. INH000025841. The Research Analyst got its registration on 09th April, 2026 and is engaged in offering research and recommendation services.'],
                    ['heading' => 'Terms and Conditions of Research Services', 'body' => 'The Research Services will be limited to providing independent research recommendation and shall not be involved in any advisory or portfolio allocation services. The Research Analyst never guarantees the returns on the recommendation provided. Investor shall take note that Investment/trading in stocks/Index or other securities is always subject to market risk. Past performance is never a guarantee of same future results. The Research Analyst shall not be responsible for any loss to the Investors.'],
                    ['heading' => 'Disciplinary History & Details of Associates', 'body' => 'There are no pending material litigations or legal proceedings against the Research Analyst. As on date, no penalties / directions have been issued by SEBI under the SEBI Act or Regulations made there under against the Research Analyst relating to Research Analyst services. Details of its associates: No associates.'],
                    ['heading' => 'Disclosures with Respect to Research & Recommendations Services', 'body' => 'The Research Analyst or any of its officer/employee does not trade in securities which are subject matter of recommendation. There are no actual or potential conflicts of interest arising from any connection to or association with any issuer of products/securities. Research Analyst or its employee or its associates have not received any compensation from the subject company, have not managed or co-managed any public offering, have not received compensation for investment banking/merchant banking/brokerage services, have not served as an officer, director or employee of the subject company, and have not been engaged in market making activity of the subject company.'],
                ],
            ],
            'anti-money-laundering' => [
                'title' => 'Anti Money Laundering',
                'subtitle' => 'Prevention of Money Laundering Act (PMLA)',
                'sections' => [
                    ['heading' => 'What is Money Laundering?', 'body' => 'Money laundering is a process of making dirty money clean. Money is moved around the financial system again and again in such manner that its origin gets hidden. It involves complex chain of activities whereby huge amount of money generated from illegitimate activities viz. selling of narcotic drugs, extortion, corruption, illicit dealing in weapons, human trafficking, etc. is put through a series of process so that it comes out at the other end as clean and legal money.'],
                    ['heading' => 'Vigilance & Legal Responsibility', 'body' => 'Terrorist organizations encourage money laundering to support their illegal acts. It is important to note that due to increased vigilance in the wake of threats emanating from increasing terrorism, any failure on our part to discharge the duties cast on us under the applicable laws or we are becoming an instrumental or a part of the chain, even if unknowingly or ignorantly, may invite the trouble.'],
                    ['heading' => 'PMLA Applicability to SEBI Registered Research Analyst', 'body' => "In order to fight against the money laundering and terrorist financing the Prevention of Money Laundering Act (PMLA) was brought into force w.e.f. July 1, 2005 in India. Guidelines were also issued in the context of the recommendations made by the Financial Action Task Force on anti-money laundering standards. PMLA is applicable to every intermediary registered with Securities & Exchange Board of India (SEBI) including a RESEARCH ANALYST. As per the provisions of PMLA, the intermediaries are required to comply with Know Your Client (KYC) norms, conduct ongoing client due diligence to ensure that the activity being conducted in any account is consistent with the intermediary's knowledge of the client, its business and risk profile."],
                ],
            ],
        ];
    }
}
