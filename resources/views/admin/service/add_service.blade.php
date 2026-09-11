@extends('super_admin_layout.main')

@section('template_title')
 Services management
@endsection
@section('content')
@push('css_scr_link')
    <style>
        .custom-edit-service .upload-wrap li .upload-images {
    width: 190px;
    position: relative;
}
    </style>
@endpush
<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">{{$type??'Add Service'}}</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/admin/dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item active">{{$type??'Add Service'}}</li>
            </ul>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header text-end">
                <a class="btn btn-primary"  href="{{url('/admin/service-list')}}"> Service List</a>
            </div>
            <div class="card-body custom-edit-service">

               @if (isset($type))
                    <form action="{{URL::Current()}}" method="POST" class="form1" enctype="multipart/form-data">
                        @csrf
                        <div class="service-fields mb-3">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="mb-2">Service Name<span
                                                class="text-danger">*</span></label>
                                                <input type="text" class="form-control" placeholder="Service Name" name="m_name" id="m_name" value="{{ old('m_name')??ucwords($our_services->name) }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="mb-2">Category <span class="text-danger">*</span></label>
                                        <select class="form-select1 form-control" name="category_id" >
                                            @php
                                                $category = DB::table('service_category')->where('status',1)->get();
                                            @endphp
                                            <option value="">Select Category</option>
                                            @foreach ($category as $c)
                                                @if ($our_services->cat_id==$c->id)
                                                <option value="{{$c->id}}" selected>{{$c->name}}</option>
                                                @else
                                                <option value="{{$c->id}}">{{$c->name}}</option>
                                                @endif
                                                
                                            @endforeach
                                            
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="service-fields mb-3">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="mb-2">Descriptions <span
                                                class="text-danger">*</span></label>
                                        <textarea id="m_desc" class="form-control service-desc ckeditor"
                                            name="m_desc" placeholder=" Descriptions">{{ old('m_desc')??$our_services->descr}}</textarea>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="service-fields mb-3">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="service-upload">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Upload Service Images *</span>
                                        
                                        <input type="file" name="m_img" id="m_img" class="form-control" accept="image/jpeg, image/png, image/gif">
                                    </div>
                                    
                                </div>
                                <div class="col-lg-6">
                                    
                                    <div id="uploadPreview">
                                        <ul class="upload-wrap">
                                            <li>
                                                <div class=" upload-images">
                                                    @if ($our_services->img!='')
                                                    <img src="{{url('/')}}/{{$our_services->img}}" alt="m_img" id="blah">
                                                    @else
                                                    <img src="{{url('/')}}/admin_assets/blank.jpg" alt="m_img" id="blah">
                                                    @endif
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="submit-section">
                            <button class="btn btn-primary submit-btn btnload" type="submit" name="form_submit"
                                value="submit">Submit</button>
                        </div>
                    </form>
               @else
                    <form action="{{URL::Current()}}" method="POST" class="form1" enctype="multipart/form-data">
                        @csrf
                        <div class="service-fields mb-3">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="mb-2">Service Name
                                            <span  class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" placeholder="Service Name" name="m_name" id="m_name" value="{{ old('m_name') }}">
                                        
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-3">
                                        <label class="mb-2">Category <span class="text-danger">*</span></label>
                                        <select class="form-select1 form-control" name="category_id" >
                                            @php
                                                $category = DB::table('service_category')->where('status',1)->get();
                                            @endphp
                                            <option value="">Select Category</option>
                                            @foreach ($category as $c)
                                                <option value="{{$c->id}}">{{$c->name}}</option>
                                            @endforeach
                                            
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        <div class="service-fields mb-3">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3">
                                        <label class="mb-2">Descriptions <span
                                                class="text-danger">*</span></label>
                                        <textarea id="m_desc" class="form-control service-desc ckeditor"
                                            name="m_desc" placeholder=" Descriptions">{{ old('m_desc')??''}}</textarea>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                        <div class="service-fields mb-3">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="service-upload">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Upload Service Images *</span>
                                        
                                        <input type="file" name="m_img" id="m_img" class="form-control" accept="image/jpeg, image/png, image/gif">
                                    </div>
                                    
                                </div>
                                <div class="col-lg-6">
                                    
                                    <div id="uploadPreview">
                                        <ul class="upload-wrap">
                                            <li>
                                                <div class=" upload-images">
                                                    <img 
                                                        src="{{url('/')}}/admin_assets/blank.jpg" alt="m_img" id="blah">
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="submit-section">
                            <button class="btn btn-primary submit-btn btnload" type="submit" name="form_submit" value="submit">Submit</button>
                        </div>
                    </form>
               @endif

            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
{{-- <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script> --}}
<script type="text/javascript" src="{{url('/')}}/admin_assets/ckeditor/ckeditor.js"></script>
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
        //CKEDITOR.replace( 'm_desc' );
        // Ensure csrfToken is available in your JavaScript, you can inject it from Blade if using Laravel
        var csrfToken = '{{ csrf_token() }}';

        CKEDITOR.replace('m_desc', {
            filebrowserUploadUrl: "{{ url('/') }}/ckeditor-image-upload?p=12",  // Correct URL for the upload route
            filebrowserUploadMethod: 'form',  // Use form method
            //extraPlugins: 'easyimage',  // Optional: You can remove this if you don't want to use easyimage plugin

            // Event handling
            on: {
                fileUploadRequest: function(evt) {
                    var xhr = evt.data.fileLoader.xhr;
                    xhr.setRequestHeader('X-CSRFToken', csrfToken);  // Add CSRF token in headers
                },
                fileUploadResponse: function(evt) {
                    console.log(evt.data.fileLoader.xhr);
                //     var base64Image = evt.data.fileLoader.fileReader.result;  // Base64 string from fileReader
                // var base64ImageElement = '<img src="' + base64Image + '" alt="Image" />';  // Insert base64 image tag
                // evt.editor.insertHtml(base64ImageElement);  // Insert into CKEditor
                    var response = JSON.parse(evt.data.fileLoader.xhr.response);
                    
                    if (response.uploaded ) {
                        var imageUrl = response.url;  // Image URL returned from the server
                        
                        var imageElement = '<figure class="easyimage easyimage-full"><img src="' + imageUrl + '" alt="Image" /><figcaption></figcaption></figure>';  // Image HTML element
                        evt.editor.insertHtml(imageElement);  // Insert the image into the editor
                    } else {
                        alert('Upload failed: ' + response.error);  // Error handling
                    }
                }
            }
        });


        // $('.summernote').summernote(
        //     {
        //         placeholder: 'Input Paragraph',
        //         tabsize:20,
        //         height:250,
        //         toolbar: [
        //           ['style', ['style']],
        //           ['font', ['bold', 'underline', 'clear']],
        //           ['color', ['color']],
        //           ['para', ['ul', 'ol', 'paragraph']],
        //           ['table', ['table']],
        //           ['insert', ['link', 'picture', 'video']],
        //           ['fontsize', ['fontsize']],
        //           ['view', ['fullscreen', 'help']]
        //         ]
        //       });
        
    });

    $('.form1').submit(function(e) {

        btnload_out();
        var m_name=$('#m_name').val();
        if(m_name=='')
        {
            $('#m_name').focus();
            toastr.error("Please Enter Service Name !");
            return false;
        }
        e.preventDefault(); // Prevent the default form submission
       
            var formData = new FormData(this);
            formData.append('m_desc', CKEDITOR.instances.m_desc.getData()); // Append the CKEditor content

            $.ajax({
                url: '{{ URL::Current()}}', // Define the route
                type: 'POST',
                data: formData,
                contentType: false, // Don't set content type for form data
                processData: false, // Don't process the data
                headers: {
                'X-CSRF-TOKEN': "{{csrf_token()}}"// CSRF token from meta tag
            },
                success: function(response) {
                    alert('Form submitted successfully!');
                },
                error: function(xhr, status, error) {
                    alert('There was an error submitting the form.');
                    console.error(xhr.responseText);
                }
            });

    });
        
</script>
@if($errors)
    @foreach ($errors->all() as $error)
        <script>
            toastr.error("{{ $error }}");
        </script>
        
    @endforeach
@endif
@endsection