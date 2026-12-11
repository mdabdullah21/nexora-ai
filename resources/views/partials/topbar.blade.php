<header style="height:64px;background:#fff;border-bottom:1px solid #E6E8EE;padding:0 28px;display:flex;align-items:center;justify-content:space-between;gap:16px">
    <div style="display:flex;align-items:center;gap:10px;flex:1;max-width:420px">
        <input type="search" placeholder="Search employees, tasks, deals…" aria-label="Search"
               style="width:100%;height:38px;padding:0 14px;border-radius:10px;border:1px solid #E6E8EE;background:#F8F9FB;font:400 13px Inter,sans-serif;color:#0F172A">
    </div>
    <div style="display:flex;align-items:center;gap:12px">
        <span class="pill" style="background:#ECFDF5;color:#047857">System Ready</span>
        <span style="width:36px;height:36px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">
            {{ $initials ?? 'FA' }}
        </span>
    </div>
</header>
