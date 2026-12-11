@extends('layouts.app', ['active' => 'crm', 'initials' => 'TR'])

@section('title', 'Clients & CRM — NEXORA AI')

@section('content')
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="muted" style="font-size:13px">Business / Clients &amp; CRM</div>
            <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Sales pipeline</h1>
        </div>
        <button type="button" class="btn btn-p">+ New lead</button>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px">
        <div class="card" style="padding:16px"><div class="lbl">Open pipeline</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px">৳ 48.6 L</div><div class="muted" style="font-size:12px">14 deals</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Won this quarter</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px;color:#047857">৳ 22.0 L</div><div class="muted" style="font-size:12px">5 deals</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Win rate</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px">38%</div><div class="muted" style="font-size:12px">Last 90 days</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Follow-ups due</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px;color:#B45309">6</div><div class="muted" style="font-size:12px">2 overdue</div></div>
    </div>

    <div style="overflow-x:auto">
        <div style="display:grid;grid-template-columns:repeat(6,minmax(168px,1fr));gap:10px;min-width:1060px">
            @foreach($columns as $col)
                <section style="background:#EEF0F4;border-radius:14px;padding:10px;display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;align-items:center;gap:8px;padding:2px 4px">
                        <span style="width:8px;height:8px;border-radius:999px;background:{{ $col['dot'] }}"></span>
                        <h2 style="margin:0;font-size:13px;font-weight:600;flex:1">{{ $col['n'] }}</h2>
                        <span class="muted" style="font-size:12px;font-weight:600">{{ $col['sum'] }}</span>
                    </div>
                    @foreach($col['deals'] as $d)
                        <article style="background:#fff;border:1px solid #E6E8EE;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:8px">
                            <span style="font-size:14px;font-weight:600">{{ $d['co'] }}</span>
                            <span class="muted" style="font-size:12px">{{ $d['what'] }}</span>
                            <span style="display:flex;justify-content:space-between;align-items:center">
                                <span class="h" style="font-size:15px;font-weight:700">{{ $d['v'] }}</span>
                                <span style="width:24px;height:24px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $d['o'] }}</span>
                            </span>
                            @if(!empty($d['next']))
                                <span style="font-size:11px;font-weight:600;color:{{ $d['nc'] }}">{{ $d['next'] }}</span>
                            @endif
                        </article>
                    @endforeach
                </section>
            @endforeach
        </div>
    </div>
@endsection
