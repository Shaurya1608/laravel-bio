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
                    <form id="workForm">
                        @csrf
                        <div class="row">
                            <div class="mb-3 col-6">
                                <label class="mb-2">Category <span class="text-danger">*</span></label>
                                <select class="form-select1 form-control" name="category_id" id="category_id">
                                    @php
                                        $category = DB::table('service_category')->where('status', 1)->get();
                                    @endphp
                                    <option value="">Select Category</option>
                                    @foreach ($category as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach


                                </select>
                            </div>

                            <!-- Title -->
                            <div class="mb-3 col-6">
                                <label for="title" class="form-label">Main Title</label>
                                <input type="text" class="form-control" id="title" placeholder="Enter work title"
                                    oninput="generateURL()" name="title">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="url" class="form-label">URL</label>
                                <input type="text" class="form-control" id="url" name="url"
                                    placeholder="Auto-generated from title" oninput="urlModified()">
                                <div class="form-text">You can leave blank for automatic generation or edit manually.</div>
                            </div>

                            <!-- Main Image -->
                            <div class="mb-3 col-6">
                                <label for="mainImage" class="form-label">Main Image</label>
                                <input class="form-control" type="file" id="mainImage" accept="image/*" name="main_image"
                                    onchange="previewSingleImage(this, 'mainImagePreview')">
                                <div id="mainImagePreview" class="d-flex flex-wrap mt-2"></div>
                            </div>

                            <!-- URL -->


                            <!-- Description -->
                            <div class="mb-3">
                                <label class="mb-2">Descriptions <span class="text-danger">*</span></label>
                                <textarea id="m_desc" class="form-control service-desc ckeditor" name="m_desc" placeholder=" Descriptions">{{ old('m_desc') ?? '' }}</textarea>
                            </div>

                            <!-- Additional Images -->
                            <div class="mb-3">
                                <label for="photos" class="form-label">Additional Photos (Max 10)</label>
                                <input class="form-control" type="file" id="photos" name="photos[]" accept="image/*"
                                    multiple onchange="previewMultipleImages(this, 'photosPreview')">
                                <div id="photosPreview" class="d-flex flex-wrap mt-2"></div>
                            </div>

                            <!-- Videos -->
                            <div class="mb-3 col-6">
                                <label for="videos" class="form-label">Videos (YouTube URLs)</label>
                                <input id="videos" class="form-control" placeholder="One URL per line" name="videos" />
                            </div>

                            <!-- Visit website -->
                            <div class="mb-3 col-6">
                                <label for="visitWebsite" class="form-label">Visit Website</label>
                                <input type="url" class="form-control" id="visitWebsite" name="visit_website"
                                    placeholder="https://shammtech.in">
                            </div>
                        </div>
                        <!-- Status -->
                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status" name="status" checked>
                            <label class="form-check-label" for="status">Show in public this information</label>
                        </div>

                        <div class="row">


                            <h5 class="mt-4">Meta Information</h5>
                            <div class="mb-3 col-6">
                                <label for="metaTitle" class="form-label">Meta Title</label>
                                <input type="text" class="form-control" id="metaTitle" name="meta_title">
                            </div>
                            <div class="mb-3 col-6">
                                <label for="metaKeywords" class="form-label">Meta Keywords</label>
                                <input type="text" class="form-control" id="metaKeywords" name="meta_keywords"
                                    placeholder="Comma separated keywords">
                            </div>
                            <div class="mb-3">
                                <label for="metaDescription" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="metaDescription" rows="2" name="meta_description"></textarea>
                            </div>

                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                    <div id="result" class="mt-4"></div>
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
        $("#workForm").on("submit", function(e) {
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('works.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.success) {
                        $("#result").html('<div class="alert alert-success">' + res.message + '</div>');
                        $("#workForm")[0].reset();
                    } else {
                        $("#result").html('<div class="alert alert-danger">Something went wrong!</div>');
                    }
                },
                error: function(xhr,status) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;

                        $.each(errors, function(field, messages) {
                            let input = $('#' + field);
                            // alert(field)

                            // Add red border
                            input.addClass('is-invalid').focus();

                            // Add error message below the input
                            input.after('<div class="invalid-feedback">' + messages[0] +
                                '</div>');
                        });
                    }
                    //$("#result").html('<div class="alert alert-danger">' + xhr.responseText + '</div>');
                }
            });
        });
    </script>
@endsection
