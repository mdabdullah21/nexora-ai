@php
$nav = [
    ['group' => 'Overview', 'items' => [
        ['key' => 'dashboard', 'label' => 'HR Dashboard', 'url' => route('dashboard')],
        ['key' => 'approvals', 'label' => 'AI Approvals', 'url' => route('ai.approvals'), 'badge' => '3'],
    ]],
    ['group' => 'People & HR', 'items' => [
        ['key' => 'employees', 'label' => 'Employees', 'url' => route('employees.index')],
        ['key' => 'attendance', 'label' => 'Attendance', 'url' => route('attendance.index')],
        ['key' => 'leave', 'label' => 'Leave Requests', 'url' => route('leave.index')],
    ]],
    ['group' => 'Business', 'items' => [
        ['key' => 'crm', 'label' => 'Clients & CRM', 'url' => route('crm.index')],
        ['key' => 'reports', 'label' => 'Reports', 'url' => route('reports.index')],
    ]],
];
@endphp

<div style="padding:20px 16px;display:flex;flex-direction:column;gap:22px;height:100%;box-sizing:border-box">
    <a href="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:10px;padding:0 6px;color:#0F172A">
        <svg width="30" height="30" viewBox="0 0 34 34" aria-hidden="true">
            <rect width="34" height="34" rx="9" fill="#4F46E5"></rect>
            <path d="M11 23V11l12 12V11" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"></path>
            <circle cx="26.5" cy="7.5" r="3" fill="#38BDF8"></circle>
        </svg>
        <span class="h" style="font-size:18px;font-weight:700">NEXORA AI</span>
    </a>

    @foreach($nav as $section)
        <div style="display:flex;flex-direction:column;gap:4px">
            <div class="lbl" style="padding:0 10px 4px">{{ $section['group'] }}</div>
            @foreach($section['items'] as $item)
                @php $isActive = ($active ?? '') === $item['key']; @endphp
                <a href="{{ $item['url'] }}"
                   style="display:flex;align-items:center;justify-content:space-between;padding:9px 12px;border-radius:10px;font-size:14px;font-weight:{{ $isActive ? '600' : '500' }};color:{{ $isActive ? '#4338CA' : '#3B4252' }};background:{{ $isActive ? '#EEF0FF' : 'transparent' }}">
                    <span>{{ $item['label'] }}</span>
                    @if(!empty($item['badge']))
                        <span class="pill" style="background:#EEF0FF;color:#4338CA;font-size:11px;padding:2px 8px">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>
    @endforeach
</div>
