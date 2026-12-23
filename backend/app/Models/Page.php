<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasImage;

    public const TEMPLATES = [
        'our-vision' => 'Our Vision (Editorial + Pillars)',
        'legal-documents' => 'Legal Documents (Certificates + PDFs)',
        'why-jaunt-nepal' => 'Why Jaunt Nepal (Differentiators + Comparison)',
        'responsible-travel' => 'Responsible Travel (3 Pillars + Etiquette)',
        'terms-and-conditions' => 'Terms & Conditions (TOC + Clauses)',
        'payment-procedure' => 'Payment Procedure (Steps + Methods)',
        'privacy-policy' => 'Privacy Policy (TOC + Sections)',
        'reviews' => 'Reviews (Rating summary + Review wall + Write a review)',
        'standard' => 'Standard Custom Page (Rich Text)',
    ];

    public const MENU_GROUPS = [
        'none' => 'Not in header menu',
        'company' => 'Header: Company dropdown',
        'useful' => 'Header: Useful Info dropdown',
    ];

    /** Slugs already used by fixed website routes (pages cannot use these). */
    public const RESERVED_SLUGS = [
        'about', 'destinations', 'trekking', 'categories', 'regions', 'search', 'tours',
        'activities', 'guides', 'blog', 'contact', 'login', 'customize-trip', 'profile',
        'api', 'admin', 'storage', 'images', 'testimonials',
    ];

    /** Default structured sections for a template (used when a page switches template). */
    public static function defaultSectionsFor(string $template): array
    {
        foreach (self::defaults() as $item) {
            if ($item['template'] === $template) {
                return $item['sections'];
            }
        }

        return [];
    }

    protected $fillable = [
        'slug',
        'template',
        'eyebrow',
        'title',
        'lead',
        'image',
        'content',
        'sections',
        'meta_title',
        'meta_description',
        'menu_group',
        'is_active',
        'sort_order',
    ];

    protected $appends = ['image_url'];

    protected function casts(): array
    {
        return [
            'sections' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Public payload with resolved asset/PDF URLs inside sections. */
    public function toPublicArray(): array
    {
        $data = $this->toArray();
        $sections = is_array($data['sections'] ?? null) ? $data['sections'] : [];

        if (! empty($sections['documents']) && is_array($sections['documents'])) {
            $sections['documents'] = array_map(function ($doc) {
                if (is_array($doc) && ! empty($doc['file'])) {
                    $doc['file_url'] = static::imageUrlFor($doc['file']);
                }

                return $doc;
            }, $sections['documents']);
        }

        if (! empty($sections['story_image'])) {
            $sections['story_image_url'] = static::imageUrlFor($sections['story_image']);
        }

        $data['sections'] = $sections;

        return $data;
    }

    /** Default content for the 7 core standalone pages. */
    public static function defaults(): array
    {
        return [
            [
                'slug' => 'our-vision',
                'template' => 'our-vision',
                'menu_group' => 'company',
                'eyebrow' => 'OUR VISION',
                'title' => 'Our Vision',
                'lead' => 'Trips that are good for the people who take them and for the people who live along the trail.',
                'image' => 'annapurna.jpg',
                'sort_order' => 1,
                'meta_title' => 'Our Vision | Jaunt Nepal',
                'meta_description' => 'Trips that are good for the people who take them and for the people who live along the trail.',
                'sections' => [
                    'story_kicker' => 'Why We Started',
                    'story_heading' => 'A Better Way to Walk the Himalayas',
                    'story_paragraphs' => [
                        'Jaunt Nepal began with a simple frustration: too many trekking trips are sold as a product and run like a conveyor belt. We wanted to run the kind of trip we would want for our own families—with time to rest, guides who know the villages, and nobody rushed over a pass.',
                        'Everything we plan starts from that idea. If an itinerary only works on paper, we change it until it works on the mountain.',
                    ],
                    'quote' => 'If an itinerary only works on paper, we change it. Great Himalayan journeys are measured in memories and safe returns, never in rushed miles.',
                    'badge_text' => 'Kathmandu-Based Local Team',
                    'pillars_kicker' => 'WHAT WE STAND FOR',
                    'pillars_heading' => 'What We Want to Be Known For',
                    'pillars_lead' => 'Four practical commitments that shape every route we design and every guide we work with across Nepal.',
                    'pillars' => [
                        [
                            'icon' => 'fa-compass',
                            'title' => 'Honest Trail Advice',
                            'text' => 'We give straightforward guidance—including telling you when a trek is not right for your current fitness or the season.',
                        ],
                        [
                            'icon' => 'fa-people-group',
                            'title' => 'Small Groups, Local Leaders',
                            'text' => 'Every departure is kept personal and led by licensed local guides who are paid fairly and looked after on and off the trail.',
                        ],
                        [
                            'icon' => 'fa-shield-heart',
                            'title' => 'Safety Built In From Day One',
                            'text' => 'Proper acclimatisation days, wilderness first-aid training, and clear turn-around rules are woven into every itinerary.',
                        ],
                        [
                            'icon' => 'fa-house-chimney',
                            'title' => 'Value That Stays in the Villages',
                            'text' => 'Your journey directly supports the communities we walk through—family-run teahouses, local porters, and regional food.',
                        ],
                    ],
                    'cta_kicker' => 'WHERE WE ARE HEADING',
                    'cta_heading' => 'Growing Slowly, On Purpose',
                    'cta_text' => 'We would like to grow slowly—more regions and more ways to travel, but never so many trips that we cannot personally know every guide and every teahouse we send people to.',
                ],
            ],
            [
                'slug' => 'legal-documents',
                'template' => 'legal-documents',
                'menu_group' => 'company',
                'eyebrow' => 'CREDENTIALS & COMPLIANCE',
                'title' => 'Legal Documents',
                'lead' => 'We are a registered Nepali travel company. These are the licences and certificates that cover how we operate.',
                'image' => 'everest.jpg',
                'sort_order' => 2,
                'meta_title' => 'Legal Documents & Licences | Jaunt Nepal',
                'meta_description' => 'Official company registration, tourism licence, tax compliance, and staff insurance documentation for Jaunt Nepal.',
                'sections' => [
                    'highlights' => [
                        [
                            'icon' => 'fa-building-columns',
                            'title' => 'Government Registered',
                            'text' => 'Officially incorporated with the Office of the Company Registrar, Nepal.',
                        ],
                        [
                            'icon' => 'fa-certificate',
                            'title' => 'Licensed Operator',
                            'text' => 'Authorized by the Department of Tourism, Government of Nepal.',
                        ],
                        [
                            'icon' => 'fa-shield-halved',
                            'title' => 'Insured Field Staff',
                            'text' => 'Comprehensive accident and emergency rescue cover for guides and porters.',
                        ],
                    ],
                    'docs_kicker' => 'VERIFIED DOCUMENTATION',
                    'docs_heading' => 'Official Licences & Registrations',
                    'docs_lead' => 'Every document below is maintained up to date and available on request for individual travellers, partner agencies, and corporate groups.',
                    'documents' => [
                        [
                            'tag' => 'Company Registration',
                            'icon' => 'fa-file-contract',
                            'title' => 'Company Registration Certificate',
                            'note' => 'Confirms our legal incorporation with the Office of the Company Registrar, Nepal.',
                            'file' => null,
                        ],
                        [
                            'tag' => 'Tourism Authority',
                            'icon' => 'fa-award',
                            'title' => 'Tourism Business Licence',
                            'note' => 'Issued by the Department of Tourism, Government of Nepal, authorizing trekking operations and permits.',
                            'file' => null,
                        ],
                        [
                            'tag' => 'Tax Compliance',
                            'icon' => 'fa-file-invoice-dollar',
                            'title' => 'PAN / VAT Registration',
                            'note' => 'Official tax registration documentation for transparent local and international invoicing.',
                            'file' => null,
                        ],
                        [
                            'tag' => 'Industry Body',
                            'icon' => 'fa-handshake',
                            'title' => 'Trade Association Membership',
                            'note' => 'Active membership certification with Nepal’s recognized trekking and tourism bodies, where applicable.',
                            'file' => null,
                        ],
                        [
                            'tag' => 'Staff Welfare',
                            'icon' => 'fa-kit-medical',
                            'title' => 'Insurance for Guides & Porters',
                            'note' => 'Active group accident, medical, and high-altitude rescue insurance covering our field team.',
                            'file' => null,
                        ],
                    ],
                    'cta_kicker' => 'NEED A COPY?',
                    'cta_heading' => 'Partner Agencies & Corporate Paperwork',
                    'cta_text' => 'Email us and we will send the document you need, usually within one working day. If you are a partner agency or corporate client and need these for compliance paperwork, let us know and we will include anything extra that helps.',
                ],
            ],
            [
                'slug' => 'why-jaunt-nepal',
                'template' => 'why-jaunt-nepal',
                'menu_group' => 'company',
                'eyebrow' => 'THE JAUNT NEPAL DIFFERENCE',
                'title' => 'Why Jaunt Nepal',
                'lead' => 'There are plenty of trekking companies in Kathmandu. Here is what is different about how we work.',
                'image' => 'mustang.jpg',
                'sort_order' => 3,
                'meta_title' => 'Why Jaunt Nepal | Local Himalayan Trekking Experts',
                'meta_description' => 'Discover what makes Jaunt Nepal different: direct local planners, smart acclimatisation, transparent pricing, and licensed guides.',
                'sections' => [
                    'promises' => [
                        ['icon' => 'fa-comments', 'title' => 'Direct Planners', 'text' => 'Talk straight to the team running your trip.'],
                        ['icon' => 'fa-lungs', 'title' => 'Smart Pacing', 'text' => 'Acclimatisation and weather buffer built in.'],
                        ['icon' => 'fa-receipt', 'title' => 'Clear Quotes', 'text' => 'Written inclusions with zero airport surprises.'],
                        ['icon' => 'fa-user-shield', 'title' => 'Licensed Guides', 'text' => 'First-aid trained leaders who know the trail.'],
                    ],
                    'reasons_kicker' => 'HOW WE WORK',
                    'reasons_heading' => 'Five Things We Never Compromise On',
                    'reasons_lead' => 'Thoughtful planning, honest communication, and local care from your very first message until your flight home.',
                    'reasons' => [
                        [
                            'icon' => 'fa-headset',
                            'title' => 'You Talk to the People Who Run the Trip',
                            'text' => 'The person who answers your first email is the same person who plans your route and who is on the phone to your guide on day four. No hand-offs between sales and operations.',
                        ],
                        [
                            'icon' => 'fa-clock',
                            'title' => 'Itineraries With Breathing Room',
                            'text' => 'We build in acclimatisation days and a spare day on longer treks. Most delays in the mountains are weather, and a plan with no slack turns one cloudy morning into a missed flight home.',
                        ],
                        [
                            'icon' => 'fa-file-invoice',
                            'title' => 'Fair Prices, Clearly Written',
                            'text' => 'Our quotes say what is included and what is not: permits, transfers, lodging, meals, guide, porter, and the things people usually forget—like Kathmandu hotel nights and tips. No surprises at the airport.',
                        ],
                        [
                            'icon' => 'fa-person-hiking',
                            'title' => 'Guides We Would Hire Ourselves',
                            'text' => 'Every guide is licensed, first-aid trained, and has walked the route many times. Many of them grew up in the very regions we send you to.',
                        ],
                        [
                            'icon' => 'fa-arrows-rotate',
                            'title' => 'Flexible When Plans Change',
                            'text' => 'Late flights, a cold, or a change of heart—tell us early and we will do our best to rework the trip rather than simply quoting you a cancellation fee.',
                        ],
                    ],
                    'compare_heading' => 'The Jaunt Nepal Way vs. Conveyor-Belt Trekking',
                    'our_way' => [
                        'Direct communication with your actual Kathmandu trip planner',
                        'Built-in acclimatisation and contingency days on high-altitude routes',
                        'Itemized written quotes covering permits, flights, lodges, and extras',
                        'Licensed, fairly paid local guides with wilderness first-aid training',
                        'Flexible re-planning when weather or travel schedules shift',
                    ],
                    'other_way' => [
                        'Handed off from overseas sales agents to unknown third-party contractors',
                        'Rushed schedules with no buffer for Lukla weather or altitude recovery',
                        'Low headline prices followed by unexpected add-ons on arrival',
                        'Overstretched guides managing oversized groups at a fixed pace',
                        'Rigid policies with little room to adjust once you are in Nepal',
                    ],
                    'cta_kicker' => 'READY TO START?',
                    'cta_heading' => 'Talk Directly With Our Kathmandu Team',
                    'cta_text' => 'Tell us when you want to travel, how much time you have, and what kind of trek you have in mind. We will reply with honest advice and a clear plan.',
                ],
            ],
            [
                'slug' => 'responsible-travel',
                'template' => 'responsible-travel',
                'menu_group' => 'useful',
                'eyebrow' => 'SUSTAINABLE HIMALAYAS',
                'title' => 'Responsible Travel',
                'lead' => 'The trails are somebody’s home. We try to leave them a little better than we found them.',
                'image' => 'annapurna.jpg',
                'sort_order' => 4,
                'meta_title' => 'Responsible Travel | Jaunt Nepal',
                'meta_description' => 'Our commitment to fair porter welfare, low-waste mountain trekking, and cultural respect across Nepal.',
                'sections' => [
                    'pillars_kicker' => 'THREE CORE COMMITMENTS',
                    'pillars_heading' => 'How We Care for People, Trails & Culture',
                    'pillars_lead' => 'Responsible travel is not a slogan we print on a brochure—it is the everyday standard our guides, porters, and guests practice on every single departure.',
                    'pillars' => [
                        [
                            'icon' => 'fa-people-carry-box',
                            'title' => 'People & Porter Welfare',
                            'items' => [
                                'Guides and porters are paid fairly, insured, and equipped with proper clothing and gear for high altitude.',
                                'Porter loads are strictly limited and we never send porters over high passes without suitable equipment.',
                                'We eat and sleep in locally owned teahouses so that tourism income stays directly inside the mountain villages.',
                            ],
                        ],
                        [
                            'icon' => 'fa-leaf',
                            'title' => 'Mountain Environment',
                            'items' => [
                                'Carry out what you carry in—every group packs its non-biodegradable rubbish back down from the trail.',
                                'We encourage refillable bottles and purification tablets instead of single-use plastic water bottles.',
                                'Kerosene and firewood are scarce at altitude, so we minimize hot showers and fuel-heavy heaters.',
                            ],
                        ],
                        [
                            'icon' => 'fa-hands-praying',
                            'title' => 'Living Culture & Respect',
                            'items' => [
                                'Always ask politely before photographing local residents, monks, or children along the trail.',
                                'Walk clockwise around mani walls, prayer wheels, and Buddhist stupas.',
                                'Dress modestly when visiting villages, homes, and monasteries—your guide will gladly share local etiquette.',
                            ],
                        ],
                    ],
                    'etiquette_kicker' => 'TRAVELLER PLEDGE',
                    'etiquette_heading' => 'Small Habits That Make a Big Difference',
                    'etiquette_lead' => 'Every traveller who walks with us helps protect Nepal’s mountain valleys for the families who live there and the hikers who follow.',
                    'etiquette' => [
                        ['icon' => 'fa-bottle-water', 'title' => 'Refill, Don’t Buy Plastic', 'text' => 'Bring a reusable bottle and filter or purification tablets.'],
                        ['icon' => 'fa-trash-arrow-up', 'title' => 'Pack Out Your Waste', 'text' => 'Wrappers, batteries, and plastics come back down to Kathmandu.'],
                        ['icon' => 'fa-camera', 'title' => 'Ask Before Photos', 'text' => 'A quick smile and permission go a long way in mountain villages.'],
                        ['icon' => 'fa-store', 'title' => 'Support Local Lodges', 'text' => 'Eat local dal bhat and stay in family-run teahouses.'],
                    ],
                    'cta_kicker' => 'TRAVEL THOUGHTFULLY',
                    'cta_heading' => 'Walk With a Team That Respects the Mountains',
                    'cta_text' => 'Have questions about our porter welfare standards, group sizes, or how to pack low-waste for your trek? Reach out anytime.',
                ],
            ],
            [
                'slug' => 'terms-and-conditions',
                'template' => 'terms-and-conditions',
                'menu_group' => 'useful',
                'eyebrow' => 'BOOKING POLICIES',
                'title' => 'Terms and Conditions',
                'lead' => 'The ground rules for booking a trip with Jaunt Nepal. Please read them carefully before you pay a deposit.',
                'image' => 'everest.jpg',
                'sort_order' => 5,
                'meta_title' => 'Terms and Conditions | Jaunt Nepal',
                'meta_description' => 'Booking policies, deposits, cancellations, insurance requirements, and trail safety terms for Jaunt Nepal.',
                'sections' => [
                    'highlights' => [
                        ['icon' => 'fa-file-signature', 'title' => 'Deposit Confirms Booking', 'text' => 'Your dates are locked in once we receive your deposit and send written confirmation.'],
                        ['icon' => 'fa-heart-pulse', 'title' => 'Altitude Insurance Required', 'text' => 'Cover for your maximum trekking elevation, medical care, and emergency evacuation is mandatory.'],
                        ['icon' => 'fa-mountain-sun', 'title' => 'Safety Decisions Are Final', 'text' => 'Your guide may adjust the route for weather, trail closures, or health to keep everyone safe.'],
                    ],
                    'clauses' => [
                        [
                            'title' => 'Booking',
                            'body' => 'A booking is confirmed when we have received your deposit and sent you a written confirmation. By paying, you agree to these terms on behalf of everyone in your group.',
                        ],
                        [
                            'title' => 'Prices',
                            'body' => 'Prices are quoted per person in the currency shown and include only what is listed in the trip’s “included” section. Prices may change before you book; after your deposit, the agreed price does not go up except for government permit or tax changes outside our control.',
                        ],
                        [
                            'title' => 'Changes and Cancellations',
                            'body' => 'If you need to change your dates or cancel, tell us in writing as early as you can. Cancellation charges depend on how close to departure you cancel and what we have already paid out for permits, flights, and lodging. We will send you the exact amount in writing and keep it as low as we can.',
                        ],
                        [
                            'title' => 'Health, Fitness and Insurance',
                            'body' => 'Trekking at altitude is physically demanding. You are responsible for being fit enough for the trip you choose and for telling us about any medical condition that may affect it. Travel insurance that covers trekking to the maximum altitude of your route, medical costs, and emergency evacuation is required.',
                        ],
                        [
                            'title' => 'Itinerary Changes and Safety',
                            'body' => 'Weather, landslides, flight delays, closures, and health can force changes. Your guide may alter or shorten the route for safety, and their decision on the trail is final. Extra costs caused by such changes—for example an additional night or a helicopter flight—are paid by the traveller unless they are our fault.',
                        ],
                        [
                            'title' => 'Our Responsibility',
                            'body' => 'We take care in choosing partners and planning each trip. We are not liable for loss, injury, or delay caused by events outside our reasonable control, or for activities you arrange yourself outside the trip.',
                        ],
                        [
                            'title' => 'Conduct',
                            'body' => 'We may ask a traveller to leave a trip, without refund, if their behaviour puts the group, staff, or local people at risk.',
                        ],
                        [
                            'title' => 'Questions',
                            'body' => 'If anything here is unclear, email us before you book and we will explain it in plain words.',
                        ],
                    ],
                    'cta_kicker' => 'CLEAR ANSWERS',
                    'cta_heading' => 'Unsure About Any Clause?',
                    'cta_text' => 'Write to us before paying a deposit and we will walk through any part of these terms in plain language.',
                ],
            ],
            [
                'slug' => 'payment-procedure',
                'template' => 'payment-procedure',
                'menu_group' => 'useful',
                'eyebrow' => 'BOOKING & BILLING',
                'title' => 'Payment Procedure & Details',
                'lead' => 'How and when to pay, laid out step by step so there are never any surprises.',
                'image' => 'mustang.jpg',
                'sort_order' => 6,
                'meta_title' => 'Payment Procedure & Details | Jaunt Nepal',
                'meta_description' => 'Step-by-step deposit and balance payment instructions, bank transfers, online card links, and refund rules.',
                'sections' => [
                    'steps_kicker' => 'STEP BY STEP',
                    'steps_heading' => 'How Booking & Payment Works',
                    'steps_lead' => 'A simple four-step process from your initial enquiry to your official trekking confirmation.',
                    'steps' => [
                        ['title' => 'Choose Your Trip', 'text' => 'Select a trek or send us your own itinerary ideas, and we will reply with a clear written quote.'],
                        ['title' => 'Confirm Dates', 'text' => 'Review the itemized inclusions and confirm your preferred dates and group size by email.'],
                        ['title' => 'Pay the Deposit', 'text' => 'Send the deposit to lock in your dates. We issue an official receipt and written booking confirmation.'],
                        ['title' => 'Settle the Balance', 'text' => 'Pay the remaining balance before your trek starts, as agreed in your confirmation.'],
                    ],
                    'methods_kicker' => 'WAYS TO PAY',
                    'methods_heading' => 'Accepted Payment Methods',
                    'methods_lead' => 'Choose the payment option that works best for your deposit and final balance.',
                    'methods' => [
                        [
                            'icon' => 'fa-building-columns',
                            'badge' => 'Recommended for Deposits',
                            'title' => 'International Bank Transfer',
                            'text' => 'Direct wire transfer to our official Nepali company bank account. Full SWIFT and account details are sent directly with your invoice.',
                        ],
                        [
                            'icon' => 'fa-credit-card',
                            'badge' => 'Fast & Convenient',
                            'title' => 'Secure Online Card Payment',
                            'text' => 'Pay by Visa or Mastercard via a secure payment link emailed to you from our office. Standard card processing fees may apply.',
                        ],
                        [
                            'icon' => 'fa-money-bill-wave',
                            'badge' => 'For Final Balance',
                            'title' => 'Cash in Kathmandu',
                            'text' => 'You may pay your remaining balance in cash upon arrival in Kathmandu when agreed in advance in your confirmation.',
                        ],
                    ],
                    'good_to_know' => [
                        'Only pay into bank accounts or payment links sent from our official email address. If anything looks unusual, call or WhatsApp us first.',
                        'International bank transfer charges are covered by the sender.',
                        'We issue a written receipt for every deposit and balance payment received.',
                    ],
                    'refunds_heading' => 'Refunds & Receipts',
                    'refunds_text' => 'Refunds follow the cancellation terms outlined in your booking confirmation and are returned using the same payment method you originally paid with. Every transaction comes with a numbered receipt from Jaunt Nepal.',
                ],
            ],
            [
                'slug' => 'privacy-policy',
                'template' => 'privacy-policy',
                'menu_group' => 'useful',
                'eyebrow' => 'YOUR DATA & PRIVACY',
                'title' => 'Privacy Policy',
                'lead' => 'What we collect, why we collect it, and how we protect your personal information.',
                'image' => 'annapurna.jpg',
                'sort_order' => 7,
                'meta_title' => 'Privacy Policy | Jaunt Nepal',
                'meta_description' => 'How Jaunt Nepal collects, uses, shares, and protects your personal data.',
                'sections' => [
                    'commitments' => [
                        ['icon' => 'fa-user-lock', 'title' => 'Never Sold', 'text' => 'We never sell, rent, or trade your personal details to third-party marketers.'],
                        ['icon' => 'fa-route', 'title' => 'Strictly for Your Trip', 'text' => 'Shared only with the partners required to run your permits, flights, and lodges.'],
                        ['icon' => 'fa-sliders', 'title' => 'Your Data, Your Control', 'text' => 'Email us anytime to view, correct, or delete the information we hold about you.'],
                    ],
                    'policy_sections' => [
                        [
                            'title' => 'What We Collect',
                            'body' => 'When you send an enquiry, create an account, or book a trip, we collect your name, email address, phone number, travel dates, trip preferences, and anything else you choose to write to us. For confirmed bookings, we may also need passport details and emergency contacts for trekking permits and insurance.',
                            'list' => [],
                        ],
                        [
                            'title' => 'How We Use It',
                            'body' => '',
                            'list' => [
                                'To reply to your enquiries and plan your itinerary.',
                                'To arrange trekking permits, domestic flights, lodging, and licensed guides.',
                                'To send booking confirmations, invoices, and payment receipts.',
                                'To improve our website and travel services.',
                            ],
                        ],
                        [
                            'title' => 'Who We Share It With',
                            'body' => 'Only the people and institutions who genuinely need it to run your trip: your guide, teahouses and hotels, transport and airline partners, government permit offices, and our payment provider. We do not sell your data.',
                            'list' => [],
                        ],
                        [
                            'title' => 'Cookies',
                            'body' => 'The website uses a small number of cookies to keep you signed in and to understand how pages are used. You can block cookies in your browser settings at any time, though some interactive features may stop working.',
                            'list' => [],
                        ],
                        [
                            'title' => 'How Long We Keep It',
                            'body' => 'We keep booking records for as long as Nepali law requires for tax and accounting purposes. Enquiries that never become a booking are deleted after a reasonable period.',
                            'list' => [],
                        ],
                        [
                            'title' => 'Your Choices & Rights',
                            'body' => 'You can ask us at any time to see, correct, or delete the personal information we hold about you by emailing our team directly.',
                            'list' => [],
                        ],
                    ],
                    'cta_kicker' => 'DATA REQUESTS',
                    'cta_heading' => 'Exercise Your Privacy Rights',
                    'cta_text' => 'Want to request a copy of your data, update your details, or ask us to delete an enquiry? Send us a quick email and we will handle it promptly.',
                ],
            ],
            [
                'slug' => 'reviews',
                'template' => 'reviews',
                'menu_group' => 'company',
                'eyebrow' => 'NOTES FROM THE TRAIL',
                'title' => 'Traveller Reviews',
                'lead' => 'Honest words from people who walked Nepal’s trails with our local guides and planners.',
                'image' => 'everest.jpg',
                'sort_order' => 8,
                'meta_title' => 'Traveller Reviews | Jaunt Nepal',
                'meta_description' => 'Read real reviews from trekkers who travelled with Jaunt Nepal, and share your own experience.',
                'sections' => [
                    'summary_kicker' => 'WHAT TRAVELLERS SAY',
                    'summary_heading' => 'Rated by the people who walked with us',
                    'summary_text' => 'Every review below comes from a real Jaunt Nepal traveller. We publish the good and the constructive, because that is how we keep improving our trips.',
                    'trust_points' => [
                        ['icon' => 'fa-user-check', 'title' => 'Real Travellers Only', 'text' => 'Reviews come from guests who booked and trekked with us.'],
                        ['icon' => 'fa-scale-balanced', 'title' => 'Honest & Unedited', 'text' => 'We only correct spelling—never the opinion.'],
                        ['icon' => 'fa-reply', 'title' => 'We Read Every One', 'text' => 'Feedback goes straight to the guides and planners involved.'],
                    ],
                    'list_heading' => 'All reviews',
                    'form_kicker' => 'SHARE YOUR STORY',
                    'form_heading' => 'Trekked with us? Write a review',
                    'form_text' => 'Tell future travellers what your trip was really like. Your review appears on this page after a quick check by our team.',
                    'thanks_heading' => 'Thank you for your review!',
                    'thanks_text' => 'We have received it and it will appear on this page once our team has checked it.',
                    'cta_kicker' => 'READY FOR YOUR OWN STORY?',
                    'cta_heading' => 'Plan a Trek With Our Kathmandu Team',
                    'cta_text' => 'Tell us your dates and the kind of adventure you have in mind. We will reply with honest advice and a clear plan.',
                ],
            ],
        ];
    }

    /**
     * Create the 7 default pages the first time (empty table only), so admins can
     * later delete or rename any page without it coming back.
     */
    public static function seedDefaults(): void
    {
        if (self::query()->exists()) {
            return;
        }

        foreach (self::defaults() as $item) {
            self::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
