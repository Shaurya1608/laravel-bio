@extends('super_admin_layout.main')
@section('template_title')
    User Activity Log
@endsection
@section('content')
    @push('css_scr_link')
        <style>
            td,
            th {
                vertical-align: middle;
            }

            .table-responsive {
                max-height: 80vh;
                overflow: auto;
            }

            .text-truncate {
                max-width: 150px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
        </style>
    @endpush

    <div class="container-fluid">
        <h3 class="mb-4">User Activity Log</h3>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="activityTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Activity</th>
                        <th>Table</th>
                        <th>IP</th>
                        <th>URL</th>
                        <th>Record Data</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activities as $activity)
                        <tr>
                            <td>{{ $activity->id }}</td>
                            <td>{{ $activity->user_id ?? 'Guest' }}</td>
                            <td>
                                <span
                                    class="badge
                    @if ($activity->activity == 'login') bg-success
                    @elseif($activity->activity == 'logout') bg-secondary
                    @elseif($activity->activity == 'add') bg-primary
                    @elseif($activity->activity == 'edit') bg-warning text-dark
                    @elseif($activity->activity == 'delete') bg-danger
                    @else bg-info @endif">
                                    {{ ucfirst($activity->activity) }}
                                </span>
                            </td>
                            <td>{{ $activity->table_name ?? '-' }}</td>
                            <td>{{ $activity->ip }}</td>
                            <td class="text-truncate">{{ $activity->url }}</td>
                            <td>
                                @if ($activity->record_data)
                                    <button class="btn btn-sm btn-outline-primary view-data-btn"
                                        data-json='@json($activity->record_data)'>View</button>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($activity->created_at)->format('d M Y, h:i A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="dataModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Record Data</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Key</th>
                                <th>Old</th>
                                <th>New</th>
                            </tr>
                        </thead>
                        <tbody id="jsonContent"></tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scr')
<script>
    // Recursive function for old/new comparison
    function renderOldNewTable(parsed) {
        let html = '';

        if(parsed.old && parsed.new) {
            let allKeys = Array.from(new Set([...Object.keys(parsed.old), ...Object.keys(parsed.new)]));
            allKeys.forEach(key => {
                let oldVal = parsed.old[key];
                let newVal = parsed.new[key];

                if(typeof oldVal === 'object' && oldVal !== null) oldVal = JSON.stringify(oldVal, null, 4);
                if(typeof newVal === 'object' && newVal !== null) newVal = JSON.stringify(newVal, null, 4);

                html += `<tr>
                            <th style="width:30%">${key}</th>
                            <td>${oldVal === null ? 'null' : oldVal}</td>
                            <td>${newVal === null ? 'null' : newVal}</td>
                         </tr>`;
            });
        } else {
            $.each(parsed, function(key, value){
                if(typeof value === 'object' && value !== null) value = JSON.stringify(value, null, 4);
                html += `<tr>
                            <th style="width:30%">${key}</th>
                            <td colspan="2">${value === null ? 'null' : value}</td>
                         </tr>`;
            });
        }

        return html;
    }

    $(document).on('click', '.view-data-btn', function() {
        let jsonData = $(this).attr('data-json');

        // Decode HTML entities
        jsonData = $('<textarea/>').html(jsonData).text();

        if (jsonData.startsWith('"') && jsonData.endsWith('"')) {
            jsonData = jsonData.slice(1, -1).replace(/\\"/g, '"');
        }

        let parsed;
        try { parsed = JSON.parse(jsonData); }
        catch(e) { parsed = jsonData; }

        $('#jsonContent').empty();

        if(typeof parsed === 'object') {
            $('#jsonContent').append(renderOldNewTable(parsed));
        } else {
            $('#jsonContent').append(`<tr><td colspan="3">${parsed}</td></tr>`);
        }

        new bootstrap.Modal(document.getElementById('dataModal')).show();
    });

    // Initialize DataTable
    $(document).ready(function(){
        $('#activityTable').DataTable({
            pageLength: 10,
            order: [[0, 'desc']]
        });
    });
</script>
@endpush
