<div>
    <style>
        .panel-card { background:#fff; border-radius:14px; border:1px solid #e8ecf0; overflow:hidden; }
        .panel-header { padding:20px 24px; border-bottom:1px solid #e8ecf0; }
        .panel-header h3 { font-size:16px; font-weight:700; color:#0f172a; margin:0; }
        .panel-header p { font-size:12px; color:#64748b; margin-top:2px; }
        .data-table { width:100%; border-collapse:separate; border-spacing:0; }
        .data-table thead th { font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#94a3b8; padding:12px 16px; text-align:left; border-bottom:1px solid #e8ecf0; background:#f8fafc; }
        .data-table tbody tr { transition:background .15s; }
        .data-table tbody tr:hover { background:#f1f5f9; }
        .data-table tbody td { padding:14px 16px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
        .status-present { padding:4px 10px; background:#ecfdf5; color:#059669; border-radius:6px; font-size:11px; font-weight:600; }
        .status-absent { padding:4px 10px; background:#fef2f2; color:#dc2626; border-radius:6px; font-size:11px; font-weight:600; }
        .status-sick { padding:4px 10px; background:#fef3c7; color:#d97706; border-radius:6px; font-size:11px; font-weight:600; }
        .status-permit { padding:4px 10px; background:#ede9fe; color:#7c3aed; border-radius:6px; font-size:11px; font-weight:600; }
    </style>

    <div class="panel-card">
        <div class="panel-header">
            <h3>Attendance Records</h3>
            <p>View all attendance records from employees.</p>
        </div>
        <div style="overflow-x:auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $item)
                    <tr>
                        <td style="font-weight:600;color:#94a3b8">{{ $loop->iteration }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div style="width:32px;height:32px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#2563eb">{{ strtoupper(substr($item->user->name,0,2)) }}</div>
                                <span style="font-weight:600;color:#0f172a">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $item->date }}</td>
                        <td>
                            @if($item->status == 'present')<span class="status-present">Present</span>
                            @elseif($item->status == 'absent')<span class="status-absent">Absent</span>
                            @elseif($item->status == 'sick')<span class="status-sick">Sick</span>
                            @else <span class="status-permit">Permit</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;padding:48px;color:#94a3b8">
                            <i class="fi fi-rr-calendar" style="display:block;font-size:32px;margin-bottom:12px"></i>
                            <p style="font-size:14px;font-weight:600">No attendance records</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
