@extends('super_admin_layout.main')

@section('template_title')
    Setting
@endsection

@section('content')
    
    <div class="page-header">
        <div class="row">
            <div class="col-sm-7 col-auto">
                <h3 class="page-title">Setting</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{url('/staff-dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Setting</li>
                </ul>
            </div>
           
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">

            @includeif('partials.errors')

            <div class="serviced serviced-default">
                
                <div class="serviced-body">
                    <form method="POST" action="{{URL::Current() }}"  role="form" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="form-group col-md-5">
                                            <label for="Name">Name</label>
                                            {{ Form::text('name', '', ['class' => 'form-control' . ($errors->has('name') ? ' is-invalid' : ''), 'placeholder' => ' Like Policy']) }}
                                            {!! $errors->first('name', '<label class="invalid-feedback">:message</label>') !!}
                                            
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="Name">Content</label>
                                            <textarea name="content" id="content" class="form-control" style="min-height: 100px;" placeholder="Please Enter Page Content"></textarea>
                                            {!! $errors->first('content', '<label class="invalid-feedback">:message</label>') !!}
                                        </div>
                                        <div class="form-group col-md-12">
                                            <button type="submit" class="btn btn-primary" name="savenew">Save</button>
                                        </div>
                                
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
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
                        <table class="table table-striped table-hover table-bordered datatable" id="example2">
                            <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>Content</th>
                                    
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($setting as $key => $row)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $row->name}}</td>
                                        
                                        <td>{{ substr($row->content,0,50)}}</td>
                                        <td>
                                            <a class="btn btn-sm btn-success"  ><i class="fa fa-fw fa-edit"></i> Change   
                                            </a>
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

