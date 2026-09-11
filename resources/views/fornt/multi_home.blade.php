@extends('front_layout_new.main')
@section('content')
<section id="hero" class="relative min-h-screen flex items-center pt-20 overflow-hidden" data-id="element-350">
    <div class="absolute inset-0 z-0" data-id="element-351">
        <picture>
            <source media="(min-width: 1024px)" srcset="assets/newgreen.png?w=1920">
            <img src="assets/Minister-photo.png?w=800" 
                alt="Conference Hall"
                class="w-full h-full object-cover" 
                data-id="element-352">
        </picture>
        <!--<img src="assets/newgreen.png?w=1920" alt="Conference Hall" class="w-full h-full object-cover "-->
        <!--    data-id="element-352">-->
        <div class="absolute inset-0 bg-gradient-to-r from-forest-dark/90 via-forest/80 to-transparent"
            data-id="element-353"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-12 md:py-20" data-id="element-354">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center" data-id="element-355">
            <div class="lg:col-span-7 text-white space-y-6 animate-fade-in-up" data-id="element-352">
                <img src="assets/hero-image.png?w=1920" alt="BIO-AGRI-NEXT" data-id="element-352"
                    class="logoo-responsive">
                <div class="space-y-2 border-l-4 border-gold pl-4 py-1" data-id="element-364">
                    <p class="text-lg md:text-xl font-semibold" data-id="element-365">Thursday–Friday
                        | 14–15 May 2026
                    </p>
                </div>
                <div class="space-y-2 border-l-4 border-gold pl-4 py-1" data-id="element-364">
                    <p class="text-lg md:text-xl font-semibold" data-id="element-366">Hotel Hyatt Regency</p>
                    <p class="text-lg md:text-lg text-white/80" data-id="element-366">Viman Nagar, Pune, Maharashtra</p>
                </div>
                <p class="text-lg text-white/80 max-w-2xl italic" data-id="element-367">Showcasing
                    India as the Global Hub for <b>Agricultural Biologicals</b>
                </p>
                <div class="flex flex-wrap gap-4 pt-4" data-id="element-368"><button
                    class="scroll-btn inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed bg-earth text-white hover:bg-earth-dark focus:ring-earth px-8 py-4 text-base  shadow-lg shadow-earth/30"
                    data-id="element-5112" data-target="#sponsorship">Become a
                    Sponsor</button><button
                        class="scroll-btn inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed border-2 border-forest text-forest hover:bg-forest hover:text-white focus:ring-forest px-8 py-4 text-base  border-white text-white hover:bg-red hover:text-forest"
                        data-id="element-5112" data-target="#exhibition">Book Stall</button><button
                        class="scroll-btn inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed bg-forest text-white hover:bg-forest-dark focus:ring-forest px-8 py-4 text-base  "
                        data-id="element-5112" onclick="toggleModal(false)">Register</button>
                </div>
                <div class="mt-8 md:mt-12 animate-count" data-id="element-154">
                    <p class="text-white/80 text-sm uppercase tracking-widest mb-3 font-medium" data-id="element-155">
                        Registration Closes In
                    </p>
                    <div class="flex space-x-3 md:space-x-4" id="countdown-timer">
                        <div class="flex flex-col items-center">
                            <div
                                class="w-16 h-16 md:w-20 md:h-20 bg-black/40 backdrop-blur-sm border border-white/20 rounded-md flex items-center justify-center mb-1">
                                <span id="days"
                                    class="text-2xl md:text-3xl font-bold text-white font-heading">00</span>
                            </div>
                            <span class="text-xs text-white/70 uppercase tracking-wider">Days</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div
                                class="w-16 h-16 md:w-20 md:h-20 bg-black/40 backdrop-blur-sm border border-white/20 rounded-md flex items-center justify-center mb-1">
                                <span id="hours"
                                    class="text-2xl md:text-3xl font-bold text-white font-heading">00</span>
                            </div>
                            <span class="text-xs text-white/70 uppercase tracking-wider">Hours</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div
                                class="w-16 h-16 md:w-20 md:h-20 bg-black/40 backdrop-blur-sm border border-white/20 rounded-md flex items-center justify-center mb-1">
                                <span id="minutes"
                                    class="text-2xl md:text-3xl font-bold text-white font-heading">00</span>
                            </div>
                            <span class="text-xs text-white/70 uppercase tracking-wider">Mins</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div
                                class="w-16 h-16 md:w-20 md:h-20 bg-black/40 backdrop-blur-sm border border-white/20 rounded-md flex items-center justify-center mb-1">
                                <span id="seconds"
                                    class="text-2xl md:text-3xl font-bold text-white font-heading">00</span>
                            </div>
                            <span class="text-xs text-white/70 uppercase tracking-wider">Secs</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-5 hidden lg:flex flex-col gap-6 items-end" data-id="element-373">
                <div class="glass-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-4 w-64 transform transition-all hover:scale-105 animate-float"
                    data-id="element-382" style="animation-delay: 0s;">
                    <div class="p-2 bg-gray-50 rounded-full shadow-sm" data-id="element-383">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-calendar w-6 h-6 text-gold" aria-hidden="true"
                            data-id="element-375">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 text-sm" data-id="element-384">2 Days</span>
                </div>
                <div class="glass-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-4 w-64 transform transition-all hover:scale-105 animate-float"
                    data-id="element-382" style="animation-delay: 1s;">
                    <div class="p-2 bg-gray-50 rounded-full shadow-sm" data-id="element-383">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-globe w-6 h-6 text-leaf" aria-hidden="true"
                            data-id="element-377">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                            <path d="M2 12h20"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 text-sm" data-id="element-384">Global
                    Participation</span>
                </div>
                <div class="glass-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-4 w-64 transform transition-all hover:scale-105 animate-float"
                    data-id="element-382" style="animation-delay: 2s;">
                    <div class="p-2 bg-gray-50 rounded-full shadow-sm" data-id="element-383">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-handshake w-6 h-6 text-earth"
                            aria-hidden="true" data-id="element-379">
                            <path d="m11 17 2 2a1 1 0 1 0 3-3"></path>
                            <path
                                d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4">
                            </path>
                            <path d="m21 3 1 11h-2"></path>
                            <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"></path>
                            <path d="M3 4h8"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 text-sm" data-id="element-384">B2B
                    Matchmaking</span>
                </div>
                <div class="glass-white px-6 py-4 rounded-lg shadow-lg flex items-center space-x-4 w-64 transform transition-all hover:scale-105 animate-float"
                    data-id="element-382" style="animation-delay: 3s;">
                    <div class="p-2 bg-gray-50 rounded-full shadow-sm" data-id="element-383">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-building2 lucide-building-2 w-6 h-6 text-forest" aria-hidden="true"
                            data-id="element-381">
                            <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path>
                            <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path>
                            <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path>
                            <path d="M10 6h4"></path>
                            <path d="M10 10h4"></path>
                            <path d="M10 14h4"></path>
                            <path d="M10 18h4"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-800 text-sm" data-id="element-384">Exhibition +
                    Conference</span>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="about" class="section-reveal w-full py-20 md:py-24 bg-white visible" data-id="element-512">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-20">
        <div class="text-center mb-16" data-id="element-21">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4" data-id="element-22">About
                BIO-AGRI NEXT 2026
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full" data-id="element-23"></div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center" data-id="element-24">
            <div class="lg:col-span-7 space-y-6 text-gray-700 leading-relaxed text-lg" data-id="element-25">
                <p data-id="element-26">The global agriculture industry is undergoing a fundamental
                    transformation driven by sustainability imperatives, climate change, soil
                    degradation, resistance to conventional chemicals, and increasing consumer demand
                    for safe and residue-free food. Agricultural biologicals - including biopesticides,
                    biofertilizers, biostimulants, microbial solutions, and plant health promoters, are
                    emerging as the fastest-growing segment within agri-inputs.
                </p>
                <p data-id="element-27">Globally, the agricultural biologicals market is estimated to
                    be growing at 12–14% CAGR, significantly outpacing conventional agrochemicals.
                    Regions such as North America, Europe, Latin America, and Asia-Pacific are
                    accelerating adoption due to regulatory pressure, climate resilience needs, and ESG
                    commitments by agribusinesses.
                </p>
                <p data-id="element-28">India, with its vast agro-climatic diversity, strong scientific
                    base, large domestic market, cost-competitive manufacturing ecosystem, and
                    progressive government initiatives, is uniquely positioned to become the global hub
                    for agricultural biologicals - from R&D and manufacturing to validation, scale-up,
                    and exports.
                </p>
                <p data-id="element-29">The 1st Edition of BioAgri Next Global Conference & Expo
                    successfully created a dedicated platform for stakeholders across policy, industry,
                    science, and markets. Building on this momentum, the 2nd Edition (2026) aims to take
                    a decisive global leap - positioning India not just as a large market, but as a
                    global innovation, manufacturing, and knowledge centre for biological agriculture.
                    Vision of BioAgri Next 2026 is to posution India as the preferred global destination
                    for agricultural biological innovation, manufacturing, validation, and deployment -
                    supporting sustainable, climate-resilient, and profitable agriculture worldwide.
                </p>
            </div>
            <div class="lg:col-span-5" data-id="element-29">
                <div class="relative rounded-lg overflow-hidden shadow-2xll transform rotate-0 hover:rotate-0 transition-transform duration-500"
                    data-id="element-30">
                    <img src="assets/Img-1.jpg?w=800" alt="Agriculture Innovation" class="w-full h-auto object-cover"
                        data-id="element-31">
                    <div class="absolute inset-0 bg-gradient-to-t from-forest/60 to-transparent" data-id="element-32">
                    </div>
                    <div class="absolute bottom-6 left-6 text-white" data-id="element-33">
                        <p class="font-bold text-xl" data-id="element-34">#BAN2026
                        </p>
                    </div>
                </div>
                <div class="relative rounded-lg overflow-hidden shadow-2xll transform rotate-0 hover:rotate-0 transition-transform duration-500 pt-4"
                    data-id="element-30">
                    <img src="assets/about us.jpeg?w=800" alt="Agriculture Innovation"
                        class="w-full h-auto object-cover" data-id="element-31">
                    <div class="absolute inset-0 bg-gradient-to-t from-forest/60 to-transparent" data-id="element-32">
                    </div>
                    <div class="absolute bottom-6 left-6 text-white" data-id="element-33">
                        <p class="font-bold text-xl" data-id="element-34">#BAN2026
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="objectives" class="section-reveal w-full py-20 md:py-24 bg-grey-bg visible" data-id="element-512">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-407">
        <div class="text-center mb-16" data-id="element-408">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4" data-id="element-409">Our
                Objectives
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full" data-id="element-410"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" data-id="element-411">
            <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-t-4 border-transparent hover:border-forest"
                data-id="element-412">
                <div class="mb-4 p-3 bg-gray-50 rounded-full inline-block" data-id="element-413">
                    <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-sprout w-8 h-8 text-leaf" aria-hidden="true"
                        data-id="element-400">
                        <path d="M7 20h10"></path>
                        <path d="M10 20c5.5-2.5.8-6.4 3-10"></path>
                        <path
                            d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z">
                        </path>
                        <path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3" data-id="element-414">Promote
                    Agricultural Biologicals
                </h3>
                <p class="text-gray-600 leading-relaxed" data-id="element-415">Accelerate the global
                    adoption of bio-based agricultural inputs including bio-pesticides, bio-fertilizers,
                    bio-stimulants, and allied biological solutions.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-t-4 border-transparent hover:border-forest"
                data-id="element-412">
                <div class="mb-4 p-3 bg-gray-50 rounded-full inline-block" data-id="element-413">
                    <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-earth w-8 h-8 text-blue-500" aria-hidden="true"
                        data-id="element-401">
                        <path d="M21.54 15H17a2 2 0 0 0-2 2v4.54"></path>
                        <path d="M7 3.34V5a3 3 0 0 0 3 3a2 2 0 0 1 2 2c0 1.1.9 2 2 2a2 2 0 0 0 2-2c0-1.1.9-2 2-2h3.17">
                        </path>
                        <path d="M11 21.95V18a2 2 0 0 0-2-2a2 2 0 0 1-2-2v-1a2 2 0 0 0-2-2H2.05"></path>
                        <circle cx="12" cy="12" r="10"></circle>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3" data-id="element-414">Foster Global
                    Collaboration
                </h3>
                <p class="text-gray-600 leading-relaxed" data-id="element-415">Create a platform for
                    international dialogue, partnerships, and joint ventures between governments,
                    research institutions, and private enterprises.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-t-4 border-transparent hover:border-forest"
                data-id="element-412">
                <div class="mb-4 p-3 bg-gray-50 rounded-full inline-block" data-id="element-413">
                    <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-lightbulb w-8 h-8 text-gold" aria-hidden="true"
                        data-id="element-402">
                        <path
                            d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5">
                        </path>
                        <path d="M9 18h6"></path>
                        <path d="M10 22h4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3" data-id="element-414">Showcase
                    Innovation
                </h3>
                <p class="text-gray-600 leading-relaxed" data-id="element-415">Highlight breakthrough
                    technologies, products, and practices driving the biological revolution in
                    agriculture.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-t-4 border-transparent hover:border-forest"
                data-id="element-412">
                <div class="mb-4 p-3 bg-gray-50 rounded-full inline-block" data-id="element-413">
                    <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-handshake w-8 h-8 text-earth" aria-hidden="true"
                        data-id="element-403">
                        <path d="m11 17 2 2a1 1 0 1 0 3-3"></path>
                        <path
                            d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4">
                        </path>
                        <path d="m21 3 1 11h-2"></path>
                        <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"></path>
                        <path d="M3 4h8"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3" data-id="element-414">Enable Market
                    Access
                </h3>
                <p class="text-gray-600 leading-relaxed" data-id="element-415">Facilitate B2B
                    matchmaking and trade opportunities for manufacturers, distributors, and end-users
                    across global markets.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-t-4 border-transparent hover:border-forest"
                data-id="element-412">
                <div class="mb-4 p-3 bg-gray-50 rounded-full inline-block" data-id="element-413">
                    <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-scale w-8 h-8 text-gray-600" aria-hidden="true"
                        data-id="element-404">
                        <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path>
                        <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path>
                        <path d="M7 21h10"></path>
                        <path d="M12 3v18"></path>
                        <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3" data-id="element-414">Policy &amp;
                    Regulatory Dialogue
                </h3>
                <p class="text-gray-600 leading-relaxed" data-id="element-415">Engage policymakers in
                    discussions around regulatory frameworks, subsidies, and support systems for
                    biological agriculture.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300 border-t-4 border-transparent hover:border-forest"
                data-id="element-412">
                <div class="mb-4 p-3 bg-gray-50 rounded-full inline-block" data-id="element-413">
                    <svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-book-open w-8 h-8 text-forest"
                        aria-hidden="true" data-id="element-405">
                        <path d="M12 7v14"></path>
                        <path
                            d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3" data-id="element-414">Knowledge
                    Exchange
                </h3>
                <p class="text-gray-600 leading-relaxed" data-id="element-415">Provide a forum for
                    sharing research findings, field trial data, and best practices in biological crop
                    management.
                </p>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-md border-2 border-gold md:col-span-2 lg:col-span-3 lg:w-2/3 lg:mx-auto relative overflow-hidden group"
                data-id="element-416">
                <div class="absolute top-0 right-0 bg-gold text-white text-xs font-bold px-3 py-1 rounded-bl-lg uppercase tracking-wider"
                    data-id="element-417">Core Mission</div>
                <div class="flex flex-col md:flex-row items-center md:items-start gap-6" data-id="element-418">
                    <div class="p-4 bg-gold/10 rounded-full shrink-0" data-id="element-419">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-factory w-10 h-10 text-gold"
                            aria-hidden="true" data-id="element-420">
                            <path d="M12 16h.01"></path>
                            <path d="M16 16h.01"></path>
                            <path
                                d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.5a.5.5 0 0 0-.769-.422l-4.462 2.844A.5.5 0 0 1 15 10.5v-2a.5.5 0 0 0-.769-.422L9.77 10.922A.5.5 0 0 1 9 10.5V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z">
                            </path>
                            <path d="M8 16h.01"></path>
                        </svg>
                    </div>
                    <div class="text-center md:text-left" data-id="element-421">
                        <h3 class="text-2xl font-bold text-forest mb-3" data-id="element-422">
                            Biologicals Made in India – For the World
                        </h3>
                        <p class="text-gray-700 text-lg" data-id="element-423">Position India as a
                            global manufacturing and innovation hub for agricultural biologicals.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="conference" class="section-reveal w-full relative py-24 visible" data-id="element-512">
    <div class="absolute inset-0 z-0" data-id="element-83">
        <img
            src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=1920" alt="Conference Hall"
            class="w-full h-full object-cover" data-id="element-84">
        <div class="absolute inset-0 bg-forest/80 mix-blend-multiply" data-id="element-85"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20" data-id="element-86">
        <div class="text-center mb-16 text-white" data-id="element-87">
            <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4" data-id="element-88">
                Conference Structure
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full" data-id="element-89"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-id="element-90">
            <div class="glass-white p-8 rounded-xl transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                data-id="element-91">
                <div class="w-14 h-14 bg-forest text-white rounded-lg flex items-center justify-center mb-6 shadow-lg"
                    data-id="element-92">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mic-vocal"
                        aria-hidden="true" data-id="element-93">
                        <path d="m11 7.601-5.994 8.19a1 1 0 0 0 .1 1.298l.817.818a1 1 0 0 0 1.314.087L15.09 12">
                        </path>
                        <path
                            d="M16.5 21.174C15.5 20.5 14.372 20 13 20c-2.058 0-3.928 2.356-6 2-2.072-.356-2.775-3.369-1.5-4.5">
                        </path>
                        <circle cx="16" cy="7" r="5"></circle>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4" data-id="element-94">
                    Global Conference
                </h3>
                <ul class="space-y-4" data-id="element-95">
                    <li class="flex items-start text-gray-700" data-id="element-96"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-97"></span><span
                        data-id="element-98">Keynotes
                        Ministerial and policy dialogues</span>
                    </li>
                    <li class="flex items-start text-gray-700" data-id="element-96"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-97"></span><span
                        data-id="element-98">Global CEO & CXO
                        roundtables</span>
                    </li>
                    <li class="flex items-start text-gray-700" data-id="element-96"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-97"></span><span
                        data-id="element-98">Scientific and
                        regulatory deep-dives</span>
                    </li>
                </ul>
            </div>
            <div class="glass-white p-8 rounded-xl transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                data-id="element-99">
                <div class="w-14 h-14 bg-leaf text-white rounded-lg flex items-center justify-center mb-6 shadow-lg"
                    data-id="element-100">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-store"
                        aria-hidden="true" data-id="element-101">
                        <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"></path>
                        <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
                        <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"></path>
                        <path d="M2 7h20"></path>
                        <path
                            d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4" data-id="element-102">
                    Exhibition &amp; Innovation
                </h3>
                <ul class="space-y-4" data-id="element-103">
                    <li class="flex items-start text-gray-700" data-id="element-104"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-105"></span><span
                        data-id="element-106">Showcase Indian
                        and global biological product manufacturers</span>
                    </li>
                    <li class="flex items-start text-gray-700" data-id="element-104"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-105"></span><span
                        data-id="element-106">R&D institutions
                        and startups</span>
                    </li>
                    <li class="flex items-start text-gray-700" data-id="element-104"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-105"></span><span
                        data-id="element-106">Contract
                        manufacturing & formulation partners</span>
                    </li>
                    <li class="flex items-start text-gray-700" data-id="element-104"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-105"></span><span
                        data-id="element-106">Testing,
                        validation, and certification agencies</span>
                    </li>
                </ul>
            </div>
            <div class="glass-white p-8 rounded-xl transform transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                data-id="element-107">
                <div class="w-14 h-14 bg-earth text-white rounded-lg flex items-center justify-center mb-6 shadow-lg"
                    data-id="element-108">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users"
                        aria-hidden="true" data-id="element-109">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-4" data-id="element-110">
                    Networking &amp; Matchmaking
                </h3>
                <ul class="space-y-4" data-id="element-111">
                    <li class="flex items-start text-gray-700" data-id="element-112"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-113"></span><span
                        data-id="element-114">Curated B2B &
                        B2C</span>
                    </li>
                    <li class="flex items-start text-gray-700" data-id="element-112"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-113"></span><span
                        data-id="element-114">Investor Meetings - Startup Interactions</span></li>
                    <li class="flex items-start text-gray-700" data-id="element-112"><span
                        class="w-2 h-2 bg-gold rounded-full mt-2 mr-3 shrink-0" data-id="element-113"></span><span
                        data-id="element-114">Global buyer -
                        Indian supplier connects</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section id="committee" class="w-full mt-20 mb-20">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Title -->
        <div class="bg-[#e4faec] p-3">
            <h2 class="text-center text-3xl font-bold text-forest-dark mb-12">
                Organizing Committee
            </h2>
            <!-- TOP 3 -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center mb-16">
                <!-- Chairman -->
                <div>
                    <img src="assets/Organizing Committee Photos/Dr. MS Rao.png"
                        class="w-28 h-32 mx-auto rounded-md object-cover mb-4 border-4 border-white">
                    <p class="text-yellow-300 font-semibold">Chairman</p>
                    <h3 class="text-forest-dark font-bold text-lg">Dr. MS Rao</h3>
                    <p class="text-forest-dark text-sm leading-tight mb-8 md:mb-0">
                        Former Principal Scientist & Head of<br>
                        Entomology & Nematology Division,<br>
                        ICAR-IIHR, Bangalore
                    </p>
                </div>
                <!-- Co-Chairman -->
                <div>
                    <img src="assets/Organizing Committee Photos/Ms. Sandeepa Kanitkar.png"
                        class="w-36 h-32 mx-auto rounded-md object-cover mb-4 border-4 border-white">
                    <p class="text-yellow-300 font-semibold">Co-Chair</p>
                    <h3 class="text-forest-dark font-bold text-lg">Ms. Sandeepa Kanitkar</h3>
                    <p class="text-forest-dark text-sm mb-8 md:mb-0">
                        CMD & Founder<br>Kan Biosys
                    </p>
                </div>
                <!-- Senior Advisor -->
                <div>
                    <img src="assets/Organizing Committee Photos/Dr. Ajay Ranka.png"
                        class="w-36 h-32 mx-auto rounded-md object-cover mb-4 border-4 border-white">
                    <p class="text-yellow-300 font-semibold">Senior Advisor</p>
                    <h3 class="text-forest-dark font-bold text-lg">Dr. Ajay Ranka</h3>
                    <p class="text-forest-dark text-sm ">
                        Chairman & Managing Director,<br>Zydex Group
                    </p>
                </div>
            </div>
        </div>
        <!-- MEMBERS -->
        <h3 class="text-center text-2xl font-bold text-forest-dark mb-10">
            Members
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-4 gap-8 text-center">
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Shanmugam Sambanthan.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Shanmugam Sambanthan</h4>
                <p class="text-forest-dark text-xs">Head Agribusiness<br>Novonosis</p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Vipin Saini.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Vipin Saini</h4>
                <p class="text-forest-dark text-xs">CEO<br>BASAI</p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Debabrata Sarkar.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Debabrata Sarkar</h4>
                <p class="text-forest-dark text-xs">
                    CMD, MicroAlgae Solutions India (P) Ltd.<br>
                    President – APAC (Alga Energy)
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Ms. Komal Shah Bhukhanwala.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Ms. Komal Shah Bhukhanwala</h4>
                <p class="text-forest-dark text-xs">
                    Director R&D and IP<br>SML Limited
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Dinesh Singh.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Dinesh Singh</h4>
                <p class="text-forest-dark text-xs">
                    Business Head - Fertilizers<br>Reliance Industries Limited
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Dr. KRK Reddy.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Dr. KRK Reddy</h4>
                <p class="text-forest-dark text-xs">
                    MD, Sri BioAesthetics<br>Pvt. Ltd.
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Sarjiwan Manhas.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Sarjivan Manhas</h4>
                <p class="text-forest-dark text-xs">
                    Senior Director & CSO<br>
                    Crystal Crop Protection Ltd.
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Gijs Manneveld.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Gijs Manneveld</h4>
                <p class="text-forest-dark text-xs">
                    Managing Director<br>
                    EpiLogic GmbH, Germany
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Dr. Shailendra Singh.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Dr. Shailendra Singh</h4>
                <p class="text-forest-dark text-xs">
                    CEO<br>Zydex Group
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/suhas-joshi-profile.jpg-removebg-preview.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Suhas Joshi</h4>
                <p class="text-forest-dark text-xs">
                    Director - Carbon Initiative Lead,<br>
                    Bayer South Asia
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Praveen Sinde.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Praveen Sinde</h4>
                <p class="text-forest-dark text-xs">
                    Director & CEO (India)<br>
                    SAR Agro Industries Pvt. Ltd.
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Manoj Kumar Rupa.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Manoj Kumar Rupa</h4>
                <p class="text-forest-dark text-xs">
                    Co-Founder & MD<br>
                    Caspber Agriscience
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Dr. A John Peter.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Dr. A. John Peter</h4>
                <p class="text-forest-dark text-xs">
                    Founder & CEO<br>
                    Varda Bioscience & President BIPA
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mr. Gubba Kiran.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mr. Gubba Kiran</h4>
                <p class="text-forest-dark text-xs">
                    CEO<br>Gubba Cold Storage Pvt. Ltd.
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Dr. Abhijit A. Pujari.png"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Dr. Abhijit A. Pujari</h4>
                <p class="text-forest-dark text-xs">
                    Director<br>
                    SWAFE BioWorks Pvt. Ltd.<br>
                    & Director EpiLogic India Pvt. Ltd.
                </p>
            </div>
            <div>
                <img src="assets/Organizing Committee Photos/Mrs. Kalyani Narayanan.jpg.jpeg"
                    class="w-28 h-32 mx-auto rounded-md object-cover mb-3 border-2 border-white">
                <h4 class="text-forest-dark font-semibold text-sm">Mrs. Kalyani Narayanan</h4>
                <p class="text-forest-dark text-xs">
                    Vice President <br>
                    IB & Strategy T.Stanes and Company Limited
                </p>
            </div>
        </div>
    </div>
</section>
<section id="program" class="section-reveal w-full py-20 md:py-24 bg-grey-bg visible">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
        <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4">Tentative Program
            Structure
        </h2>
        <div class="w-24 h-1 bg-gold mx-auto rounded-full"></div>
    </div>
    <div class="space-y-6">
        <div class="accordion-item bg-white rounded-lg shadow-md overflow-hidden">
            <button
                class="accordion-trigger w-full flex justify-between items-center p-6 text-left transition-colors bg-forest text-white">
                <div>
                    <span class="text-sm font-bold uppercase tracking-wider text-gold">Day
                    01</span>
                    <h3 class="text-xl font-bold mt-1">14 May 2026 (Thursday)</h3>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="chevron-icon transition-transform duration-300">
                    <path d="m18 15-6-6-6 6"></path>
                </svg>
            </button>
            <div class="accordion-content p-6 bg-white border-t border-gray-100">
                <div
                    class="space-y-0 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-300 before:to-transparent">
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">09:00 AM – 10:00 AM</div>
                            <div class="text-gray-700 font-medium">Registration and setup the stall
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">10:00 AM – 11:30 AM</div>
                            <div class="text-gray-700 font-medium">Inaugural Session</div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">11:30 AM – 01:00 PM</div>
                            <div class="text-gray-700 font-medium">Inauguration of Exhibition Hall
                                by Dignitaries, Press Meeting, Networking Tea Break
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">01:00 PM – 02:00 PM</div>
                            <div class="text-gray-700 font-medium">1st Insightful Technical Panel
                                Discussion
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">02:00 PM – 03:00 PM</div>
                            <div class="text-gray-700 font-medium">Networking Lunch</div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">03:00 PM – 04:00 PM</div>
                            <div class="text-gray-700 font-medium">2nd Insightful Technical Panel
                                Discussion
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">04:00 PM – 05:00 PM</div>
                            <div class="text-gray-700 font-medium">Networking Hi Tea</div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">05:00 PM – 07:00 PM</div>
                            <div class="text-gray-700 font-medium">Innovative Solutions Showcasing
                                Presentations
                            </div>
                        </div>
                    </div>
                    <div
                        class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active mb-8 last:mb-0">
                        <div
                            class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div
                            class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                            <div class="font-bold text-forest text-sm">07:00 PM onwards</div>
                            <div class="text-gray-700 font-medium">Cultural Program & Networking
                                Gala Dinner
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="accordion-item bg-white rounded-lg shadow-md overflow-hidden">
            <div class="accordion-item bg-white rounded-lg shadow-md overflow-hidden">
                <button
                    class="accordion-trigger w-full flex justify-between items-center p-6 text-left transition-colors text-forest-dark">
                    <div>
                        <span class="text-sm font-bold uppercase tracking-wider text-gold">Day
                        02</span>
                        <h3 class="text-xl font-bold mt-1">15 May 2026 (Friday)</h3>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="chevron-icon transition-transform duration-300">
                        <path d="m18 15-6-6-6 6"></path>
                    </svg>
                </button>
                <div class="accordion-content hidden p-6 bg-white border-t border-gray-100">
                    <div
                        class="space-y-0 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-300 before:to-transparent">
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">09:30 AM – 11:30 AM
                                </div>
                                <div class="text-gray-700 font-medium">Innovative Solutions
                                    Showcasing Presentations
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">11:30 AM – 12:00 PM
                                </div>
                                <div class="text-gray-700 font-medium">Networking Hi Tea</div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">12:00 PM – 01:00 PM
                                </div>
                                <div class="text-gray-700 font-medium">2nd Insightful Technical
                                    Panel Discussion
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">01:00 PM – 02:00 PM
                                </div>
                                <div class="text-gray-700 font-medium">3rd Insightful Technical
                                    Panel Discussion
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">02:00 PM – 03:00 PM
                                </div>
                                <div class="text-gray-700 font-medium">Networking Lunch</div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">03:00 PM – 04:30 PM
                                </div>
                                <div class="text-gray-700 font-medium">Validation Function with
                                    Award Distribution
                                </div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">04:30 PM – 05:00 PM
                                </div>
                                <div class="text-gray-700 font-medium">Networking Hi - Tea</div>
                            </div>
                        </div>
                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group last:mb-0">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-gray-100 group-hover:bg-forest group-hover:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 transition-colors z-10">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-gray-50 p-4 rounded border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="font-bold text-forest text-sm">05:00 PM</div>
                                <div class="text-gray-700 font-medium">The End - Marking the
                                    Beginning of New Memories and Momentum for the Next Edition.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.querySelectorAll('.accordion-trigger').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.chevron-icon');
    
            const isOpen = !content.classList.contains('hidden');
    
            // Toggle accordion
            content.classList.toggle('hidden');
    
            if (isOpen) {
                // CLOSED state
                icon.style.transform = 'rotate(0deg)';
                button.classList.remove('bg-forest', 'text-white');
                button.classList.add('bg-white', 'text-gray-900');
            } else {
                // OPEN state
                icon.style.transform = 'rotate(180deg)';
                button.classList.remove('bg-white', 'text-gray-900');
                button.classList.add('bg-forest', 'text-white');
            }
        });
    });
</script>
<section id="sponsors" class="section-reveal w-full py-20 md:py-24 bg-white visible" data-id="element-512">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-488">
        <div class="text-center mb-16" data-id="element-489">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4" data-id="element-490">Our
                Sponsors &amp; Partners
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full mb-8" data-id="element-491"></div>
            <p class="text-gray-600 max-w-2xl mx-auto" data-id="element-492">Join the elite league
                of industry leaders supporting the biological revolution in agriculture.
            </p>
        </div>
        <div class="space-y-12" data-id="element-493">
            <div class="flex flex-col items-center" data-id="element-494">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4" data-id="element-495">
                    Powered by
                </h3>
                <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                        data-id="element-497">
                        <a href="https://www.kanbiosys.com/" target="_blank">
                        <span class="text-gray-300 font-medium text-sm"
                            data-id="element-498"><img src="assets/partners-logo/Powered by.png" alt="logo"
                            class="h-20">
                        </span>
                        </a>
                    </div>
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                        <a href="https://www.novonesis.com/" target="_blank">
                            <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                                <img src="assets/partners-logo/Novonesis.png" alt="logo" class="h-10">
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <!--<div class="flex flex-col items-center" data-id="element-494">-->
            <!--    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4"-->
            <!--        data-id="element-495">Gold Sponsors</h3>-->
            <!--    <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">-->
            <!--        <div class="h-20 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--        <div class="h-20 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--        <div class="h-20 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--    </div>-->
            <!--</div>-->
            <!--<div class="flex flex-col items-center" data-id="element-494">-->
            <!--    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4"-->
            <!--        data-id="element-495">Silver Sponsors</h3>-->
            <!--    <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">-->
            <!--        <div class="h-16 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--        <div class="h-16 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--        <div class="h-16 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--        <div class="h-16 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"-->
            <!--            data-id="element-497"><span class="text-gray-300 font-medium text-sm"-->
            <!--                data-id="element-498">Logo Here</span></div>-->
            <!--    </div>-->
            <!--</div>-->
            <div class="flex flex-col items-center" data-id="element-494">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4" data-id="element-495">
                    Supported By
                </h3>
                <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                        <a href="https://zydexgroup.com/" target="_blank">
                            <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                                <img src="assets/partners-logo/Supported by - 1.png" alt="logo" class="h-20">
                            </span>
                        </a>
                    </div>
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                        <a href="https://www.epilogic.in/" target="_blank">
                            <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                                <img src="assets/partners-logo/Supported by - 2.png" alt="logo" class="h-20">
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="flex flex-col items-center" data-id="element-494">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4" data-id="element-495">
                    Gold Sponsors
                </h3>
                <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                        <a href="https://www.iffcomc.in/" target="_blank">
                            <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                                <img src="assets/partners-logo/IFFCO.png" alt="logo" class="h-20">
                            </span>
                        </a>
                    </div>
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                        <a href="https://sml-ltd.com/" target="_blank">
                            <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                                <img src="assets/partners-logo/SML-Logo.png" alt="logo" class="h-20">
                            </span>
                        </a>
                    </div>
                    <!--<div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">-->
                    <!--    <a href="https://www.dhanuka.com/" target="_blank">-->
                    <!--        <span class="text-gray-300 font-medium text-sm" data-id="element-498">-->
                    <!--            <img src="assets/partners-logo/dhu.png" alt="logo" class="h-20">-->
                    <!--        </span>-->
                    <!--    </a>-->
                    <!--</div>-->
                </div>
            </div>
            <div class="flex flex-col items-center" data-id="element-494">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                    data-id="element-495">Lanyard Sponsors</h3>
                <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                    <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                        <a href="https://fentonchemical.com/" target="_blank">
                            <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                                <img src="assets/partners-logo/Fenton.png" alt="logo" class="h-20">
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="flex flex-col items-center py-4">
                <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Associate Sponsors</h3>
                <div class="flex flex-wrap justify-center gap-6 w-full">
                    <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-2">
                        <a href="https://www.crystalcropprotection.com/" target="_blank">
                            <img src="assets/partners-logo/cry.jpeg" alt="CRY logo" class="max-h-full max-w-full object-contain">
                        </a>
                    </div>
                    <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                        <a href="https://www.momentive.com/en-us" target="_blank">
                            <img src="assets/partners-logo/Momentive-logo.png" alt="Momentive logo" class="max-h-full max-w-full object-contain">
                        </a>
                    </div>
                    <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                        <a href="https://thakarchemicals.com/" target="_blank">
                            <img src="assets/Thakar.png" alt="Thakar logo" class="max-h-full max-w-full object-contain">
                        </a>
                    </div>
                 
                 <!--<div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">-->
                 <!--       <a href="https://groundworkbioag.com/" target="_blank">-->
                 <!--           <img src="assets/partners-logo/Ground.png" alt="Ground logo" class="max-h-full max-w-full object-contain">-->
                 <!--       </a>-->
                 <!--   </div>-->
                
                 <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                        <a href="https://www.heranba.co.in/" target="_blank">
                            <img src="assets/partners-logo/Heranba.png" alt="heranba logo" class="max-h-full max-w-full object-contain">
                        </a>
                    </div>
                    
                 <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                        <a href="https://www.tstanes.com/" target="_blank">
                            <img src="assets/partners-logo/Tstanes.png" alt="Tstanes logo" class="max-h-full max-w-full object-contain">
                        </a>
                    </div>
                    
                 <!--<div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">-->
                 <!--       <a href="https://www.algaenergy.com/" target="_blank">-->
                 <!--           <img src="assets/partners-logo/Alga.png" alt="Alga logo" class="max-h-full max-w-full object-contain">-->
                 <!--       </a>-->
                 <!--   </div>-->
                    
                 <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                        <a href="https://www.aquagri.in/" target="_blank">
                            <img src="assets/partners-logo/Aqua.png" alt="logo" class="max-h-full max-w-full object-contain">
                        </a>
                    </div>
                    
                     <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                        <a href="https://www.bayer.com/en/" target="_blank">
                            <img src="assets/partners-logo/Bayer.png" alt="logo" class="h-24">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        
        <!-- <div class="flex flex-col items-center" data-id="element-494">-->
        <!--    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"-->
        <!--        data-id="element-495">Agenda Sponsor</h3>-->
        <!--    <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">-->
        <!--        <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">-->
        <!--            <a href="https://www.hindalco.com/" target="_blank">-->
        <!--                <span class="text-gray-300 font-medium text-sm" data-id="element-498">-->
        <!--                    <img src="assets/partners-logo/aad.png" alt="logo" class="h-24">-->
        <!--                </span>-->
        <!--            </a>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">Memento Sponsor</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                    <a href="https://saragros.com/" target="_blank">
                        <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                            <img src="assets/partners-logo/Sar Agro.png" alt="logo" class="h-20">
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">Registration Kit Sponsor</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                    <a href="https://www.scimplify.com/" target="_blank">
                        <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                            <img src="assets/partners-logo/Scimplify logo.png" alt="logo" class="h-20">
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">Industry Association Partners</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                    <a href="https://basai.org/" target="_blank">
                        <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                            <img src="assets/partners-logo/Industry Association Partner - 1.png" alt="logo" class="h-20">
                        </span>
                    </a>
                </div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors" data-id="element-497">
                    <a href="https://www.acfiindia.com/" target="_blank">
                        <span class="text-gray-300 font-medium text-sm" data-id="element-498">
                            <img src="assets/partners-logo/Industry Association Partner - 2.png" alt="logo" class="h-20">
                        </span>
                    </a>
                </div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img
                    src="assets/partners-logo/Industry Association Partner - 3.png" alt="logo"
                    class="h-20"></span></div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img
                    src="assets/partners-logo/Industry Association Partner - 4.png" alt="logo"
                    class="h-20"></span></div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img
                    src="assets/partners-logo/Industry Association Partner - 5.png" alt="logo"
                    class="h-20"></span></div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img
                    src="assets/partners-logo/PGPR.png" alt="logo"
                    class="h-20"></span></div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img
                    src="assets/partners-logo/Aim.png" alt="logo"
                    class="h-20"></span></div>
            </div>
        </div>
        <!--thakrar emd -->
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">Global Partner</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img src="assets/partners-logo/Global Partner.png"
                    alt="logo" class="h-20"></span></div>
            </div>
        </div>
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">strategic Partner</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img src="assets/partners-logo/Strategic Partner - 1.png"
                    alt="logo" class="h-20"></span></div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img src="assets/partners-logo/Strategic Partner - 2.png"
                    alt="logo" class="h-20"></span></div>
            </div>
        </div>
        <div class="flex flex-col items-center py-4">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4">Media Partner</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full">
                <div class="h-32 w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-2">
                    <img src="assets/Fasal Kranti.png" alt="Fasal Kranti" class="max-h-full h-28 max-w-full object-contain">
                </div>
                <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                    <img src="assets/Pestology.jpeg" alt="Pestology" class="max-h-full max-w-full object-contain">
                </div>
                <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                    <img src="assets/partners-logo/global.png" alt="Global" class="max-h-full max-w-full object-contain">
                </div>
                <div class="h-auto w-full max-w-[240px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors p-3">
                    <img src="assets/media/logo/kj logo dark.png" alt="Global" class="max-h-full max-w-full object-contain">
                </div>
            </div>
        </div>
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">Knowledge Partner</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img src="assets/partners-logo/MIC-Logo.png"
                    alt="logo" class="h-20"></span></div>
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm"
                    data-id="element-498"><img src="assets/partners-logo/LOGO.jpeg"
                    alt="logo" class="h-20"></span></div>
            </div>
        </div>
        <div class="flex flex-col items-center" data-id="element-494">
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-4 mt-4"
                data-id="element-495">Podcast Partner</h3>
            <div class="flex flex-wrap justify-center gap-6 w-full" data-id="element-496">
                <div class="h-24 w-full max-w-[200px] border-2 border-dashed border-gray-200 rounded-lg flex items-center justify-center bg-gray-50 hover:border-forest/30 transition-colors"
                    data-id="element-497"><span class="text-gray-300 font-medium text-sm "
                    data-id="element-498"><img src="assets/partners-logo/Podcast Partner.png"
                    alt="logo" class="h-20"></span></div>
            </div>
        </div>
        <div class="mt-16 text-center" data-id="element-499"><button
            class="inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed bg-earth text-white hover:bg-earth-dark focus:ring-earth px-8 py-4 text-base  "
            data-id="element-511">Become a Sponsor</button></div>
    </div>
</section>
@include('fornt.spr')
<section id="delegate" class="section-reveal w-full hidden relative bg-grey-bg visible" data-id="element-512">
    <div class="absolute inset-0 z-0 h-2/3 bg-forest" data-id="element-166"><img
        src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=1920" alt="Audience"
        class="w-full h-full object-cover opacity-20 mix-blend-overlay" data-id="element-167">
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24" data-id="element-168">
        <div class="text-center mb-16 text-white" data-id="element-169">
            <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4" data-id="element-170">
                Delegate Registration
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full mb-6" data-id="element-171"></div>
            <p class="max-w-2xl mx-auto text-white/90 text-lg" data-id="element-172">Secure your
                spot at the global gathering of agricultural leaders.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start" data-id="element-173">
            <div class="bg-white rounded-xl overflow-hidden shadow-xl transition-transform duration-300 hover:-translate-y-2 "
                data-id="element-174">
                <div class="p-8" data-id="element-176">
                    <h3 class="text-xl font-bold text-gray-900 mb-2" data-id="element-177">Regular
                        Delegate
                        Pass
                    </h3>
                    <div class="flex items-baseline mb-1" data-id="element-178"><span
                        class="text-3xl font-bold text-forest" data-id="element-179">₹2,000</span><span
                        class="text-gray-500 ml-2 text-sm" data-id="element-180">/ $50</span>
                    </div>
                    <!--<div class="text-sm text-green-600 font-medium mb-6" data-id="element-181">Early-->
                    <!--    Bird: ₹1,600 / $40-->
                    <!--</div>-->
                    <ul class="space-y-4 mb-8" data-id="element-182">
                        <li class="flex items-start" data-id="element-183">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check w-5 h-5 text-green-500 mr-3 mt-0.5 shrink-0"
                                aria-hidden="true" data-id="element-184">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                            <span class="text-gray-600 text-sm" data-id="element-185">Delegates Can Access
                            Exhibition And Conference
                            Only. Food Not Included.</span>
                        </li>
                    </ul>
                    <button
                        class="grab-now-btn_no btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed border-2 border-forest text-forest hover:bg-forest hover:text-white focus:ring-forest px-6 py-3 text-sm w-full "
                        data-id="element-5112" data-type="Regular Pass">Register Now</button>
                </div>
            </div>
            <div class="bg-white rounded-xl overflow-hidden shadow-xl transition-transform duration-300 hover:-translate-y-2 "
                data-id="element-174">
                <div class="p-8" data-id="element-176">
                    <h3 class="text-xl font-bold text-gray-900 mb-2" data-id="element-177">Standard
                        Delegate
                        Pass
                    </h3>
                    <div class="flex items-baseline mb-1" data-id="element-178"><span
                        class="text-3xl font-bold text-forest" data-id="element-179">₹5,000</span><span
                        class="text-gray-500 ml-2 text-sm" data-id="element-180">/ $120</span>
                    </div>
                    <!--<div class="text-sm text-green-600 font-medium mb-6" data-id="element-181">Early-->
                    <!--    Bird: ₹4,000 / $96-->
                    <!--</div>-->
                    <ul class="space-y-4 mb-8" data-id="element-182">
                        <li class="flex items-start" data-id="element-183">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check w-5 h-5 text-green-500 mr-3 mt-0.5 shrink-0"
                                aria-hidden="true" data-id="element-184">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                            <span class="text-gray-600 text-sm" data-id="element-185">Delegates Can Access
                            Exhibition And Conference +
                            Lunch For Both Day</span>
                        </li>
                    </ul>
                    <button
                        class="grab-now-btn_no btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed border-2 border-forest text-forest hover:bg-forest hover:text-white focus:ring-forest px-6 py-3 text-sm w-full "
                        data-id="element-5112" data-type="Standard Pass">Register Now</button>
                </div>
            </div>
            <div class="bg-white rounded-xl overflow-hidden shadow-xl transition-transform duration-300 hover:-translate-y-2 ring-4 ring-gold relative scale-105 z-10"
                data-id="element-174">
                <div class="bg-gold text-white text-center py-1 text-sm font-bold uppercase tracking-wider"
                    data-id="element-175">Recommended</div>
                <div class="p-8" data-id="element-176">
                    <h3 class="text-xl font-bold text-gray-900 mb-2" data-id="element-177">Premium
                        Delegate
                        Pass
                    </h3>
                    <div class="flex items-baseline mb-1" data-id="element-178"><span
                        class="text-3xl font-bold text-forest" data-id="element-179">₹8,000</span><span
                        class="text-gray-500 ml-2 text-sm" data-id="element-180">/ $150</span>
                    </div>
                    <!--<div class="text-sm text-green-600 font-medium mb-6" data-id="element-181">Early-->
                    <!--    Bird: ₹6,400 / $120-->
                    <!--</div>-->
                    <ul class="space-y-4 mb-8" data-id="element-182">
                        <li class="flex items-start" data-id="element-183">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-check w-5 h-5 text-green-500 mr-3 mt-0.5 shrink-0"
                                aria-hidden="true" data-id="element-184">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg>
                            <span class="text-gray-600 text-sm" data-id="element-185">Full
                            Access Exhibition And Conference + Lunch + Gala Dinner</span>
                        </li>
                    </ul>
                    <button
                        class="grab-now-btn_no btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed bg-earth text-white hover:bg-earth-dark focus:ring-earth px-6 py-3 text-sm w-full "
                        data-id="element-5112" data-type="Premium Pass">Register Now</button>
                </div>
            </div>
        </div>
        <div class="mt-12 text-center" data-id="element-187">
            <div class="inline-block bg-white/10 backdrop-blur-md rounded-lg p-4 border border-white/20"
                data-id="element-188">
                <p class="text-forest-dark font-semibold md:text-black" data-id="element-189">Online registration will be close on May 10, 2026 | On-spot Registration can be taken as per the availability at the venue on May 14, 2026. | Fee for the on-spot Registration will be higher.</p>
            </div>
        </div>
    </div>
</section>
<section id="exhibition" class="section-reveal w-full relative bg-white visible" data-id="element-512">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]" data-id="element-192">
        <div class="relative h-64 lg:h-auto" data-id="element-193">
            <img src="assets/stall.jpeg?w=1920"
                alt="Exhibition Stall" class="absolute inset-0 w-full h-full object-cover" data-id="element-194">
            <div class="absolute inset-0 bg-forest/60 mix-blend-multiply" data-id="element-195">
            </div>
            <div class="absolute inset-0 flex items-center justify-center" data-id="element-196">
                <div class="text-center text-white p-6" data-id="element-197">
                    <h2 class="text-3xl md:text-4xl font-heading font-bold mb-4" data-id="element-198">Exhibition
                        Stall Booking
                    </h2>
                    <p class="text-lg opacity-90" data-id="element-199">Showcase your products to a
                        global audience
                    </p>
                </div>
            </div>
        </div>
        <div class="p-8 lg:p-16 flex flex-col justify-center bg-gray-50" data-id="element-200">
            <div class="space-y-8" data-id="element-201">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-id="element-202">
                    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-forest" data-id="element-203">
                        <p class="text-sm text-gray-500 uppercase tracking-wide mb-1" data-id="element-204">Indian
                            Bodies
                        </p>
                        <p class="text-2xl font-bold text-gray-900" data-id="element-205">₹16,000
                            <span class="text-sm font-normal text-gray-500" data-id="element-206">/
                            sq. mt.</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-1" data-id="element-207">+ GST Applicable
                        </p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-gold" data-id="element-208">
                        <p class="text-sm text-gray-500 uppercase tracking-wide mb-1" data-id="element-209">Foreign
                            Bodies
                        </p>
                        <p class="text-2xl font-bold text-gray-900" data-id="element-210">$300 <span
                            class="text-sm font-normal text-gray-500" data-id="element-211">/
                            sq. mt.</span>
                        </p>
                    </div>
                </div>
                <div data-id="element-212">
                    <h3 class="text-lg font-bold text-gray-900 mb-4" data-id="element-213">Furnished
                        Stall Includes:
                    </h3>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-3" data-id="element-214">
                        <li class="flex items-center text-gray-700" data-id="element-215">
                            <svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-leaf mr-2" aria-hidden="true"
                                data-id="element-216">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span class="text-sm" data-id="element-217">Octanorm stall with
                            fascia board</span>
                        </li>
                        <li class="flex items-center text-gray-700" data-id="element-215">
                            <svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-leaf mr-2" aria-hidden="true"
                                data-id="element-216">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span class="text-sm" data-id="element-217">1 Table &amp; 2
                            Chairs</span>
                        </li>
                        <li class="flex items-center text-gray-700" data-id="element-215">
                            <svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-leaf mr-2" aria-hidden="true"
                                data-id="element-216">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span class="text-sm" data-id="element-217">2 Spotlights</span>
                        </li>
                        <li class="flex items-center text-gray-700" data-id="element-215">
                            <svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-leaf mr-2" aria-hidden="true"
                                data-id="element-216">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span class="text-sm" data-id="element-217">1 Power socket (5
                            Amp)</span>
                        </li>
                        <li class="flex items-center text-gray-700" data-id="element-215">
                            <svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-leaf mr-2" aria-hidden="true"
                                data-id="element-216">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span class="text-sm" data-id="element-217">Carpet flooring</span>
                        </li>
                        <li class="flex items-center text-gray-700" data-id="element-215">
                            <svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-circle-check w-5 h-5 text-leaf mr-2" aria-hidden="true"
                                data-id="element-216">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <span class="text-sm" data-id="element-217">1 Dustbin</span>
                        </li>
                    </ul>
                    <p class="text-sm text-gray-500 mt-4 italic" data-id="element-218">* Minimum
                        stall size: 4 sq. mt.
                    </p>
                </div>
                <button
                    class="grab-now-btn1_ex1 btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed bg-earth text-white hover:bg-earth-dark focus:ring-earth px-8 py-4 text-base  w-full md:w-auto"
                    data-id="element-5112" data-type="Exhibition" data-slug="Exhibition"
                    data-heading="Exhibition Stall">Book Exhibition Stall</button>
                <!--view and download pdf-->
                <a href="assets/new-event-plan-2026.pdf" target="=_blank"data-id="element-5112"
                    class="grab-now-btn_no btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed border-2 border-forest text-forest hover:bg-forest hover:text-white focus:ring-forest px-8 py-4 text-base  w-full md:w-auto"
                    style="font-size: 0.8rem!Important">View & Download Stalls Plan</a>
            </div>
        </div>
    </div>
</section>
<section id="business" class="section-reveal w-full relative py-24 visible" data-id="element-512">
    <div class="absolute inset-0 z-0" data-id="element-57">
        <img
            src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920" alt="Meeting Room"
            class="w-full h-full object-cover" data-id="element-58">
        <div class="absolute inset-0 bg-white/90 backdrop-blur-sm" data-id="element-59"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-60">
        <div class="text-center mb-16" data-id="element-61">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4" data-id="element-62">Business
                Opportunities
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full" data-id="element-63"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto" data-id="element-64">
            <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 hover:border-forest transition-colors"
                data-id="element-65">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-6"
                    data-id="element-66">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-briefcase w-6 h-6 text-blue-600" aria-hidden="true"
                        data-id="element-67">
                        <path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                        <rect width="20" height="14" x="2" y="6" rx="2"></rect>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2" data-id="element-68">Trading Table
                </h3>
                <div class="text-2xl font-bold text-forest mb-4" data-id="element-69">₹75,000 <span
                    class="text-sm text-gray-500 font-normal" data-id="element-70">/
                    $1,500</span>
                </div>
                <p class="text-gray-600 mb-6" data-id="element-71">Dedicated trading table in B2B
                    zone, 2 chairs, power socket, 1 delegate pass.
                </p>
                <button
                    class="grab-now-btn1_no btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed border-2 border-forest text-forest hover:bg-forest hover:text-white focus:ring-forest px-6 py-3 text-sm w-full "
                    data-id="element-5112" data-type="Trading Table">Book Now</button>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-100 hover:border-forest transition-colors"
                data-id="element-73">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-6"
                    data-id="element-74">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-users w-6 h-6 text-purple-600" aria-hidden="true"
                        data-id="element-75">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2" data-id="element-76">Meeting Room
                </h3>
                <div class="text-2xl font-bold text-forest mb-4" data-id="element-77">₹1,00,000
                    <span class="text-sm text-gray-500 font-normal" data-id="element-78">/
                    $2,000</span>
                </div>
                <p class="text-gray-600 mb-6" data-id="element-79">Private meeting room for half day,
                    Seats 8, Projector, Wi-Fi, Tea/coffee, 2 delegate passes.
                </p>
                <button
                    class="grab-now-btn1_no btn-trigger inline-flex items-center justify-center font-medium transition-all duration-200 uppercase tracking-wide rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed border-2 border-forest text-forest hover:bg-forest hover:text-white focus:ring-forest px-6 py-3 text-sm w-full "
                    data-id="element-5112" data-type="Meeting Room">Book Now</button>
            </div>
        </div>
    </div>
</section>
<section id="terms" class="w-full py-20 bg-gray-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-8 text-center">
            Terms of Participation
        </h2>
        <div class="space-y-3" id="accordion">
            <!-- Stall Allotment -->
            <div class="bg-white rounded-md shadow-sm overflow-hidden">
                <button type="button" class="accordion-btn w-full flex justify-between items-center p-4 text-left">
                <span class="font-semibold text-green-600">
                Important Information for Participants
                </span>
                <span class="icon text-xl font-bold">+</span>
                </button>
                <div class="accordion-content hidden px-4 pb-4 text-gray-700 text-sm leading-relaxed">
                    <p>
                        The stalls will be allotted to exhibitors on <strong>13th May 2026</strong> from
                        <strong>12:00 AM</strong>. The interiors of the stall including positioning of
                        exhibits
                        must be completed by <strong>10:00 AM on 14th May 2026</strong>.
                        All stalls must be vacated by <strong>6:00 PM on 15th May 2026</strong>.
                        <br><br>
                        <strong>Furnished Stalls: </strong>
                        Facilities include <strong>2 chairs, 1 table, 3 spot lights, matting</strong>,
                        exhibitor name on fascia, and <strong>1 plug point</strong> (for small stalls).
                        <br><br>
                        <strong>Covered Bare Stall:</strong>
                        Exhibitors will get covered bare space in the hanger and must arrange
                        their own panels, furniture, and other required equipment.
                        <br><br>
                        <strong>Open Space:</strong>
                        Exhibitors must arrange their own furniture and all other required materials.
                        <br><br>
                        <strong>Registration for Reservation:</strong>
                        The closing date for registration is <strong>10th May 2026</strong>.
                        Full payment must be received by that date.
                        <br><br>
                        <strong>Cancellation Policy:</strong>
                        The organiser reserves the right to change exhibition dates due to force
                        majeure.
                        No compensation shall be payable. Allotments cannot be withdrawn and payments
                        are forfeited on cancellation or non-payment.
                    </p>
                </div>
            </div>
            <!-- Stall Allotment -->
            <div class="bg-white rounded-md shadow-sm overflow-hidden">
                <button type="button" class="accordion-btn w-full flex justify-between items-center p-4 text-left">
                <span class="font-semibold text-green-600">
                Facilities At Extra Cost
                </span>
                <span class="icon text-xl font-bold">+</span>
                </button>
                <div class="accordion-content hidden px-4 pb-4 text-gray-700 text-sm leading-relaxed">
                    <p>
                        Any Other Facilities apart from above will be charged extra.
                        <br><br>
                        <strong>GENERAL: </strong>
                    <li>The information rules and regulation in this booklet are subject to
                        alteration or deletion. The organisers will keep the exhibitors
                        informed.
                    </li>
                    <li>All matters in connection with the exhibition not provided for by these
                        rules and regulation, shall be settled or determined by
                        the organisers, whose decision in relation thereon shall be final and
                        binding.
                    </li>
                    <li>In case of cancellation or postponement of the event, caused by natural
                        calamities, government instructions or any other
                        reasons, the exhibitors shall comply with decision of the Organisers.
                    </li>
                    <li>No security deposit is required. But if any damage is caused by a company it
                        would have to pay the amount as decided by the
                        organizers.
                    </li>
                    <br>
                    <strong>DISTRIBUTION OF THE PRICE LIST/ADVERTISEMENT ETC:</strong>
                    Price lists, pamphlets, advertisement, etc. may only be distributed
                    from exhibitors within stall and not in the public ways nor at any other
                    location on the exhibition grounds. Such literature must relate
                    to the goods of the exhibitor as displayed or eligible for display by him.
                    <br><br>
                    <strong>ORGANISER'S LIEN:</strong>
                    Organisers shall have the lien on the exhibits/goods of the exhibitors having
                    stall /bare space/open space if
                    any payments remain uncleared before the end of the exhibition
                    <br><br>
                    <strong>INSURANCE AND LIABILITY:</strong>
                    The exhibitors are required to get all their goods insured before they are
                    brought on the exhibition
                    grounds. The organisers are in no way responsible for any theft or loss of goods
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<!--general section copy -->
<section id="organizer" class="section-reveal w-full py-20 md:py-24 bg-white visible" data-id="element-512">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-41">
        <div class="text-center mb-16" data-id="element-42">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4" data-id="element-43">About the
                Organizer
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full mb-8" data-id="element-44"></div>
            <h3 class="text-2xl font-bold text-gray-900 mb-6" data-id="element-45">Snail Integral
            </h3>
            <p class="max-w-4xl mx-auto text-gray-600 text-lg leading-relaxed" data-id="element-46">
                <span style="color:green;font-weight: 800;">Snail Integral Pvt. Ltd.</span> is a
                leading agricultural communication and marketing solutions provider, dedicated to
                enhancing the
                visibility and impact of businesses in the agriculture and rural sectors. Guided by our
                tagline, "Visibility Matters," we offer a
                comprehensive range of services, including Brand Building, Strategic Marketing,
                Celebrity Management & TVC Film Production,
                Corporate Communication, Public Relation, Event Management, Content Creation, and
                Digital Outreach. Our expertise lies in
                bridging the gap between innovation and stakeholders, empowering clients to achieve
                sustainable growth while fostering
                collaboration among industry leaders, policymakers, and farmers. At Snail Integral, we
                believe in driving transformation through
                creative solutions and impactful storytelling, ensuring our partners stand out in an
                evolving agricultural landscape.
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16" data-id="element-47">
            <div class="p-6 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300"
                data-id="element-48">
                <div class="mb-4" data-id="element-49">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-target w-8 h-8 text-red-500" aria-hidden="true" data-id="element-36">
                        <circle cx="12" cy="12" r="10"></circle>
                        <circle cx="12" cy="12" r="6"></circle>
                        <circle cx="12" cy="12" r="2"></circle>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-900 mb-2" data-id="element-50">Strategy &amp;
                    Consulting
                </h4>
                <p class="text-sm text-gray-600" data-id="element-51">Market research, brand
                    positioning, go-to-market strategy, and business development consulting for
                    agriculture and allied sectors.
                </p>
            </div>
            <div class="p-6 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300"
                data-id="element-48">
                <div class="mb-4" data-id="element-49">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-monitor w-8 h-8 text-blue-500" aria-hidden="true"
                        data-id="element-37">
                        <rect width="20" height="14" x="2" y="3" rx="2"></rect>
                        <line x1="8" x2="16" y1="21" y2="21">
                        </line>
                        <line x1="12" x2="12" y1="17" y2="21">
                        </line>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-900 mb-2" data-id="element-50">Digital &amp;
                    Technology
                </h4>
                <p class="text-sm text-gray-600" data-id="element-51">Website development, digital
                    marketing, social media management, SEO/SEM, and technology solutions for events and
                    brands.
                </p>
            </div>
            <div class="p-6 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300"
                data-id="element-48">
                <div class="mb-4" data-id="element-49">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-pen-tool w-8 h-8 text-purple-500" aria-hidden="true"
                        data-id="element-38">
                        <path
                            d="M15.707 21.293a1 1 0 0 1-1.414 0l-1.586-1.586a1 1 0 0 1 0-1.414l5.586-5.586a1 1 0 0 1 1.414 0l1.586 1.586a1 1 0 0 1 0 1.414z">
                        </path>
                        <path
                            d="m18 13-1.375-6.874a1 1 0 0 0-.746-.776L3.235 2.028a1 1 0 0 0-1.207 1.207L5.35 15.879a1 1 0 0 0 .776.746L13 18">
                        </path>
                        <path d="m2.3 2.3 7.286 7.286"></path>
                        <circle cx="11" cy="11" r="2"></circle>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-900 mb-2" data-id="element-50">Content &amp;
                    Creative
                </h4>
                <p class="text-sm text-gray-600" data-id="element-51">Content creation, graphic
                    design, video production, branding, and creative communication for B2B and B2C
                    audiences.
                </p>
            </div>
            <div class="p-6 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300"
                data-id="element-48">
                <div class="mb-4" data-id="element-49">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-megaphone w-8 h-8 text-orange-500" aria-hidden="true"
                        data-id="element-39">
                        <path d="m3 11 18-5v12L3 14v-3z"></path>
                        <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-gray-900 mb-2" data-id="element-50">Communication
                    &amp; Activations
                </h4>
                <p class="text-sm text-gray-600" data-id="element-51">PR, media relations,
                    influencer engagement, on-ground activations, and experiential marketing.
                </p>
            </div>
        </div>
        <div class="bg-forest/5 rounded-2xl p-8 md:p-12" data-id="element-52">
            <h4 class="text-xl font-bold text-forest mb-6 text-center" data-id="element-53">Other Initiatives</h4>
            <div class="flex flex-wrap justify-center gap-4 md:gap-8" data-id="element-54">
                <button onclick="openInitiativeModal('brandrcomm')"
                    class="px-6 py-3 bg-white rounded-full shadow-sm text-gray-800 font-medium border border-gray-100 hover:border-forest hover:text-forest transition-colors cursor-pointer">
                Brand R.Comm
                </button>
                <button onclick="openInitiativeModal('coffeetablebook')"
                    class="px-6 py-3 bg-white rounded-full shadow-sm text-gray-800 font-medium border border-gray-100 hover:border-forest hover:text-forest transition-colors cursor-pointer">
                Coffee Table Book
                </button>
                <button onclick="openInitiativeModal('newsletter')"
                    class="px-6 py-3 bg-white rounded-full shadow-sm text-gray-800 font-medium border border-gray-100 hover:border-forest hover:text-forest transition-colors cursor-pointer">
                Newsletter
                </button>
                <button onclick="openInitiativeModal('podcast')"
                    class="px-6 py-3 bg-white rounded-full shadow-sm text-gray-800 font-medium border border-gray-100 hover:border-forest hover:text-forest transition-colors cursor-pointer">
                Podcast
                </button>
            </div>
        </div>
    </div>
</section>
<!--general section end  copy -->
<!--general section contact copy -->
<section id="contact" class="section-reveal w-full py-20 md:py-24 bg-grey-bg visible" data-id="element-512">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-116">
        <div class="text-center mb-16" data-id="element-117">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-forest mb-4" data-id="element-118">Contact
                Us
            </h2>
            <div class="w-24 h-1 bg-gold mx-auto rounded-full" data-id="element-119"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16" data-id="element-120">
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow" data-id="element-121">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 overflow-hidden"
                    data-id="element-122">
                    <img src="assets/team-photo/Amit Khare.png" alt="Person Profile"
                        class="w-full h-full object-cover" />
                </div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-1" data-id="element-124">
                    Amit BK Khare
                </h3>
                <p class="text-forest font-medium text-sm text-center uppercase tracking-wide mb-6"
                    data-id="element-125">Founder & Managing Partner</p>
                <div class="space-y-3" data-id="element-126">
                    <div class="flex items-center text-gray-600" data-id="element-127">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-phone w-4 h-4 mr-3 shrink-0"
                            aria-hidden="true" data-id="element-128">
                            <path
                                d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384">
                            </path>
                        </svg>
                        <span class="text-sm" data-id="element-129">+91-8750807676 <br>
                        +91-9354342588</span>
                    </div>
                    <div class="flex items-center text-gray-600" data-id="element-130">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-mail w-4 h-4 mr-3 shrink-0"
                            aria-hidden="true" data-id="element-131">
                            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        </svg>
                        <span>
                        <a href="mailto:amit.khare@snailintegral.com" class="text-sm hover:text-forest"
                            data-id="element-132">amit.khare@snailintegral.com</a> <br>
                        <a href="mailto:bioagri.next@snailintegral.com" class="text-sm hover:text-forest"
                            data-id="element-132">bioagri.next@snailintegral.com</a> </span>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-100 flex justify-center" data-id="element-133">
                    <div class="w-24 h-24 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400"
                        data-id="element-134"><img src="assets/team-photo/Amit Khare QR Code.png" alt="amit-qr">
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow" data-id="element-121">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4"
                    data-id="element-122"> <img src="assets/team-photo/Arpita-New (1).png" alt="Person Profile"
                    class="w-full h-full object-cover" /></div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-1" data-id="element-124">
                    Arpita Kaur Matharu
                </h3>
                <p class="text-forest font-medium text-sm text-center uppercase tracking-wide mb-6"
                    data-id="element-125">Lead - Digital Marketing</p>
                <div class="space-y-3" data-id="element-126">
                    <div class="flex items-center text-gray-600" data-id="element-127">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-phone w-4 h-4 mr-3 shrink-0"
                            aria-hidden="true" data-id="element-128">
                            <path
                                d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384">
                            </path>
                        </svg>
                        <span class="text-sm" data-id="element-129"> +91-8700178106 <br>
                        +91-8750807676 </span>
                    </div>
                    <div class="flex items-center text-gray-600" data-id="element-130">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-mail w-4 h-4 mr-3 shrink-0"
                            aria-hidden="true" data-id="element-131">
                            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        </svg>
                        <span>
                        <a href="mailto:info@snailintegral.com" class="text-sm hover:text-forest"
                            data-id="element-132">info@snailintegral.com</a><br> <a
                            href="mailto:snailintegral@gmail.com" class="text-sm hover:text-forest"
                            data-id="element-132">snailintegral@gmail.com</a></span>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-100 flex justify-center" data-id="element-133">
                    <div class="w-24 h-24 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400"
                        data-id="element-134"><img src="assets/team-photo/Arpita QR Code.png" alt="arpita-qr">
                    </div>
                </div>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-lg transition-shadow" data-id="element-121">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4"
                    data-id="element-122"><img src="assets/team-photo/Yashi.png" alt="Person Profile"
                    class="w-full h-full object-cover" /></div>
                <h3 class="text-xl font-bold text-gray-900 text-center mb-1" data-id="element-124">
                    Yashasvi Sharma
                </h3>
                <p class="text-forest font-medium text-sm text-center uppercase tracking-wide mb-6"
                    data-id="element-125">Lead - Business Support</p>
                <div class="space-y-3" data-id="element-126">
                    <div class="flex items-center text-gray-600" data-id="element-127">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-phone w-4 h-4 mr-3 shrink-0"
                            aria-hidden="true" data-id="element-128">
                            <path
                                d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384">
                            </path>
                        </svg>
                        <span class="text-sm" data-id="element-129"> +91-8527552425 <br>
                        +91-8750807676
                        </span>
                    </div>
                    <div class="flex items-center text-gray-600" data-id="element-130">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-mail w-4 h-4 mr-3 shrink-0"
                            aria-hidden="true" data-id="element-131">
                            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        </svg>
                        <span>
                        <a href="mailto:marketing@snailintegral.com" class="text-sm hover:text-forest"
                            data-id="element-132">marketing@snailintegral.com</a>
                        <br>
                        <a href="mailto:snailintegral2@gmail.com" class="text-sm hover:text-forest"
                            data-id="element-132">snailintegral2@gmail.com</a>
                        </span>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-100 flex justify-center" data-id="element-133">
                    <div class="w-24 h-24 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400"
                        data-id="element-134"><img src="assets/new-qr.png" alt="yashi-qr"></div>
                </div>
            </div>
        </div>
        <div class="bg-forest text-white rounded-2xl p-8 md:p-12 shadow-xl" data-id="element-135">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center" data-id="element-136">
                <div data-id="element-137">
                    <h3 class="text-2xl font-bold mb-6" data-id="element-138">Office Address</h3>
                    <div class="flex items-start mb-4" data-id="element-139">
                        <svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-map-pin w-6 h-6 mr-4 mt-1 text-gold"
                            aria-hidden="true" data-id="element-140">
                            <path
                                d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0">
                            </path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <p class="text-white/90" data-id="element-141">Q-170141, 14th Avenue, Gaur
                            City - 2,<br data-id="element-142">Noida Extension, Greater Noida,<br
                                data-id="element-143">Uttar Pradesh, India
                        </p>
                    </div>
                    <div class="flex items-center" data-id="element-144">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-mail w-6 h-6 mr-4 text-gold"
                            aria-hidden="true" data-id="element-145">
                            <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                        </svg>
                        <a href="mailto:support@bioagrinext.com" class="text-white/90 hover:text-white"
                            data-id="element-146">support@bioagrinext.com</a>
                    </div>
                </div>
                <div class="md:border-l md:border-white/20 md:pl-12" data-id="element-147">
                    <h3 class="text-2xl font-bold mb-6" data-id="element-148">Visit Online</h3>
                    <div class="space-y-4" data-id="element-149">
                        <a href="https://snailintegral.com/"
                            target="_blank" class="flex items-center text-white/90 hover:text-white group"
                            data-id="element-150">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-globe w-5 h-5 mr-3 text-gold group-hover:scale-110 transition-transform"
                                aria-hidden="true" data-id="element-151">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                <path d="M2 12h20"></path>
                            </svg>
                            www.snailintegral.com
                        </a>
                        <a href="https://bioagrinext.com/" target="_blank"
                            class="flex items-center text-white/90 hover:text-white group"
                            data-id="element-152">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-globe w-5 h-5 mr-3 text-gold group-hover:scale-110 transition-transform"
                                aria-hidden="true" data-id="element-153">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                <path d="M2 12h20"></path>
                            </svg>
                            www.bioagrinext.com
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div id="sponsorship-modal" class="fixed inset-0 z-[999] overflow-y-auto hidden" aria-labelledby="modal-title"
    role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div
            class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
            <div class="bg-forest px-4 py-4 sm:px-6 flex justify-between items-center">
                <h3 class="text-lg font-bold leading-6 text-white" id="modal-title">Sponsorship Application
                </h3>
                <button id="close-modal" class="text-white hover:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-4 py-5 sm:p-6 max-h-[70vh] overflow-y-auto">
                <form class="space-y-6" method="POST" enctype="multipart/form-data" id="spr_form">
                    @csrf
                    <div class="flex justify-center mb-6" data-id="element-261">
                        <div class="bg-gray-100 p-1 rounded-lg inline-flex" data-id="element-262">
                            <button type="button" id="btn-inr"
                                class="currency-btn px-4 py-2 rounded-md text-sm font-medium transition-all bg-white shadow text-forest"
                                onclick="switchCurrency('INR')">Indian (INR)</button>
                            <button type="button" id="btn-usd"
                                class="currency-btn px-4 py-2 rounded-md text-sm font-medium transition-all text-gray-500 hover:text-gray-900"
                                onclick="switchCurrency('USD')">Foreign (USD)</button>
                        </div>
                        <input type="hidden" name="currency_type" id="currency_type" value="INR">
                    </div>
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2" data-id="element-265">
                        <div class="sm:col-span-2" data-id="element-266"><label
                            class="block text-sm font-medium text-gray-700" data-id="element-267">Company /
                            Organization Name</label><input type="text" name="company" required=""
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                                data-id="element-268">
                        </div>
                        <div data-id="element-275"><label class="block text-sm font-medium text-gray-700"
                            data-id="element-276">Contact Person</label><input type="text"
                            name="contactPerson" required=""
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                            data-id="element-277"></div>
                        <div data-id="element-278"><label class="block text-sm font-medium text-gray-700"
                            data-id="element-279">Mobile / Phone</label><input type="tel" name="phone"
                            required=""
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                            data-id="element-280"></div>
                        <div class="sm:col-span-2" data-id="element-281"><label
                            class="block text-sm font-medium text-gray-700" data-id="element-282">Email
                            Address</label><input type="email" name="email" required=""
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                                data-id="element-283">
                        </div>
                        <div class="sm:col-span-2" data-id="element-284"><label
                            class="block text-sm font-medium text-gray-700"
                            data-id="element-285">Address</label><input type="text" name="address"
                            required=""
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                            data-id="element-286"></div>
                        <div data-id="element-287"><label class="block text-sm font-medium text-gray-700"
                            data-id="element-288">City</label><input type="text" name="city"
                            required=""
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                            data-id="element-289"></div>
                        <div data-id="element-290"><label class="block text-sm font-medium text-gray-700"
                            data-id="element-291">State / Country</label><input type="text" name="state"
                            required=""
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                            data-id="element-292"></div>
                        <div data-id="element-293"><label class="block text-sm font-medium text-gray-700"
                            data-id="element-294">GST / Tax ID</label><input type="text" name="gst"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-forest focus:ring-forest sm:text-sm border p-2"
                            data-id="element-295"></div>
                    </div>
                    <div class="space-y-4 border-t pt-4" data-id="element-296">
                        <label class="block text-sm font-medium text-gray-700" data-id="element-297">Select
                        Category</label>
                        <div class="grid grid-cols-2 gap-2" data-id="element-298">
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Title" checked>
                            <span class="text-sm text-gray-700" data-id="element-301">Title</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Powered By">
                            <span class="text-sm text-gray-700" data-id="element-301">Powered By</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Gold">
                            <span class="text-sm text-gray-700" data-id="element-301">Gold</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Silver">
                            <span class="text-sm text-gray-700" data-id="element-301">Silver</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Associate">
                            <span class="text-sm text-gray-700" data-id="element-301">Associate</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Gala Dinner">
                            <span class="text-sm text-gray-700" data-id="element-301">Gala Dinner</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Kit"><span class="text-sm text-gray-700"
                                data-id="element-301">Kit</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Lunch">
                            <span class="text-sm text-gray-700" data-id="element-301">Lunch</span>
                            </label>
                            <label class="flex items-center space-x-2 c1" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Memento">
                            <span class="text-sm text-gray-700" data-id="element-301">Memento</span>
                            </label>
                            <label class="flex items-center space-x-2 c2" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Regular Pass">
                            <span class="text-sm text-gray-700" data-id="element-301">Regular
                            Pass</span>
                            </label>
                            <label class="flex items-center space-x-2 c2" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Standard Pass">
                            <span class="text-sm text-gray-700" data-id="element-301">Standard
                            Pass</span>
                            </label>
                            <label class="flex items-center space-x-2 c2" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Premium Pass">
                            <span class="text-sm text-gray-700" data-id="element-301">Premium
                            Pass</span>
                            </label>
                            <label class="flex items-center space-x-2 c3" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Exhibition">
                            <span class="text-sm text-gray-700" data-id="element-301">Exhibition</span>
                            </label>
                            <label class="flex items-center space-x-2 c4" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Trading Table">
                            <span class="text-sm text-gray-700" data-id="element-301">Trading
                            Table</span>
                            </label>
                            <label class="flex items-center space-x-2 c4" data-id="element-299">
                            <input type="radio" name="category" class="text-forest focus:ring-forest"
                                data-id="element-300" value="Meeting Room">
                            <span class="text-sm text-gray-700" data-id="element-301">Meeting
                            Room</span>
                            </label>
                        </div>
                        <div data-id="element-302">
                            <label class="block text-sm font-medium text-gray-700"
                                data-id="element-303">Upload Logo</label>
                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md"
                                data-id="element-304">
                                <div class="space-y-1 text-center" data-id="element-305">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-upload mx-auto h-12 w-12 text-gray-400"
                                        aria-hidden="true" data-id="element-306">
                                        <path d="M12 3v12"></path>
                                        <path d="m17 8-5-5-5 5"></path>
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    </svg>
                                    <div class="flex text-sm text-gray-600" data-id="element-307"><label
                                        class="relative cursor-pointer bg-white rounded-md font-medium text-forest hover:text-forest-dark focus-within:outline-none"
                                        data-id="element-308"><span data-id="element-309">Upload a
                                        file</span><input type="file" class="sr-only" name="logo"
                                            data-id="element-310" accept="image/*"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="logo-preview-container" class="mt-4 hidden">
                            <div
                                class="flex flex-col items-center p-3 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                <p class="text-xs font-bold text-gray-500 mb-2 uppercase">Selected Logo</p>
                                <div class="relative" style="display: inline-block;">
                                    <img id="logo-preview" src="#" alt="Preview"
                                        class="h-32 w-32 object-contain border-2 border-forest rounded-lg p-1 bg-white shadow-sm">
                                    <button type="button" id="remove-logo"
                                        style="position: absolute; top: -10px; right: -10px; width: 28px; height: 28px; background: #ef4444; color: white; border-radius: 50%; border: 2px solid white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 99;">
                                    &times;
                                    </button>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-2">Click X to change image</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-md border border-gray-200 mt-6" data-id="element-324">
                        <h4 class="font-bold text-gray-900 mb-3 flex items-center" data-id="element-325">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-building w-4 h-4 mr-2" aria-hidden="true"
                                data-id="element-326">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2">
                                </rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg>
                            Bank Details
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-600"
                            data-id="element-327">
                            <div data-id="element-328">
                                <p data-id="element-329"><span class="font-semibold"
                                    data-id="element-330">Bank:</span>YES BANK LTD </p>
                                <p data-id="element-331"><span class="font-semibold" data-id="element-332">Account
                                    Name:</span> SNAIL INTEGRAL PVT. LTD.
                                </p>
                                <p data-id="element-333"><span class="font-semibold" data-id="element-334">Account
                                    No:</span> 059361900001430
                                </p>
                            </div>
                            <div data-id="element-335">
                                <p data-id="element-336"><span class="font-semibold"
                                    data-id="element-337">IFSC:</span> YESB0000593 </p>
                                <p data-id="element-338"><span class="font-semibold"
                                    data-id="element-339">Branch:</span> YES BANK LTD., Sector 132 Noida
                                    201301
                                </p>
                            </div>
                        </div>
                        <div class="mt-6 p-4 border rounded-xl bg-gray-50 border-dashed border-gray-300 qr_div"
                            data-id="element-340">
                            <div class="flex flex-col md:flex-row items-center gap-4">
                                <div class="flex-1 text-center md:text-left">
                                    <h4 class="text-sm font-bold text-gray-800 mb-1">Payment Instructions</h4>
                                    <div class="text-xs text-gray-500 mb-1" data-id="element-341">
                                        <p data-id="element-342">DD/Cheque payable to: <strong
                                            data-id="element-343">SNAIL INTEGRAL PVT. LTD.</strong></p>
                                    </div>
                                    <div class="bg-white p-2 rounded border border-gray-200 inline-block md:block">
                                        <p class="text-sm text-gray-500 leading-relaxed">
                                            <i class="fa fa-info-circle text-blue-500 mr-1"></i>
                                            Please Scan with any payment app like <br class="hidden md:block">
                                            <strong>PhonePe, GPay, Paytm, UPI</strong> & Other banking apps.
                                        </p>
                                    </div>
                                </div>
                                <div class="relative group" data-id="element-344">
                                    <div
                                        class="bg-white p-2 rounded-lg shadow-md border-2 border-white ring-1 ring-gray-200">
                                        <img src="{{ url('assets/Payment_QR_Snail.png') }}" alt="Scan to Pay"
                                            class="w-32 h-32 md:w-40 md:h-40 object-contain rounded-md"
                                            onerror="this.src='https://placehold.co/200x200?text=QR+Code+Missing'">
                                        <div class="mt-2 text-center">
                                            <span
                                                class="text-[10px] font-black tracking-widest text-gray-400 uppercase">Scan
                                            to Pay</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full bg-earth hover:bg-earth-dark text-white font-bold py-4 rounded-md shadow-lg uppercase transition-all pay_now">
                        REGISTER NOW
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- ✅ NEW: Initiative Info Modal -->
<div id="initiative-modal" class="fixed inset-0 z-[9999] overflow-y-auto hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl" onclick="event.stopPropagation()">
            <div class="bg-forest px-6 py-4 flex justify-between items-center">
                <h3 class="text-lg font-bold leading-6 text-white" id="initiative-modal-title"></h3>
                <button onclick="closeInitiativeModal()" class="text-white hover:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18"></path>
                        <path d="m6 6 12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="px-6 pt-4 max-h-[70vh] overflow-y-auto">
                <div id="initiative-modal-body" class="text-gray-700 text-base leading-relaxed space-y-4"></div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end border-t border-gray-100">
                <button onclick="closeInitiativeModal()" class="inline-flex items-center justify-center px-6 py-2 rounded-md border-2 border-forest text-forest hover:bg-forest hover:text-white font-medium text-sm transition-all">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    const initiativeData = {
        brandrcomm: {
            title: 'Brand R.Comm',
            content: `
                <p>After two successful editions that brought together the who's who of Indian agriculture, rural industry, and communication leaders, the <strong>3rd Edition of BRAND R.Comm</strong> promises to be bigger, bolder, and more inclusive.</p>
                <p>The 2025 edition will focus on integrated approaches to communication – from soil health to seed innovation, from agri-inputs to farm mechanization, and from biologicals to post-harvest linkages.</p>
                <p>It is the only summit where industry leaders, communication experts, policymakers, agri-startups, and media innovators come together to share, learn, network, and celebrate the transformative power of communication.</p>
            `
        },
        coffeetablebook: {
            title: 'The SnailShow Coffee Table Book',
            content: `
                <p>The SnailShow Coffee Table Book is a testament to innovation and leadership in agriculture and rural communication. First launched during the 2nd edition of the <strong>BRAND R.Comm Summit</strong> as a signature initiative of Snail Integral, the book celebrates the visionaries, changemakers, and industry leaders shaping the future of the agriculture sector.</p>
                <p>Following its strong industry appreciation, the Second Edition was successfully launched at BRAND R.Comm Season 3, further strengthening its position as a trusted knowledge platform.</p>
                <p>Each edition features in-depth profiles, inspiring stories, and emerging trends that reflect the real pulse of the industry. With high-quality visuals and compelling narratives, the book serves as both a valuable source of insight and a prestigious keepsake, bridging the gap between innovation and traditional wisdom.</p>
                <p>Designed to inspire and inform, <strong>The SnailShow Coffee Table Book</strong> continues to be an essential read for stakeholders who aim to stay ahead in this ever-evolving sector.</p>
            `
        },
        newsletter: {
            title: 'The SnailShow Newsletter',
            content: `
                <p>The SnailShow Newsletter is a leading weekly publication that delivers the most relevant, accurate, and insightful news, trends, and analysis from the agriculture industry.</p>
                <p>Curated by the experts at <strong>Snail Integral Pvt. Ltd.</strong>, the newsletter is widely acknowledged and followed by industry leaders, agri-business professionals, policymakers, and decision-makers across India and beyond.</p>
                <p>Each issue of The SnailShow Newsletter focuses on key developments shaping the agriculture sector – from cutting-edge innovations in agri-inputs and sustainable farming practices to policy updates, market trends, and inspiring industry success stories.</p>
                <p>Our mission is simple: to empower the agriculture ecosystem with timely information, thought-provoking perspectives, and meaningful insights that drive better decisions and foster industry growth.</p>
                <p>With a growing readership of industry executives, entrepreneurs, researchers, and influencers, <strong>The SnailShow Newsletter</strong> stands as a trusted knowledge resource that keeps its audience informed and connected to the pulse of agriculture.</p>
            `
        },
        podcast: {
            title: 'The SnailShow Podcast',
            content: `
                <p>The SnailShow Podcast takes storytelling in agriculture to new heights. A dynamic platform, it brings together industry stalwarts, thought leaders, and innovators to discuss emerging trends, challenges, and success stories in the agriculture ecosystem.</p>
                <p>With episodes ranging from 40 minutes to an hour, the podcast offers a deep dive into critical issues, actionable insights, and inspiring narratives. Recorded in our Noida studio or at the convenience of our guests, the podcast ensures high-quality, engaging content tailored for a global audience.</p>
                <p><strong>The SnailShow Podcast</strong> not only informs but also fosters collaboration and thought leadership, making it a must-listen for those passionate about agriculture and rural development.</p>
            `
        }
    };
    
    function openInitiativeModal(key) {
        const data = initiativeData[key];
        if (!data) return;
        document.getElementById('initiative-modal-title').textContent = data.title;
        document.getElementById('initiative-modal-body').innerHTML = data.content;
        document.getElementById('initiative-modal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    
    function closeInitiativeModal() {
        document.getElementById('initiative-modal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeInitiativeModal();
    });
</script>
@include('fornt.multi_new')
@endsection