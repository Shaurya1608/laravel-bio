@extends('super_admin_layout.main')

@section('template_title')
    Portfolio Management
@endsection

@section('content')
    @push('css_scr_link')
        <style>
            .preview-img-wrapper {
                position: relative;
                display: inline-block;
                margin: 5px;
            }

            .preview-img {
                width: 100px;
                height: 100px;
                object-fit: cover;
                border: 1px solid #ddd;
                border-radius: 5px;
            }

            .remove-btn {
                position: absolute;
                top: -8px;
                right: -8px;
                background: red;
                color: white;
                border: none;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                cursor: pointer;
                font-size: 14px;
                line-height: 18px;
                padding: 0;
            }
        </style>
    @endpush
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 class="page-title">{{ $type ?? 'Add Service' }}</h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">{{ $type ?? 'Add Service' }}</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-end">
                    <a class="btn btn-primary" href="{{ url('/admin/portfolio-management-list') }}"> Portfolio List</a>
                </div>
                <div class="card-body custom-edit-service ">
                    <h3>Edit Work</h3>
                    <form id="editWorkForm" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Category</label>

                                <select class="form-select1 form-control" name="category_id" id="category_id">
                                    @php
                                        $category = DB::table('service_category')->where('status', 1)->get();
                                    @endphp
                                    <option value="">Select Category</option>
                                    @foreach ($category as $c)
                                        <option value="{{ $c->id }}" {{$work->category==$c->id ? 'selected' : 'dd'}}>{{ $c->name }}</option>
                                    @endforeach


                                </select>
                            </div>

                            <!-- Title -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" value="{{ $work->title }}" id="title" oninput="generateURL()">
                            </div>

                            <!-- URL -->
                            <div class="mb-3 col-md-6">
                                <label class="form-label">URL</label>
                                <input type="text" name="url" class="form-control" value="{{ $work->url }}" id="url"  oninput="urlModified()">
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Main Image</label>
                                <input type="file" name="main_image" class="form-control">
                                @if ($work->main_image)
                                    <img src="{{ asset($work->main_image) }}" width="120" class="mt-2">
                                @endif
                            </div>
                            <div class="mb-3">
                                <label class="mb-2">Descriptions <span class="text-danger">*</span></label>
                                <textarea id="m_desc" class="form-control service-desc ckeditor" name="m_desc" placeholder=" Descriptions">{{ $work->description }}</textarea>
                            </div>
                            <!-- Main Image -->



                            <div class="mb-3">
                                <label class="form-label">Existing Additional Images</label><br>
                                <div id="image-list">
                                    @foreach ($images as $img)
                                        <div class="d-inline-block position-relative me-2 mb-2" style="width:120px;">
                                            <img src="{{ asset($img->image_path) }}" class="img-thumbnail"
                                                style="width:120px; height:90px; object-fit:cover;">
                                            <button type="button"
                                                class="btn btn-sm btn-danger position-absolute top-0 end-0 delete-image"
                                                data-id="{{ $img->id }}" style="border-radius:50%;">×</button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>


                            <!-- Add New Images -->
                            <div class="mb-3">
                                <label class="form-label">Add More Photos (Max 10)</label>
                                <input type="file" name="photos[]" class="form-control" multiple>
                            </div>

                            <!-- Videos -->
                            <div class="mb-3">
                                <label class="form-label">YouTube URLs</label>
                                <textarea name="videos" class="form-control" rows="2">{{ implode("\n", $videos) }}</textarea>
                            </div>

                            <!-- Visit Website -->
                            <div class="mb-3">
                                <label class="form-label">Visit Website</label>
                                <input type="url" name="visit_website" class="form-control"
                                    value="{{ $work->visit_website }}">
                            </div>
                        </div>
                        <!-- Status -->
                        <div class="form-check form-switch mb-3 COL-12">
                            <input type="checkbox" name="status" class="form-check-input"
                                {{ $work->status ? 'checked' : '' }}>
                            <label class="form-check-label">Show in public</label>
                        </div>

                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Meta Title</label>
                                <input type="text" name="meta_title" class="form-control"
                                    value="{{ $work->meta_title }}">
                            </div>
                            <div class="mb-3 col-md-6">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control"
                                    value="{{ $work->meta_keywords }}">
                            </div>
                            <div class="mb-3 col-12">
                                <label class="form-label">Meta Description</label>
                                <textarea name="meta_description" class="form-control">{{ $work->meta_description }}</textarea>
                            </div>

                        </div>
                        <button type="submit" class="btn btn-success">Update</button>
                    </form>
                    <div id="result" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="{{ url('/') }}/admin_assets/ckeditor/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('m_desc', {
            filebrowserUploadUrl: "{{ url('/') }}/ckeditor-image-upload?p=12", // Correct URL for the upload route
            filebrowserUploadMethod: 'form', // Use form method
            //extraPlugins: 'easyimage', // Optional: You can remove this if you don't want to use easyimage plugin

            // Event handling
            on: {
                fileUploadRequest: function(evt) {
                    var xhr = evt.data.fileLoader.xhr;
                    xhr.setRequestHeader('X-CSRFToken', csrfToken); // Add CSRF token in headers
                },
                fileUploadResponse: function(evt) {
                    console.log(evt.data.fileLoader.xhr);
                    // var base64Image = evt.data.fileLoader.fileReader.result; // Base64 string from fileReader
                    // var base64ImageElement = '<img src="' + base64Image + '" alt="Image" />'; // Insert base64 image tag
                    // evt.editor.insertHtml(base64ImageElement); // Insert into CKEditor
                    var response = JSON.parse(evt.data.fileLoader.xhr.response);

                    if (response.uploaded) {
                        var imageUrl = response.url; // Image URL returned from the server

                        var imageElement =
                            `<figure class="easyimage easyimage-full"><img src="${imageUrl}" alt="Image" /><figcaption> </figcaption> </figure>`; // Image HTML element
                        evt.editor.insertHtml(imageElement); // Insert the image into the editor
                    } else {
                        alert('Upload failed: ' + response.error); // Error handling
                    }
                }
            }
        });
    </script>
    <script>
        let additionalFiles = [];

        // Auto URL
        function generateURL() {
            const title = document.getElementById('title').value;
            const urlField = document.getElementById('url');
            if (!urlField.dataset.modified) {
                const slug = title.toLowerCase().replace(/\s+/g, '-').replace(/[^\w\-]+/g, '');
                urlField.value = slug;
            }
        }

        function urlModified() {
            document.getElementById('url').dataset.modified = true;
        }

        // Preview main image
        function previewSingleImage(input, previewContainerId) {
            const container = document.getElementById(previewContainerId);
            container.innerHTML = '';
            const file = input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.classList.add('preview-img-wrapper');
                const img = document.createElement('img');
                img.src = e.target.result;
                img.classList.add('preview-img');
                const btn = document.createElement('button');
                btn.innerHTML = '&times;';
                btn.classList.add('remove-btn');
                btn.type = 'button';
                btn.onclick = () => {
                    input.value = '';
                    wrapper.remove();
                };
                wrapper.appendChild(img);
                wrapper.appendChild(btn);
                container.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        }

        // Preview multiple images with remove
        function previewMultipleImages(input, previewContainerId) {
            const container = document.getElementById(previewContainerId);
            const files = Array.from(input.files);

            if (files.length + additionalFiles.length > 10) {
                alert('You can upload max 10 images');
                input.value = '';
                return;
            }

            files.forEach(file => {
                if (!file.type.startsWith('image/')) return;
                additionalFiles.push(file);
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
                    wrapper.classList.add('preview-img-wrapper');
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('preview-img');
                    const btn = document.createElement('button');
                    btn.innerHTML = '&times;';
                    btn.classList.add('remove-btn');
                    btn.type = 'button';
                    btn.onclick = () => {
                        const index = additionalFiles.indexOf(file);
                        if (index > -1) additionalFiles.splice(index, 1);
                        wrapper.remove();
                    };
                    wrapper.appendChild(img);
                    wrapper.appendChild(btn);
                    container.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
            input.value = '';
        }
    </script>
    <script>
        $("#editWorkForm").on("submit", function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('works.update', $work->id) }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        $("#result").html('<div class="alert alert-success">' + res.message + '</div>');
                    }
                },
                error: function(xhr) {
                    $("#result").html('<div class="alert alert-danger">' + xhr.responseText + '</div>');
                }
            });
        });
    </script>
@endsection
