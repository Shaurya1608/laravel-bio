<!DOCTYPE html>
<html lang="en">
    <head>
		@php
		    $setting = DB::table('settings_bio')->get();
		    $title=$title??"";
		    if($title=="")
		    {
		        $title=request()->segment(2);
		    }
		@endphp
		@include('super_admin_layout.head')
		@stack('css_scr_link')
    </head>

    <body>

        <div class="main-wrapper">
            @include('super_admin_layout.header')

            <div class="page-wrapper">
                <div class="content container-fluid">
                    @yield('content')
                </div>
            </div>
        </div>



       @include('super_admin_layout.script')
    </body>
    @yield('script')
    @stack('scr')
    @if (Session::has('success'))

        <script>

            toastr.success("{{Session::get('success')}}");
        </script>
    @endif
    @if (Session::has('error'))

        <script>


            toastr.error("{{Session::get('error')}}");
        </script>
    @endif
    @if (Session::has('info'))

        <script>


            toastr.info("{{Session::get('info')}}");
        </script>
    @endif

</html>
