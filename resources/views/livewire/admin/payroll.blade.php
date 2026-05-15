<div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .panel-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e8ecf0;
            overflow: hidden;
        }
        .panel-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e8ecf0;
        }
        .panel-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .panel-header p {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .panel-body {
            padding: 24px;
        }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
            letter-spacing: 0.02em;
        }
        .form-input, .form-select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            color: #0f172a;
            background: #f8fafc;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-input:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
            background: #fff;
        }
        .form-input::placeholder { color: #94a3b8; }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-update {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            background: #7c3aed;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-update:hover { background: #6d28d9; }
        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .data-table thead th {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e8ecf0;
            background: #f8fafc;
        }
        .data-table tbody tr { transition: background 0.15s; }
        .data-table tbody tr:hover { background: #f1f5f9; }
        .data-table tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-delete:hover { background: #fecaca; }
        .btn-edit { background: #dbeafe; color: #2563eb; }
        .btn-edit:hover { background: #bfdbfe; }
        .btn-clear { background: #f1f5f9; color: #64748b; }
        .btn-clear:hover { background: #e2e8f0; }
        .amount-green {
            color: #059669;
            font-weight: 600;
        }
        .amount-red {
            color: #dc2626;
            font-weight: 600;
        }
        .amount-bold {
            font-weight: 700;
            color: #0f172a;
        }
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 12px;
            font-weight: 700;
            color: #2563eb;
        }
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
        .search-input {
            padding: 8px 14px 8px 36px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            width: 240px;
        }
        .search-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
            background: #fff;
        }
        .alert-error {
            padding: 12px 16px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            margin-bottom: 16px;
        }
        .alert-error li { font-size: 12px; color: #dc2626; }
        .alert-success {
            padding: 12px 16px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13px;
            color: #16a34a;
            font-weight: 600;
        }
    </style>

    {{-- Alerts --}}
    @if ($errors->any())
        <div class="alert-error">
            <ul style="list-style:none; margin:0; padding:0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('message'))
        <div class="alert-success">
            <i class="fi fi-rr-check-circle" style="margin-right:6px; vertical-align:middle"></i>
            {{ session('message') }}
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-6">

        {{-- ═══ LEFT: Form Input ═══ --}}
        <div class="w-full lg:w-80 flex-shrink-0">
            <div class="panel-card" style="position:sticky; top:24px">
                <div class="panel-header">
                    <h3>{{ $editCheck ? 'Edit Payroll' : 'Run Payroll' }}</h3>
                    <p>{{ $editCheck ? 'Update payroll entry' : 'Process new payroll' }}</p>
                </div>
                <div class="panel-body">
                    <form wire:submit.prevent='store' class="space-y-4">
                        {{-- Employee --}}
                        <div>
                            <label class="form-label">Employee</label>
                            <select wire:model='employee_id' class="form-select">
                                <option value="">--- Select Employee ---</option>
                                @foreach ($employees as $item)
                                    <option value="{{ $item->id }}">{{ $item->user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Period --}}
                        <div>
                            <label class="form-label">Period</label>
                            <input type="date" wire:model='period' class="form-input">
                        </div>

                        {{-- Allowance --}}
                        <div>
                            <label class="form-label">Allowance</label>
                            <input type="number" wire:model='allowance' placeholder="Enter allowance" class="form-input">
                        </div>

                        {{-- Deduction --}}
                        <div>
                            <label class="form-label">Deduction</label>
                            <input wire:model='deduction' type="number" placeholder="Enter deduction" class="form-input">
                        </div>

                        {{-- Button --}}
                        <div style="padding-top:8px">
                            @if ($editCheck == false)
                                <button type="submit" class="btn-primary" style="width:100%">
                                    <i class="fi fi-rr-plus" style="display:flex; font-size:12px"></i>
                                    Save Payroll
                                </button>
                            @endif
                        </div>
                    </form>

                    @if ($editCheck == true)
                        <div style="display:flex; gap:8px; margin-top:12px">
                            <button wire:click='update({{ $idEdit }})' class="btn-update" style="flex:1">
                                <i class="fi fi-rr-refresh" style="display:flex; font-size:12px"></i>
                                Update
                            </button>
                            <button wire:click='clear()' class="btn-clear" style="padding:10px 16px; border-radius:10px; border:none; cursor:pointer">
                                Cancel
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ═══ RIGHT: Data Table ═══ --}}
        <div class="flex-1 min-w-0">
            <div class="panel-card">
                <div class="panel-header">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3>Payroll Records</h3>
                            <p>Review and manage payroll runs.</p>
                        </div>
                        <div style="position:relative">
                            <i class="fi fi-rr-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); font-size:13px; color:#94a3b8; display:flex"></i>
                            <input type="text" class="search-input" placeholder="Search payroll..." wire:model.live='keyword'>
                        </div>
                    </div>
                </div>
                <div style="overflow-x:auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Period</th>
                                <th>Allowance</th>
                                <th>Deduction</th>
                                <th>Net Salary</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payrolls as $item)
                            <tr>
                                <td style="font-weight:600; color:#94a3b8">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="user-avatar">
                                            {{ strtoupper(substr($item->employee->user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div style="font-weight:600; color:#0f172a">{{ $item->employee->user->name }}</div>
                                            <div style="font-size:11px; color:#94a3b8">EMP-{{ str_pad($item->employee->id, 3, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->period }}</td>
                                <td class="amount-green">+Rp {{ number_format($item->allowance, 0, ',', '.') }}</td>
                                <td class="amount-red">-Rp {{ number_format($item->deduction, 0, ',', '.') }}</td>
                                <td class="amount-bold">Rp {{ number_format($item->net_salary, 0, ',', '.') }}</td>
                                <td>
                                    <span class="status-paid">
                                        <i class="fi fi-sr-check-circle" style="font-size:10px; display:flex"></i>
                                        Paid
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if ($editCheck == false)
                                            <button wire:click='edit({{ $item->id }})' class="btn-action btn-edit">
                                                <i class="fi fi-rr-pencil" style="display:flex; font-size:10px"></i>
                                                Edit
                                            </button>
                                        @else
                                            <button wire:click='clear()' class="btn-action btn-clear">
                                                <i class="fi fi-rr-cross-small" style="display:flex; font-size:10px"></i>
                                                Clear
                                            </button>
                                        @endif
                                        <button class="btn-action btn-delete" x-on:click="destroy({{ $item->id }})">
                                            <i class="fi fi-rr-trash" style="display:flex; font-size:10px"></i>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(count($payrolls) === 0)
                        <div style="text-align:center; padding:48px 24px; color:#94a3b8">
                            <i class="fi fi-rr-wallet" style="display:block; font-size:32px; margin-bottom:12px"></i>
                            <p style="font-size:14px; font-weight:600">No payroll records found</p>
                            <p style="font-size:12px">Process your first payroll using the form.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function destroy(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('destroy', id)
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Payroll record has been removed.',
                        icon: 'success',
                        confirmButtonColor: '#2563eb'
                    })
                }
            })
        }
    </script>
</div>