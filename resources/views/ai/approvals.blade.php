@extends('layouts.app', ['active' => 'approvals', 'initials' => 'MA'])

@section('title', 'AI Approvals — NEXORA AI')

@section('content')
    <div>
        <div class="muted" style="font-size:13px">NEXORA AI / Approvals</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">AI Approvals</h1>
        <div class="muted" style="font-size:14px;margin-top:4px">NEXORA AI prepares changes. Nothing happens until a person approves it.</div>
    </div>

    <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start">
        <div style="flex:1 1 300px;max-width:340px;display:flex;flex-direction:column;gap:10px">
            <div class="lbl" style="padding:0 4px">Waiting for you · {{ $waitingCount }}</div>
            @foreach($queue as $q)
                @php $isSel = $selected && $selected->id === $q->id; @endphp
                <a href="{{ route('ai.approvals', ['id' => $q->id]) }}"
                   style="width:100%;text-align:left;display:flex;flex-direction:column;gap:6px;padding:14px;border-radius:12px;color:#0F172A;background:#fff;box-sizing:border-box;border:{{ $isSel ? '2px solid #4F46E5' : '1px solid #E6E8EE' }}">
                    <span style="display:flex;justify-content:space-between;gap:8px;align-items:center">
                        <span class="pill" style="background:{{ $q->type_bg }};color:{{ $q->type_fg }}">{{ $q->type }}</span>
                        <span class="muted" style="font-size:12px">{{ $q->when_label }}</span>
                    </span>
                    <span style="font-size:14px;font-weight:600;line-height:1.4">{{ $q->title }}</span>
                    <span class="muted" style="font-size:12px">
                        {{ $q->status === 'pending' ? $q->subtitle : ucfirst($q->status) . ' · updated' }}
                    </span>
                </a>
            @endforeach
        </div>

        @if($selected)
            <section class="card" style="flex:999 1 560px;min-width:0;padding:22px;display:flex;flex-direction:column;gap:18px">
                @if($selected->status === 'approved')
                    <div role="status" style="display:flex;gap:12px;align-items:center;padding:14px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;flex-wrap:wrap">
                        <span style="flex:1;font-size:14px;font-weight:600">Approved and applied. Logged as {{ $selected->action_code }}.</span>
                        <form method="POST" action="{{ route('ai.approvals.update', $selected) }}">
                            @csrf
                            <input type="hidden" name="action" value="pending">
                            <button type="submit" class="btn" style="height:32px;padding:0 12px;font-size:13px">Undo</button>
                        </form>
                    </div>
                @elseif($selected->status === 'rejected')
                    <div role="status" style="display:flex;gap:12px;align-items:center;padding:14px 16px;border-radius:12px;background:#F1F5F9;color:#334155;font-size:14px;font-weight:600">
                        <span style="flex:1">Rejected. NEXORA AI will not suggest this again for 7 days.</span>
                        <form method="POST" action="{{ route('ai.approvals.update', $selected) }}">
                            @csrf
                            <input type="hidden" name="action" value="pending">
                            <button type="submit" class="btn" style="height:32px;padding:0 12px;font-size:13px">Reopen</button>
                        </form>
                    </div>
                @endif

                <div style="display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap">
                    <span style="width:38px;height:38px;border-radius:10px;background:#4F46E5;color:#fff;display:inline-flex;align-items:center;justify-content:center">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"></path></svg>
                    </span>
                    <div style="flex:1 1 300px">
                        <div class="muted" style="font-size:12px">Action {{ $selected->action_code }} · proposed by NEXORA AI at {{ $selected->when_label }} · requested by Md. Abdullah</div>
                        <h2 class="h" style="font-size:21px;font-weight:600;margin-top:4px">{{ $selected->title }}</h2>
                    </div>
                    <span class="pill" style="background:{{ $selected->status === 'approved' ? '#ECFDF5' : ($selected->status === 'rejected' ? '#F1F5F9' : '#FFFBEB') }};color:{{ $selected->status === 'approved' ? '#047857' : ($selected->status === 'rejected' ? '#334155' : '#B45309') }}">
                        {{ $selected->status === 'pending' ? 'Waiting for approval' : ucfirst($selected->status) }}
                    </span>
                </div>

                <div style="padding:14px 16px;border-radius:12px;background:#F8F9FB;font-size:14px;line-height:1.6">
                    <strong>Why:</strong> {{ $selected->why }}
                </div>

                <div style="border:1px solid #E6E8EE;border-radius:12px;overflow-x:auto">
                    <table>
                        <thead><tr><th>Task</th><th>From</th><th>To</th><th>New load</th><th>Due</th></tr></thead>
                        <tbody>
                            @foreach($selected->plan_items ?? [] as $p)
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

                <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px">
                    <div style="padding:12px;border:1px solid #EEF0F4;border-radius:10px"><div class="lbl">Changes</div><div style="font-size:14px;font-weight:600;margin-top:6px">{{ $selected->changes_summary }}</div></div>
                    <div style="padding:12px;border:1px solid #EEF0F4;border-radius:10px"><div class="lbl">Notifies</div><div style="font-size:14px;font-weight:600;margin-top:6px">{{ $selected->notifies_summary }}</div></div>
                    <div style="padding:12px;border:1px solid #EEF0F4;border-radius:10px"><div class="lbl">Reversible</div><div style="font-size:14px;font-weight:600;margin-top:6px">Undo within 24 hours</div></div>
                </div>

                @if($selected->status === 'pending')
                    <div style="display:flex;gap:10px;flex-wrap:wrap;border-top:1px solid #F0F1F5;padding-top:16px">
                        <form method="POST" action="{{ route('ai.approvals.update', $selected) }}">
                            @csrf
                            <input type="hidden" name="action" value="rejected">
                            <button type="submit" class="btn">Reject</button>
                        </form>
                        <span style="flex:1"></span>
                        <form method="POST" action="{{ route('ai.approvals.update', $selected) }}">
                            @csrf
                            <input type="hidden" name="action" value="approved">
                            <button type="submit" class="btn btn-p">Approve changes</button>
                        </form>
                    </div>
                @endif
            </section>
        @endif
    </div>
@endsection
