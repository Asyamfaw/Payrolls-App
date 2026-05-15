<div>
    <style>
        .panel-card { background:#fff; border-radius:14px; border:1px solid #e8ecf0; overflow:hidden; }
        .panel-header { padding:20px 24px; border-bottom:1px solid #e8ecf0; }
        .panel-header h3 { font-size:16px; font-weight:700; color:#0f172a; margin:0; }
        .panel-header p { font-size:12px; color:#64748b; margin-top:2px; }
        .panel-body { padding:24px; }
        .form-label { display:block; font-size:12px; font-weight:600; color:#334155; margin-bottom:6px; }
        .form-input,.form-select { width:100%; padding:10px 14px; border:1px solid #e2e8f0; border-radius:10px; font-size:13px; color:#0f172a; background:#f8fafc; outline:none; transition:border-color .2s,box-shadow .2s; }
        .form-input:focus,.form-select:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.1); background:#fff; }
        .btn-primary { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 20px; background:#2563eb; color:#fff; border:none; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; width:100%; }
        .btn-primary:hover { background:#1d4ed8; }
        .btn-update { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 20px; background:#7c3aed; color:#fff; border:none; border-radius:10px; font-size:13px; font-weight:600; cursor:pointer; }
        .btn-update:hover { background:#6d28d9; }
        .data-table { width:100%; border-collapse:separate; border-spacing:0; }
        .data-table thead th { font-size:10px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#94a3b8; padding:12px 16px; text-align:left; border-bottom:1px solid #e8ecf0; background:#f8fafc; }
        .data-table tbody tr { transition:background .15s; }
        .data-table tbody tr:hover { background:#f1f5f9; }
        .data-table tbody td { padding:14px 16px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
        .btn-action { display:inline-flex; align-items:center; gap:4px; padding:6px 12px; border:none; border-radius:6px; font-size:11px; font-weight:600; cursor:pointer; }
        .btn-delete { background:#fee2e2; color:#dc2626; }
        .btn-edit { background:#dbeafe; color:#2563eb; }
        .btn-clear { background:#f1f5f9; color:#64748b; }
        .role-admin { padding:4px 10px; background:#fef3c7; color:#d97706; border-radius:6px; font-size:11px; font-weight:600; }
        .role-user { padding:4px 10px; background:#dbeafe; color:#2563eb; border-radius:6px; font-size:11px; font-weight:600; }
        .search-box { padding:8px 14px 8px 36px; border:1px solid #e2e8f0; border-radius:10px; font-size:13px; background:#f8fafc; outline:none; width:220px; }
        .search-box:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.1); }
        .alert-err { padding:12px 16px; background:#fef2f2; border:1px solid #fecaca; border-radius:10px; margin-bottom:16px; }
        .alert-ok { padding:12px 16px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; margin-bottom:16px; font-size:13px; color:#16a34a; font-weight:600; }
    </style>

    @if ($errors->any())
        <div class="alert-err"><ul style="list-style:none;margin:0;padding:0">@foreach ($errors->all() as $error)<li style="font-size:12px;color:#dc2626">{{ $error }}</li>@endforeach</ul></div>
    @endif
    @if (session('message'))
        <div class="alert-ok">{{ session('message') }}</div>
    @endif

    <div class="flex flex-col lg:flex-row gap-6">
        <div class="w-full lg:w-80 flex-shrink-0">
            <div class="panel-card" style="position:sticky;top:24px">
                <div class="panel-header">
                    <h3>{{ $editCheck ? 'Edit User' : 'Add User' }}</h3>
                    <p>{{ $editCheck ? 'Update user account' : 'Create new user' }}</p>
                </div>
                <div class="panel-body">
                    <form wire:submit.prevent='store' class="space-y-4">
                        <div><label class="form-label">Name</label><input type="text" wire:model='name' class="form-input" placeholder="Full name"></div>
                        <div><label class="form-label">Email</label><input type="email" wire:model='email' class="form-input" placeholder="Email address"></div>
                        <div><label class="form-label">Password</label><input wire:model='password' type="password" placeholder="Password" class="form-input"></div>
                        <div><label class="form-label">Role</label>
                            <select wire:model='role' class="form-select">
                                <option value="">--- Select Role ---</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                            </select>
                        </div>
                        <div style="padding-top:8px">
                            @if (!$editCheck)<button type="submit" class="btn-primary"><i class="fi fi-rr-plus" style="display:flex;font-size:12px"></i> Save User</button>@endif
                        </div>
                    </form>
                    @if ($editCheck)
                        <div style="display:flex;gap:8px;margin-top:12px">
                            <button wire:click='update({{ $idEdit }})' class="btn-update" style="flex:1"><i class="fi fi-rr-refresh" style="display:flex;font-size:12px"></i> Update</button>
                            <button wire:click='clear()' style="padding:10px 16px;border-radius:10px;border:none;cursor:pointer;background:#f1f5f9;color:#64748b">Cancel</button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex-1 min-w-0">
            <div class="panel-card">
                <div class="panel-header">
                    <div class="flex items-center justify-between">
                        <div><h3>User Accounts</h3><p>Manage all system users.</p></div>
                        <div style="position:relative">
                            <i class="fi fi-rr-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);font-size:13px;color:#94a3b8;display:flex"></i>
                            <input type="text" class="search-box" placeholder="Search..." wire:model.live='keyword'>
                        </div>
                    </div>
                </div>
                <div style="overflow-x:auto">
                    <table class="data-table">
                        <thead><tr><th>#</th><th>User</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
                        <tbody>
                            @foreach ($users as $item)
                            <tr>
                                <td style="font-weight:600;color:#94a3b8">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div style="width:32px;height:32px;border-radius:50%;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#2563eb">{{ strtoupper(substr($item->name,0,2)) }}</div>
                                        <span style="font-weight:600;color:#0f172a">{{ $item->name }}</span>
                                    </div>
                                </td>
                                <td style="color:#64748b">{{ $item->email }}</td>
                                <td><span class="{{ $item->role=='admin'?'role-admin':'role-user' }}">{{ ucfirst($item->role) }}</span></td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @if (!$editCheck)<button wire:click='edit({{ $item->id }})' class="btn-action btn-edit"><i class="fi fi-rr-pencil" style="display:flex;font-size:10px"></i> Edit</button>
                                        @else <button wire:click='clear()' class="btn-action btn-clear"><i class="fi fi-rr-cross-small" style="display:flex;font-size:10px"></i> Clear</button>@endif
                                        <button class="btn-action btn-delete" wire:click='destroy({{ $item->id }})'><i class="fi fi-rr-trash" style="display:flex;font-size:10px"></i> Delete</button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>