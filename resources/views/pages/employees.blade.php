@extends('layouts.app', ['active' => 'employees', 'initials' => 'FA'])

@section('title', 'Employees — NEXORA AI')

@section('content')
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="muted" style="font-size:13px">People &amp; HR / Employees</div>
            <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Employees ({{ $employees->count() }})</h1>
        </div>
        <button type="button" class="btn btn-p" onclick="document.getElementById('new-emp-form').style.display='block'">+ Add employee</button>
    </div>

    @if(session('success'))
        <div style="padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;font-size:14px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div id="new-emp-form" class="card" style="display:none;padding:20px">
        <form method="POST" action="{{ route('employees.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;align-items:end">
            @csrf
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Full Name<input name="name" required placeholder="e.g. Arif Hossain" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Department<input name="department" required placeholder="Product / Delivery" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Role<input name="role" required placeholder="Software Engineer" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Email<input name="email" type="email" required placeholder="arif@nexora.local" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-p">Save</button>
                <button type="button" class="btn" onclick="document.getElementById('new-emp-form').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>

    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Code</th><th>Employee</th><th>Department</th><th>Role</th><th>Office Data</th><th>Status</th><th>Profile</th></tr></thead>
            <tbody>
                @php $totalDocs = count(\App\Models\Employee::requiredDocuments()); @endphp
                @foreach($employees as $e)
                    @php
                        $docs = $e->documents ?? [];
                        $doneCount = collect($docs)->filter()->count();
                        $pct = $totalDocs > 0 ? round(($doneCount / $totalDocs) * 100) : 0;
                    @endphp
                    <tr>
                        <td class="muted">{{ $e->code }}</td>
                        <td style="font-weight:600;display:flex;align-items:center;gap:10px">
                            <span style="width:30px;height:30px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $e->initials }}</span>
                            <a href="{{ route('employees.show', $e) }}" style="color:inherit">{{ $e->name }}</a>
                        </td>
                        <td>{{ $e->department }} <span class="muted">· {{ $e->team }}</span></td>
                        <td>{{ $e->role }}</td>
                        <td style="min-width:150px">
                            <div style="display:flex;align-items:center;gap:8px">
                                <div style="flex:1;height:7px;border-radius:99px;background:#EEF0F4">
                                    <div class="anim-bar" style="height:7px;border-radius:99px;background:{{ $doneCount === $totalDocs ? '#059669' : '#4F46E5' }};width:{{ $pct }}%"></div>
                                </div>
                                <span style="font-size:12px;font-weight:600;color:{{ $doneCount === $totalDocs ? '#047857' : '#B45309' }}">{{ $doneCount }}/{{ $totalDocs }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="pill" style="background:{{ $e->status === 'active' ? '#ECFDF5' : ($e->status === 'probation' ? '#EEF0FF' : '#FFFBEB') }};color:{{ $e->status === 'active' ? '#047857' : ($e->status === 'probation' ? '#4338CA' : '#B45309') }}">
                                {{ ucfirst(str_replace('_', ' ', $e->status)) }}
                            </span>
                        </td>
                        <td><a href="{{ route('employees.show', $e) }}" class="btn" style="height:30px;padding:0 10px;font-size:12px">View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
