@extends('layouts.app', ['active' => 'insights', 'initials' => 'MA'])
@section('title', 'AI Insights — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">NEXORA AI / Insights</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">AI Insights</h1></div>
    <div style="display:flex;flex-direction:column;gap:14px">
        @foreach($insights as $in)
            <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:8px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <h2 class="h" style="font-size:17px;font-weight:600">{{ $in['title'] }}</h2>
                    <span class="pill" style="background:{{ $in['impact'] === 'High' ? '#FEF2F2' : '#FFFBEB' }};color:{{ $in['impact'] === 'High' ? '#B91C1C' : '#B45309' }}">{{ $in['impact'] }} Impact</span>
                </div>
                <p style="margin:0;font-size:14px;line-height:1.6" class="muted">{{ $in['detail'] }}</p>
            </div>
        @endforeach
    </div>
@endsection
