@extends('admin.layout')
@section('title', 'Attendance')
@section('breadcrumbs')
    <x-admin-breadcrumbs title="Attendance" />
@endsection

@section('content')
<div class="container-fluid">
<div class="card custom-card">
    <div class="card-header">
        <h3 class="card-title">Attendance Records</h3>
    </div>
    <div class="card-body">

        <!-- Filters -->
        <div class="row mb-3 g-3">
            <div class="col-md-2">
                <label class="form-label">Date</label>
                <input type="date" id="filter_date" class="form-control" value="{{ $today }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Agent</label>
                <select id="filter_agent_id" class="form-control select2">
                    <option value="">All Agents</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Company</label>
                <select id="filter_company_id" class="form-control select2">
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select id="filter_status" class="form-control">
                    <option value="">All</option>
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Shift</label>
                <select id="filter_shift" class="form-control">
                    <option value="">All</option>
                    <option value="day">Day</option>
                    <option value="night">Night</option>
                    <option value="both">Both</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-primary btn-wave w-100" onclick="applyFilters()">
                    <i class="ri-filter-line me-1"></i> Apply Filters
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="list_table" class="table table-bordered w-100">
                <thead>
                    <tr>
                        <th class="text-center">S.No</th>
                        <th>Employee</th>
                        <th>Company</th>
                        <th>Agent</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Shift</th>
                        @can('Edit Attendance')
                            <th class="text-center">Actions</th>
                        @endcan
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
</div>

<!-- Edit Attendance Modal -->
@can('Edit Attendance')
<div class="modal fade" id="editAttendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Attendance</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="edit_attendance_id">
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select id="edit_status" class="form-control" onchange="toggleShiftField()">
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                    </select>
                </div>
                <div class="mb-3" id="edit_shift_wrap">
                    <label class="form-label">Shift <span class="text-danger">*</span></label>
                    <select id="edit_shift" class="form-control">
                        <option value="day">Day</option>
                        <option value="night">Night</option>
                        <option value="both">Both</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-wave" onclick="saveAttendanceEdit()">Save</button>
            </div>
        </div>
    </div>
</div>
@endcan
@endsection

@push('scripts')
<script>
let attendanceTable;

function toggleShiftField() {
    const isPresent = $('#edit_status').val() === 'present';
    $('#edit_shift_wrap').toggle(isPresent);
    $('#edit_shift').prop('required', isPresent);
}

$(function () {
    const columns = [
        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
        {data: 'employee_name'},
        {data: 'company_name'},
        {data: 'agent_name'},
        {data: 'date', className: 'text-center'},
        {data: 'status_badge', className: 'text-center'},
        {data: 'shift_badge', className: 'text-center', orderable: false},
        @can('Edit Attendance')
        {data: 'actions', orderable: false, className: 'text-center'},
        @endcan
    ];

    attendanceTable = window.initAdminDataTable('#list_table', {
        @can('Export Attendance')
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        @endcan
        ajax: {
            url: '{{ route("admin.attendance.index") }}',
            type: 'GET',
            data: function(d) {
                d.filter_date       = $('#filter_date').val();
                d.filter_agent_id   = $('#filter_agent_id').val();
                d.filter_company_id = $('#filter_company_id').val();
                d.filter_status     = $('#filter_status').val();
                d.filter_shift      = $('#filter_shift').val();
                return d;
            }
        },
        columns: columns,
    });
});

function applyFilters() {
    attendanceTable.ajax.reload();
}

function editAttendance(id, currentStatus, currentShift) {
    $('#edit_attendance_id').val(id);
    $('#edit_status').val(currentStatus);
    if (currentShift) {
        $('#edit_shift').val(currentShift);
    }
    toggleShiftField();
    $('#editAttendanceModal').modal('show');
}

function saveAttendanceEdit() {
    const id     = $('#edit_attendance_id').val();
    const status = $('#edit_status').val();
    const shift  = status === 'present' ? $('#edit_shift').val() : null;
    $.ajax({
        url: "{{ route('admin.attendance.update', ['attendance' => '__ID__']) }}".replace('__ID__', id),
        method: 'PUT',
        data: { status: status, shift: shift, _token: '{{ csrf_token() }}' },
        success: function(res) {
            if (res.success) {
                $('#editAttendanceModal').modal('hide');
                attendanceTable.ajax.reload();
                Swal.fire({ icon: 'success', title: 'Updated', text: res.message, timer: 1500, showConfirmButton: false });
            }
        },
        error: function(xhr) {
            const msg = xhr.responseJSON?.message
                || (xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors).flat().join(' ') : 'Update failed.');
            Swal.fire({ icon: 'error', title: 'Error', text: msg });
        }
    });
}
</script>
@endpush
