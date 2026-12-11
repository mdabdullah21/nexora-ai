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
        <div style="display:flex;flex-direction:column;line-height:1.2">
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
                <summary style="list-style:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;padding:7px 10px;border-radius:8px;user-select:none"
                         onmouseover="this.style.background='#F6F7F9'" onmouseout="this.style.background='transparent'">
                    <span class="lbl" style="font-size:11px">{{ $section['group'] }}</span>
                    <span class="muted" style="font-size:11px">▾</span>
                </summary>
                <div style="display:flex;flex-direction:column;gap:2px;padding:2px 0 6px">
                    @foreach($section['items'] as $item)
                        @php $isActive = ($active ?? '') === $item['key']; @endphp
                        <a href="{{ $item['url'] }}"
                           style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border-radius:9px;font-size:13.5px;font-weight:{{ $isActive ? '600' : '500' }};color:{{ $isActive ? '#4338CA' : '#3B4252' }};background:{{ $isActive ? '#EEF0FF' : 'transparent' }}">
                            <span>{{ $item['label'] }}</span>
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
        <div style="display:flex;flex-direction:column;line-height:1.25">
            <span style="font-size:13px;font-weight:600;color:#0F172A">{{ auth()->check() ? auth()->user()->name : 'Sign in' }}</span>
            <span class="muted" style="font-size:11px">{{ auth()->check() ? strtoupper(str_replace('_', ' ', auth()->user()->role)) : 'Guest · Click to login' }}</span>
        </div>
    </a>
</div>
