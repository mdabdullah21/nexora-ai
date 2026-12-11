@extends('layouts.app', ['active' => 'users'])
@section('title', 'Users & Roles — NEXORA AI')
@section('content')
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div><div class="muted" style="font-size:13px">Super Admin / Users</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">User Management ({{ $users->count() }})</h1></div>
        <button type="button" class="btn btn-p" onclick="document.getElementById('new-user-form').style.display='block'">+ Create user</button>
    </div>

    @if(session('success'))
        <div style="padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;font-size:14px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div id="new-user-form" class="card" style="display:none;padding:20px">
        <form method="POST" action="{{ route('users.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;align-items:end">
            @csrf
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Name<input name="name" required placeholder="Full Name" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Email<input name="email" type="email" required placeholder="user@nexora.local" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Role
                <select name="role" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px;background:#fff">
                    <option value="employee">Employee</option>
                    <option value="lead">Team Leader</option>
                    <option value="hr">HR Manager</option>
                    <option value="ops">Operations</option>
                    <option value="super_admin">Super Admin</option>
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Password<input name="password" type="password" required placeholder="Min 6 chars" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-p">Create</button>
                <button type="button" class="btn" onclick="document.getElementById('new-user-form').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>

    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td style="font-weight:600">{{ $u->name }}</td>
                        <td class="muted">{{ $u->email }}</td>
                        <td><span class="pill" style="background:{{ $u->role === 'super_admin' ? '#EEF0FF' : '#F1F5F9' }};color:{{ $u->role === 'super_admin' ? '#4338CA' : '#334155' }}">{{ strtoupper(str_replace('_', ' ', $u->role)) }}</span></td>
                        <td class="muted">{{ $u->created_at?->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
