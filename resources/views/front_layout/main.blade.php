<!DOCTYPE html>
<html lang="en" dir="ltr" style="overflow:auto;" class="light">

<head>
    @include('front_layout.head')
    @stack('css_or_link')
</head>

<body style="margin: 0px; overflow: unset;" 'inter' ,'inter',sans-serif;"="">

    <div id="root">
        <div class="min-h-screen bg-white font-body text-gray-900" data-id="element-0">

            @include('front_layout.header')

            <main class="pt-32 pb-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto mb-4">
                @yield('content')
            </main>

            @include('front_layout.footer')
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $('#hamburger-btn').click(function(){
                $('#mobile-menu-list').toggleClass('hidden');
            });
        });
    </script>
    @stack('scr')
</body>
</html>
