<div class="header">

    <div class="header-left">
        <a href="{{url('/admin/dashboard')}}" class="logo">
            <img src="{{ url('/') }}/{{ $setting[6]->value }}" alt="Logo">
            <span style="font-size: 18px; color: #03579e; font-weight: 600;">{{ $setting[0]->value }}</span>
        </a>
        <a href="{{url('/admin/dashboard')}}" class="logo logo-small">
            <img src="{{ url('/') }}/{{ $setting[6]->value }}" alt="Logo" width="30" height="30">
        </a>
    </div>

    <a href="javascript:void(0);" id="toggle_btn">
        <i class="fe fe-text-align-left"></i>
    </a>
    <div class="top-nav-search ">
        <h4 class="mt-3">{{ Session::get('key')->name ?? 'Admin' }}</h4>
        <form class="d-none">
            <input type="text" class="form-control" placeholder="Search here">
            <button class="btn" type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>

    <a class="mobile_btn" id="mobile_btn">
        <i class="fa fa-bars"></i>
    </a>


    <ul class="nav user-menu">

        <li class="nav-item dropdown noti-dropdown">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <i class="fe fe-bell"></i> <span class="badge rounded-pill bell_mess">0</span>
            </a>
            <div class="dropdown-menu notifications">
                <div class="topnav-dropdown-header">
                    <span class="notification-title">Notifications</span>
                    <a href="javascript:void(0)" class="clear-noti"> Clear All </a>
                </div>
                <div class="noti-content">
                    <ul class="notification-list live-noti-list">
                        <li class="notification-message">
                            <a href="#">
                                <div class="notify-block d-flex">
                                    <span class="avatar avatar-sm flex-shrink-0">
                                        {{-- <img class="avatar-img rounded-circle" alt="User Image"
                                            src="{{ url('/') }}/med_store_panel/img/doctors/doctor-thumb-01.jpg"> --}}
                                    </span>
                                    <div class="media-body flex-grow-1">
                                        <p class="noti-details"><span class="noti-title">Dr. Ruby Perrin</span>
                                            Schedule <span class="noti-title">her appointment</span></p>
                                        <p class="noti-time"><span class="notification-time">4 mins ago</span>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </li>

                    </ul>
                </div>
                <div class="topnav-dropdown-footer">
                    <a href="{{ url('/pending-request') }}">View all Notifications</a>
                </div>
            </div>
        </li>


        <li class="nav-item dropdown has-arrow">
            <a href="#" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <span class="user-img"><img class="rounded-circle" src="{{ url('/') }}/{{ $setting[6]->value }}"
                        width="31" alt="Ryan Taylor"></span>
            </a>
            <div class="dropdown-menu">
                <div class="user-header">
                    <div class="avatar avatar-sm">
                        <img src="{{ url('/') }}/{{ $setting[6]->value }}" alt="User Image"
                            class="avatar-img rounded-circle">
                    </div>
                    <div class="user-text">
                        <h6>{{ Session::get('key')->name ?? 'Admin' }}</h6>
                        <p class="text-muted mb-0">Admin</p>
                    </div>
                </div>
                <a class="dropdown-item admin-profile" href="{{ url('/admin-profile') }}">My Profile</a>
                <a class="dropdown-item settings" href="{{ url('/admin/settings') }}">Settings</a>
                <a class="dropdown-item" href="{{ url('logout') }}">Logout</a>
            </div>
        </li>

    </ul>

</div>


<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">
                    <span>ADMIN</span>
                </li>
                <li class="dashboard dd">
                    <a href="{{url('/admin/dashboard')}}"><i class="fe fe-home"></i> <span>Dashboard</span></a>
                </li>
                 <li class="contact-list d-none">
                    <a href="{{ url('/admin/contact-list') }}"><i class="fe fe-users"></i>
                        <span>Contact List</span></a>
                </li>
                <li class="role-management d-none">
                    <a href="{{ url('/admin/role-management') }}"><i class="fa fa-tasks"></i>
                        <span>Role Management</span></a>
                </li>

               <li class="sponsors">
                    <a href="{{ url('/admin/sponsors') }}"><i class="fe fe-users"></i>
                        <span>Sponsorship List</span></a>
                </li>
                <li class="delegate-users">
                    <a href="{{ url('/admin/delegate-users') }}"><i class="fe fe-users"></i>
                        <span>Delegate List</span></a>
                </li>
                <li class="floor-check">
                    <a href="{{ url('/admin/floor-check') }}"><i class="fa fa-building"></i>
                        <span>Stall Code</span></a>
                </li>
                <li class="exhibition-users d-none">
                    <a href="{{ url('/admin/exhibition-users') }}"><i class="fe fe-users"></i>
                        <span>Exhibition List</span></a>
                </li>
                <li class="business-users">
                    <a href="{{ url('/admin/business-users') }}"><i class="fe fe-users"></i>
                        <span>Business List</span></a>
                </li>
                <li class="coupons-management">
                    <a href="{{ url('/admin/coupons-management') }}"><i class="fe fe-gift"></i>
                        <span>Coupon List</span></a>
                </li>
                <li class="submenu d-none">
                    <a href="#" class="sm settings admin-add-new-page admin-banners visual-settings manage-language activity-log"><i
                            class="fe fe-vector"></i> <span> Settings</span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        {{-- <li>
                            <a href="{{ url('/admin-banners') }}" class="admin-banners"> Banners Management </a>
                        </li>
                        <li><a class="manage-language" href="{{ url('/admin/manage-language') }}">Language
                                Management</a></li> --}}
                        <li><a class="settings" href="{{ url('/admin/settings') }}">Web Page Setting</a></li>

                        <li><a class="activity-log" href="{{ url('/admin/activity-log') }}">Log Activity</a></li>
                        {{-- <li><a class="admin-add-new-page" href="{{ url('/admin-add-new-page') }}">Manage Pages</a>
                        </li> --}}
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
