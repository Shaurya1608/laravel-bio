
@extends('super_admin_layout.main')

@section('template_title')
 Service  management
@endsection
@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-7 col-auto">
            <h3 class="page-title">Service </h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item active">Service </li>
            </ul>
        </div>
        <div class="col-sm-5 col">
            <a href="{{url('/admin/service-add')}}" 
                class="btn btn-primary float-end mt-2 add_btn">Add New + </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="datatable table table-hover table-center mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Created date</th>
                                <th>Created By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($our_services as $k=>$p )
                                <tr>
                                    <td>{{++$k}}</td>
                                    <td>
                                        <h2 class="table-avatar">
                                            
                                            @if($p->img!='')
                                                <a href="{{url('/')}}/{{$p->img}}" target="blank">
                                                    <span class="avatar avatar-sm me-2"><img class="avatar-img"
                                                        src="{{url('/')}}/{{$p->img}}"
                                                        alt="product image"></span>
                                                </a>
                                            
                                            @endif
                                            {{ucwords($p->name)}}
                                        </h2>
                                        
                                    </td>
                                    <td>
                                        @if ($p->status==1)
                                            Show
                                        @else
                                            Hide
                                        @endif
                                    </td>
                                    <td>{{date('d-M-Y h:i A',strtotime($p->created_at))}}</td>
                                    <td>Admin</td>
                                    <td>
                                        <div class="actions">
                                            <a class="btn btn-sm bg-success-light edit_btn" 
                                                href="{{url('/')}}/admin/service-edit/{{$p->id}}" data-id="{{$p->id}}" data-name="{{$p->name}}">
                                                <i class="fe fe-pencil"></i> Edit
                                            </a>
                                            <a data-bs-toggle="modal" href="#delete_modal"
                                                class="btn btn-sm bg-danger-light del_btn" data-id="{{$p->id}}">
                                                <i class="fe fe-trash"></i> Delete
                                            </a>
                                        </div>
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



<div class="modal fade" id="delete_modal" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-content p-2">
                    <h4 class="modal-title">Delete</h4>
                    <p class="mb-4">Are you sure want to delete?</p>
                    
                </div>
            </div>
            <div class="modal-footer">
                
                <form action="{{URL::Current()}}" method="post" enctype="multipart/form-data" class="form3">
                    @csrf
                    <input type="hidden" name="delid" class="delid" value="0" hidden>
                    <button type="submit" class="btn btn-success si_accept_confirm">Save </button>
                </form>
                <button type="button" class="btn btn-danger si_accept_cancel"
                    data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#blah').attr('src', e.target.result);

            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $(document).ready(function() {

        $("#m_img").change(function() {

            readURL(this);
        });
        // $('#Add_Specialities_details').modal('show');
    });
   
    
    
   
    $('.del_btn').click(function() {

                
        var cid=$(this).attr('data-id');
       
        $('.delid').val(cid);
        


    });
   
</script>
@if($errors->any())
   @if (old('btype'))
       <script>
           $(document).ready(function() {
               var btnname = "{{ old('btype') }}";               
               $("#" + btnname).modal('show');               
           });
       </script>
   @endif
@endif

@endsection