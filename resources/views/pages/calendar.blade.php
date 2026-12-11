@extends('layouts.app', ['active' => 'calendar', 'initials' => 'NA'])
@section('title', 'Calendar — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Workspace / Calendar</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">December Schedule</h1></div>
    <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
        @foreach($events as $e)
            <div style="display:flex;align-items:center;gap:16px;padding:12px;border:1px solid #EEF0F4;border-radius:12px">
                <div style="min-width:110px;font-weight:600;color:#4338CA">{{ $e['day'] }}</div>
                <div style="min-width:85px" class="muted">{{ $e['time'] }}</div>
                <div style="flex:1;font-weight:600">{{ $e['title'] }}</div>
                <span class="pill" style="background:#EEF0FF;color:#4338CA">{{ $e['tag'] }}</span>
            </div>
        @endforeach
    </div>
@endsection
