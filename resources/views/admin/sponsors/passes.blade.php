@extends('super_admin_layout.main')

@section('template_title')
    Pass Sponsorship
@endsection

@section('content')
    <style>
        .table-container {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #1b5e20 !important;
            color: white !important;
            border: none;
        }

        thead th {
            background-color: #1b5e20 !important;
            color: white !important;
            vertical-align: middle;
        }

        .sponsor-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 4px;
            border: 1px solid #eee;
        }

        .dt-buttons .btn {
            background-color: #1b5e20 !important;
            color: white !important;
            border: none;
            margin-right: 5px;
            margin-bottom: 15px;
        }

        .filter-bar {
            background: #f1f8e9;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 20px;
        }

        .filter-bar label {
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 4px;
        }

        .btn-filter { background-color: #1b5e20; color: white; border: none; }
        .btn-filter:hover { background-color: #2e7d32; color: white; }
        .btn-reset { background-color: #e53935; color: white; border: none; }
        .btn-reset:hover { background-color: #c62828; color: white; }

        .btn-del {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;
            background: #fff1f2; color: #e11d48; border: 1.5px solid #fecdd3;
            cursor: pointer; transition: all .15s; white-space: nowrap;
        }
        .btn-del:hover { background: #e11d48; color: #fff; border-color: #e11d48; }

        @keyframes fadeInRight {
            from { opacity:0; transform:translateX(12px); }
            to   { opacity:1; transform:translateX(0); }
        }
    </style>

    <div class="container-fluid">
        <div class="table-container">
            <h3 class="fw-bold mb-4" style="color: #1b5e20;">Delegate List (Regular/Standard/Premium)</h3>

            {{-- ===================== FILTER BAR ===================== --}}
            <form method="GET" action="{{ request()->url() }}" id="filterForm">
                <div class="filter-bar">
                    <div class="row g-3 align-items-end">

                        <div class="col-md-2">
                            <label>Quick Filter</label>
                            <select name="filter_type" id="filterType" class="form-control">
                                <option value="today"      {{ ($filterType ?? 'today') == 'today'      ? 'selected' : '' }}>Today</option>
                                <option value="yesterday"  {{ ($filterType ?? '') == 'yesterday'  ? 'selected' : '' }}>Yesterday</option>
                                <option value="this_week"  {{ ($filterType ?? '') == 'this_week'  ? 'selected' : '' }}>This Week</option>
                                <option value="this_month" {{ ($filterType ?? '') == 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="this_year"  {{ ($filterType ?? '') == 'this_year'  ? 'selected' : '' }}>This Year</option>
                                <option value="custom"     {{ ($filterType ?? '') == 'custom'     ? 'selected' : '' }}>Custom Range</option>
                                <option value="all"        {{ ($filterType ?? '') == 'all'        ? 'selected' : '' }}>All Records</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Payment Status</label>
                            <select name="payment_filter" class="form-control">
                                <option value="all"    {{ ($paymentFilter ?? 'all') == 'all'    ? 'selected' : '' }}>All</option>
                                <option value="paid"   {{ ($paymentFilter ?? '') == 'paid'   ? 'selected' : '' }}>Paid</option>
                                <option value="unpaid" {{ ($paymentFilter ?? '') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            </select>
                        </div>

                        <div class="col-md-2" id="startDateDiv" style="{{ ($filterType ?? '') == 'custom' ? '' : 'display:none;' }}">
                            <label>Start Date</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ $startDate ?? '' }}" max="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-2" id="endDateDiv" style="{{ ($filterType ?? '') == 'custom' ? '' : 'display:none;' }}">
                            <label>End Date</label>
                            <input type="date" name="end_date" class="form-control"
                                value="{{ $endDate ?? '' }}" max="{{ date('Y-m-d') }}">
                        </div>

                        <div class="col-md-3">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-filter px-4">
                                    <i class="fa fa-search"></i> Apply
                                </button>
                                <a href="{{ request()->url() }}" class="btn btn-reset px-4">
                                    <i class="fa fa-rotate-left"></i> Reset
                                </a>
                            </div>
                        </div>

                    </div>

                    <div class="mt-2">
                        <small class="text-muted">
                            Showing:
                            <span class="badge bg-success fs-6">
                                @switch($filterType ?? 'today')
                                    @case('today')      Today @break
                                    @case('yesterday')  Yesterday @break
                                    @case('this_week')  This Week @break
                                    @case('this_month') This Month @break
                                    @case('this_year')  This Year @break
                                    @case('custom')     {{ $startDate ?? '?' }} to {{ $endDate ?? '?' }} @break
                                    @case('all')        All Records @break
                                    @default            Today
                                @endswitch
                            </span>
                            @if(($paymentFilter ?? 'all') != 'all')
                                <span class="badge {{ $paymentFilter == 'paid' ? 'bg-success' : 'bg-danger' }} fs-6">
                                    {{ ucfirst($paymentFilter) }}
                                </span>
                            @endif
                            &nbsp;|&nbsp; Total Records: <strong>{{ count($passes) }}</strong>
                        </small>
                    </div>

                </div>
            </form>
            {{-- ===================== END FILTER BAR ===================== --}}

            <div class="table-responsive">
                <table id="passTable" class="table table-striped table-bordered w-100">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Company & GST</th>
                            <th>Address & Location</th>
                            <th>Contact Detail</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($passes as $i => $sponsor)
                            <tr id="row-{{ $sponsor->id }}">
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>
                                    <strong>{{ $sponsor->company_name }}</strong><br>
                                    <small class="text-success">GST: {{ $sponsor->gst_id ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    <div class="small">{{ $sponsor->address }}</div>
                                    <div class="small fw-bold">City: {{ $sponsor->city }}<br>State: {{ $sponsor->state }}</div>
                                </td>
                                <td>
                                    <div class="small"><i class="fa fa-user"></i> {{ $sponsor->contact_person }}</div>
                                    <div class="small"><i class="fa fa-envelope"></i> {{ $sponsor->email }}</div>
                                    <div class="small"><i class="fa fa-phone"></i> {{ $sponsor->phone }}</div>
                                </td>
                                <td><span class="badge bg-success">{{ $sponsor->category }}</span></td>
                                <td data-order="{{ strtotime($sponsor->created_at) }}">
                                    {{ date('d M, Y h:i A', strtotime($sponsor->created_at)) }}
                                </td>
                                <td class="text-center">
                                    @if ($sponsor->payment_status == 'paid')
                                        <span class="text-success fw-bold">
                                            <i class="fa fa-indian-rupee-sign"></i> {{ number_format($sponsor->total_amount, 2) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($sponsor->payment_status == 'paid')
                                        <span class="text-success fw-bold"><i class="fa fa-check-circle"></i> Paid</span>
                                    @else
                                        <span class="text-danger fw-bold"><i class="fa fa-times-circle"></i> Unpaid</span>
                                    @endif
                                </td>
                                <td class="text-center" style="white-space:nowrap;">
                                    @if($sponsor->payment_status != 'paid')
                                        <button type="button" class="btn-del copy-link-btn"
                                            style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; margin-bottom:4px;"
                                            data-url="{{ url('/delegate-access') }}?id={{ $sponsor->id }}&pn=2">
                                            <i class="fa fa-copy"></i> Copy Link
                                        </button>
                                        <br>
                                    @endif
                                    <button type="button" class="btn-del delete-btn"
                                        data-id="{{ $sponsor->id }}"
                                        data-name="{{ $sponsor->company_name }}">
                                        <i class="fa fa-trash-alt"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- ── Delete Confirmation Modal ── --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border:none; border-radius:14px; overflow:hidden; box-shadow:0 20px 50px rgba(0,0,0,.2);">
                <div class="modal-header" style="background:linear-gradient(135deg,#ef233c,#9b1b2a); color:#fff; border:none; padding:16px 20px;">
                    <h5 class="modal-title" style="font-size:15px; font-weight:700; margin:0;">
                        <i class="fa fa-exclamation-triangle me-2"></i> Delete Record
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:invert(1) grayscale(1); opacity:.7;"></button>
                </div>
                <div class="modal-body" style="padding:20px; font-size:14px; color:#475569;">
                    Are you sure you want to permanently delete
                    <strong id="deleteCompanyName" style="color:#1e293b;"></strong>?
                    <div class="mt-2" style="font-size:12px; color:#94a3b8;">This action cannot be undone.</div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e2e8f0; background:#f8fafc; padding:12px 20px;">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="fa fa-times"></i> Cancel
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" id="confirmDeleteBtn">
                        <i class="fa fa-trash-alt"></i> Yes, Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scr')
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

    <script>
        $(document).ready(function () {

            var DT = $('#passTable').DataTable({
                "dom": 'Bfrtip',
                "buttons": [
                    { extend: 'excelHtml5', className: 'btn', text: '<i class="fa fa-file-excel"></i> Excel' },
                    { extend: 'pdfHtml5',   className: 'btn', text: '<i class="fa fa-file-pdf"></i> PDF'   }
                ],
                "columnDefs": [
                    { orderable: false, searchable: false, targets: [8] }
                ]
            });

            // Show/hide custom date inputs
            $('#filterType').on('change', function () {
                if ($(this).val() === 'custom') {
                    $('#startDateDiv, #endDateDiv').show();
                } else {
                    $('#startDateDiv, #endDateDiv').hide();
                }
            });

            // ── Copy payment link ────────────────────────────────
            $(document).on('click', '.copy-link-btn', function () {
                var url = $(this).data('url');
                navigator.clipboard.writeText(url).then(function () {
                    showToast('success', 'Payment link copied to clipboard!');
                }).catch(function () {
                    // Fallback for older browsers
                    var $tmp = $('<input>').val(url).appendTo('body').select();
                    document.execCommand('copy');
                    $tmp.remove();
                    showToast('success', 'Payment link copied!');
                });
            });

            // ── Open delete modal ────────────────────────────────
            var deleteModal  = new bootstrap.Modal(document.getElementById('deleteModal'));
            var pendingDelId = null;

            $(document).on('click', '.delete-btn', function () {
                pendingDelId = $(this).data('id');
                $('#deleteCompanyName').text($(this).data('name'));
                deleteModal.show();
            });

            // ── Confirm delete ──────────────────────────────────
            $('#confirmDeleteBtn').on('click', function () {
                if (!pendingDelId) return;
            
                var $btn = $(this)
                    .html('<i class="fa fa-spinner fa-spin"></i> Deleting…')
                    .prop('disabled', true);
            
                // ✅ Capture current page before deletion
                var currentPage = DT.page();
            
                $.ajax({
                    url:  '{{ url("/admin/pass-sponsorship/delete") }}',
                    type: 'POST',
                    data: { id: pendingDelId, _token: '{{ csrf_token() }}' },
                    success: function (res) {
                        if (res.success) {
                            DT.row($('#row-' + pendingDelId)).remove().draw(false); // ✅ false = stay on current page
                            deleteModal.hide();
                            showToast('success', res.message || 'Record deleted successfully.');
                        } else {
                            deleteModal.hide();
                            showToast('error', res.message || 'Could not delete record.');
                        }
                    },
                    error: function () {
                        deleteModal.hide();
                        showToast('error', 'Server error. Please try again.');
                    },
                    complete: function () {
                        $btn.html('<i class="fa fa-trash-alt"></i> Yes, Delete').prop('disabled', false);
                        pendingDelId = null;
                    }
                });
            });

            // ── Toast ────────────────────────────────────────────
            function showToast(type, msg) {
                var bg   = type === 'success' ? '#1b5e20' : '#c62828';
                var icon = type === 'success' ? 'check-circle' : 'times-circle';
                var $t = $(`
                    <div style="position:fixed;top:20px;right:20px;z-index:99999;
                        min-width:280px;background:${bg};color:#fff;border-radius:10px;
                        padding:13px 16px;display:flex;align-items:center;gap:10px;
                        box-shadow:0 10px 28px rgba(0,0,0,.2);font-size:13px;font-weight:500;
                        animation:fadeInRight .22s ease;">
                        <i class="fa fa-${icon}" style="font-size:16px;"></i>
                        <span>${msg}</span>
                        <button onclick="$(this).closest('div').remove()"
                            style="margin-left:auto;background:none;border:none;color:rgba(255,255,255,.6);font-size:18px;cursor:pointer;line-height:1;">&times;</button>
                    </div>
                `);
                $('body').append($t);
                setTimeout(function () { $t.fadeOut(300, function () { $t.remove(); }); }, 3500);
            }

        });
    </script>
@endpush