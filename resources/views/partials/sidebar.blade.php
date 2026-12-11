@php
$nav = [
    ['group' => 'Overview', 'items' => [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => route('dashboard')],
    ]],
    ['group' => 'Workspace', 'items' => [
        ['key' => 'projects', 'label' => 'Projects', 'url' => route('projects.index')],
        ['key' => 'tasks', 'label' => 'Tasks', 'url' => route('tasks.index'), 'badge' => '12'],
        ['key' => 'calendar', 'label' => 'Calendar', 'url' => route('calendar.index')],
        ['key' => 'meetings', 'label' => 'Meetings', 'url' => route('meetings.index')],
    ]],
    ['group' => 'People', 'items' => [
        ['key' => 'teams', 'label' => 'Teams', 'url' => route('teams.index')],
        ['key' => 'departments', 'label' => 'Departments', 'url' => route('departments.index')],
        ['key' => 'attendance', 'label' => 'Attendance', 'url' => route('attendance.index')],
        ['key' => 'leave', 'label' => 'Leave', 'url' => route('leave.index'), 'badge' => '4'],
        ['key' => 'employees', 'label' => 'Employees', 'url' => route('employees.index')],
    ]],
    ['group' => 'Business', 'items' => [
        ['key' => 'crm', 'label' => 'Clients & CRM', 'url' => route('crm.index')],
        ['key' => 'kpi', 'label' => 'KPI & Performance', 'url' => route('kpi.index')],
        ['key' => 'reports', 'label' => 'Reports', 'url' => route('reports.index')],
    ]],
    ['group' => 'NEXORA AI', 'items' => [
        ['key' => 'assistant', 'label' => 'AI Assistant', 'url' => route('ai.assistant')],
        ['key' => 'approvals', 'label' => 'AI Approvals', 'url' => route('ai.approvals'), 'badge' => '3'],
        ['key' => 'insights', 'label' => 'AI Insights', 'url' => route('ai.insights')],
    ]],
    ['group' => 'Company', 'items' => [
        ['key' => 'announcements', 'label' => 'Announcements', 'url' => route('announcements.index')],
        ['key' => 'notifications', 'label' => 'Notifications', 'url' => route('notifications.index'), 'badge' => '5'],
        ['key' => 'audit', 'label' => 'Audit Log', 'url' => route('audit.index')],
        ['key' => 'users', 'label' => 'Users & Roles', 'url' => route('users.index')],
        ['key' => 'settings', 'label' => 'Settings', 'url' => route('settings.index')],
        ['key' => 'profile', 'label' => 'Profile', 'url' => route('profile')],
    ]],
];
@endphp

<div style="padding:18px 14px;display:flex;flex-direction:column;gap:16px;min-height:100vh;box-sizing:border-box">
    <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:10px;padding:0 6px;color:#0F172A">
        <svg width="32" height="32" viewBox="0 0 34 34" aria-hidden="true">
            <rect width="34" height="34" rx="9" fill="#4F46E5"></rect>
            <path d="M11 23V11l12 12V11" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"></path>
            <circle cx="26.5" cy="7.5" r="3" fill="#38BDF8"></circle>
        </svg>
        <div class="sb-text" style="display:flex;flex-direction:column;line-height:1.2">
            <span class="h" style="font-size:17px;font-weight:700">NEXORA AI</span>
            <span class="muted" style="font-size:11px">Meghna Digital Ltd.</span>
        </div>
    </a>

    <div style="flex:1;display:flex;flex-direction:column;gap:6px">
        @foreach($nav as $section)
            @php
                $hasActive = collect($section['items'])->contains(fn ($i) => $i['key'] === ($active ?? ''));
            @endphp
            <details {{ $hasActive ? 'open' : '' }} style="border-radius:10px">
                <summary onclick="if(document.documentElement.classList.contains('sb-collapsed')){document.documentElement.classList.remove('sb-collapsed');localStorage.setItem('nexora_sb','0');}"
                         style="list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;padding:7px 10px;border-radius:8px;user-select:none"
                         onmouseover="this.style.background='#F6F7F9'" onmouseout="this.style.background='transparent'">
                    <span style="display:flex;align-items:center;gap:9px">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            @switch($section['group'])
                                @case('Overview') <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/> @break
                                @case('Workspace') <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/> @break
                                @case('People') <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/> @break
                                @case('Business') <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/> @break
                                @case('NEXORA AI') <path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/> @break
                                @default <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                            @endswitch
                        </svg>
                        <span class="lbl sb-text" style="font-size:11px">{{ $section['group'] }}</span>
                    </span>
                    <span class="muted sb-text" style="font-size:11px">▾</span>
                </summary>
                <div style="display:flex;flex-direction:column;gap:2px;padding:2px 0 6px">
                    @foreach($section['items'] as $item)
                        @php $isActive = ($active ?? '') === $item['key']; @endphp
                        <a href="{{ $item['url'] }}"
                           style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-radius:9px;font-size:13.5px;font-weight:{{ $isActive ? '600' : '500' }};color:{{ $isActive ? '#4338CA' : '#3B4252' }};background:{{ $isActive ? '#EEF0FF' : 'transparent' }}">
                            <span style="display:flex;align-items:center;gap:9px">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    @switch($item['key'])
                                        @case('dashboard') <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/> @break
                                        @case('projects') <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/> @break
                                        @case('tasks') <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/> @break
                                        @case('calendar') <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/> @break
                                        @case('meetings') <polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/> @break
                                        @case('teams') <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/> @break
                                        @case('departments') <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/> @break
                                        @case('attendance') <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/> @break
                                        @case('leave') <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M9 14l2 2 4-4"/> @break
                                        @case('employees') <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/> @break
                                        @case('crm') <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/> @break
                                        @case('kpi') <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/> @break
                                        @case('reports') <path d="M18 20V10M12 20V4M6 20v-6"/> @break
                                        @case('assistant') <path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/> @break
                                        @case('approvals') <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/> @break
                                        @case('insights') <path d="M9 18h6M10 22h4M12 2a7 7 0 0 0-4 12.7V17h8v-2.3A7 7 0 0 0 12 2z"/> @break
                                        @case('announcements') <path d="M3 11l18-5v12L3 14v-3z"/> @break
                                        @case('notifications') <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0"/> @break
                                        @case('audit') <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/> @break
                                        @case('users') <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/> @break
                                        @case('settings') <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/> @break
                                        @default <circle cx="12" cy="12" r="8"/>
                                    @endswitch
                                </svg>
                                <span class="sb-text">{{ $item['label'] }}</span>
                            </span>
                            @if(!empty($item['badge']))
                                <span class="pill" style="background:{{ $isActive ? '#4F46E5' : '#EEF0FF' }};color:{{ $isActive ? '#fff' : '#4338CA' }};font-size:11px;padding:1px 7px">{{ $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </details>
        @endforeach
    </div>

    <a href="{{ auth()->check() ? route('profile') : route('login') }}" style="border:1px solid #E6E8EE;border-radius:12px;padding:10px;display:flex;align-items:center;gap:10px;background:#FAFBFC;color:#0F172A">
        <span style="width:32px;height:32px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ auth()->check() ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'NA' }}</span>
        <div class="sb-text" style="display:flex;flex-direction:column;line-height:1.25">
            <span style="font-size:13px;font-weight:600;color:#0F172A">{{ auth()->check() ? auth()->user()->name : 'Sign in' }}</span>
            <span class="muted" style="font-size:11px">{{ auth()->check() ? strtoupper(str_replace('_', ' ', auth()->user()->role)) : 'Guest · Click to login' }}</span>
        </div>
    </a>
</div>
