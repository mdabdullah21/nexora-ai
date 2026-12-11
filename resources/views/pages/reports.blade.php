@extends('layouts.app', ['active' => 'reports', 'initials' => 'FA'])

@section('title', 'Reports — NEXORA AI')

@section('content')
    <div>
        <div class="muted" style="font-size:13px">Performance / Reports</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Reports</h1>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px">
        <div class="card" style="padding:16px"><div class="lbl">Total employees</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px">{{ $totalEmployees }}</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Active CRM deals</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px">{{ $totalDeals }}</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Total pipeline</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px;color:#047857">৳ {{ number_format($pipelineValue, 1) }} L</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Pending AI approvals</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px;color:#B45309">{{ $pendingApprovals }}</div></div>
    </div>

    <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
        <h2 class="h" style="font-size:17px;font-weight:600">Department headcount summary</h2>
        @foreach($deptCounts as $d)
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #F0F1F5;font-size:14px">
                <span style="font-weight:600">{{ $d->department }}</span>
                <span>{{ $d->total }} employees</span>
            </div>
        @endforeach
    </div>
@endsection
