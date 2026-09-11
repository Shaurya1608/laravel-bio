<?php 
    if(URL::current() == URL::to('/').'/new-homepage')
    {
?>
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-white shadow-md py-2"
    data-id="element-385">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-386">
        <div class="flex justify-between items-center" data-id="element-387">
            <div class="flex-shrink-0 flex items-center" data-id="element-388">
                <a href="#" class="font-heading font-bold text-2xl tracking-tight text-forest"
                    data-id="element-389">BIO-AGRI NEXT 2026</a>
            </div>

            <div class="lg:flex items-center space-x-6" data-id="element-390" style="display:none;">
                <a href="https://ptml.in/l95a/7mj49/clients/4702" target="_blank"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Gallery</a>
                <a href="{{URL::to('/')}}/new-homepage#contact"
                    class="inline-flex items-center justify-center text-sm font-medium transition-colors bg-earth hover:text-gold text-gray-700 text-white px-4 py-2 text-xs">Contact on #BAN2027 enquiry</a>
            </div>

            <div class="xl:hidden flex items-center" data-id="element-393">
                <button id="hamburger-btn" class="p-2 rounded-md text-gray-700" data-id="element-394">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="12" y2="12"></line>
                        <line x1="4" x2="20" y1="6" y2="6"></line>
                        <line x1="4" x2="20" y1="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu-list"
        class="hidden xl:hidden bg-white border-t border-gray-100 p-4 space-y-2 shadow-lg">
        <a href="https://ptml.in/l95a/7mj49/clients/4702" target="_blank" class="block py-2 text-gray-700 font-medium">Gallery</a>
        <a href="{{URL::to('/')}}/new-homepage#contact"
            class="block w-full mt-2 px-3 bg-earth text-white py-3 rounded-md font-bold uppercase text-xs">Contact on #BAN2027 enquiry</a>
    </div>
</nav>
<?php }else{ ?>
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-white shadow-md py-2"
    data-id="element-385">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-id="element-386">
        <div class="flex justify-between items-center" data-id="element-387">
            <div class="flex-shrink-0 flex items-center" data-id="element-388">
                <a href="#" class="font-heading font-bold text-2xl tracking-tight text-forest"
                    data-id="element-389">BIO-AGRI NEXT 2026</a>
            </div>
    
            <div class="lg:flex items-center space-x-6" data-id="element-390" style="display:none;">
                <a href="{{URL::to('/')}}"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Home</a>
                <a href="{{URL::to('/')}}#about"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">About</a>
                <a href="{{URL::to('/')}}#objectives"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Objectives</a>
                <a href="{{URL::to('/')}}#conference"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Conference</a>
                <a href="{{URL::to('/')}}#program"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Program</a>
                <a href="{{URL::to('/')}}#sponsors"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Sponsors</a>
                <a href="{{URL::to('/')}}#delegate"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Delegate</a>
                <a href="{{URL::to('/')}}#exhibition"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Exhibition</a>
                <a href="{{URL::to('/')}}#contact"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Contact</a>
                <a href="{{URL::to('/')}}/media-kit"
                    class="text-sm font-medium transition-colors hover:text-gold text-gray-700">Media Kit</a>
                <a href="{{URL::to('/')}}#delegate"
                    class="inline-flex items-center justify-center text-sm font-medium transition-colors bg-earth hover:text-gold text-gray-700 text-white px-4 py-2 text-xs">Book Now</a>
            </div>
    
            <div class="xl:hidden flex items-center" data-id="element-393">
                <button id="hamburger-btn" class="p-2 rounded-md text-gray-700" data-id="element-394">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" x2="20" y1="12" y2="12"></line>
                        <line x1="4" x2="20" y1="6" y2="6"></line>
                        <line x1="4" x2="20" y1="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <div id="mobile-menu-list"
        class="hidden xl:hidden bg-white border-t border-gray-100 p-4 space-y-2 shadow-lg">
        <a href="{{URL::to('/')}}" class="block py-2 text-gray-700 font-medium border-b border-gray-50">Home</a>
        <a href="{{URL::to('/')}}#about" class="block py-2 text-gray-700 font-medium border-b border-gray-50">About</a>
        <a href="{{URL::to('/')}}#objectives"
            class="block py-2 text-gray-700 font-medium border-b border-gray-50">Objectives</a>
        <a href="{{URL::to('/')}}#conference"
            class="block py-2 text-gray-700 font-medium border-b border-gray-50">Conference</a>
        <a href="{{URL::to('/')}}#program" class="block py-2 text-gray-700 font-medium border-b border-gray-50">Program</a>
        <a href="{{URL::to('/')}}#sponsors"
            class="block py-2 text-gray-700 font-medium border-b border-gray-50">Sponsors</a>
        <a href="{{URL::to('/')}}#delegate"
            class="block py-2 text-gray-700 font-medium border-b border-gray-50">Delegate</a>
        <a href="{{URL::to('/')}}#exhibition"
            class="block py-2 text-gray-700 font-medium border-b border-gray-50">Exhibition</a>
        <a href="{{URL::to('/')}}#contact" class="block py-2 text-gray-700 font-medium">Contact</a>
        <a href="{{URL::to('/')}}/media-kit" class="block py-2 text-gray-700 font-medium">Media Kit</a>
        <a href="{{URL::to('/')}}#delegate"
            class="block w-full mt-2 px-3 bg-earth text-white py-3 rounded-md font-bold uppercase text-xs">Book Now</a>
    </div>
    </nav>
<?php } ?>
