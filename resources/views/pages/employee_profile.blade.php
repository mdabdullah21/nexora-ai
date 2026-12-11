@extends('layouts.app', ['active' => 'employees', 'initials' => 'FA'])

@section('title', $employee->name . ' — Employee Profile')

@section('content')
    @php
        $total = count($requiredDocs);
        $done = collect($docs)->filter()->count();
        $pct = $total > 0 ? round(($done / $total) * 100) : 0;
    @endphp

    <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="muted" style="font-size:13px"><a href="{{ route('employees.index') }}">Employees</a> / {{ $employee->code }}</div>
            <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">{{ $employee->name }}</h1>
            <div class="muted" style="font-size:14px;margin-top:2px">{{ $employee->role }} · {{ $employee->department }} ({{ $employee->team }}) · {{ $employee->email }}</div>
        </div>
        <a href="{{ route('employees.index') }}" class="btn">← Back to Employees</a>
    </div>

    @if(session('success'))
        <div style="padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;font-size:14px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div class="card" style="padding:20px;display:flex;flex-direction:column;gap:10px">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <span class="h" style="font-size:16px;font-weight:600">Office Data &amp; Documents Completion</span>
            <span class="pill" style="background:{{ $done === $total ? '#ECFDF5' : '#FFFBEB' }};color:{{ $done === $total ? '#047857' : '#B45309' }}">{{ $done }} / {{ $total }} Submitted ({{ $pct }}%)</span>
        </div>
        <div style="height:10px;border-radius:99px;background:#EEF0F4">
            <div class="anim-bar" style="height:10px;border-radius:99px;background:{{ $done === $total ? '#059669' : '#4F46E5' }};width:{{ $pct }}%"></div>
        </div>
    </div>

    <div class="card" style="padding:22px">
        <h2 class="h" style="font-size:18px;font-weight:600;margin-bottom:14px">Required Office Documents Checklist</h2>
        <form method="POST" action="{{ route('employees.documents', $employee) }}" style="display:flex;flex-direction:column;gap:10px">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px">
                @foreach($requiredDocs as $key => $label)
                    @php $has = !empty($docs[$key]); @endphp
                    <label style="display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border:1px solid {{ $has ? '#A7F3D0' : '#E6E8EE' }};border-radius:12px;cursor:pointer;background:{{ $has ? '#ECFDF5' : '#FAFBFC' }}">
                        <span style="display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600;color:#0F172A">
                            <input type="checkbox" name="docs[]" value="{{ $key }}" {{ $has ? 'checked' : '' }} style="width:16px;height:16px">
                            {{ $label }}
                        </span>
                        <span class="pill" style="background:{{ $has ? '#059669' : '#FEF2F2' }};color:{{ $has ? '#fff' : '#B91C1C' }};font-size:11px">
                            {{ $has ? 'Submitted' : 'Missing' }}
                        </span>
                    </label>
                @endforeach
            </div>
            <div style="margin-top:10px">
                <button type="submit" class="btn btn-p">Save Checklist</button>
            </div>
        </form>
    </div>
@endsection
