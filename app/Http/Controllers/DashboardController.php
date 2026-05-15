<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total payroll cost (sum of all net_salary)
        $totalPayrollCost = Payroll::sum('net_salary');

        // Total active employees
        $totalEmployees = Employee::count();

        // Recent payroll runs (5 terbaru)
        $recentPayrolls = Payroll::with('employee.user')
            ->latest()
            ->take(5)
            ->get();

        // Next pay date: estimasi dari payroll terakhir + 1 bulan
        $lastPayroll = Payroll::latest()->first();
        $nextPayDate = $lastPayroll 
            ? Carbon::parse($lastPayroll->created_at)->addMonth() 
            : Carbon::now();

        // Statistik kehadiran bulan ini
        $currentMonth = Carbon::now()->format('Y-m');
        $attendances = Attendance::where('date', 'like', $currentMonth . '%')->get();
        $totalAttendances = $attendances->count();

        $attendanceStats = [
            'present' => $attendances->where('status', 'present')->count(),
            'absent'  => $attendances->where('status', 'absent')->count(),
            'sick'    => $attendances->where('status', 'sick')->count(),
            'permit'  => $attendances->where('status', 'permit')->count(),
        ];

        // Persentase kehadiran
        $attendancePercentage = $totalAttendances > 0 
            ? round(($attendanceStats['present'] / $totalAttendances) * 100, 1) 
            : 0;

        // Total allowance & deduction bulan ini
        $totalAllowance = Payroll::sum('allowance');
        $totalDeduction = Payroll::sum('deduction');

        return view('admin.index', compact(
            'totalPayrollCost',
            'totalEmployees',
            'recentPayrolls',
            'nextPayDate',
            'attendanceStats',
            'attendancePercentage',
            'totalAttendances',
            'totalAllowance',
            'totalDeduction'
        ));
    }
}
