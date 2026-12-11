@extends('layouts.app', ['active' => 'announcements', 'initials' => 'NA'])
@section('title', 'Announcements — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Company / Announcements</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Announcements</h1></div>
    <div style="display:flex;flex-direction:column;gap:14px">
        @foreach($announcements as $a)
            <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:8px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <h2 class="h" style="font-size:17px;font-weight:600">{{ $a['title'] }}</h2>
                    <span class="muted" style="font-size:12px">{{ $a['date'] }}</span>
                </div>
                <p style="margin:0;font-size:14px;line-height:1.6;color:#3B4252">{{ $a['body'] }}</p>
                <span class="muted" style="font-size:12px">Posted by {{ $a['author'] }}</span>
            </div>
        @endforeach
    </div>
@endsection
