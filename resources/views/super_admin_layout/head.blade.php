<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{$setting[0]->value}} - @yield('template_title') </title>
    <link rel="shortcut icon" href="{{url('/')}}/{{$setting[6]->value}}" type="image/x-icon">

    <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="{{url('/')}}/admin_assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/feathericon.min.css">
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/plugins/morris/morris.css">
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/plugins/datatables/datatables.min.css">
    <link rel="stylesheet" href="{{url('/')}}/admin_assets/css/custom.css">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    
    <style>
        .breadcrumb-item+.breadcrumb-item::before {
            float: left;
            padding-right: var(--bs-breadcrumb-item-padding-x);
            color: var(--bs-breadcrumb-divider-color);
            content: '/';
        }
        a.sm.active.subdrop {
            background-color: #19c1dc;
            color: #fff;
        }
        #toast-container>.toast{
            
            opacity: 1;
            font-weight: 800 !important;
        }
        .bg-green
        {
            background-color: green !important;
            color: white;
        }
        a.bg-primary:focus, a.bg-primary:hover, button.bg-primary:focus, button.bg-primary:hover {
            background-color: #11205a!important;
            color: white;
        }
        .pac-container
        {
            z-index: 9999999 !important;
        }
        .pac-logo:after {
            background-image: none !important;
        }
        .w-5 {
            width: 5% !important;
        }
        .w-10 {
            width: 10% !important;
        }
        .w-15 {
            width: 15% !important;
        }
        .w-20 {
            width: 20% !important;
        }
        .w-40 {
            width: 40% !important;
        }
        .table thead {
            background-color: #cfd5db;
            border-bottom: 1px solid rgba(0,0,0,.03);
        }
        li>a>i.fas 
        {
            font-size: 16px !important;
        }
        select
        {
            appearance: auto !important;
        }
        a.btn-sm {
            border-radius: 3px;
            padding: 4px;
            font-size: 13px;
        }
    </style>
    <script>


        function imgError(image) {
            image.onerror = "";
            image.src = "{{url('/')}}/front_new_assets/img/logo/{{$setting[6]->value}}";
            return true;
        }
    </script>
