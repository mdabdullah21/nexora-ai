@extends('layouts.app', ['active' => $active, 'initials' => 'FA'])

@section('title', $title . ' — NEXORA AI')

@section('content')
    <div>
        <div class="muted" style="font-size:13px">NEXORA AI / {{ $title }}</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">{{ $title }}</h1>
    </div>
    <div class="card" style="padding:24px">
        <p class="muted" style="margin:0;font-size:14px">This {{ strtolower($title) }} module is ready for database models and CRUD endpoints.</p>
    </div>
@endsection
