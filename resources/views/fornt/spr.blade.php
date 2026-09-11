@php
    $sponsorships = [
        [
            'id' => 'title',
            'btn' => 'Title',
            'title' => 'Title Sponsor',
            'sub' => 'Presented By',
            'inr' => '12 Lacs',
            'usd' => '30,000',
            'features' => ['Official status of Title Sponsor/ Presented by', 'Official part of Event logo on top position', 'Branding on all marketing collaterals', 'Senior official sharing dais during inaugural/awards', '10 Complimentary Delegate Registration', '03 (3X3 sq. mt) Complimentary Stall', 'Special Brand presentation (15 min slot)', 'Corporate video (5 min) during breaks', '03 standees (6*3 ft) at venue', 'Speaking slot for senior management', '04 Page Color Advertisement/advertorial in After Event Report', '02 Complimentary Trade table']
        ],
        [
            'id' => 'powered',
            'btn' => 'Powered By',
            'title' => 'Powered By',
            'sub' => 'Co-Title Sponsor',
            'inr' => '10 Lacs',
            'usd' => '20,000',
            'features' => ['Official status of Co-Title Sponsor/ Powered By', 'Official part of Event logo', 'Branding on all marketing collaterals', 'Senior official at dais during Validation ceremony', '08 Complimentary Delegate Registration', '03 (3X3 sq. mt) Complimentary Stall', 'Special Brand presentation (15 min slot)', 'Corporate video (3 min) during breaks', '02 standees (6*3ft) at venue', 'Speaking slot for senior management', '03 Page Color Advertisement/advertorial in After Event Report', '02 Complimentary Trade table']
        ],
        [
            'id' => 'gold',
            'btn' => 'Gold',
            'title' => 'Gold Sponsor',
            'sub' => 'Premium Partner',
            'inr' => '7.5 Lacs',
            'usd' => '15,000',
            'features' => ['Branding on all marketing collaterals', '06 Complimentary Delegate Registration', '02 (3X3 sq. mt) Complimentary Stall', 'Special Brand presentation (15 min slot)', '01 standee (6*3ft) at venue', '02 Page Color Advertisement/advertorial in After Event Report', '01 Complimentory Trade table']
        ],
        [
            'id' => 'silver',
            'btn' => 'Silver',
            'title' => 'Silver Sponsor',
            'sub' => 'Corporate Partner',
            'inr' => '5 Lacs',
            'usd' => '12,000',
            'features' => ['Branding on all marketing collaterals', '04 Complimentary Delegate Registration', '02 (3X3 sq. mt) Complimentary Stall', 'Special Brand presentation (15 min slot)', '01 standees (6*3ft) at venue', 'Color page advertisement in souvenir', '01 Complimentory Trade table','01 Page Color Advertisement/advertorial in After Event Report']
        ],
        [
            'id' => 'associate',
            'btn' => 'Associate',
            'title' => 'Associate Sponsor',
            'sub' => 'Event Associate',
            'inr' => '4 Lacs',
            'usd' => '10,000',
            'features' => ['Branding on all marketing collaterals', '02 Complimentary Delegate Registration', '01 (3X3 sq. mt) Complimentary Stall', 'Special Brand presentation (15 min slot)', '01 Complimentory Trade table']
        ],
        [
            'id' => 'gala',
            'btn' => 'Gala Dinner',
            'title' => 'Gala Dinner Sponsor',
            'sub' => 'Hospitality Partner',
            'inr' => '5 Lacs',
            'usd' => '12,000',
            'features' => ['Branding on all marketing collaterals', '02 Complimentary Delegate Registration', '01 (3X3 sq. mt) Complimentary Stall', 'Advertisement and acknowledgement during Gala dinner', '02 standees (6*3 ft) can be displayed at dinner area']
        ],
        [
            'id' => 'kit',
            'btn' => 'Kit',
            'title' => 'Kit Sponsor',
            'sub' => 'Registration Kit Branding',
            'inr' => '3 Lacs',
            'usd' => '7,500',
            'features' => ['Branding on Registration Kit', '02 Complimentary Delegate Registration', '01 (3X3 sq. mt) Complimentary Stall','Branding on all marketing collaterals']
        ],
        [
            'id' => 'lunch',
            'btn' => 'Lunch',
            'title' => 'Lunch Sponsor',
            'sub' => 'For Single Day',
            'inr' => '3 Lacs',
            'usd' => '7,500',
            'features' => ['Branding on all marketing collaterals', '02 Complimentary Delegate Registration', '01 (3X3 sq. mt) Complimentary Stall', 'Advertisement and acknowledgement during Lunch', '02 standees (6*3 ft) at Lunch area']
        ],
        [
            'id' => 'memento',
            'btn' => 'Memento',
            'title' => 'Memento Sponsor',
            'sub' => 'Recognition Partner',
            'inr' => '5 Lacs',
            'usd' => '12,000',
            'features' => ['Branding on all marketing collaterals', '02 Complimentary Delegate Registration', '01 (3X3 sq. mt) Complimentary Stall', 'Branding on all Mementos presented to Award Winners, Panel Speakers, and Special Guests under ‘Courtesy by’']
        ]
    ];
@endphp

<section id="sponsorship" class="section-reveal w-full relative bg-gray-900 text-white visible" x-data="{ activeTab: 'title' }">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=1920" alt="Business Networking" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 via-gray-900/90 to-gray-900"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4">Sponsorship Opportunities</h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full mb-4"></div>
            <p class="text-gold font-bold uppercase tracking-widest animate-pulse-slow">Limited Slots Available</p>
        </div>

        <div class="flex flex-wrap justify-center gap-2 mb-12">
            @foreach($sponsorships as $pkg)
                <button
                    @click="activeTab = '{{ $pkg['id'] }}'"
                    :class="activeTab === '{{ $pkg['id'] }}' ? 'bg-gold text-white shadow-lg scale-105' : 'bg-white/10 text-gray-300 hover:bg-white/20'"
                    class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300" data-id="element-467">
                    {{ $pkg['btn'] }}
                </button>
            @endforeach
        </div>

        <div class="max-w-4xl mx-auto">
            @foreach($sponsorships as $pkg)
                <div x-show="activeTab === '{{ $pkg['id'] }}'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 transform scale-95"
                     x-transition:enter-end="opacity-100 transform scale-100"
                     class="sponsor-card">

                    <div class="bg-white text-gray-900 rounded-2xl overflow-hidden shadow-2xl relative">
                        <div class="absolute top-0 right-0">
                            <div class="bg-red-500 text-white text-xs font-bold px-8 py-1 transform rotate-45 translate-x-8 translate-y-4 shadow-md">LIMITED</div>
                        </div>

                        <div class="p-8 md:p-12">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 border-b border-gray-100 pb-8">
                                <div>
                                    <h3 class="text-3xl font-bold text-forest mb-2">{{ $pkg['title'] }}</h3>
                                    <p class="text-gray-500">{{ $pkg['sub'] }}</p>
                                </div>
                                <div class="mt-4 md:mt-0 text-right">
                                    <div class="text-2xl font-bold text-gray-900">INR {{ $pkg['inr'] }}</div>
                                    <div class="text-lg text-gray-500">${{ $pkg['usd'] }} (Foreign)</div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 mb-10">
                                @foreach($pkg['features'] as $feature)
                                    <div class="flex items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-500 mr-3 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span class="text-gray-700">{{ $feature }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="text-center">
                                <button class="inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md bg-earth text-white hover:bg-earth-dark px-8 py-4 text-base w-full md:w-auto min-w-[200px]" data-id="element-511">Grab Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
