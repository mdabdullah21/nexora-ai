<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>NEXORA AI — Executive Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Space+Grotesk:wght@700&display=swap" rel="stylesheet">
    <style>
        body{font-family:Inter,sans-serif;color:#0F172A;margin:40px;max-width:780px}
        h1{font-family:'Space Grotesk',sans-serif;margin:0 0 4px}
        table{width:100%;border-collapse:collapse;margin-top:16px}
        th,td{text-align:left;padding:10px 12px;border-bottom:1px solid #E6E8EE;font-size:14px}
        th{background:#F8F9FB;font-size:12px;color:#5B6475;text-transform:uppercase}
        .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin:20px 0}
        .box{border:1px solid #E6E8EE;border-radius:10px;padding:14px}
        @media print{.no-print{display:none}}
    </style>
</head>
<body onload="window.print()">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #4F46E5;padding-bottom:12px">
        <div>
            <h1>NEXORA AI — Executive Report</h1>
            <div style="color:#5B6475;font-size:13px">Meghna Digital Ltd. · Generated {{ now()->format('d M Y, h:i A') }}</div>
        </div>
        <button class="no-print" onclick="window.print()" style="padding:8px 16px;border-radius:8px;border:0;background:#4F46E5;color:#fff;font-weight:600;cursor:pointer">Print / Save PDF</button>
    </div>

    <div class="grid">
        <div class="box"><div style="font-size:12px;color:#5B6475">TOTAL EMPLOYEES</div><div style="font-size:24px;font-weight:700">{{ $empCount }} <span style="font-size:13px;color:#B45309">({{ $lateCount }} late today)</span></div></div>
        <div class="box"><div style="font-size:12px;color:#5B6475">PENDING LEAVE</div><div style="font-size:24px;font-weight:700">{{ $pendingLeave }}</div></div>
        <div class="box"><div style="font-size:12px;color:#5B6475">OPEN CRM PIPELINE</div><div style="font-size:24px;font-weight:700;color:#4F46E5">৳ {{ $pipeline }} L <span style="font-size:13px;color:#047857">(Won: ৳ {{ $won }} L)</span></div></div>
        <div class="box"><div style="font-size:12px;color:#5B6475">PENDING AI APPROVALS</div><div style="font-size:24px;font-weight:700">{{ $pendingAi }}</div></div>
    </div>

    <h2 style="font-size:16px;margin-top:24px">Department Headcount</h2>
    <table>
        <thead><tr><th>Department</th><th>Employees</th></tr></thead>
        <tbody>
            @foreach($departments as $d)
                <tr><td>{{ $d->department }}</td><td><strong>{{ $d->total }}</strong></td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
