@extends('super_admin_layout.main')

@section('template_title')
    Portfolio Management
@endsection
@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-7 col-auto">
                <h3 class="page-title">{{$type}} </h3>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">{{$type}} </li>
                </ul>
            </div>
            <div class="col-sm-5 col">
                <a href="{{ url('/admin/portfolio-management') }}" class="btn btn-primary float-end mt-2 add_btn">Add New + </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="datatable table table-hover table-center mb-0">
                            <h2 class="mb-4">Works List</h2>

                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Category</th>
                                        <th>Title</th>
                                        <th>Main Image</th>
                                        <th>Website</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($works as $k => $work)
                                        <tr id="row-{{ $work->id }}">
                                            <td>{{ ++$k }}</td>
                                            <td>{{ $work->category_name }}</td>
                                            <td>{{ $work->title }}</td>
                                            <td>
                                                @if ($work->main_image)
                                                    <img src="{{ asset($work->main_image) }}" width="70" height="50"
                                                        style="object-fit:cover;">
                                                @else
                                                    No Image
                                                @endif
                                            </td>
                                            <td>
                                                @if ($work->visit_website)
                                                    <a href="{{ $work->visit_website }}"
                                                        target="_blank">{{ $work->visit_website }}</a>
                                                @endif
                                            </td>
                                            <td>
                                                <button
                                                    class="btn btn-sm toggle-status {{ $work->status ? 'btn-success' : 'btn-secondary' }}"
                                                    data-id="{{ $work->id }}">
                                                    {{ $work->status ? 'Yes' : 'No' }}
                                                </button>
                                            </td>
                                            <td>
                                                <a href="{{ route('works.edit', $work->id) }}"
                                                    class="btn btn-sm btn-primary">Edit</a>
                                                <button class="btn btn-sm btn-danger delete-work"
                                                    data-id="{{ $work->id }}">Delete</button>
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
@section('script')
    <script>
        $(document).on("click", ".delete-work", function() {
            let id = $(this).data("id");
            if (confirm("Are you sure you want to delete this work?")) {
                $.ajax({
                    url: "{{ url('/works/') }}/" + id,
                    type: "DELETE",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        if (res.success) {
                            $("#row-" + id).remove();
                        } else {
                            alert(res.message);
                        }
                    }
                });
            }
        });

        $(document).on("click", ".toggle-status", function() {
            let id = $(this).data("id");
            let btn = $(this);
            $.ajax({
                url: "/works/status/" + id,
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    if (res.success) {
                        if (res.status == 1) {
                            btn.removeClass("btn-secondary").addClass("btn-success").text("Yes");
                        } else {
                            btn.removeClass("btn-success").addClass("btn-secondary").text("No");
                        }
                    }
                }
            });
        });
    </script>
@endsection
