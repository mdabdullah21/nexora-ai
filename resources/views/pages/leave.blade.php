@extends('layouts.app', ['active' => 'leave', 'initials' => 'FA'])

@section('title', 'Leave Requests — NEXORA AI')

@section('content')
    <div>
        <div class="muted" style="font-size:13px">People &amp; HR / Leave Requests</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Leave requests</h1>
    </div>

    @if(session('success'))
        <div style="padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;font-size:14px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Employee</th><th>Type</th><th>Dates</th><th>Days</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                @foreach($leaves as $l)
                    <tr>
                        <td style="font-weight:600">{{ $l->employee->name }}</td>
                        <td><span class="pill" style="background:#F1F5F9;color:#334155">{{ $l->type }}</span></td>
                        <td>{{ $l->date_range }}</td>
                        <td>{{ $l->days }}</td>
                        <td class="muted">{{ $l->reason }}</td>
                        <td>
                            <span class="pill" style="background:{{ $l->status === 'approved' ? '#ECFDF5' : ($l->status === 'rejected' ? '#FEF2F2' : '#FFFBEB') }};color:{{ $l->status === 'approved' ? '#047857' : ($l->status === 'rejected' ? '#B91C1C' : '#B45309') }}">
                                {{ ucfirst($l->status) }}
                            </span>
                        </td>
                        <td style="display:flex;gap:6px">
                            @if($l->status === 'pending')
                                <form method="POST" action="{{ route('leave.update', $l) }}">@csrf<input type="hidden" name="status" value="approved"><button type="submit" class="btn btn-p" style="height:30px;padding:0 10px;font-size:12px">Approve</button></form>
                                <form method="POST" action="{{ route('leave.update', $l) }}">@csrf<input type="hidden" name="status" value="rejected"><button type="submit" class="btn" style="height:30px;padding:0 10px;font-size:12px">Reject</button></form>
                            @else
                                <span class="muted" style="font-size:12px">Reviewed</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
