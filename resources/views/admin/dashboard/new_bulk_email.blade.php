@extends('super_admin_layout.main')

@section('template_title')
    Admin Users Management | Bulk Email
@endsection

@section('content')
    @push('css_scr_link')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ─── Core Layout ─────────────────────────────── */
        .ql-container { height: 300px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px; }
        .ql-toolbar { border-top-left-radius: 5px; border-top-right-radius: 5px; background: #f8f9fa; }
        .sticky-thead th { position: sticky; top: 0; background: white; z-index: 10; box-shadow: inset 0 -1px 0 #dee2e6; }

        /* ─── Table Scroll (1000+ users) ──────────────── */
        .user-table-wrapper {
            max-height: 580px;
            overflow-y: auto;
            overflow-x: hidden;
            /* GPU-accelerated smooth scroll */
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        /* Subtle scrollbar styling */
        .user-table-wrapper::-webkit-scrollbar { width: 5px; }
        .user-table-wrapper::-webkit-scrollbar-track { background: #f1f1f1; }
        .user-table-wrapper::-webkit-scrollbar-thumb { background: #c0c0c0; border-radius: 10px; }

        /* ─── Row States ───────────────────────────────── */
        #userTable tbody tr { transition: background-color 0.3s ease; }
        #userTable tbody tr:hover { background-color: rgba(13, 110, 253, 0.04); }
        #userTable tbody tr.row-sending { background-color: #fff8e1 !important; }
        #userTable tbody tr.row-sent    { background-color: #f0fff4 !important; }
        #userTable tbody tr.row-failed  { background-color: #fff0f0 !important; }

        /* ─── Tick Animation ───────────────────────────── */
        .tick-anim { animation: bounceIn 0.4s ease forwards; }
        @keyframes bounceIn {
            0%   { opacity: 0; transform: scale(0.3); }
            50%  { opacity: 1; transform: scale(1.1); }
            75%  { transform: scale(0.9); }
            100% { transform: scale(1); }
        }

        /* ─── Progress / Send Button ───────────────────── */
        #sendBtn { position: relative; overflow: hidden; transition: all 0.3s ease; min-height: 54px; }
        #sendBtn .btn-progress-bar {
            position: absolute;
            left: 0; top: 0; bottom: 0;
            background: rgba(255,255,255,0.15);
            transition: width 0.4s ease;
            width: 0%;
        }
        #sendBtn .btn-inner { position: relative; z-index: 1; }

        /* ─── Live Stats Strip ─────────────────────────── */
        #liveStatsBar {
            display: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #0d6efd11, #0d6efd05);
            border: 1px solid #0d6efd33;
        }
        .stat-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 600;
        }
        .stat-pill.total   { background: #e7f0ff; color: #0d6efd; }
        .stat-pill.sent    { background: #e6f9ef; color: #198754; }
        .stat-pill.pending { background: #fff8e1; color: #856404; }
        .stat-pill.failed  { background: #fdecea; color: #dc3545; }

        /* ─── Search bar ───────────────────────────────── */
        #searchInput { border-radius: 20px; padding-left: 35px; font-size: 0.85rem; }
        .search-wrap { position: relative; }
        .search-wrap .fa-search { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 0.8rem; }

        /* ─── Selected count badge ─────────────────────── */
        .selected-badge { font-size: 0.88rem; padding: 0.45rem 1rem; border-radius: 50px; transition: all 0.3s; }
    </style>
    @endpush

    <div class="container-fluid py-4">

        {{-- ── Header ── --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="mb-0 fw-bold text-primary">📧 Bulk Email Blast</h4>
                    <p class="text-muted small mb-0">Select users and watch the live status as they receive emails.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span id="selectedCount" class="badge bg-light text-primary border selected-badge">
                        <i class="fas fa-users me-1"></i> 0 Users Selected
                    </span>
                    <span id="totalUsersCount" class="badge bg-light text-secondary border selected-badge">
                        <i class="fas fa-database me-1"></i> — Total
                    </span>
                </div>
            </div>
        </div>

        {{-- ── Live Stats Bar (shown during send) ── --}}
        <div id="liveStatsBar" class="p-3 mb-3 d-flex align-items-center gap-3 flex-wrap">
            <span class="fw-bold text-muted small me-2"><i class="fas fa-satellite-dish me-1"></i> LIVE STATUS</span>
            <span class="stat-pill total"><i class="fas fa-envelope"></i> Total: <strong id="stTotal">0</strong></span>
            <span class="stat-pill sent"><i class="fas fa-check-circle"></i> Sent: <strong id="stSent">0</strong></span>
            <span class="stat-pill pending"><i class="fas fa-clock"></i> Pending: <strong id="stPending">0</strong></span>
            <span class="stat-pill failed"><i class="fas fa-times-circle"></i> Failed: <strong id="stFailed">0</strong></span>
        </div>

        <div class="row g-4">

            {{-- ── Left: Recipients List ── --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>Recipients List</h6>
                            <button onclick="loadUsers()" class="btn btn-sm btn-outline-primary border-0" title="Refresh">
                                <i class="fa fa-sync-alt" id="refreshIcon"></i>
                            </button>
                        </div>
                        {{-- Search (useful for 1000+ users) --}}
                        <div class="search-wrap mt-1">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search by name or email...">
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="user-table-wrapper">
                            <table class="table table-hover align-middle mb-0 table-sm" id="userTable">
                                <thead class="sticky-thead">
                                    <tr>
                                        <th class="text-center" style="width:50px">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>User Details</th>
                                        <th class="text-center" style="width:90px">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="userTableBody">
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination hint for large lists --}}
                        <div class="px-3 py-2 bg-light border-top text-muted" style="font-size:0.78rem" id="listFooter"></div>
                    </div>
                </div>
            </div>

            {{-- ── Right: Compose ── --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="fas fa-pen-nib me-2"></i>Compose Message</h6>
                    </div>
                    <div class="card-body">
                        <form id="emailForm">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-uppercase text-muted">Subject</label>
                                <input type="text" id="subject" name="subject" class="form-control" required placeholder="Campaign Subject...">
                            </div>

                            {{-- Send Button --}}
                            <div class="d-grid">
                                <button type="submit" id="sendBtn" class="btn btn-primary btn-lg shadow-sm fw-bold py-3">
                                    <div class="btn-progress-bar" id="btnProgressBar"></div>
                                    <div class="btn-inner" id="btnInner">
                                        <i class="fa fa-paper-plane me-2"></i> BLAST EMAIL NOW
                                    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function loadUsers() {
        let icon = document.getElementById('refreshIcon');
        icon.classList.add('fa-spin');
        $('#userTableBody').html('<tr><td colspan="3" class="text-center py-5"><div class="spinner-border text-primary spinner-border-sm"></div> Loading users...</td></tr>');
        $('#listFooter').text('');

        $.ajax({
            url: "{{ url('/') }}/api/users/list",
            type: 'GET',
            success: function(res) {
                renderRows(res);
                $('#totalUsersCount').html(`<i class="fas fa-database me-1"></i> ${res.length} Total`);
                $('#listFooter').text(`Showing ${res.length} users. Use search to filter.`);
            },
            error: function() {
                $('#userTableBody').html('<tr><td colspan="3" class="text-center text-danger py-4"><i class="fas fa-exclamation-triangle me-1"></i> Failed to load users.</td></tr>');
            },
            complete: function() {
                icon.classList.remove('fa-spin');
            }
        });
    }

    function renderRows(users) {
        let html = '';
        users.forEach(u => {
            html += `
            <tr data-email="${u.email}" data-name="${u.name.toLowerCase()} ${u.email.toLowerCase()}">
                <td class="text-center status-col">
                    <input type="checkbox" class="user-checkbox form-check-input" value="${u.email}">
                </td>
                <td>
                    <div class="fw-semibold text-dark lh-sm">${u.name}</div>
                    <div class="text-muted" style="font-size:0.78rem">${u.email}</div>
                </td>
                <td class="text-center status-icon">
                    <span class="badge bg-light text-muted border" style="font-size:0.72rem">Pending</span>
                </td>
            </tr>`;
        });
        $('#userTableBody').html(html);
        updateCount();
    }

    // ─────────────────────────────────────────
    // 3. Search Filter (for 1000+ users)
    // ─────────────────────────────────────────
    $('#searchInput').on('input', function() {
        let q = $(this).val().toLowerCase().trim();
        let visible = 0;
        $('#userTableBody tr').each(function() {
            let match = !q || $(this).data('name').includes(q) || $(this).data('email')?.includes(q);
            $(this).toggle(match);
            if (match) visible++;
        });
        let total = $('#userTableBody tr').length;
        $('#listFooter').text(q ? `Showing ${visible} of ${total} users matching "${q}".` : `Showing ${total} users.`);
    });

    // ─────────────────────────────────────────
    // 4. Checkbox Logic
    // ─────────────────────────────────────────
    $(document).on('change', '#selectAll', function() {
        // Only check visible (not hidden by search) rows
        $('#userTableBody tr:visible .user-checkbox').prop('checked', $(this).prop('checked'));
        updateCount();
    });

    $(document).on('change', '.user-checkbox', function() {
        updateCount();
        let total = $('.user-checkbox').length;
        let checked = $('.user-checkbox:checked').length;
        $('#selectAll').prop('indeterminate', checked > 0 && checked < total);
        $('#selectAll').prop('checked', checked === total && total > 0);
    });

    function updateCount() {
        let count = $('.user-checkbox:checked').length;
        $('#selectedCount').html(`<i class="fas fa-users me-1"></i> ${count} Users Selected`);
    }

    // ─────────────────────────────────────────
    // 5. Live Stats Helpers
    // ─────────────────────────────────────────
    let stats = { total: 0, sent: 0, failed: 0 };

    function showStatsBar(total) {
        stats = { total, sent: 0, failed: 0 };
        $('#stTotal').text(total);
        $('#stSent').text(0);
        $('#stPending').text(total);
        $('#stFailed').text(0);
        $('#liveStatsBar').fadeIn(300);
    }

    function updateStats(sentCount, failedCount) {
        stats.sent = sentCount;
        stats.failed = failedCount;
        let pending = Math.max(0, stats.total - sentCount - failedCount);
        $('#stSent').text(sentCount);
        $('#stPending').text(pending);
        $('#stFailed').text(failedCount);

        // Update progress bar inside button
        let pct = stats.total > 0 ? Math.round((sentCount / stats.total) * 100) : 0;
        $('#btnProgressBar').css('width', pct + '%');
        updateBtnText(sentCount, stats.total);
    }

    function updateBtnText(sent, total) {
        $('#btnInner').html(`
            <span class="spinner-border spinner-border-sm me-2"></span>
            Processing... <strong>${sent}/${total}</strong> Emails Sent
        `);
    }

    // ─────────────────────────────────────────
    // 6. AJAX Submit
    // ─────────────────────────────────────────
    $('#emailForm').submit(function(e) {
        e.preventDefault();

        let emails = [];
        $('.user-checkbox:checked').each(function() { emails.push($(this).val()); });

        if (emails.length === 0) {
            Swal.fire({ icon: 'warning', title: 'No Users Selected', text: 'Please select at least one user from the list.' });
            return;
        }

        // ── Mark rows as "sending" ──
        emails.forEach(email => {
            let row = $(`tr[data-email="${email}"]`);
            row.removeClass('row-sent row-failed').addClass('row-sending');
            row.find('.status-col').html('<div class="spinner-border spinner-border-sm text-warning" style="width:16px;height:16px"></div>');
            row.find('.status-icon').html('<span class="badge" style="background:#fff8e1;color:#856404;border:1px solid #ffc10766;font-size:0.7rem">Sending...</span>');
        });

        // ── Disable button + show progress ──
        let btn = $('#sendBtn');
        btn.prop('disabled', true);
        $('#btnProgressBar').css('width', '0%');
        $('#btnInner').html('<span class="spinner-border spinner-border-sm me-2"></span> Preparing...');

        // ── Show live stats bar ──
        showStatsBar(emails.length);

        // ── Simulate live counter progress until response (UX polish) ──
        // This fake-progresses the counter while we wait. Real count comes from server response.
        let fakeCount = 0;
        let fakeInterval = setInterval(function() {
            if (fakeCount < emails.length * 0.85) {
                fakeCount = Math.min(fakeCount + Math.ceil(emails.length * 0.05), Math.floor(emails.length * 0.85));
                updateStats(fakeCount, 0);
            }
        }, 400);

        $.ajax({
            url: "{{ url('/admin/send-sample-email') }}",
            method: 'POST',
            data: {
                emails: emails,
                subject: $('#subject').val(),
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                clearInterval(fakeInterval);

                if (res.success) {
                    // Final stats
                    let sentCount  = res.sent_count  ?? emails.length;
                    let failedList = res.failed_emails ?? [];
                    let failedCount = failedList.length;

                    updateStats(sentCount, failedCount);

                    // ── Green tick on all rows ──
                    emails.forEach(email => {
                        let failed = failedList.includes(email);
                        let row = $(`tr[data-email="${email}"]`);
                        row.removeClass('row-sending');

                        if (failed) {
                            row.addClass('row-failed');
                            row.find('.status-col').html('<i class="fas fa-times-circle text-danger"></i>');
                            row.find('.status-icon').html('<span class="badge bg-danger text-white" style="font-size:0.7rem">Failed ❌</span>');
                        } else {
                            row.addClass('row-sent');
                            row.find('.status-col').html('<i class="fas fa-check-circle text-success tick-anim"></i>');
                            row.find('.status-icon').html('<span class="badge bg-success text-white" style="font-size:0.7rem">Sent ✅</span>');
                        }
                    });

                    // Final button state
                    $('#btnProgressBar').css('width', '100%');

                    // ── SweetAlert Summary ──
                    let summaryHtml = `<div class="d-flex justify-content-center gap-3 flex-wrap mt-2">
                        <div class="text-center"><div class="fs-3 fw-bold text-success">${sentCount}</div><div class="small text-muted">Sent</div></div>
                        ${failedCount > 0 ? `<div class="text-center"><div class="fs-3 fw-bold text-danger">${failedCount}</div><div class="small text-muted">Failed</div></div>` : ''}
                        <div class="text-center"><div class="fs-3 fw-bold text-primary">${emails.length}</div><div class="small text-muted">Total</div></div>
                    </div>`;

                    Swal.fire({
                        icon: failedCount === 0 ? 'success' : 'warning',
                        title: failedCount === 0 ? '✅ Emails Sent!' : '⚠️ Sent with Errors',
                        html: (res.message || 'Bulk email completed.') + summaryHtml,
                        confirmButtonText: 'Done',
                        confirmButtonColor: '#0d6efd'
                    });

                    // Reset form
                    $('#subject').val('');
                    $('#selectAll').prop('checked', false);
                    updateCount();

                } else {
                    clearInterval(fakeInterval);
                    Swal.fire({ icon: 'error', title: 'Server Error', text: res.message || 'Something went wrong.' });
                    loadUsers();
                }
            },
            error: function(xhr) {
                clearInterval(fakeInterval);
                let msg = xhr.responseJSON?.message || 'Connection failed. Please try again.';
                Swal.fire({ icon: 'error', title: '❌ Request Failed', text: msg });
                loadUsers();
                $('#liveStatsBar').fadeOut(300);
            },
            complete: function() {
                // Re-enable button
                btn.prop('disabled', false);
                $('#btnInner').html('<i class="fa fa-paper-plane me-2"></i> BLAST EMAIL NOW');
                $('#btnProgressBar').css('width', '0%');
            }
        });
    });

    // ─────────────────────────────────────────
    // 7. Init
    // ─────────────────────────────────────────
    $(document).ready(function() {
        loadUsers();
    });
    </script>
@endpush