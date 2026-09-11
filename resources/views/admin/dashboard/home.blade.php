@extends('super_admin_layout.main')
@section('template_title')
    Super Admin Dashboard
@endsection
@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">Welcome {{'Admin'}} !</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item active">Super Admin Dashboard</li>
            </ul>
        </div>
    </div>
</div>

<?php 
    $sponsorCount = DB::table('sponsorships')->whereNotIn('category', [
        'Regular Pass',
        'Standard Pass',
        'Premium Pass',
        'Exhibition',
        'Meeting Room',
        'Trading Table',
        'Delegate'
    ])->whereDate('created_at',date('Y-m-d'))->get();
    
    $delegateCount = DB::table('sponsorships')->whereIn('category', ['Regular Pass', 'Standard Pass', 'Premium Pass','Delegate'])->whereDate('created_at',date('Y-m-d'))->get();
    
    $exhibitionCount = DB::table('sponsorships')->where('category', 'Exhibition')->whereDate('created_at',date('Y-m-d'))->get();
    
    $businessCount = DB::table('sponsorships')->where('category', 'Meeting Room')->whereDate('created_at',date('Y-m-d'))->get();
?>
<div class="row">
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card">
            <a href="{{url('/')}}/admin/sponsors">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-primary border-primary">
                            <i class="fe fe-money"></i>
                        </span>
                        <div class="dash-count">
                            <h3><?= $sponsorCount->count(); ?></h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        <h6 class="text-muted">Sponsership</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-primary w-10"></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card">
            <a href="{{url('/')}}/admin/delegate-users">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-success">
                            <i class="fe fe-credit-card"></i>
                        </span>
                        <div class="dash-count">
                            <h3><?= $delegateCount->count(); ?></h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        <h6 class="text-muted">Delegates</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success w-"></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card">
            <a href="{{url('/admin/business-users')}}">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-info border-info">
                            <i class="fas fa-user-md"></i>
                            

                        </span>
                        <div class="dash-count">
                            <h3><?= $businessCount->count() + $exhibitionCount->count(); ?></h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        <h6 class="text-muted">Business Opp.</h6>
                        <div class="progress progress-sm">
                        
                            <div class="progress-bar bg-info {{rand(25,100)}}"></div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

   
</div>
<div class="row d-none">
    <div class="col-md-12">

        <div class="card card-table">
            <div class="card-header">
                <h4 class="card-title">Latest Customers</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-center mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Telephone</th>
                                <th>Email</th>
                                <th class="text-end">Date added</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>01</td>
                                <td>
                                    <h2 class="table-avatar">
                                        Ruby Perrin
                                    </h2>
                                </td>
                                <td>takrakka</td>
                                <td>
                                    <h2 class="table-avatar">
                                        +54 1245463984
                                    </h2>
                                </td>
                                <td><a href="https://doccure.dreamstechnologies.com/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="91c3e4f3e8e1f4e3e3f8fff6d1e8f0f9fefebffcf0f8fd">[email&#160;protected]</a>
                                </td>
                                <td class="text-end">April 14, 2020</td>
                            </tr>
                            <tr>
                                <td>02</td>
                                <td>
                                    <h2 class="table-avatar">
                                        Darren Elder
                                    </h2>
                                </td>
                                <td>339, Terromont Street</td>
                                <td>
                                    <h2 class="table-avatar">
                                        +54 874654536
                                    </h2>
                                </td>
                                <td><a href="https://doccure.dreamstechnologies.com/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="7a1e1b08081f141f161e1f083a1d171b131654191517">[email&#160;protected]</a>
                                </td>
                                <td class="text-end">April 15, 2020</td>
                            </tr>
                            <tr>
                                <td>03</td>
                                <td>
                                    <h2 class="table-avatar">
                                        Deborah Angel
                                    </h2>
                                </td>
                                <td>takrakka</td>
                                <td>
                                    <h2 class="table-avatar">
                                        +54 3647787889
                                    </h2>
                                </td>
                                <td><a href="https://doccure.dreamstechnologies.com/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="bfdbdaddd0cdded7ded1d8dad3ffc6ded7d0d091dcd0d2">[email&#160;protected]</a>
                                </td>
                                <td class="text-end">April 16, 2020</td>
                            </tr>
                            <tr>
                                <td>04</td>
                                <td>
                                    <h2 class="table-avatar">
                                        Ruby Perrin
                                    </h2>
                                </td>
                                <td>2061 Angus Road</td>
                                <td>
                                    <h2 class="table-avatar">
                                        +54 1245463984
                                    </h2>
                                </td>
                                <td><a href="https://doccure.dreamstechnologies.com/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="782a0d1a01081d0a0a11161f3801191017175615191114">[email&#160;protected]</a>
                                </td>
                                <td class="text-end">April 17, 2020</td>
                            </tr>
                            <tr>
                                <td>05</td>
                                <td>
                                    <h2 class="table-avatar">
                                        Krystyna Rodriquez
                                    </h2>
                                </td>
                                <td>takrakka</td>
                                <td>
                                    <h2 class="table-avatar">
                                        +54 8965722222
                                    </h2>
                                </td>
                                <td><a href="https://doccure.dreamstechnologies.com/cdn-cgi/l/email-protection"
                                        class="__cf_email__"
                                        data-cfemail="5f342d262c2b26313e2d303b2d362e2a3a251f38323e3633713c3032">[email&#160;protected]</a>
                                </td>
                                <td class="text-end">April 18, 2020</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
