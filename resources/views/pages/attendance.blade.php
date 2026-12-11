@extends('layouts.app', ['active' => 'attendance', 'initials' => 'FA'])

@section('title', 'Attendance — NEXORA AI')

@section('content')
    <div>
        <div class="muted" style="font-size:13px">People &amp; HR / Attendance</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Today’s attendance</h1>
    </div>

    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Employee</th><th>Department</th><th>Check-in</th><th>Status</th><th>Note</th></tr></thead>
            <tbody>
                @foreach($records as $r)
                    <tr>
                        <td style="font-weight:600">{{ $r->employee->name }}</td>
                        <td class="muted">{{ $r->employee->department }}</td>
                        <td>{{ $r->check_in ?? '—' }}</td>
                        <td>
                            @php
                                $bg = $r->status === 'present' ? '#ECFDF5' : ($r->status === 'late' ? '#FFFBEB' : ($r->status === 'on_leave' ? '#EEF0FF' : '#FEF2F2'));
                                $fg = $r->status === 'present' ? '#047857' : ($r->status === 'late' ? '#B45309' : ($r->status === 'on_leave' ? '#4338CA' : '#B91C1C'));
                            @endphp
                            <span class="pill" style="background:{{ $bg }};color:{{ $fg }}">{{ ucfirst(str_replace('_', ' ', $r->status)) }}</span>
                        </td>
                        <td class="muted">{{ $r->note }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
