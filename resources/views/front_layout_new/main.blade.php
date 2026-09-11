<html lang="en" dir="ltr" style="overflow:auto;" class="light">

<head>
    @include('front_layout_new.head')
    @stack('css_or_link')
</head>

<body style="margin: 0px; overflow: unset;" 'inter' ,'inter',sans-serif;"="">


    <div id="root">
        <div class="min-h-screen bg-white font-body text-gray-900" data-id="element-0">
           @include('front_layout_new.header')


            <main data-id="element-2">
                @yield('content')

                <!--this is to be copy-->
            </main>
            @include('front_layout_new.footer')
        </div>





    </div>
</body>
@include('front_layout_new.script')
@stack('scr')

</html>
