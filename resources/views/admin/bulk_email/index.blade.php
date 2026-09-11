@extends('super_admin_layout.main')

@section('template_title')
    Admin Users Management | Bulk Email
@endsection

@section('content')
    @push('css_scr_link')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        .ql-container { height: 350px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px; }
        .ql-toolbar { border-top-left-radius: 5px; border-top-right-radius: 5px; background: #f8f9fa; }
        #userTable tbody tr:hover { background-color: rgba(0,0,0,.05); transition: 0.3s; }
        .sticky-thead th { position: sticky; top: 0; background: white; z-index: 10; box-shadow: inset 0 -1px 0 #dee2e6; }
        .selected-badge { font-size: 0.9rem; padding: 0.5rem 1rem; border-radius: 50px; }
        /* Tick Animation */
        .tick-anim { animation: bounceIn 0.5s; }
        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
        }
    </style>
    @endpush

    <div class="container-fluid py-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold text-primary">Bulk Email Blast</h4>
                    <p class="text-muted small mb-0">Select users and watch the live status as they receive emails.</p>
                </div>
                <div>
                    <span id="selectedCount" class="badge bg-light text-primary border selected-badge">
                        <i class="fas fa-users me-1"></i> 0 Users Selected
                    </span>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>Recipients List</h6>
                        <button onclick="loadUsers()" class="btn btn-sm btn-outline-primary border-0">
                            <i class="fa fa-sync-alt"></i>
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0" id="userTable">
                                <thead class="sticky-thead">
                                    <tr>
                                        <th class="text-center" width="60">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>User Details</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-pen-nib me-2"></i>Compose Message</h6>
                    </div>
                    <div class="card-body">
                        <form id="emailForm">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">SUBJECT</label>
                                <input type="text" id="subject" name="subject" class="form-control" required placeholder="Campaign Subject...">
                            </div>

                            <div class="d-grid">
                                <button type="submit" id="sendBtn" class="btn btn-primary btn-lg shadow-sm fw-bold py-3">
                                    <i class="fa fa-paper-plane me-2"></i> BLAST EMAIL NOW
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scr')
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Initialize Quill
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['link', 'clean']
                ]
            }
        });

        // 2. Load Users from API
        function loadUsers() {
            $('#userTable tbody').html('<tr><td colspan="3" class="text-center py-5"><div class="spinner-border text-primary spinner-border-sm"></div> Loading...</td></tr>');
            $.ajax({
                url: "{{ url('/') }}/api/users/list",
                type: 'GET',
                success: function(res) {
                    let html = '';
                    res.forEach((u) => {
                        html += `
                        <tr data-email="${u.email}">
                            <td class="text-center status-col">
                                <input type="checkbox" class="user-checkbox form-check-input" value="${u.email}">
                            </td>
                            <td>
                                <div class="fw-bold text-dark">${u.name}</div>
                                <div class="text-muted small">${u.email}</div>
                            </td>
                            <td class="text-center status-icon">
                                <span class="badge bg-light text-muted border small">Pending</span>
                            </td>
                        </tr>`;
                    });
                    $('#userTable tbody').html(html);
                    updateCount();
                }
            });
        }

        // 3. Checkbox Logic
        $(document).on('change', '#selectAll', function() {
            $('.user-checkbox').prop('checked', $(this).prop('checked'));
            updateCount();
        });

        $(document).on('change', '.user-checkbox', function() {
            updateCount();
            $('#selectAll').prop('checked', $('.user-checkbox:checked').length === $('.user-checkbox').length);
        });

        function updateCount() {
            let count = $('.user-checkbox:checked').length;
            $('#selectedCount').html(`<i class="fas fa-users me-1"></i> ${count} Users Selected`);
        }

        // 4. AJAX Submit (Single Hit with Live Ticks)
        $('#emailForm').submit(function(e) {
            e.preventDefault();

            let emails = [];
            $('.user-checkbox:checked').each(function() { emails.push($(this).val()); });

            if (emails.length === 0) {
                Swal.fire('⚠️ Wait', 'Please select users from the list!', 'warning');
                return;
            }

            // UI Update: Sab selected rows par spinner laga do
            emails.forEach(email => {
                let row = $(`tr[data-email="${email}"]`);
                row.find('.status-col').html('<div class="spinner-border spinner-border-sm text-primary"></div>');
                row.find('.status-icon').html('<span class="badge bg-primary-subtle text-primary border border-primary">Sending...</span>');
            });

            let btn = $('#sendBtn');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Processing Bulk Mail...');

            $.ajax({
                url: "{{ url('/admin/send-bulk-email') }}", // Tera purana bulk route
                method: 'POST',
                data: {
                    emails: emails,
                    subject: $('#subject').val(),
                    message: quill.root.innerHTML,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if(res.success) {
                        // Success: Sab par Green Tick laga do
                        emails.forEach(email => {
                            let row = $(`tr[data-email="${email}"]`);
                            row.find('.status-col').html('<i class="fas fa-check-circle text-success fs-5 tick-anim"></i>');
                            row.find('.status-icon').html('<span class="badge bg-success text-white border-0 shadow-sm">Sent ✅</span>');
                            row.addClass('table-success').css('transition', '0.5s');
                        });

                        Swal.fire('✅ Success', res.message, 'success');
                        $('#subject').val('');
                        quill.setContents([]);
                        $('#selectAll').prop('checked', false);
                        updateCount();
                    } else {
                        Swal.fire('⚠️ Server Error', res.message, 'error');
                        loadUsers(); // Reset table on error
                    }
                },
                error: function() {
                    Swal.fire('❌ Error', 'Connection failed!', 'error');
                    loadUsers();
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fa fa-paper-plane me-2"></i> BLAST EMAIL NOW');
                }
            });
        });

        $(document).ready(function() {
            loadUsers();
        });
    </script>
@endpush
