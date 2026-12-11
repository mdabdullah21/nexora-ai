@extends('layouts.app', ['active' => 'tasks', 'initials' => 'NA'])
@section('title', 'Tasks — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Workspace / Tasks</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Tasks ({{ count($tasks) }})</h1></div>
    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Task</th><th>Project</th><th>Assignee</th><th>Priority</th><th>Due</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($tasks as $t)
                    <tr>
                        <td style="font-weight:600">{{ $t['title'] }}</td>
                        <td class="muted">{{ $t['project'] }}</td>
                        <td>{{ $t['assignee'] }}</td>
                        <td><span class="pill" style="background:{{ $t['priority'] === 'High' ? '#FEF2F2' : '#F1F5F9' }};color:{{ $t['priority'] === 'High' ? '#B91C1C' : '#334155' }}">{{ $t['priority'] }}</span></td>
                        <td class="muted">{{ $t['due'] }}</td>
                        <td><span class="pill" style="background:{{ $t['status'] === 'Overdue' ? '#FEF2F2' : ($t['status'] === 'Done' ? '#ECFDF5' : '#EEF0FF') }};color:{{ $t['status'] === 'Overdue' ? '#B91C1C' : ($t['status'] === 'Done' ? '#047857' : '#4338CA') }}">{{ $t['status'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
