@extends('layouts.app')

@section('page-title', 'Overview')
@section('page-subtitle', 'Summary for current pay period.')

@section('content')
<style>
    /* ── Dashboard Cards ── */
    .dash-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 24px;
        border: 1px solid #e8ecf0;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .dash-card:hover {
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.08);
        transform: translateY(-2px);
    }
    .dash-card .card-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 8px;
    }
    .dash-card .card-value {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }
    .dash-card .card-sub {
        font-size: 12px;
        color: #64748b;
        margin-top: 6px;
    }

    /* ── Accent Badge ── */
    .badge-up {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        background: #ecfdf5;
        color: #059669;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        margin-top: 8px;
    }
    .badge-info {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        margin-top: 8px;
    }

    /* ── Progress Bar ── */
    .progress-track {
        height: 10px;
        background: #f1f5f9;
        border-radius: 99px;
        overflow: hidden;
        display: flex;
    }
    .progress-fill-present { background: #2563eb; border-radius: 99px 0 0 99px; transition: width 0.6s ease; }
    .progress-fill-absent  { background: #ef4444; transition: width 0.6s ease; }
    .progress-fill-sick    { background: #f59e0b; transition: width 0.6s ease; }
    .progress-fill-permit  { background: #8b5cf6; border-radius: 0 99px 99px 0; transition: width 0.6s ease; }

    /* ── Stat dots ── */
    .stat-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    /* ── Table ── */
    .payroll-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .payroll-table thead th {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #94a3b8;
        padding: 12px 16px;
        text-align: left;
        border-bottom: 1px solid #e8ecf0;
    }
    .payroll-table tbody tr {
        transition: background 0.15s;
    }
    .payroll-table tbody tr:hover {
        background: #f8fafc;
    }
    .payroll-table tbody td {
        padding: 14px 16px;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* ── Status badge ── */
    .status-paid {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 6px;
    }
    .status-pending {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fef3c7;
        color: #d97706;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 6px;
    }

    /* ── Action card ── */
    .action-card {
        background: linear-gradient(135deg, #eff6ff 0%, #faf5ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 14px;
        padding: 20px;
    }
    .action-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(37,99,235,0.08);
    }
    .action-item:last-child { border-bottom: none; }
    .action-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 14px;
    }

    /* ── Pay Period Badge ── */
    .period-badge {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 16px;
        text-align: right;
    }

    /* ── Section Header ── */
    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }
    .section-link {
        font-size: 12px;
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
        transition: color 0.15s;
    }
    .section-link:hover { color: #1d4ed8; }
</style>

{{-- ══════ TOP: Overview Cards + Period Badge ══════ --}}
<div class="flex flex-col lg:flex-row gap-4 mb-6">

    {{-- Card: Total Payroll Cost --}}
    <div class="dash-card flex-1">
        <div class="card-label">Est. Total Payroll Cost</div>
        <div class="card-value">Rp {{ number_format($totalPayrollCost, 0, ',', '.') }}</div>
        <div class="badge-up">
            <i class="fi fi-rr-arrow-trend-up" style="font-size:10px; display:flex"></i>
            Active Period
        </div>
    </div>

    {{-- Card: Next Pay Date --}}
    <div class="dash-card flex-1">
        <div class="card-label">Next Pay Date</div>
        <div class="card-value" style="font-size:24px">{{ $nextPayDate->translatedFormat('M d, Y') }}</div>
        <div class="card-sub">
            <i class="fi fi-rr-clock" style="font-size:11px; vertical-align:middle; margin-right:3px"></i>
            {{ $nextPayDate->diffForHumans() }}
        </div>
    </div>

    {{-- Card: Active Employees --}}
    <div class="dash-card flex-1">
        <div class="card-label">Active Employees</div>
        <div class="card-value">{{ number_format($totalEmployees) }}</div>
        <div class="badge-info">
            <i class="fi fi-rr-users" style="font-size:10px; display:flex"></i>
            Total registered
        </div>
    </div>

    {{-- Period Badge --}}
    <div class="period-badge hidden lg:flex flex-col justify-center">
        <div style="font-size:10px; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:#94a3b8">Pay Period Ending</div>
        <div style="font-size:14px; font-weight:700; color:#0f172a; margin-top:2px">{{ now()->endOfMonth()->format('M d, Y') }}</div>
    </div>
</div>

{{-- ══════ MIDDLE ROW: Attendance + Action Required ══════ --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-4 mb-6">

    {{-- Attendance Breakdown (3 cols) --}}
    <div class="dash-card lg:col-span-3">
        <div class="section-header">
            <span class="section-title">Attendance Breakdown</span>
            <span style="font-size:12px; color:#64748b">
                <i class="fi fi-rr-calendar" style="font-size:11px; vertical-align:middle; margin-right:3px"></i>
                {{ now()->translatedFormat('F Y') }}
            </span>
        </div>

        {{-- Completion bar --}}
        <div class="flex items-center justify-between mb-2">
            <span style="font-size:12px; color:#64748b">Presence Rate</span>
            <span style="font-size:14px; font-weight:700; color:#0f172a">{{ $attendancePercentage }}% Present</span>
        </div>
        <div class="progress-track mb-4">
            @if($totalAttendances > 0)
                <div class="progress-fill-present" style="width: {{ ($attendanceStats['present'] / $totalAttendances) * 100 }}%"></div>
                <div class="progress-fill-absent"  style="width: {{ ($attendanceStats['absent'] / $totalAttendances) * 100 }}%"></div>
                <div class="progress-fill-sick"    style="width: {{ ($attendanceStats['sick'] / $totalAttendances) * 100 }}%"></div>
                <div class="progress-fill-permit"  style="width: {{ ($attendanceStats['permit'] / $totalAttendances) * 100 }}%"></div>
            @else
                <div class="progress-fill-present" style="width: 100%; background:#e2e8f0"></div>
            @endif
        </div>

        {{-- Legend --}}
        <div class="flex flex-wrap gap-x-5 gap-y-2">
            <div class="flex items-center gap-2">
                <span class="stat-dot" style="background:#2563eb"></span>
                <span style="font-size:12px; color:#334155; font-weight:500">Present ({{ $attendanceStats['present'] }})</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="stat-dot" style="background:#ef4444"></span>
                <span style="font-size:12px; color:#334155; font-weight:500">Absent ({{ $attendanceStats['absent'] }})</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="stat-dot" style="background:#f59e0b"></span>
                <span style="font-size:12px; color:#334155; font-weight:500">Sick ({{ $attendanceStats['sick'] }})</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="stat-dot" style="background:#8b5cf6"></span>
                <span style="font-size:12px; color:#334155; font-weight:500">Permit ({{ $attendanceStats['permit'] }})</span>
            </div>
        </div>
    </div>

    {{-- Action Required (2 cols) --}}
    <div class="action-card lg:col-span-2">
        <div class="section-header" style="margin-bottom:8px">
            <span class="section-title" style="font-size:15px">Action Required</span>
        </div>

        <div class="action-item">
            <div class="action-icon" style="background:#fee2e2; color:#ef4444">
                <i class="fi fi-rr-triangle-warning" style="display:flex"></i>
            </div>
            <div>
                <div style="font-size:13px; font-weight:600; color:#0f172a">{{ $attendanceStats['absent'] }} Absent Today</div>
                <div style="font-size:11px; color:#64748b">Review attendance records</div>
            </div>
        </div>

        <div class="action-item">
            <div class="action-icon" style="background:#dbeafe; color:#2563eb">
                <i class="fi fi-rr-money-check-edit" style="display:flex"></i>
            </div>
            <div>
                <div style="font-size:13px; font-weight:600; color:#0f172a">Rp {{ number_format($totalAllowance, 0, ',', '.') }} Allowances</div>
                <div style="font-size:11px; color:#64748b">Pending allowance verification</div>
            </div>
        </div>

        <div class="action-item">
            <div class="action-icon" style="background:#fef3c7; color:#d97706">
                <i class="fi fi-rr-receipt" style="display:flex"></i>
            </div>
            <div>
                <div style="font-size:13px; font-weight:600; color:#0f172a">Rp {{ number_format($totalDeduction, 0, ',', '.') }} Deductions</div>
                <div style="font-size:11px; color:#64748b">Total deductions this period</div>
            </div>
        </div>

        <a href="/payroll" style="display:block; text-align:center; font-size:12px; font-weight:700; color:#2563eb; letter-spacing:0.04em; text-transform:uppercase; margin-top:12px; text-decoration:none; padding:8px; border-radius:8px; transition:background 0.15s"
           onmouseover="this.style.background='rgba(37,99,235,0.06)'" onmouseout="this.style.background='transparent'">
            View All Tasks
        </a>
    </div>
</div>

{{-- ══════ BOTTOM: Recent Payroll Runs ══════ --}}
<div class="dash-card">
    <div class="section-header">
        <span class="section-title">Recent Payroll Runs</span>
        <a href="/payroll" class="section-link">View History →</a>
    </div>

    <div style="overflow-x:auto">
        <table class="payroll-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Period</th>
                    <th>Allowance</th>
                    <th>Deduction</th>
                    <th>Net Salary</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPayrolls as $payroll)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div style="width:32px; height:32px; border-radius:8px; background:#eff6ff; display:flex; align-items:center; justify-content:center; flex-shrink:0">
                                <i class="fi fi-rr-user" style="display:flex; font-size:13px; color:#2563eb"></i>
                            </div>
                            <span style="font-weight:600">{{ $payroll->employee->user->name ?? '-' }}</span>
                        </div>
                    </td>
                    <td>{{ $payroll->period }}</td>
                    <td style="color:#059669; font-weight:500">+Rp {{ number_format($payroll->allowance, 0, ',', '.') }}</td>
                    <td style="color:#ef4444; font-weight:500">-Rp {{ number_format($payroll->deduction, 0, ',', '.') }}</td>
                    <td style="font-weight:700; color:#0f172a">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</td>
                    <td>
                        <span class="status-paid">
                            <i class="fi fi-sr-check-circle" style="font-size:10px; display:flex"></i>
                            Paid
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:32px; color:#94a3b8">
                        <i class="fi fi-rr-folder-open" style="display:block; font-size:28px; margin-bottom:8px"></i>
                        No payroll data available yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
