@extends('layouts.app', ['active' => 'notifications', 'initials' => 'NA'])
@section('title', 'Notifications — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Company / Notifications</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Notifications</h1></div>
    <div class="card" style="padding:8px 0">
        @foreach($notifications as $n)
            <div style="padding:14px 20px;border-bottom:1px solid #F0F1F5;display:flex;justify-content:space-between;align-items:center">
                <span style="font-size:14px;font-weight:{{ $n['unread'] ? '600' : '400' }}">{{ $n['title'] }}</span>
                <span class="muted" style="font-size:12px">{{ $n['time'] }}</span>
            </div>
        @endforeach
    </div>
@endsection
