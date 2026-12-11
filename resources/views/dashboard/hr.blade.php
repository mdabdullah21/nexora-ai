@extends('layouts.app', ['active' => 'dashboard', 'initials' => 'FA'])

@section('title', 'HR Dashboard — NEXORA AI')

@section('content')
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="muted" style="font-size:14px">HR Manager · {{ now()->format('l, j F') }}</div>
            <h1 class="h" style="font-size:30px;font-weight:700;margin-top:4px">Good morning, Farhana</h1>
        </div>
        <div style="display:flex;gap:10px">
            <a href="{{ route('leave.index') }}" class="btn">Review leave</a>
            <a href="{{ route('employees.index') }}" class="btn btn-p">+ Add employee</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px">
        @foreach($stats as $s)
            <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:6px">
                <span class="lbl">{{ $s['l'] }}</span>
                <span class="h" style="font-size:28px;font-weight:700;color:{{ $s['c'] }}">{{ $s['v'] }}</span>
                <span class="muted" style="font-size:12px">{{ $s['n'] }}</span>
            </div>
        @endforeach
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:20px">
        <section class="card" style="grid-column:span 2;padding:0;overflow:hidden">
            <div style="padding:16px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #EEF0F4">
                <h2 class="h" style="font-size:17px;font-weight:600">Leave waiting for HR</h2>
                <a href="{{ route('leave.index') }}" style="font-size:13px;font-weight:600">Open leave</a>
            </div>
            @foreach($leave as $r)
                <div style="padding:14px 20px;border-bottom:1px solid #F0F1F5;display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                    <span style="width:36px;height:36px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $r['i'] }}</span>
                    <span style="flex:1 1 220px;display:flex;flex-direction:column">
                        <span style="font-size:14px;font-weight:600">{{ $r['n'] }} <span class="muted" style="font-weight:500">· {{ $r['t'] }}</span></span>
                        <span class="muted" style="font-size:12px">{{ $r['d'] }} · approved by team leader</span>
                    </span>
                    <span class="pill" style="background:#F1F5F9;color:#334155">{{ $r['type'] }}</span>
                </div>
            @endforeach
        </section>

        <section class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
            <h2 class="h" style="font-size:17px;font-weight:600">Headcount by department</h2>
            @foreach($departments as $d)
                <div style="display:flex;align-items:center;gap:10px;font-size:13px">
                    <span style="width:92px;font-weight:600">{{ $d['n'] }}</span>
                    <div style="flex:1;height:8px;border-radius:99px;background:#EEF0F4">
                        <div style="height:8px;border-radius:99px;background:#4F46E5;width:{{ $d['w'] }}%"></div>
                    </div>
                    <span style="width:28px;text-align:right;font-weight:600">{{ $d['v'] }}</span>
                </div>
            @endforeach
        </section>
    </div>
@endsection
