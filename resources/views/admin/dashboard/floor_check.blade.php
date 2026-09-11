@extends('super_admin_layout.main')

@section('template_title')
    Floor Check
@endsection

@push('css_scr_link')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<style>
/* ── Stat Cards ── */
.fc-stat { border-radius:10px; padding:16px 18px; display:flex; align-items:center; gap:14px; color:#fff; box-shadow:0 3px 12px rgba(0,0,0,.1); }
.fc-stat .fs-ico { width:44px; height:44px; border-radius:9px; background:rgba(255,255,255,.2); display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
.fc-stat .fs-num { font-size:26px; font-weight:800; line-height:1; margin:0; }
.fc-stat .fs-lbl { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.5px; opacity:.8; margin:3px 0 0; }
.st-total    { background:linear-gradient(135deg,#4361ee,#3a0ca3); }
.st-avail    { background:linear-gradient(135deg,#06d6a0,#05956f); }
.st-reserved { background:linear-gradient(135deg,#f9a825,#e65100); }
.st-booked   { background:linear-gradient(135deg,#ef233c,#9b1b2a); }

.form-select { --bs-form-select-bg-img:none!important; }

/* ── Status badges ── */
.sbadge { display:inline-flex; align-items:center; gap:4px; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
.sbadge::before { content:''; width:5px; height:5px; border-radius:50%; flex-shrink:0; }
.sb-available { background:#ecfdf5; color:#065f46; border:1px solid #6ee7b7; }
.sb-available::before { background:#10b981; }
.sb-reserved  { background:#fffbeb; color:#92400e; border:1px solid #fcd34d; }
.sb-reserved::before  { background:#f59e0b; }
.sb-booked    { background:#fff1f2; color:#9f1239; border:1px solid #fca5a5; }
.sb-booked::before    { background:#f43f5e; }

/* ── Table ── */
.fc-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:visible; box-shadow:0 1px 4px rgba(0,0,0,.05); }
#stallsTable { border-collapse:collapse !important; width:100% !important; }
#stallsTable thead th { background:#1e293b; color:rgba(255,255,255,.7); font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.6px; padding:11px 14px; border:none !important; white-space:nowrap; }
#stallsTable thead th:first-child { padding-left:18px; border-radius:12px 0 0 0; }
#stallsTable thead th:last-child  { padding-right:18px; border-radius:0 12px 0 0; }
#stallsTable tbody tr { border-bottom:1px solid #f1f5f9 !important; }
#stallsTable tbody tr:hover { background:#f8faff !important; }
#stallsTable tbody td { padding:11px 14px; font-size:13px; color:#475569; border:none !important; vertical-align:middle; }
#stallsTable tbody td:first-child { padding-left:18px; }
#stallsTable tbody td:last-child  { padding-right:18px; }
.table-responsive { overflow:visible !important; }
#stallsTable_wrapper { overflow:visible !important; }

/* ── DT Controls ── */
#stallsTable_wrapper .dataTables_filter input { border:1.5px solid #e2e8f0; border-radius:7px; padding:5px 11px; font-size:13px; outline:none; margin-left:6px; }
#stallsTable_wrapper .dataTables_filter input:focus { border-color:#4361ee; }
#stallsTable_wrapper .dataTables_info { font-size:12px; color:#94a3b8; padding:8px 18px 0; }
#stallsTable_wrapper .dataTables_paginate { padding:8px 18px 14px; }
#stallsTable_wrapper .pagination .page-item .page-link { border:1.5px solid #e2e8f0; border-radius:6px !important; margin:0 2px; font-size:12px; font-weight:600; color:#4361ee; padding:4px 10px; }
#stallsTable_wrapper .pagination .page-item.active .page-link { background:#4361ee; border-color:#4361ee; color:#fff; }
#stallsTable_wrapper .pagination .page-item.disabled .page-link { opacity:.4; }
#stallsTable_wrapper .dataTables_length,
#stallsTable_wrapper .dataTables_filter { padding:12px 18px 4px; }
#stallsTable_wrapper .dataTables_length label,
#stallsTable_wrapper .dataTables_filter label { font-size:13px; color:#64748b; margin:0; display:flex; align-items:center; gap:5px; }
#stallsTable_wrapper .dataTables_length select { border:1.5px solid #e2e8f0; border-radius:6px; padding:3px 7px; font-size:13px; margin:0 4px; }

/* ── Action buttons ── */
.act-wrap { display:flex; gap:5px; }
.abtn { display:inline-flex; align-items:center; gap:3px; height:28px; padding:0 9px; border-radius:6px; border:1.5px solid #e2e8f0; background:#fff; color:#475569; font-size:11px; font-weight:600; cursor:pointer; text-decoration:none; transition:all .15s; white-space:nowrap; }
.abtn:hover { transform:translateY(-1px); box-shadow:0 2px 7px rgba(0,0,0,.08); text-decoration:none; }
.abtn-s { color:#4361ee; border-color:#c7d2fe; background:#eef2ff; }
.abtn-s:hover { background:#4361ee; color:#fff; border-color:#4361ee; }
.abtn-b { color:#9f1239; border-color:#fca5a5; background:#fff1f2; }
.abtn-b:hover { background:#ef233c; color:#fff; border-color:#ef233c; }
.act-wrap .dropdown-menu { z-index:9999 !important; border:1px solid #e2e8f0; border-radius:9px; box-shadow:0 8px 24px rgba(0,0,0,.1); padding:4px; min-width:155px; }
.act-wrap .dropdown-item { border-radius:6px; font-size:12px; font-weight:600; padding:7px 11px; display:flex; align-items:center; gap:7px; color:#475569; }
.ddi-a:hover { background:#ecfdf5; color:#065f46; }
.ddi-r:hover { background:#fffbeb; color:#92400e; }
.ddi-b:hover { background:#fff1f2; color:#9f1239; }
.ddi-a i { color:#10b981; }
.ddi-r i { color:#f59e0b; }
.ddi-b i { color:#f43f5e; }

/* ── Toast ── */
.fc-toast { position:fixed; top:18px; right:18px; z-index:99999; min-width:260px; background:#1e293b; color:#fff; border-radius:9px; padding:11px 14px; display:flex; align-items:center; gap:10px; box-shadow:0 10px 28px rgba(0,0,0,.2); animation:toastIn .2s ease; font-size:13px; font-weight:500; }
@keyframes toastIn { from{opacity:0;transform:translateX(10px)} to{opacity:1;transform:translateX(0)} }
.t-ico { width:26px; height:26px; border-radius:6px; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:12px; }
.ts .t-ico { background:rgba(6,214,160,.2);  color:#06d6a0; }
.te .t-ico { background:rgba(239,35,60,.2);  color:#ef233c; }
.tw .t-ico { background:rgba(249,168,37,.2); color:#f9a825; }
.t-cls { margin-left:auto; background:none; border:none; color:rgba(255,255,255,.4); font-size:17px; cursor:pointer; padding:0; line-height:1; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">Floor Check</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Floor Check</li>
            </ul>
        </div>
    </div>
</div>

{{-- ── 4 Stat Cards ── --}}
<div class="row mb-4">
    <div class="col-6 col-xl-3 mb-3">
        <div class="fc-stat st-total">
            <div class="fs-ico"><i class="fas fa-layer-group"></i></div>
            <div><div class="fs-num">{{ $totalStalls }}</div><div class="fs-lbl">Total</div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3 mb-3">
        <div class="fc-stat st-avail">
            <div class="fs-ico"><i class="fas fa-check-circle"></i></div>
            <div><div class="fs-num">{{ $availableCount }}</div><div class="fs-lbl">Available</div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3 mb-3">
        <div class="fc-stat st-reserved">
            <div class="fs-ico"><i class="fas fa-clock"></i></div>
            <div><div class="fs-num">{{ $reservedCount }}</div><div class="fs-lbl">Reserved</div></div>
        </div>
    </div>
    <div class="col-6 col-xl-3 mb-3">
        <div class="fc-stat st-booked">
            <div class="fs-ico"><i class="fas fa-lock"></i></div>
            <div><div class="fs-num">{{ $bookedCount }}</div><div class="fs-lbl">Booked</div></div>
        </div>
    </div>
</div>

{{-- ── Quick Status Filter ── --}}
<div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
    <span style="font-size:12px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px">Filter:</span>
    <button class="abtn abtn-s qf-btn active-qf" data-val="">All</button>
    <button class="abtn qf-btn" data-val="available" style="color:#065f46;border-color:#6ee7b7;background:#ecfdf5">Available</button>
    <button class="abtn qf-btn" data-val="reserved"  style="color:#92400e;border-color:#fcd34d;background:#fffbeb">Reserved</button>
    <div class="ms-auto d-flex gap-2">
        <button id="exportExcel" class="abtn" style="color:#16a34a;border-color:#86efac;background:#f0fdf4">
            <i class="fas fa-file-excel"></i> Excel
        </button>
        <button id="exportPDF" class="abtn" style="color:#ef233c;border-color:#fca5a5;background:#fff1f2">
            <i class="fas fa-file-pdf"></i> PDF
        </button>
    </div>
</div>

{{-- ── Table ── --}}
<div class="fc-card">
    <div class="table-responsive">
        <table id="stallsTable" class="table mb-0 w-100">
            <thead>
                <tr>
                    <th>Stall</th>
                    <th>Size</th>
                    <th>Phase</th>
                    <th>Status</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stalls as $stall)
                @php
                    $isBooked   = (bool) $stall->is_booked;
                    $isReserved = (bool) $stall->is_reserved;
                    $st         = $isBooked ? 'booked' : ($isReserved ? 'reserved' : 'available');
                @endphp
                <tr data-id="{{ $stall->id }}" data-status="{{ $st }}">

                    {{-- Stall Code + Type --}}
                    <td>
                        <span style="font-weight:700;color:#4361ee;font-size:13px">{{ $stall->stall_code }}</span>
                        <span style="display:inline-block;width:22px;height:22px;border-radius:5px;background:#eef2ff;color:#4361ee;font-size:11px;font-weight:800;text-align:center;line-height:22px;margin-left:5px">{{ $stall->stall_type }}</span>
                    </td>

                    {{-- Size --}}
                    <td style="font-size:12px;color:#64748b;white-space:nowrap">
                        {{ $stall->width_m }}×{{ $stall->length_m }}m
                        <small style="color:#94a3b8">({{ number_format($stall->area_sqm,0) }}m²)</small>
                    </td>

                    {{-- Phase --}}
                    <td><span style="background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;padding:3px 8px;border-radius:5px">{{ $stall->phase }}</span></td>

                    {{-- Status --}}
                    <td><span class="sbadge sb-{{ $st }}">{{ ucfirst($st) }}</span></td>

                    {{-- Sponsor --}}
                    <td>
                        @if($isBooked && !is_null($stall->booking_id))
                            <div style="font-size:13px;font-weight:700;color:#1e293b;line-height:1.3">{{ $stall->company_name ?? '—' }}</div>
                            @if($stall->phone)
                                <div style="font-size:11px;color:#64748b"><a href="tel:{{ $stall->phone }}" style="color:#4361ee">{{ $stall->phone }}</a></div>
                            @endif
                        @elseif($isReserved)
                            <span style="font-size:11px;color:#92400e;font-weight:600"><i class="fas fa-clock" style="font-size:9px"></i> Reserved</span>
                        @else
                            <span style="color:#cbd5e1;font-size:12px">—</span>
                        @endif
                    </td>

                    {{-- Amount --}}
                    <td>
                        @if($isBooked && !is_null($stall->booking_id))
                            <span style="font-weight:700;color:#1e293b;font-size:13px"><small>₹</small>{{ number_format($stall->booking_amount, 0) }}</span>
                        @else
                            <span style="color:#cbd5e1;font-size:12px">—</span>
                        @endif
                    </td>

                    {{-- Actions — ALL stalls can change to any status --}}
                    <td>
                        <div class="act-wrap">
                            <div class="dropdown">
                                <button type="button"
                                    class="abtn {{ $isBooked ? 'abtn-b' : 'abtn-s' }} dropdown-toggle"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-{{ $isBooked ? 'lock' : 'tag' }}"></i> Mark
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if($isBooked)
                                        {{-- Booked stall: only allow marking back to Available --}}
                                        <li>
                                            <a class="dropdown-item ddi-a change-status-btn" href="#"
                                               data-id="{{ $stall->id }}" data-status="available">
                                                <i class="fas fa-check-circle"></i> Available
                                            </a>
                                        </li>
                                    @else
                                        {{-- Available / Reserved: show the other one --}}
                                        @if($st !== 'available')
                                        <li>
                                            <a class="dropdown-item ddi-a change-status-btn" href="#"
                                               data-id="{{ $stall->id }}" data-status="available">
                                                <i class="fas fa-check-circle"></i> Available
                                            </a>
                                        </li>
                                        @endif
                                        @if($st !== 'reserved')
                                        <li>
                                            <a class="dropdown-item ddi-r change-status-btn" href="#"
                                               data-id="{{ $stall->id }}" data-status="reserved">
                                                <i class="fas fa-clock"></i> Reserved
                                            </a>
                                        </li>
                                        @endif
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scr')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>

<script>
$(document).ready(function(){
    var CSRF = '{{ csrf_token() }}';

    // ── DataTable ────────────────────────────────────────────
    var DT = $('#stallsTable').DataTable({
        pageLength: 25,
        lengthMenu: [[10,25,50,100,-1],[10,25,50,100,'All']],
        order: [[0,'asc']],
        columnDefs: [{ orderable:false, searchable:false, targets:[6] }],
        dom: 'lBfrtip',
        language: {
            search:'', searchPlaceholder:'Search stalls…',
            lengthMenu:'Show _MENU_',
            info:'_START_–_END_ of _TOTAL_',
            paginate:{ previous:'‹', next:'›' }
        },
        buttons: [
            { extend:'excelHtml5', className:'d-none xl-btn', exportOptions:{ columns:[0,1,2,3,4,5] } },
            { extend:'pdfHtml5',   className:'d-none pd-btn', exportOptions:{ columns:[0,1,2,3,4,5] } }
        ]
    });

    $('#exportExcel').on('click', function(){ DT.button('.xl-btn').trigger(); });
    $('#exportPDF').on('click',   function(){ DT.button('.pd-btn').trigger(); });

    // ── Quick status filter ──────────────────────────────────
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex){
        if(settings.nTable.id !== 'stallsTable') return true;
        var v = $('.qf-btn.active-qf').data('val');
        if(!v) return true;
        return $(DT.row(dataIndex).node()).data('status') === v;
    });

    $('.qf-btn').on('click', function(){
        $('.qf-btn').removeClass('active-qf');
        $(this).addClass('active-qf');
        DT.draw();
    });

    // ── Single Mark Status (all 3 states for ALL stalls) ────
    $(document).on('click', '.change-status-btn', function(e){
        e.preventDefault(); e.stopPropagation();
        var id   = $(this).data('id');
        var st   = $(this).data('status');
        var $row = $('tr[data-id="' + id + '"]');

        // Close dropdown
        var ddEl = $(this).closest('.dropdown').find('[data-bs-toggle="dropdown"]')[0];
        var dd   = bootstrap.Dropdown.getInstance(ddEl);
        if(dd) dd.hide();

        $.post('{{ url("/admin/floor-check/update-status") }}', { id:id, status:st, _token:CSRF })
        .done(function(r){
            if(r.success){
                toast('success', r.message);
                setTimeout(function(){ location.reload(); }, 800);
            } else {
                toast('error', r.message || 'Update failed.');
            }
        })
        .fail(function(){ toast('error','Server error.'); });
    });

    // ── Toast ────────────────────────────────────────────────
    function toast(type, msg){
        var map = { success:['ts','check'], error:['te','times'], warning:['tw','exclamation-triangle'] };
        var m = map[type] || map.error;
        var $t = $('<div class="fc-toast '+m[0]+'"><div class="t-ico"><i class="fas fa-'+m[1]+'"></i></div><span>'+msg+'</span><button class="t-cls" onclick="$(this).closest(\'.fc-toast\').remove()">&times;</button></div>');
        $('body').append($t);
        setTimeout(function(){ $t.fadeOut(300, function(){ $t.remove(); }); }, 3000);
    }
});
</script>
@endpush