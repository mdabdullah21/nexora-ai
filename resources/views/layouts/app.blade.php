<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NEXORA AI')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body{margin:0;background:#F6F7F9;font-family:Inter,system-ui,sans-serif;color:#0F172A}
        a{color:#4F46E5;text-decoration:none}
        a:hover{color:#3730A3}
        .card{background:#fff;border:1px solid #E6E8EE;border-radius:14px;box-sizing:border-box}
        .btn{display:inline-flex;align-items:center;gap:8px;height:40px;padding:0 16px;border-radius:10px;font:600 14px Inter,sans-serif;border:1px solid #E6E8EE;background:#fff;color:#0F172A;cursor:pointer;box-sizing:border-box}
        .btn-p{background:#4F46E5;border-color:#4F46E5;color:#fff}
        .btn-p:hover{background:#4338CA;color:#fff}
        .h{font-family:'Space Grotesk',Inter,sans-serif;letter-spacing:-0.02em;margin:0}
        .lbl{font-size:12px;font-weight:600;color:#5B6475;text-transform:uppercase;letter-spacing:.06em}
        .pill{display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;white-space:nowrap}
        .muted{color:#5B6475}
        table{border-collapse:collapse;width:100%}
        th{text-align:left;font-size:12px;color:#5B6475;font-weight:600;padding:10px 14px;border-bottom:1px solid #E6E8EE;background:#FAFBFC;white-space:nowrap}
        td{padding:11px 14px;border-bottom:1px solid #F0F1F5;font-size:13px}
        @keyframes fadeSlideUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
        @keyframes barGrow{from{transform:scaleX(0)}to{transform:scaleX(1)}}
        .card{transition:transform .25s cubic-bezier(.16,1,.3,1),box-shadow .25s cubic-bezier(.16,1,.3,1),border-color .25s ease;animation:fadeSlideUp .45s cubic-bezier(.16,1,.3,1) both}
        .card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(79,70,229,.12);border-color:#C7D2FE}
        .btn{transition:transform .18s ease,background .18s ease,box-shadow .18s ease}
        .btn:hover{transform:translateY(-1px);box-shadow:0 6px 14px rgba(15,23,42,.08)}
        .btn-p:hover{box-shadow:0 8px 20px rgba(79,70,229,.32)}
        .btn:active{transform:scale(.97)}
        aside a{transition:transform .18s ease,background-color .2s ease,color .2s ease}
        aside a:hover{transform:translateX(4px)}
        aside{transition:width .25s cubic-bezier(.16,1,.3,1),max-width .25s cubic-bezier(.16,1,.3,1),flex-basis .25s cubic-bezier(.16,1,.3,1)}
        html.sb-collapsed aside{flex:0 0 68px !important;max-width:68px !important;width:68px !important}
        html.sb-collapsed aside .sb-text,html.sb-collapsed aside details > div,html.sb-collapsed aside .pill{display:none !important}
        html.sb-collapsed aside summary{justify-content:center !important;padding:10px 0 !important}
        html.sb-collapsed aside a{justify-content:center !important;padding:10px 0 !important}
        .anim-bar{transform-origin:left;animation:barGrow .85s cubic-bezier(.16,1,.3,1) both}
        body,aside,header,.card,.btn,a,input,select,th,td{transition:background-color .35s ease,color .35s ease,border-color .35s ease}
        html.dark body{background:#0B1020;color:#E2E8F0}
        html.dark div[style*="background:#F6F7F9"],html.dark div[style*="background: #F6F7F9"]{background:#0B1020 !important}
        html.dark aside,html.dark header{background:#111827 !important;border-color:#1F2937 !important}
        html.dark .card,html.dark section[style*="background:#fff"],html.dark div[style*="background:#fff"]{background:#111827 !important;border-color:#1F2937 !important;color:#E2E8F0 !important}
        html.dark section[style*="background:#F5F5FF"]{background:#1E1B4B !important;border-color:#312E81 !important;color:#E2E8F0 !important}
        html.dark section[style*="background:#EEF0F4"],html.dark div[style*="background:#EEF0F4"]{background:#1E293B !important}
        html.dark div[style*="background:#FAFBFC"],html.dark a[style*="background:#FAFBFC"]{background:#1E293B !important;border-color:#334155 !important;color:#E2E8F0 !important}
        html.dark [style*="color:#0F172A"],html.dark [style*="color:#3B4252"]{color:#E2E8F0 !important}
        html.dark a[style*="background:#EEF0FF"]{background:#312E81 !important;color:#E0E7FF !important}
        html.dark .btn{background:#1F2937;border-color:#374151;color:#E2E8F0 !important}
        html.dark .btn-p{background:#4F46E5;border-color:#4F46E5;color:#fff !important}
        html.dark .muted,html.dark .lbl{color:#94A3B8 !important}
        html.dark a{color:#A5B4FC}
        html.dark th{background:#1E293B !important;color:#94A3B8 !important;border-color:#1F2937 !important}
        html.dark td{border-color:#1F2937 !important;color:#E2E8F0}
        html.dark input,html.dark select{background:#1E293B !important;border-color:#334155 !important;color:#E2E8F0 !important}
    </style>
    @stack('styles')
</head>
<body>
    <div style="display:flex;flex-wrap:wrap;min-height:100vh;background:#F6F7F9">
        <aside style="flex:1 1 248px;max-width:248px;background:#FFFFFF;border-right:1px solid #E6E8EE;position:sticky;top:0;height:100vh;overflow-y:auto">
            @include('partials.sidebar', ['active' => $active ?? 'dashboard'])
        </aside>
        <div style="flex:999 1 560px;min-width:0;display:flex;flex-direction:column">
            @include('partials.topbar', ['initials' => $initials ?? 'FA'])
            <main style="padding:28px;display:flex;flex-direction:column;gap:20px;width:100%;max-width:1240px;box-sizing:border-box">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
    <script>
        if (localStorage.getItem('nexora_theme') === 'dark') document.documentElement.classList.add('dark');
        if (localStorage.getItem('nexora_sb') === '1') {
            document.documentElement.classList.add('sb-collapsed');
            document.querySelectorAll('aside details').forEach(d => d.open = true);
        }
        document.querySelectorAll('.card').forEach((el, i) => {
            el.style.animationDelay = Math.min(i * 55, 350) + 'ms';
        });
    </script>
</body>
</html>
