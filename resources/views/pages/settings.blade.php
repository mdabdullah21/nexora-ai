@extends('layouts.app', ['active' => 'settings', 'initials' => 'MA'])
@section('title', 'Settings — NEXORA AI')
@section('content')
    <div><div class="muted" style="font-size:13px">Company / Settings</div><h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Workspace Settings</h1></div>
    <div class="card" style="padding:24px;max-width:600px;display:flex;flex-direction:column;gap:14px">
        <div><div class="lbl">Company Name</div><div style="font-size:15px;font-weight:600;margin-top:4px">Meghna Digital Ltd.</div></div>
        <div><div class="lbl">Default Currency</div><div style="font-size:15px;font-weight:600;margin-top:4px">BDT (৳)</div></div>
        <div><div class="lbl">AI Human-in-the-Loop</div><div style="font-size:15px;font-weight:600;margin-top:4px;color:#047857">Enabled (All AI actions require approval)</div></div>
    </div>
@endsection
