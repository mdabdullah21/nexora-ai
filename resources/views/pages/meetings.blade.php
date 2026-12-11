@extends('layouts.app', ['active' => 'meetings', 'initials' => 'NA'])
@section('title', 'Meetings — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Workspace / Meetings</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Meetings</h1></div>
    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Meeting</th><th>Time</th><th>Host</th><th>Attendees</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($meetings as $m)
                    <tr>
                        <td style="font-weight:600">{{ $m['title'] }}</td>
                        <td>{{ $m['time'] }}</td>
                        <td>{{ $m['host'] }}</td>
                        <td class="muted">{{ $m['attendees'] }}</td>
                        <td><span class="pill" style="background:{{ $m['status'] === 'Completed' ? '#ECFDF5' : '#EEF0FF' }};color:{{ $m['status'] === 'Completed' ? '#047857' : '#4338CA' }}">{{ $m['status'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
