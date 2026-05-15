<div class="min-h-screen bg-slate-50 font-sans text-slate-900">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/2.6.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
    
    @livewireStyles()
    @livewireScripts()

    <style>
        * { font-family: 'Inter', sans-serif; }
        .panel-card { background: #ffffff; border-radius: 14px; border: 1px solid #e8ecf0; overflow: hidden; box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05); }
        .panel-header { padding: 20px 24px; border-bottom: 1px solid #e8ecf0; }
        .panel-header h3 { font-size: 16px; font-weight: 700; color: #0f172a; margin: 0; }
        .panel-header p { font-size: 12px; color: #64748b; margin-top: 2px; }
        .panel-body { padding: 24px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-select { width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13px; color: #0f172a; background: #f8fafc; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        .form-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); background: #fff; }
        .btn-primary { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 20px; background: #2563eb; color: #fff; border: none; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.2s, transform 0.1s; width: 100%; }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .data-table thead th { font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #94a3b8; padding: 12px 16px; text-align: left; border-bottom: 1px solid #e8ecf0; background: #f8fafc; }
        .data-table tbody tr { transition: background 0.15s; }
        .data-table tbody tr:hover { background: #f1f5f9; }
        .data-table tbody td { padding: 14px 16px; font-size: 13px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .status-present { padding: 4px 10px; background: #ecfdf5; color: #059669; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .status-absent { padding: 4px 10px; background: #fef2f2; color: #dc2626; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .status-sick { padding: 4px 10px; background: #fef3c7; color: #d97706; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .status-permit { padding: 4px 10px; background: #ede9fe; color: #7c3aed; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .alert-success { padding: 12px 16px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; margin-bottom: 16px; font-size: 13px; color: #16a34a; font-weight: 600; }
    </style>

    <!-- Top Navbar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-sm flex-shrink-0" style="background: #2563eb">
                        <i class="fi fi-sr-layout-fluid" style="font-size:14px; display:flex"></i>
                    </div>
                    <span class="font-bold text-lg text-slate-800">Employee Attendance</span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-600 hidden sm:block">{{ Auth::user()->name ?? 'User' }}</span>
                    <a href="/logout" class="text-sm font-semibold text-red-600 hover:text-red-700 transition flex items-center gap-2 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg">
                        <i class="fi fi-rr-exit" style="display:flex"></i> Sign Out
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Attendance</h1>
            <p class="text-sm text-slate-500 mt-1">Submit your daily attendance and view your history.</p>
        </div>

        @if (session('message'))
            <div class="alert-success flex items-center">
                <i class="fi fi-rr-check-circle" style="margin-right:6px; display:flex"></i>
                {{ session('message') }}
            </div>
        @endif

        <div class="flex flex-col lg:flex-row gap-6">
            
            {{-- ═══ LEFT: Form Input ═══ --}}
            <div class="w-full lg:w-80 flex-shrink-0">
                <div class="panel-card" style="position:sticky; top:88px">
                    <div class="panel-header">
                        <h3>Submit Attendance</h3>
                        <p>Mark your presence for today.</p>
                    </div>
                    <div class="panel-body">
                        <form wire:submit.prevent='save' class="space-y-4">
                            <div>
                                <label class="form-label">Status</label>
                                <select wire:model="status" class="form-select">
                                    <option value="">--- Select Status ---</option>
                                    <option value="present">Present (Hadir)</option>
                                    <option value="absent">Absent (Absen)</option>
                                    <option value="sick">Sick (Sakit)</option>
                                    <option value="permit">Permit (Izin)</option>
                                </select>
                            </div>

                            <div style="padding-top:8px">
                                <button type="submit" class="btn-primary">
                                    <i class="fi fi-rr-calendar-check" style="display:flex; font-size:14px"></i>
                                    Submit Record
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ═══ RIGHT: Data Table ═══ --}}
            <div class="flex-1 min-w-0">
                <div class="panel-card">
                    <div class="panel-header">
                        <h3>Attendance History</h3>
                        <p>Recent attendance records.</p>
                    </div>
                    <div style="overflow-x:auto">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($attendances as $item)
                                <tr>
                                    <td style="font-weight:600; color:#94a3b8">{{ $loop->iteration }}</td>
                                    <td style="font-weight:500; color:#0f172a">{{ $item->date }}</td>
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
                                    <td colspan="3" style="text-align:center; padding:48px; color:#94a3b8">
                                        <i class="fi fi-rr-calendar" style="display:block; font-size:32px; margin-bottom:12px"></i>
                                        <p style="font-size:14px; font-weight:600">No attendance records yet</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>