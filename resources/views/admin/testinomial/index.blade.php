
@extends('super_admin_layout.main')

@section('template_title')
 Testinomial management
@endsection
@section('content')
<div class="page-header">
    <div class="row">
        <div class="col-sm-7 col-auto">
            <h3 class="page-title">Testinomial</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item active">Testinomial</li>
            </ul>
        </div>
        <div class="col-sm-5 col">
            <a href="#Add_Specialities_details" data-bs-toggle="modal"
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
                            @foreach ($testinomials as $k=>$p )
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
                                            <a class="btn btn-sm bg-success-light edit_btn" data-bs-toggle="modal"
                                                href="#edit_specialities_details" data-id="{{$p->id}}" data-name="{{$p->name}}">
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

<div class="modal fade" id="Add_Specialities_details" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Testinomial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('testinomial-list.store')}}" method="POST" enctype="multipart/form-data" class="form1">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Testinomial </label>
                                <input type="text" name="cname" class="form-control cname" placeholder="Enter Testinomial Name" value="{{old('cname')}}">
                                <span class="text-danger cname_mess">
                                    @error('cname')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Designation </label>
                                <input type="text" name="degi" class="form-control degi" placeholder="Enter Designation " value="{{old('degi')}}">
                                <span class="text-danger degi_mess">
                                    @error('degi')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Address </label>
                                <input type="text" name="address" class="form-control address" placeholder="Enter Address " value="{{old('address')}}">
                                <span class="text-danger address_mess">
                                    @error('address')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Description </label>
                                <textarea name="des" class="form-control des" placeholder="Enter Description" style="min-height: 100px;">{{old('des')}}</textarea>
                                <span class="text-danger des_mess">
                                    @error('des')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-md-8 mt-2">
                            <label for="name">Upload Testinomial Image</label>
                            <input type="file" name="m_img" id="m_img" class="form-control" >
                            <span class="text-danger des_mess">
                                @error('m_img')
                                    <span>{{ $message }}</span>
                                @enderror
                            </span>
                        </div>
                        <div class="col-md-4 mt-2 mb-2">
                            <label for="name">Image</label><br>
                            <img src="{{url('/')}}/admin_assets/blank.jpg" alt="m_img" id="blah" style="width: 100%;
                            border: 1px solid;
                            border-radius: 5px;">
                        </div>
                        <input type="hidden" name="btype" value="Add_Specialities_details">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btnload" name="add" >Save</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="edit_specialities_details" aria-hidden="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Testinomial</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{url('admin/testinomial-list')}}/update/0" method="POST" enctype="multipart/form-data" class="form2">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Testinomial</label>
                                <input type="hidden" class="id_edit" name="upid">
                                <input type="text" class="form-control cname_edit" name="cname" value="" placeholder="Eneter Testinomial Name">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Designation </label>
                                <input type="text" name="degi" class="form-control up_degi" placeholder="Enter Designation " value="{{old('degi')}}">
                                <span class="text-danger up_degi_mess">
                                    @error('degi')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Address </label>
                                <input type="text" name="address" class="form-control up_address" placeholder="Enter Address " value="{{old('address')}}">
                                <span class="text-danger up_address_mess">
                                    @error('address')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Description </label>
                                <textarea name="des" class="form-control up_des" placeholder="Enter Description" style="min-height: 100px;">{{old('des')}}</textarea>
                                <span class="text-danger up_des_mess">
                                    @error('des')
                                        <span>This Field is required !</span>
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <div class="col-md-8 mt-2">
                            <label for="name">Upload Testinomial Image</label>
                            <input type="file" name="m_img" id="up_m_img" class="form-control" >
                            <span class="text-danger up_m_img">
                                @error('m_img')
                                    <span>{{ $message }}</span>
                                @enderror
                            </span>
                        </div>
                        <div class="col-md-4 mt-2 mb-2">
                            <label for="name">Image</label><br>
                            <img src="{{url('/')}}/admin_assets/blank.jpg" alt="m_img" id="up_blah" style="width: 100%;
                            border: 1px solid;
                            border-radius: 5px;">
                        </div>
                        <input type="hidden" name="btype" value="edit_specialities_details">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="mb-2">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1">Show</option>
                                    <option value="0">Hide</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100  btnload" name="update_btn">Update</button>
                </form>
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
   
    $('.form2').submit(function() {

        btnload_out();
        var cname=$('.cname_edit').val();
        if(cname=='')
        {
            toastr.error("Please Enter Testinomial Name !");
            
            return false;
        }
        

    });
    $('.form1').submit(function() {

        btnload_out();
        var cname=$('.cname').val();
        if(cname=='')
        {
            $('.cname_mess').html('Please Enter Testinomial Name ! ');
            return false;
        }


    });
    
    $('.edit_btn').click(function() {

        
        var cid=$(this).attr('data-id');
        var cname=$(this).attr('data-name');
        $('.id_edit').val(cid);
        $('.cname_edit').val(cname);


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