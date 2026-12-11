@extends('layouts.app', ['active' => 'teams', 'initials' => 'NA'])
@section('title', 'Teams — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">People / Teams</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Teams</h1></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px">
        @foreach($teams as $teamName => $members)
            <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <h2 class="h" style="font-size:17px;font-weight:600">{{ $teamName ?: 'General' }}</h2>
                    <span class="pill" style="background:#EEF0FF;color:#4338CA">{{ $members->count() }} members</span>
                </div>
                @foreach($members as $m)
                    <div style="display:flex;align-items:center;gap:10px;font-size:13px;padding-top:8px;border-top:1px solid #F0F1F5">
                        <span style="width:28px;height:28px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $m->initials }}</span>
                        <div><div style="font-weight:600">{{ $m->name }}</div><div class="muted" style="font-size:11px">{{ $m->role }}</div></div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
@endsection
