@extends('layouts.app', ['active' => 'assistant', 'initials' => 'NA'])
@section('title', 'AI Assistant — NEXORA AI')
@section('content')
    <div>
        <div class="muted" style="font-size:13px">NEXORA AI / Assistant</div>
        <h1 class="h" style="font-size:28px;font-weight:700;margin-top:4px">NEXORA AI Assistant <span class="pill" style="background:#ECFDF5;color:#047857;font-size:12px">বাংলা · English</span></h1>
    </div>
    <div class="card" style="padding:22px;display:flex;flex-direction:column;gap:14px;font-family:'Noto Sans Bengali',Inter,sans-serif">
        <div style="align-self:flex-end;max-width:75%;padding:12px 16px;border-radius:16px 16px 4px 16px;background:#4F46E5;color:#fff;font-size:14px">আমার এই সপ্তাহের কাজের অবস্থা কেমন?</div>
        <div style="max-width:85%;background:#F8F9FB;border:1px solid #E6E8EE;border-radius:16px 16px 16px 4px;padding:16px;display:flex;flex-direction:column;gap:10px">
            <span style="font-size:15px;line-height:1.6">ভালো যাচ্ছে! এই সপ্তাহে ৭টির মধ্যে ৫টি টাস্ক শেষ, সবগুলো সময়মতো। বাকি ২টির ডেডলাইন আজ।</span>
            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,180px));gap:10px">
                <div style="background:#fff;border:1px solid #E6E8EE;border-radius:10px;padding:10px"><div class="muted" style="font-size:12px">শেষ হয়েছে</div><div class="h" style="font-size:20px;font-weight:700">৫ / ৭</div></div>
                <div style="background:#fff;border:1px solid #E6E8EE;border-radius:10px;padding:10px"><div class="muted" style="font-size:12px">KPI</div><div class="h" style="font-size:20px;font-weight:700;color:#047857">৮৬%</div></div>
            </div>
        </div>
    </div>
@endsection
