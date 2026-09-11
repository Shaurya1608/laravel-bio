@extends('super_admin_layout.main')

@section('template_title')
    Admin Task Management
@endsection


@push('styles')
    <style>
        td,
        th {
            vertical-align: middle;
        }

        .table-responsive {
            max-height: 70vh;
            overflow-y: auto;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">

        <h3 class="page-title mb-4"><i class="fa fa-tasks me-2"></i>Admin Task Management</h3>

        <!-- Task Creation -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <span><i class="fa fa-plus-circle me-2"></i>Task Creation</span>
                <button class="btn btn-light btn-sm" id="addTaskBtn"><i class="fa fa-plus"></i> New Task</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered text-center mb-0" id="taskTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Role</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Task Assignment -->
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-success text-white">
                <span><i class="fa fa-user-tag me-2"></i>Task Assignment</span>
                <button class="btn btn-light btn-sm" id="assignTaskBtn"><i class="fa fa-paper-plane"></i> Assign
                    Task</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered text-center mb-0" id="assignTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Task Title</th>
                                <th>Assigned To</th>
                                <th>Assigned Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Task Modal -->
    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add Task</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="taskForm">
                        <div class="mb-3">
                            <label class="form-label">Task Title</label>
                            <input type="text" id="taskTitle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea id="taskDesc" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Assign Role</label>
                            <select id="taskRole" class="form-control" required>
                                <option value="">Select Role</option>
                                <option value="Sales Team">Sales Team</option>
                                <option value="Manager">Manager</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" id="taskDate" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select id="taskStatus" class="form-control">
                                <option value="Pending">Pending</option>
                                {{-- <option value="In Progress">In Progress</option>
                                <option value="Completed">Completed</option> --}}
                            </select>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-4">Save Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign Modal -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Assign Task</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="assignForm">
                        <div class="mb-3">
                            <label class="form-label">Select Task</label>
                            <select id="assignTaskSelect" class="form-control" required></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Role</label>
                            <select id="assignRole" class="form-control" required disabled>
                                <option value="">Select Role</option>
                                <option value="Sales Team">Sales Team</option>
                                <option value="Manager">Manager</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select User</label>
                            <select id="assignUser" class="form-control" required></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Assigned Date</label>
                            <input type="date" id="assignDate" class="form-control" required
                                value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success px-4">Assign</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scr')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {

            loadTasks();
            loadAssignments();

            function loadRoles() {
                $.ajax({
                    url: "{{ url('/') }}/api/roles/list",
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        $('#taskRole, #assignRole').empty().append(
                            `<option value="">-- Select Role --</option>`);
                        res.forEach(r => $('#taskRole, #assignRole').append(
                            `<option value="${r.id}">${r.name}</option>`));
                    },
                    error: function(xhr) {
                        toastr.error('Failed to load roles: ' + xhr.statusText);

                    }
                });
            }

            loadRoles();
            // Open Task Modal
            $('#addTaskBtn').click(() => {
                $('#taskForm')[0].reset();
                $('#taskModal').modal('show');
            });

            // Save Task
            $('#taskForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ url('/api/task/save') }}",
                    method: 'POST',
                    data: {
                        title: $('#taskTitle').val(),
                        description: $('#taskDesc').val(),
                        role: $('#taskRole').val(),
                        due_date: $('#taskDate').val(),
                        status: $('#taskStatus').val(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('✅ Success', res.message, 'success');
                            $('#taskModal').modal('hide');
                            loadTasks();
                        }
                    },
                    error: function() {
                        Swal.fire('❌ Error', 'Something went wrong', 'error');
                    }
                });
            });

            // Open Assign Modal
            $('#assignTaskBtn').click(() => {
                $('#assignForm')[0].reset();
                loadUnassignedTasks();
                $('#assignModal').modal('show');
                users = [];
                $('#assignUser').empty().append('<option value="">No User Found</option>');
            });

            let users = [];
            $('#assignRole').change(function() {
                let role = $(this).val();


                // if (role === 'Sales Team') users = ['Rahul', 'Sneha', 'Ajay'];
                // else if (role === 'Manager') users = ['Vikas', 'Neha'];
                // else if (role === 'Staff') users = ['Amit', 'Priya', 'Deepak'];


                // alert(users)
            });
            $('#assignTaskSelect').change(function() {
                const role = $(this).find(':selected').data('role');
                users = [];
                if (role) {
                    $.get("{{ url('/api/task/users/') }}/" + role, function(user) {
                        users = user;
                        $('#assignRole').val(role);
                        $('#assignUser').empty().append('<option value="">Select User</option>');
                        users.forEach(u => $('#assignUser').append(
                            `<option value="${u.id}">${u.name}</option>`));

                    });
                }


            });

            // Save Assignment
            // Save Assignment
            $('#assignForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ url('/api/task/assign') }}",
                    method: 'POST',
                    data: {
                        task_id: $('#assignTaskSelect').val(),
                        assigned_to: $('#assignUser').val(),
                        assigned_date: $('#assignDate').val(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('✅ Success', res.message, 'success');
                            $('#assignModal').modal('hide');
                            loadAssignments();
                        } else {
                            Swal.fire('⚠️ Warning', res.message, 'warning');
                        }
                    },
                    error: function() {
                        Swal.fire('❌ Error', 'Assignment failed', 'error');
                    }
                });
            });


            // Load All Tasks
            function loadTasks() {
                $.get("{{ url('/api/tasks') }}", function(data) {
                    let rows = '';
                    data.forEach((t, i) => {
                        rows += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${t.title}</td>
                    <td>${t.description || '-'}</td>
                    <td>${t.role}</td>
                    <td>${t.due_date}</td>
                    <td>${t.status}</td>
                </tr>`;
                    });
                    $('#taskTable tbody').html(rows);
                });
            }

            // Load Unassigned Tasks
            function loadUnassignedTasks() {
                $.get("{{ url('/api/tasks/unassigned') }}", function(data) {
                    $('#assignTaskSelect').empty().append('<option value="">Select Task</option>');
                    data.forEach(t => {
                        $('#assignTaskSelect').append(
                            `<option value="${t.id}" data-role="${t.role}" >${t.title}</option>`
                        );
                    });



                });
            }

            // Load Assignments
            function loadAssignments() {
                $.get("{{ url('/api/assignments') }}", function(data) {
                    let rows = '';
                    data.forEach((a, i) => {
                        rows += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${a.task_name}</td>
                    <td>${a.assigned_user || a.assigned_to || 'Unassigned'}</td>
                    <td>${a.assigned_date}</td>
                </tr>`;
                    });
                    $('#assignTable tbody').html(rows);
                });
            }

        });
    </script>
@endpush
