@extends('layouts.app', ['active' => 'employees', 'initials' => 'FA'])

@section('title', $employee->name . ' — Employee Profile')

@section('content')
    @php
        $total = count($requiredDocs);
        $done = collect($docs)->filter()->count();
        $pct = $total > 0 ? round(($done / $total) * 100) : 0;
    @endphp

    <div class="card" style="padding:20px;display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap">
        <div style="display:flex;align-items:center;gap:16px">
            @if(!empty($docs['photo']) && is_string($docs['photo']))
                <img src="{{ route('employees.documents.view', [$employee, 'photo']) }}" alt="{{ $employee->name }}" style="width:68px;height:68px;border-radius:16px;object-fit:cover;border:2px solid #E6E8EE">
            @else
                <span style="width:68px;height:68px;border-radius:16px;background:#EEF0FF;color:#4338CA;font-size:22px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $employee->initials }}</span>
            @endif
            <div>
                <div class="muted" style="font-size:12px">ID: <strong>{{ $employee->code }}</strong> · Joined {{ $employee->joined_at ?? 'N/A' }}</div>
                <h1 class="h" style="font-size:26px;font-weight:700;margin-top:2px">{{ $employee->name }}</h1>
                <div class="muted" style="font-size:13px;margin-top:2px">{{ $employee->role }} · {{ $employee->department }} ({{ $employee->team }})</div>
                <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:6px;font-size:13px">
                    <span>📧 {{ $employee->email }}</span>
                    <span>📞 {{ $employee->phone ?? '+880 1711-000000' }}</span>
                </div>
            </div>
        </div>
        <a href="{{ route('employees.index') }}" class="btn">← Back to Employees</a>
    </div>

    @if(session('success'))
        <div style="padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;font-size:14px;font-weight:600">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="padding:12px 16px;border-radius:12px;background:#FEF2F2;border:1px solid #FECACA;color:#B91C1C;font-size:14px;font-weight:600">{{ $errors->first() }}</div>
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
        <h2 class="h" style="font-size:18px;font-weight:600;margin-bottom:14px">Submit &amp; View Office Documents</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:14px">
            @foreach($requiredDocs as $key => $label)
                @php
                    $val = $docs[$key] ?? false;
                    $has = !empty($val);
                    $hasFile = is_string($val);
                @endphp
                <div style="padding:14px;border:1px solid {{ $has ? '#A7F3D0' : '#E6E8EE' }};border-radius:12px;display:flex;flex-direction:column;gap:10px;background:{{ $has ? 'rgba(16,185,129,0.06)' : 'transparent' }}">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
                        <span style="font-size:14px;font-weight:600">{{ $label }}</span>
                        <span class="pill" style="background:{{ $has ? '#059669' : '#FEF2F2' }};color:{{ $has ? '#fff' : '#B91C1C' }};font-size:11px">
                            {{ $has ? 'Submitted' : 'Missing' }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('employees.documents.upload', [$employee, $key]) }}" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                        @csrf
                        <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="font-size:12px;flex:1;min-width:140px">
                        <button type="submit" class="btn btn-p" style="height:32px;padding:0 12px;font-size:12px">Upload</button>
                    </form>

                    @if($hasFile)
                        <a href="{{ route('employees.documents.view', [$employee, $key]) }}" target="_blank" class="btn" style="height:32px;padding:0 12px;font-size:12px;justify-content:center">
                            📄 View Submitted Paper
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endsection
