@extends('layouts.app', ['active' => 'kpi', 'initials' => 'NA'])
@section('title', 'KPI & Performance — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Business / KPI &amp; Performance</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">KPI &amp; Performance</h1></div>
    <div class="card" style="overflow-x:auto">
        <table>
            <thead><tr><th>Team</th><th>Lead</th><th>On-time delivery</th><th>KPI Score</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($kpis as $k)
                    <tr>
                        <td style="font-weight:600">{{ $k['team'] }}</td>
                        <td>{{ $k['lead'] }}</td>
                        <td>{{ $k['delivery'] }}</td>
                        <td class="h" style="font-weight:700">{{ $k['kpi'] }}</td>
                        <td><span class="pill" style="background:{{ $k['status'] === 'Needs attention' ? '#FEF2F2' : '#ECFDF5' }};color:{{ $k['status'] === 'Needs attention' ? '#B91C1C' : '#047857' }}">{{ $k['status'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
