@extends('super_admin_layout.main')

@section('template_title')
    Admin Coupon Management
@endsection

@section('content')
    @push('css_scr_link')
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
        <style>
            .table-responsive {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .form-switch .form-check-input {
                cursor: pointer;
            }
        </style>
    @endpush

    @php
        $items = [
            'Regular Pass' => 1600,
            'Standard Pass' => 4000,
            'Premium Pass' => 6400,
            'Exhibition' => 16000,
            'Trading Table' => 75000,
            'Meeting Room' => 100000,
        ];
    @endphp

    <div class="container-fluid bg-white p-4 border rounded shadow-sm">
        <h4 class="mb-4">Coupon Generator</h4>

        <div class="row g-3 mb-4 align-items-end p-3 border rounded bg-light">
            <div class="col-md-2 col-6"><label class="small fw-bold">Code</label><input type="text" id="code"
                    class="form-control text-uppercase"></div>
            <div class="col-md-1 col-6"><label class="small fw-bold">Qty</label><input type="number" id="qty"
                    class="form-control" value="1" min="1"></div>
            <div class="col-md-2 col-6"><label class="small fw-bold">Category</label><select id="cat"
                    class="form-control">
                    @foreach ($items as $n => $p)
                        <option>{{ $n }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-2 col-6"><label class="small fw-bold">Expiry</label><input type="date" id="expiry"
                    class="form-control" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d') }}"></div>
            <div class="col-md-2 col-6"><label class="small fw-bold">Is Free?</label><select id="is_free"
                    class="form-control">
                    <option value="no">No</option>
                    <option value="yes">Yes</option>
                </select></div>
            <div class="col-md-1 col-6"><label class="small fw-bold">Disc%</label><input type="number" id="discount"
                    class="form-control" value="0"></div>

            <div class="col-md-2 col-6"><button id="btnSave" class="btn btn-dark w-100">Save Coupon</button></div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="couponTable" style="width: 100%;">
                <thead>
                    <tr>
                        <th>Sr No</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Expiry</th>
                        <th>Type</th>
                        <th>Discount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $index => $c)
                        <tr id="row_{{ $c->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $c->coupon_code }}</td>
                            <td>{{ $c->category }}</td>
                            <td>{{ $c->expiry_date }}</td>
                            <td>{{ strtoupper($c->is_free == 'yes' ? 'FREE' : 'PAID') }}</td>
                            <td>{{ $c->is_free == 'no' ? $c->discount_value . ' %' : '' }}</td>

                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input statusToggle" type="checkbox"
                                        data-id="{{ $c->id }}" {{ $c->status == 'active' ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $c->id }}"
                                    data-code="{{ $c->coupon_code }}">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scr')
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function() {
                $('#couponTable').DataTable({
                    dom: 'Bfrtip',
                    buttons: ['excel', 'pdf'],
                    lengthMenu: [
                        [10, 25, 100, 500],
                        [10, 25, 100, 500]
                    ]
                });

                $('#is_free').on('change', function() {
                    if ($(this).val() == 'yes') {
                        $('#discount').val(0).prop('disabled', true);
                    } else {
                        $('#discount').prop('disabled', false);
                    }
                });

                $('#btnSave').on('click', function() {
                    if ($('#code').val() == '') {
                        Swal.fire('Error', 'Enter Code', 'error');
                        return;
                    }
                    $.post("{{ route('admin.coupons.store') }}", {
                        _token: "{{ csrf_token() }}",
                        code: $('#code').val(),
                        qty: $('#qty').val(),
                        cat: $('#cat').val(),
                        exp: $('#expiry').val(),
                        discount: $('#discount').val(),
                        is_free: $('#is_free').val()
                    }, function(res) {
                        Swal.fire('Saved!', 'Coupons Added', 'success');
                        location.reload();
                    });
                });

                // Delete Logic (No typing needed)
                $(document).on('click', '.deleteBtn', function() {
                    let id = $(this).data('id');
                    let code = $(this).data('code');
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You are about to delete the coupon: " + code,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((res) => {
                        if (res.isConfirmed) {
                            $.post("{{ route('admin.coupons.delete') }}", {
                                id: id,
                                _token: "{{ csrf_token() }}"
                            }, () => {
                                $('#row_' + id).remove();
                                Swal.fire('Deleted!', 'Coupon has been removed.', 'success');
                            });
                        }
                    });
                });

                $(document).on('change', '.statusToggle', function() {
                    let checkbox = $(this);
                    $.post("{{ route('admin.coupons.toggle') }}", {
                        id: checkbox.data('id'),
                        status: checkbox.is(':checked') ? 'active' : 'inactive',
                        _token: "{{ csrf_token() }}"
                    }).done(function() {
                        Swal.fire({

                            icon: 'success',
                            title: 'Status Updated',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }).fail(function() {
                        checkbox.prop('checked', !checkbox.is(':checked'));
                        Swal.fire('Error', 'Update failed', 'error');
                    });
                });
            });
        </script>
    @endpush
@endsection
