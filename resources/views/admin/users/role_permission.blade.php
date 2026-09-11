@extends('super_admin_layout.main')

@section('template_title')
    Role Permissions Management
@endsection

@section('content')
@push('css_scr_link')
<style>
    body {
        background-color: #f4f6f9;
    }
    .card {
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        margin-bottom: 20px;
    }
    .card-header {
        background: #0d6efd;
        color: #fff;
        border-radius: 12px 12px 0 0;
        font-weight: 600;
    }
    .permission-card {
        background: #fff;
        border-radius: 10px;
        padding: 18px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    .permission-card:hover {
        box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }
    .permission-card h5 {
        font-size: 16px;
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 12px;
    }
    .form-check-label {
        font-size: 14px;
        cursor: pointer;
    }
    .modal-body {
        max-height: 75vh;
        overflow-y: auto;
    }
    #viewPermissionsBtn {
        margin-top: 28px;
    }
</style>
@endpush

<div class="container py-4">
    <h3 class="fw-bold mb-4"><i class="fa fa-lock me-2"></i>Role Permissions Management</h3>

    <div class="card">
        <div class="card-body row g-3 align-items-end">
            <div class="col-md-4">
                <label for="roleSelect" class="form-label fw-semibold">Select Role</label>
                <select id="roleSelect" class="form-control">
                    <option value="">-- Select Role --</option>
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary" id="viewPermissionsBtn">
                    <i class="fa fa-eye me-1"></i> Manage Permissions
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Permission Modal -->
<div class="modal fade" id="permissionModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fa fa-lock me-2"></i>Assign Permissions</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Permission cards will be dynamically injected here -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('scr')
<script>
$(document).ready(function() {

    // Load roles into dropdown
    function loadRoles() {
        $.ajax({
            url: "{{ url('/') }}/api/roles/list",
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                $('#roleSelect').empty().append(`<option value="">-- Select Role --</option>`);
                res.forEach(r => $('#roleSelect').append(`<option value="${r.id}">${r.name}</option>`));
            },
            error: function(xhr) {
                toastr.error('Failed to load roles: ' + xhr.statusText);

            }
        });
    }

    loadRoles();

    // View / Edit permissions
    $('#viewPermissionsBtn').click(function() {
        const roleId = $('#roleSelect').val();
        if(!roleId) return toastr.error('Select a role first!');

        $('#permissionModal .modal-body').html('<div class="text-center py-4">Loading permissions...</div>');

        $.ajax({
            url: `{{ url('/') }}/api/permissions/by-role/${roleId}`,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                let html = '<div class="row g-3">';
                res.modules.forEach(m => {
                    html += `<div class="col-md-4 col-sm-6">
                                <div class="permission-card">
                                    <h5>${m.module}</h5>`;
                    m.permissions.forEach(p => {
                        html += `<div class="form-check">
                                    <input type="checkbox" class="form-check-input perm-chk" value="${p.id}" ${p.checked ? 'checked' : ''} id="perm-${p.id}">
                                    <label class="form-check-label" for="perm-${p.id}">${p.name}</label>
                                </div>`;
                    });
                    html += `</div></div>`;
                });
                html += '</div>';
                html += `<div class="text-end mt-3">
                            <button class="btn btn-success" id="saveRolePermissions">
                                <i class="fa fa-save me-1"></i> Save Permissions
                            </button>
                         </div>`;

                $('#permissionModal .modal-body').html(html);
                const permissionModal = new bootstrap.Modal(document.getElementById('permissionModal'));
                permissionModal.show();
            },
            error: function(xhr) {
                toastr.error('Error loading permissions: ' + xhr.statusText);
            }
        });
    });

    // Save role permissions
    $(document).on('click','#saveRolePermissions',function() {
        const roleId = $('#roleSelect').val();
        if(!roleId) return toastr.error('Select a role first!');

        let perms = [];
        $('.perm-chk:checked').each(function(){
            perms.push($(this).val());
        });

        $.ajax({
            url: "{{ url('/') }}/api/permissions/save-role",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                role_id: roleId,
                permissions: perms
            },
            dataType: 'json',
            success: function(res){
                toastr.success(res.message || 'Permissions saved successfully');
                const permissionModal = bootstrap.Modal.getInstance(document.getElementById('permissionModal'));
                permissionModal.hide();
            },
            error: function(xhr){
                toastr.error('Error saving permissions: ' + xhr.responseText);
            }
        });
    });

});
</script>
@endpush
