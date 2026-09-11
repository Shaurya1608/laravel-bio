@extends('super_admin_layout.main')

@section('template_title')
    Admin users management
@endsection

@section('content')
    @push('css_scr_link')
        <style>
            #dropZone.drag-over {
                border-color: #0d6efd !important;
                background: #f0f7ff !important;
                transform: scale(1.01);
            }
        
            /* Step done state */
            .step-item.done .step-icon { color: #198754; }
            .step-item.done span:last-child { color: #198754 !important; font-weight: 600; }
            .step-item.active { opacity: 1 !important; }
            body {
                background-color: #f4f6f9;
            }

            .card {
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            .card-header {
                background: #0d6efd;
                color: #fff;
                border-radius: 12px 12px 0 0;
            }

            .permission-card {
                background: #fff;
                border-radius: 10px;
                padding: 15px;
                box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
                margin-bottom: 15px;
                transition: 0.2s;
            }

            .permission-card:hover {
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            .permission-card h5 {
                font-size: 16px;
                font-weight: 600;
                color: #0d6efd;
                margin-bottom: 10px;
            }

            .form-check-label {
                font-size: 14px;
            }

            .modal-body {
                max-height: 75vh;
                overflow-y: auto;
            }
        </style>
    @endpush

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold"><i class="fa fa-users me-2"></i>User Management</h3>
            <div>
                <button class="btn btn-primary" id="addUserBtn"><i class="fa fa-plus"></i> Add User</button>
                <button class="btn btn-success ms-1" id="importUserBtn">
                    <i class="fa fa-file-excel"></i> Import Users
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-striped align-middle text-center" id="userTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Permissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        <input type="hidden" id="userId">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <div class="d-flex align-items-center gap-2">
                                <select id="role" class="form-control" required>
                                    <option value="">Select Role</option>
                                    <option>Admin</option>
                                    <option>Manager</option>
                                    <option>Staff</option>
                                </select>
                                <a href="#" id="viewRolePerm"
                                    class="small text-primary text-decoration-none w-50 text-end">View Permissions</a>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Permission Modal -->
    <div class="modal fade" id="permissionModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Assign Permissions</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <!-- User Management -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>👤 User Management</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_users"><label class="form-check-label">View Users</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="add_users"><label class="form-check-label">Add Users</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="edit_users"><label class="form-check-label">Edit Users</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="delete_users"><label class="form-check-label">Delete Users</label></div>
                            </div>
                        </div>

                        <!-- Reports -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>🧾 Reports</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_reports"><label class="form-check-label">View Reports</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="download_reports"><label class="form-check-label">Download Reports</label>
                                </div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="export_reports"><label class="form-check-label">Export Reports</label></div>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>⚙️ Settings</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_settings"><label class="form-check-label">View Settings</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="update_settings"><label class="form-check-label">Update Settings</label>
                                </div>
                            </div>
                        </div>

                        <!-- Transactions -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>💰 Transactions</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="add_transaction"><label class="form-check-label">Add Transaction</label>
                                </div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_transaction"><label class="form-check-label">View Transactions</label>
                                </div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="approve_transaction"><label class="form-check-label">Approve
                                        Transaction</label></div>
                            </div>
                        </div>

                        <!-- Roles -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>🧩 Roles</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="add_role"><label class="form-check-label">Add Role</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="edit_role"><label class="form-check-label">Edit Role</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="delete_role"><label class="form-check-label">Delete Role</label></div>
                            </div>
                        </div>

                        <!-- Misc -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>🔧 Other</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="backup_data"><label class="form-check-label">Backup Data</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="restore_data"><label class="form-check-label">Restore Data</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="sync_server"><label class="form-check-label">Sync Server</label></div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary mt-3 d-none" id="savePermissions">Save Permissions</button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="importModal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
    
                {{-- Header --}}
                <div class="modal-header border-0 text-white py-4 px-4"
                     style="background: linear-gradient(135deg, #198754, #20c997);">
                    <div>
                        <h5 class="modal-title fw-bold mb-0">
                            <i class="fa fa-file-excel me-2"></i> Import Users
                        </h5>
                        <p class="mb-0 small opacity-75 mt-1">Upload your Excel / CSV file to bulk import users</p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
    
                <div class="modal-body p-4">
    
                    {{-- ── Normal Form State ── --}}
                    <div id="importFormWrapper">
                        <form id="importForm" enctype="multipart/form-data">
                            @csrf
    
                            {{-- Sample Format Box --}}
                            <div class="rounded-3 p-3 mb-4"
                                 style="background: linear-gradient(135deg, #e8f5ff, #f0fffe); border: 1px solid #bee5eb;">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <p class="fw-bold mb-1 text-dark">
                                            <i class="fa fa-info-circle text-info me-1"></i> Sample Excel Format
                                        </p>
                                        <p class="mb-0 small text-muted">
                                            Use the exact column names & order shown below.
                                        </p>
                                    </div>
                                    <a href="{{ url('/api/users/sample-excel') }}"
                                       class="btn btn-sm btn-outline-info fw-semibold">
                                        <i class="fa fa-download me-1"></i> Download Sample
                                    </a>
                                </div>
    
                                <div class="table-responsive mt-3">
                                    <table class="table table-bordered table-sm mb-0 text-center"
                                           style="font-size: 13px;">
                                        <thead class="table-info">
                                            <tr>
                                                <th>name</th>
                                                <th>email</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Hiren Shah</td>
                                                <td>hiren@test.com</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
    
                                <div class="d-flex align-items-center gap-2 mt-2">
                                    <span class="badge bg-warning text-dark">⚠️ Note</span>
                                    <small class="text-danger fw-semibold">
                                        Password will be emailed to each user automatically after import.
                                    </small>
                                </div>
                            </div>
    
                            {{-- File Upload Drop Zone --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Upload File</label>
                                <div id="dropZone"
                                     class="rounded-3 text-center py-5 px-3"
                                     style="border: 2px dashed #20c997; background: #f8fffc; cursor: pointer; transition: all 0.3s;">
                                    <i class="fa fa-cloud-upload-alt fa-2x text-success mb-2 d-block"></i>
                                    <p class="mb-1 fw-semibold text-dark">Drag & Drop your file here</p>
                                    <p class="text-muted small mb-3">or click to browse</p>
                                    <label class="btn btn-outline-success btn-sm px-4" style="cursor:pointer">
                                        <i class="fa fa-folder-open me-1"></i> Browse File
                                        <input type="file" name="file" id="importFile"
                                               accept=".xlsx,.xls,.csv"
                                               class="d-none" required>
                                    </label>
                                    <p id="fileNameDisplay" class="mt-3 mb-0 text-success fw-semibold d-none">
                                        <i class="fa fa-check-circle me-1"></i> <span></span>
                                    </p>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    <i class="fa fa-shield-alt text-success me-1"></i>
                                    Allowed: xlsx, xls, csv &nbsp;|&nbsp; Max size: 2MB
                                </small>
                            </div>
    
                            <button type="submit" class="btn btn-success w-100 fw-bold py-3"
                                    style="border-radius: 10px; font-size: 15px; letter-spacing: 0.5px;">
                                <i class="fa fa-upload me-2"></i> IMPORT USERS NOW
                            </button>
                        </form>
                    </div>
    
                    {{-- ── Loader State (hidden by default) ── --}}
                    <div id="importLoaderWrapper" class="d-none text-center py-4">
    
                        {{-- Animated Icon --}}
                        <div class="mb-3" style="position: relative; display: inline-block;">
                            <div class="spinner-grow text-success" style="width: 80px; height: 80px; opacity: 0.2;"></div>
                            <i class="fa fa-file-excel text-success fa-2x"
                               style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);"></i>
                        </div>
    
                        <h5 class="fw-bold text-dark mb-1">Importing Users...</h5>
                        <p class="text-muted small mb-4">Please wait, do not close this window.</p>
    
                        {{-- Animated Progress Bar --}}
                        <div class="progress mb-2 mx-auto" style="height: 10px; border-radius: 10px; max-width: 400px;">
                            <div id="importProgressBar"
                                 class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                 style="width: 0%; border-radius: 10px; transition: width 0.4s ease;">
                            </div>
                        </div>
                        <p id="importProgressText" class="text-muted small mb-4">Uploading file...</p>
    
                        {{-- Live Steps --}}
                        <div class="d-flex flex-column gap-2 align-items-start mx-auto" style="max-width: 320px;">
                            <div class="step-item d-flex align-items-center gap-2" id="step1">
                                <span class="step-icon spinner-border spinner-border-sm text-success"></span>
                                <span class="small text-muted">Uploading file to server...</span>
                            </div>
                            <div class="step-item d-flex align-items-center gap-2 opacity-25" id="step2">
                                <span class="step-icon"><i class="fa fa-circle text-muted" style="font-size:12px"></i></span>
                                <span class="small text-muted">Validating rows & columns...</span>
                            </div>
                            <div class="step-item d-flex align-items-center gap-2 opacity-25" id="step3">
                                <span class="step-icon"><i class="fa fa-circle text-muted" style="font-size:12px"></i></span>
                                <span class="small text-muted">Creating user accounts...</span>
                            </div>
                            <div class="step-item d-flex align-items-center gap-2 opacity-25" id="step4">
                                <span class="step-icon"><i class="fa fa-circle text-muted" style="font-size:12px"></i></span>
                                <span class="small text-muted">Sending welcome emails...</span>
                            </div>
                        </div>
                    </div>
    
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scr')
    <script>
        let users = [];
        $(document).ready(function() {
            $("#addUserBtn").click(() => {
                $("#userForm")[0].reset();
                $("#userId").val("");
                $("#userModal .modal-title").text("Add User");
                $('#userModal').modal('show');
                $('#role').removeClass('is-invalid');
            });

            loadUsers();
            loadRoles();

            function loadUsers() {
                $.ajax({
                    url: "{{ url('/') }}/api/users/list",
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        users = res;
                        let html = '';
                        res.forEach((u, i) => {
                            html += `
                    <tr>
                      <td>${i+1}</td>
                      <td>${u.name}</td>
                      <td>${u.email}</td>
                      <td>${u.role_name || '-'}</td>
                      <td><button class="btn btn-sm btn-warning assignPerm" data-id="${u.id}">View <i class="fa fa-lock"></i></button></td>
                      <td>
                        <button class="btn btn-sm btn-info editUser" data-id="${u.id}"><i class="fa fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger deleteUser" data-id="${u.id}"><i class="fa fa-trash"></i></button>

                      </td>
                    </tr>`;
                        });
                        $('#userTable tbody').html(html);
                    },
                    error: function(xhr) {
                        toastr.error('Failed to load users: ' + xhr.statusText);
                    }
                });
            }

            function loadRoles() {
                $.ajax({
                    url: "{{ url('/') }}/api/roles/list",
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        $('#role').empty().append(`<option value="">Select Role</option>`);
                        res.forEach(r => $('#role').append(
                            `<option value="${r.id}">${r.name}</option>`));
                    },
                    error: function(xhr) {
                        toastr.error('Failed to load roles: ' + xhr.statusText);
                    }
                });
            }

            $('#userForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ url('/') }}/api/users/save",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: $('#userId').val(),
                        name: $('#name').val(),
                        email: $('#email').val(),
                        role_id: $('#role').val(),
                    },
                    dataType: 'json',
                    success: function(res) {
                        toastr.success(res.message || 'User saved successfully');
                        $('#userModal').modal('hide');
                        loadUsers();
                    },
                    error: function(xhr) {
                        toastr.error('Error saving user: ' + xhr.responseText);
                    }
                });
            });

            $(document).on('click', '.editUser', function() {
                const userId = $(this).data('id');

                // Get user data from API
                $.ajax({
                    url: `{{ url('/') }}/api/users/by-id/${userId}`,
                    type: "GET",
                    dataType: "json",
                    success: function(user) {
                        $("#userModal .modal-title").text(`Update User : ${user.name??''}`);
                        $('#userModal').modal('show');
                        $('#role').removeClass('is-invalid');

                        $('#userId').val(user.id);
                        $('#name').val(user.name);
                        $('#email').val(user.email);
                        $('#role').val(user.role_id);
                    },
                    error: function(xhr) {
                        alert('Failed to load user: ' + xhr.responseText);
                    }
                });
            });

            $(document).on('click', '.deleteUser', function() {
                if (!confirm('Delete this user?')) return;
                $.ajax({
                    url: "{{ url('/') }}/api/users/delete",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: $(this).data('id')
                    },
                    dataType: 'json',
                    success: function(res) {
                        toastr.success(res.message || 'User deleted');
                        loadUsers();
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting user: ' + xhr.responseText);
                    }
                });
            });

            // View Role Permissions
            $('#viewRolePerm').click(function(e) {
                e.preventDefault();
                const roleId = $('#role').val();
                if (!roleId) {
                    $('#role').focus().addClass('is-invalid');
                    return toastr.error('Select a role first!');
                }

                $('#permissionModal .modal-body').html('<div class="row">Loading...</div>');
                $.get(`{{ url('/') }}/api/permissions/by-role/${roleId}`, function(res) {
                    renderPermissionsModal(res, roleId);
                });
            });

            // Assign permissions button for each user
            $(document).on("click", ".assignPerm", function() {
                let userId = $(this).data("id");
                let user = users.find(u => u.id == userId);
                if (!user) return toastr.error("User not found!");
                if (!user.role_id) return toastr.error("Assign role first!");

                $.get("{{ url('/') }}/api/permissions/by-role/" + user.role_id, function(res) {
                    renderPermissionsModal(res, user.role_id);
                });
            });

            // Render permissions modal dynamically
            function renderPermissionsModal(res, roleId) {
                console.log(res);

                let html = '<div class="row">';
                res.modules.forEach(m => {
                    html += `<div class="col-md-4"><div class="permission-card"><h5>${m.module}</h5>`;
                    m.permissions.forEach(p => {
                        html += `<div class="form-check">
                            <input type="checkbox" class="form-check-input perm-chk" value="${p.id}" ${p.checked ? 'checked' : ''}>
                            <label class="form-check-label">${p.name}</label>
                         </div>`;
                    });
                    html += '</div></div>';
                });
                html += '</div>';
                html +=
                    `<button class="btn btn-primary mt-3 d-none" id="savePermissions" data-role-id="${roleId}">Save Permissions</button>`;
                $('#permissionModal .modal-body').html(html);

                const permissionModal = new bootstrap.Modal(document.getElementById('permissionModal'));
                permissionModal.show();
            }

            // Save role permissions
            $(document).on('click', '#savePermissions', function() {
                const roleId = $(this).data('role-id');
                if (!roleId) return toastr.error('Role not found!');
                const perms = [];
                $('.perm-chk:checked').each(function() {
                    perms.push($(this).val());

                });

                $.post("{{ url('/') }}/api/permissions/save-role", {
                    _token: '{{ csrf_token() }}',
                    role_id: roleId,
                    permissions: perms
                }, function(res) {
                    toastr.success(res.message || 'Permissions saved successfully');
                    $('#permissionModal').modal('hide');
                    loadUsers();
                });
            });
            
            $(document).on('change', '#importFile', function () {
                let file = this.files[0];
                if (file) {
                    $('#fileNameDisplay span').text(file.name);
                    $('#fileNameDisplay').removeClass('d-none');
                }
            });
            
            // ── Drag & Drop ──
            let dropZone = document.getElementById('dropZone');
            if (dropZone) {
                dropZone.addEventListener('dragover', function (e) {
                    e.preventDefault();
                    this.classList.add('drag-over');
                });
                dropZone.addEventListener('dragleave', function () {
                    this.classList.remove('drag-over');
                });
                dropZone.addEventListener('drop', function (e) {
                    e.preventDefault();
                    this.classList.remove('drag-over');
                    let file = e.dataTransfer.files[0];
                    if (file) {
                        // Assign to input
                        let dt = new DataTransfer();
                        dt.items.add(file);
                        document.getElementById('importFile').files = dt.files;
                        $('#fileNameDisplay span').text(file.name);
                        $('#fileNameDisplay').removeClass('d-none');
                    }
                });
            }
            
            // ── Open modal ──
            $('#importUserBtn').click(function () {
                $('#importForm')[0].reset();
                $('#fileNameDisplay').addClass('d-none');
                resetImportLoader();
                $('#importModal').modal('show');
            });
            
            // ── Reset loader to initial state ──
            function resetImportLoader() {
                $('#importFormWrapper').removeClass('d-none');
                $('#importLoaderWrapper').addClass('d-none');
                $('#importProgressBar').css('width', '0%');
                $('#importProgressText').text('Uploading file...');
                ['step1','step2','step3','step4'].forEach((s, i) => {
                    let el = $('#' + s);
                    el.removeClass('done active').css('opacity', i === 0 ? '1' : '0.25');
                    el.find('.step-icon').html(
                        i === 0
                            ? '<span class="spinner-border spinner-border-sm text-muted"></span>'
                            : '<i class="fa fa-circle text-muted" style="font-size:12px"></i>'
                    );
                });
            }
            
            // ── Animate steps during upload ──
            function animateStep(stepId, prevStepId) {
                if (prevStepId) {
                    let prev = $('#' + prevStepId);
                    prev.addClass('done active').css('opacity', '1');
                    prev.find('.step-icon').html('<i class="fa fa-check-circle text-success"></i>');
                }
                let curr = $('#' + stepId);
                curr.addClass('active').css('opacity', '1');
                curr.find('.step-icon').html('<span class="spinner-border spinner-border-sm text-success"></span>');
            }
            
            // ── Submit ──
            $('#importForm').submit(function (e) {
                e.preventDefault();
            
                let formData = new FormData(this);
            
                // Show loader
                $('#importFormWrapper').addClass('d-none');
                $('#importLoaderWrapper').removeClass('d-none');
            
                // Simulate step progression with timers (visual polish while waiting for server)
                let timers = [];
                timers.push(setTimeout(() => { $('#importProgressBar').css('width', '25%'); animateStep('step1', null); }, 200));
                timers.push(setTimeout(() => { $('#importProgressBar').css('width', '50%'); animateStep('step2', 'step1'); $('#importProgressText').text('Validating data...'); }, 1200));
                timers.push(setTimeout(() => { $('#importProgressBar').css('width', '75%'); animateStep('step3', 'step2'); $('#importProgressText').text('Creating accounts...'); }, 2400));
                timers.push(setTimeout(() => { $('#importProgressBar').css('width', '90%'); animateStep('step4', 'step3'); $('#importProgressText').text('Sending welcome emails...'); }, 3600));
            
                $.ajax({
                    url: "{{ url('/') }}/api/users/import",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (res) {
                        timers.forEach(t => clearTimeout(t));
            
                        // Complete all steps
                        $('#importProgressBar').css('width', '100%').removeClass('progress-bar-animated');
                        $('#importProgressText').text('Import complete!');
                        ['step1','step2','step3','step4'].forEach(s => {
                            let el = $('#' + s);
                            el.addClass('done active').css('opacity','1');
                            el.find('.step-icon').html('<i class="fa fa-check-circle text-success"></i>');
                            el.find('span:last-child').css('color','#198754');
                        });
            
                        // Brief pause so user sees 100%, then close
                        setTimeout(() => {
                            $('#importModal').modal('hide');
                            resetImportLoader();
                            toastr.success(res.message || 'Users imported successfully!');
                            loadUsers();
                        }, 800);
                    },
                    error: function (xhr) {
                        timers.forEach(t => clearTimeout(t));
            
                        // Show form back with error
                        resetImportLoader();
            
                        if (xhr.status === 422 && xhr.responseJSON?.errors) {
                            toastr.error('Some rows failed validation. Please check your Excel file.');
                            console.table(xhr.responseJSON.errors);
                        } else {
                            toastr.error(xhr.responseJSON?.message || 'Import failed. Please try again.');
                        }
                    }
                });
            });
        });
    </script>
@endpush
