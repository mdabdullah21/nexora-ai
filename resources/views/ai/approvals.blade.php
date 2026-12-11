@extends('layouts.app', ['active' => 'approvals', 'initials' => 'MA'])

@section('title', 'AI Approvals — NEXORA AI')

@section('content')
    <div>
        <div class="muted" style="font-size:13px">NEXORA AI / Approvals</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">AI Approvals</h1>
        <div class="muted" style="font-size:14px;margin-top:4px">NEXORA AI prepares changes. Nothing happens until a person approves it.</div>
    </div>

    <section class="card" style="padding:22px;display:flex;flex-direction:column;gap:18px">
        @if($status === 'approved')
            <div role="status" style="display:flex;gap:12px;align-items:center;padding:14px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;flex-wrap:wrap">
                <span style="flex:1;font-size:14px;font-weight:600">Tasks reassigned and team notified. Logged as A-1042.</span>
                <form method="POST" action="{{ route('ai.approvals.update') }}">
                    @csrf
                    <input type="hidden" name="action" value="pending">
                    <button type="submit" class="btn" style="height:32px;padding:0 12px;font-size:13px">Undo</button>
                </form>
            </div>
        @elseif($status === 'rejected')
            <div role="status" style="padding:14px 16px;border-radius:12px;background:#F1F5F9;color:#334155;font-size:14px;font-weight:600">
                Rejected. NEXORA AI will not suggest this again for 7 days.
            </div>
        @endif

        <div style="display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap">
            <div style="flex:1 1 300px">
                <div class="muted" style="font-size:12px">Action A-1042 · proposed by NEXORA AI · requested by Md. Abdullah</div>
                <h2 class="h" style="font-size:21px;font-weight:600;margin-top:4px">Reassign overdue Atlas tasks from Team B</h2>
            </div>
            <span class="pill" style="background:{{ $status === 'approved' ? '#ECFDF5' : ($status === 'rejected' ? '#F1F5F9' : '#FFFBEB') }};color:{{ $status === 'approved' ? '#047857' : ($status === 'rejected' ? '#334155' : '#B45309') }}">
                {{ ucfirst($status) }}
            </span>
        </div>

        <div style="border:1px solid #E6E8EE;border-radius:12px;overflow-x:auto">
            <table>
                <thead><tr><th>Task</th><th>From</th><th>To</th><th>New load</th><th>Due</th></tr></thead>
                <tbody>
                    @foreach($plan as $p)
                        <tr>
                            <td style="font-weight:600">{{ $p['t'] }}</td>
                            <td>{{ $p['f'] }} <span class="muted">({{ $p['fl'] }})</span></td>
                            <td>{{ $p['to'] }}</td>
                            <td><span class="pill" style="background:#ECFDF5;color:#047857">{{ $p['nl'] }}</span></td>
                            <td class="muted">{{ $p['d'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($status === 'pending')
            <div style="display:flex;gap:10px;flex-wrap:wrap;border-top:1px solid #F0F1F5;padding-top:16px">
                <form method="POST" action="{{ route('ai.approvals.update') }}">
                    @csrf
                    <input type="hidden" name="action" value="rejected">
                    <button type="submit" class="btn">Reject</button>
                </form>
                <span style="flex:1"></span>
                <form method="POST" action="{{ route('ai.approvals.update') }}">
                    @csrf
                    <input type="hidden" name="action" value="approved">
                    <button type="submit" class="btn btn-p">Approve changes</button>
                </form>
            </div>
        @endif
    </section>
@endsection
