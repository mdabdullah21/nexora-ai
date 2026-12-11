@extends('layouts.app', ['active' => 'audit', 'initials' => 'MA'])
@section('title', 'Audit Log — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Company / Audit Log</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">System Audit Log</h1></div>
    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Time</th><th>Actor</th><th>Action</th><th>Module</th></tr></thead>
            <tbody>
                @foreach($logs as $l)
                    <tr><td class="muted">{{ $l['time'] }}</td><td style="font-weight:600">{{ $l['actor'] }}</td><td>{{ $l['action'] }}</td><td><span class="pill" style="background:#EEF0FF;color:#4338CA">{{ $l['target'] }}</span></td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
