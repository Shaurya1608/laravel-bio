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
                    <form method="POST" action="{{URL::Current() }}" role="form" enctype="multipart/form-data">
                        @csrf
                        <div class="card">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="form-group col-md-5">
                                        <label for="Name">Name</label>
                                        <input type="text" class="form-control" name="name">
                                        {!! $errors->first('name', '<label class="invalid-feedback">:message</label>') !!}
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="Value">Value</label>
                                        <input type="text" class="form-control" name="value">
                                        {!! $errors->first('value', '<label class="invalid-feedback">:message</label>') !!}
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

    {{-- Settings List --}}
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
                                    <th>Value</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($setting as $key => $row)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $row->name}}</td>
                                        <td>{{ substr($row->value,0,50)}}</td>
                                        <td>
                                            <a class="btn btn-sm btn-success" data-bs-toggle="modal" href="#exampleModal"
                                               data-id="{{$row->id}}"
                                               data-status="{{$row->name}}"
                                               data-featured="{{$row->value ?? ''}}">
                                               <i class="fa fa-fw fa-edit"></i> Change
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

    {{-- Edit Modal --}}
    <div class="modal fade" id="exampleModal" aria-hidden="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Setting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{URL::Current()}}" method="post" enctype="multipart/form-data" class="form2">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="mb-2">Category</label>
                                    <input type="text" class="form-control" id="input1" name="id" hidden>
                                    <input type="text" class="form-control" id="name1" name="name1" value="3" hidden1>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="mb-2">Value</label>

                                    {{-- Text input --}}
                                    <input type="text" class="form-control valueInput" id="value1" name="value1">

                                    {{-- Dropdown for smsSettings --}}
                                    <select class="form-control valueSelect d-none" id="valueSelect1" name="value11">
                                        <option value="On">On</option>
                                        <option value="Off">Off</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn_load" name="update_btn">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
    $('#exampleModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget)
        var id = button.data('id')
        var fe = button.data('featured')
        var st1 = button.data('status')

        var modal = $(this)
        modal.find('.modal-title').text('Change Name And Value')
        modal.find('#input1').val(id)
        modal.find('#name1').val(st1)

        if (st1 === "smsSettings") {
            // Show dropdown
            modal.find('.valueInput').addClass('d-none')
            modal.find('.valueSelect').removeClass('d-none').val(fe)
        } else {
            // Show input
            modal.find('.valueSelect').addClass('d-none')
            modal.find('.valueInput').removeClass('d-none').val(fe)
        }
    })
</script>
@endsection
