@extends('layouts.app', ['active' => 'crm', 'initials' => 'TR'])

@section('title', 'Clients & CRM — NEXORA AI')

@section('content')
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="muted" style="font-size:13px">Business / Clients &amp; CRM</div>
            <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">Sales pipeline</h1>
        </div>
        <button type="button" class="btn btn-p" onclick="document.getElementById('new-deal-form').style.display='block'">+ New lead</button>
    </div>

    @if(session('success'))
        <div style="padding:12px 16px;border-radius:12px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;font-size:14px;font-weight:600">{{ session('success') }}</div>
    @endif

    <div id="new-deal-form" class="card" style="display:none;padding:20px">
        <form method="POST" action="{{ route('crm.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end">
            @csrf
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Company<input name="company" required placeholder="e.g. bKash" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Project / Scope<input name="what" required placeholder="e.g. Mobile SDK" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Stage
                <select name="stage" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px;background:#fff">
                    <option>Lead</option><option>Contacted</option><option>Proposal</option><option>Negotiation</option><option>Won</option><option>Lost</option>
                </select>
            </label>
            <label style="display:flex;flex-direction:column;gap:4px;font-size:12px;font-weight:600">Amount (৳ Lakh)<input name="amount_lakh" type="number" step="0.1" required placeholder="5.0" style="height:38px;padding:0 10px;border:1px solid #DDE1E8;border-radius:9px"></label>
            <div style="display:flex;gap:8px">
                <button type="submit" class="btn btn-p">Save lead</button>
                <button type="button" class="btn" onclick="document.getElementById('new-deal-form').style.display='none'">Cancel</button>
            </div>
        </form>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px">
        <div class="card" style="padding:16px"><div class="lbl">Open pipeline</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px">৳ {{ number_format($openPipeline, 1) }} L</div><div class="muted" style="font-size:12px">{{ $openCount }} deals</div></div>
        <div class="card" style="padding:16px"><div class="lbl">Won this quarter</div><div class="h" style="font-size:26px;font-weight:700;margin-top:6px;color:#047857">৳ {{ number_format($wonSum, 1) }} L</div><div class="muted" style="font-size:12px">{{ $wonCount }} deals</div></div>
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
                            <span style="font-size:14px;font-weight:600">{{ $d->company }}</span>
                            <span class="muted" style="font-size:12px">{{ $d->what }}</span>
                            <span style="display:flex;justify-content:space-between;align-items:center">
                                <span class="h" style="font-size:15px;font-weight:700">৳ {{ number_format($d->amount_lakh, 1) }} L</span>
                                <span style="width:24px;height:24px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $d->owner_initials }}</span>
                            </span>
                            @if(!empty($d->next_step))
                                <span style="font-size:11px;font-weight:600;color:{{ $d->next_color }}">{{ $d->next_step }}</span>
                            @endif
                        </article>
                    @endforeach
                </section>
            @endforeach
        </div>
    </div>
@endsection
