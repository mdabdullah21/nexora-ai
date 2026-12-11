@extends('layouts.app', ['active' => 'projects', 'initials' => 'NA'])
@section('title', 'Projects — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Workspace / Projects</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Projects ({{ count($projects) }})</h1></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px">
        @foreach($projects as $p)
            <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px">
                    <div><div style="font-size:16px;font-weight:600">{{ $p['name'] }}</div><div class="muted" style="font-size:12px">Lead: {{ $p['lead'] }} · {{ $p['team'] }}</div></div>
                    <span class="pill" style="background:{{ $p['bg'] }};color:{{ $p['fg'] }}">{{ $p['status'] }}</span>
                </div>
                <div style="height:8px;border-radius:99px;background:#EEF0F4"><div style="height:8px;border-radius:99px;background:#4F46E5;width:{{ $p['progress'] }}%"></div></div>
                <div style="display:flex;justify-content:space-between;font-size:12px" class="muted"><span>{{ $p['progress'] }}% complete</span><span>Due {{ $p['due'] }}</span></div>
            </div>
        @endforeach
    </div>
@endsection
