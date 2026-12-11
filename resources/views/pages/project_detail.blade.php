@extends('layouts.app', ['active' => 'projects', 'initials' => 'NA'])
@section('title', 'Project Detail — NEXORA AI')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center">
        <div><div class="muted" style="font-size:13px"><a href="{{ route('projects.index') }}">Projects</a> / Atlas Mobile App</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Project Atlas (Shwapno)</h1></div>
        <a href="{{ route('projects.index') }}" class="btn">← Back to Projects</a>
    </div>
    <div class="card" style="padding:22px;display:flex;flex-direction:column;gap:12px">
        <div style="display:flex;justify-content:space-between"><span class="h" style="font-size:16px;font-weight:600">Milestone Progress</span><span class="pill" style="background:#FEF2F2;color:#B91C1C">At risk · 74%</span></div>
        <div style="height:10px;border-radius:99px;background:#EEF0F4"><div class="anim-bar" style="width:74%;height:10px;border-radius:99px;background:#4F46E5"></div></div>
        <div class="muted" style="font-size:13px">Lead: Nasim Ahmed · Team B · Due 18 Dec</div>
    </div>
@endsection
