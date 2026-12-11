@extends('layouts.app', ['active' => 'departments', 'initials' => 'FA'])
@section('title', 'Departments — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">People / Departments</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Departments ({{ $departments->count() }})</h1></div>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px">
        @foreach($departments as $d)
            <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:8px">
                <div class="h" style="font-size:18px;font-weight:700">{{ $d->department }}</div>
                <div class="muted" style="font-size:13px">{{ $d->total }} active employees</div>
            </div>
        @endforeach
    </div>
@endsection
