<header style="position:sticky;top:0;z-index:20;height:64px;background:#fff;border-bottom:1px solid #E6E8EE;padding:0 28px;display:flex;align-items:center;justify-content:space-between;gap:16px">
    <div style="display:flex;align-items:center;gap:10px;flex:1;max-width:480px;position:relative">
        <button type="button" aria-label="Toggle sidebar" onclick="const c=document.documentElement.classList.toggle('sb-collapsed');localStorage.setItem('nexora_sb',c?'1':'0');if(c)document.querySelectorAll('aside details').forEach(d=>d.open=true)"
                style="width:36px;height:36px;flex:none;border-radius:10px;border:1px solid #E6E8EE;background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:16px;color:#3B4252">☰</button>
        <input type="search" placeholder="Search people, projects, tasks..." aria-label="Search"
               style="width:100%;height:38px;padding:0 58px 0 14px;border-radius:10px;border:1px solid #E6E8EE;background:#F8F9FB;font:400 13px Inter,sans-serif;color:#0F172A">
        <span style="position:absolute;right:10px;font-size:11px;color:#5B6475;background:#fff;border:1px solid #E6E8EE;border-radius:6px;padding:2px 6px">Ctrl K</span>
    </div>
    <div style="display:flex;align-items:center;gap:10px">
        <a href="{{ route('tasks.index') }}" class="btn" style="height:36px;padding:0 12px;font-size:13px">+ Create</a>
        <a href="{{ route('ai.assistant') }}" class="btn btn-p" style="height:36px;padding:0 14px;font-size:13px">✦ Ask NEXORA AI</a>
        <a href="{{ route('notifications.index') }}" aria-label="Notifications" style="width:36px;height:36px;border-radius:10px;border:1px solid #E6E8EE;display:inline-flex;align-items:center;justify-content:center;color:#3B4252">🔔</a>
        <button type="button" aria-label="Toggle dark mode" onclick="const d=document.documentElement.classList.toggle('dark');localStorage.setItem('nexora_theme',d?'dark':'light');this.textContent=d?'☀️':'🌙'"
                style="width:36px;height:36px;border-radius:10px;border:1px solid #E6E8EE;background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:15px">🌙</button>
        <span style="width:36px;height:36px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:13px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">
            {{ $initials ?? 'NA' }}
        </span>
    </div>
</header>
