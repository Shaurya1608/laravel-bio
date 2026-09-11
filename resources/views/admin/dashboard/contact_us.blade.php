@extends('super_admin_layout.main')

@section('template_title')
    Users
@endsection

@section('content')
@push('css_scr_link')
    
@endpush
    <div class="page-header">
        <div class="row">
            <div class="col">
                <h3 class="page-title">Contact List</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{url('/admin')}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Contact List</li>
                </ul>
            </div>
        </div>
    </div>
     <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                
                @if ($message = Session::get('success'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                @endif

                <div class="card-body">
                    <div class="table-responsive">
                       <table id="meetingTable" class="datatable table table-hover table-center mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th> Name</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    
                                     <th>Message</th>
                                   
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($con_list as $k=>$ml)
                                   
                                    <tr>
                                        <td>{{++$k}}</td>
                                       
                                        <td>{{$ml->name}}</td>
                                        <td>{{$ml->mobile}}</td>
                                        <td>{!!wordwrap($ml->message, 30, "<br />\n",true)!!}</td>
                                        <td>{{date('d-m-Y',strtotime($ml->created_at))}}</td>
                                       
                                        <td>
                                            <a class="btn btn-sm btn-danger text-white dddd" href="{{URL::Current()}}?delid={{$ml->id}}">Delete </a>
                                            
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

@endsection
