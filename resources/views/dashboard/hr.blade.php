@extends('layouts.app', ['active' => 'dashboard', 'initials' => 'FA'])

@section('title', 'HR Dashboard — NEXORA AI')

@section('content')
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;background:#fff;border:1px solid #E6E8EE;border-radius:12px;padding:8px 12px">
        <span class="lbl" style="margin-right:4px">Role View:</span>
        @php $rView = request('role', 'hr'); @endphp
        @foreach(['hr' => 'HR Manager', 'lead' => 'Team Leader', 'ops' => 'Operations', 'employee' => 'Employee'] as $rk => $rl)
            <a href="{{ route('dashboard', ['role' => $rk]) }}" style="padding:5px 12px;border-radius:8px;font-size:13px;font-weight:600;background:{{ $rView === $rk ? '#4F46E5' : '#F6F7F9' }};color:{{ $rView === $rk ? '#fff' : '#3B4252' }}">{{ $rl }}</a>
        @endforeach
    </div>

    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap">
        <div>
            <div class="muted" style="font-size:14px">{{ $roleMeta['subtitle'] }}</div>
            <h1 class="h" style="font-size:30px;font-weight:700;margin-top:4px">{{ $roleMeta['greeting'] }}</h1>
        </div>
        <div style="display:flex;gap:10px">
            <a href="{{ route('leave.index') }}" class="btn">Review leave</a>
            <a href="{{ route('employees.index') }}" class="btn btn-p">+ Add employee</a>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px">
        @foreach($stats as $s)
            <div class="card" style="padding:16px;display:flex;flex-direction:column;gap:6px">
                <span class="lbl">{{ $s['l'] }}</span>
                <span class="h" style="font-size:28px;font-weight:700;color:{{ $s['c'] }}">{{ $s['v'] }}</span>
                <span class="muted" style="font-size:12px">{{ $s['n'] }}</span>
            </div>
        @endforeach
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px">
        @if(($role ?? 'hr') !== 'employee')
            <section class="card" style="grid-column:span 2;padding:0;overflow:hidden">
                <div style="padding:16px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #EEF0F4">
                    <h2 class="h" style="font-size:17px;font-weight:600">Leave waiting for HR</h2>
                    <a href="{{ route('leave.index') }}" style="font-size:13px;font-weight:600">Open leave</a>
                </div>
                @forelse($leave as $r)
                    <div style="padding:14px 20px;border-bottom:1px solid #F0F1F5;display:flex;gap:12px;align-items:center;flex-wrap:wrap">
                        <span style="width:36px;height:36px;border-radius:999px;background:#EEF0FF;color:#4338CA;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center">{{ $r->employee->initials }}</span>
                        <span style="flex:1 1 220px;display:flex;flex-direction:column">
                            <span style="font-size:14px;font-weight:600">{{ $r->employee->name }} <span class="muted" style="font-weight:500">· {{ $r->employee->team }}</span></span>
                            <span class="muted" style="font-size:12px">{{ $r->date_range }} · {{ $r->days }} {{ $r->days === 1 ? 'day' : 'days' }} · approved by team leader</span>
                        </span>
                        <span class="pill" style="background:#F1F5F9;color:#334155">{{ $r->type }}</span>
                        <form method="POST" action="{{ route('leave.update', $r) }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn" style="height:34px;padding:0 12px;font-size:13px">Reject</button>
                        </form>
                        <form method="POST" action="{{ route('leave.update', $r) }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="btn btn-p" style="height:34px;padding:0 12px;font-size:13px">Approve</button>
                        </form>
                    </div>
                @empty
                    <div style="padding:24px 20px;color:#5B6475;font-size:14px">All pending leave requests have been reviewed.</div>
                @endforelse
            </section>
        @else
            <section class="card" style="grid-column:span 2;padding:20px;display:flex;flex-direction:column;gap:12px">
                <div style="display:flex;justify-content:space-between;align-items:center">
                    <h2 class="h" style="font-size:17px;font-weight:600">My Tasks Today</h2>
                    <a href="{{ route('tasks.index') }}" style="font-size:13px;font-weight:600">View all tasks</a>
                </div>
                <div style="padding:12px;border:1px solid #EEF0F4;border-radius:10px;display:flex;justify-content:space-between;align-items:center">
                    <span><strong>Promo code validation</strong> · Project Atlas</span>
                    <span class="pill" style="background:#EEF0FF;color:#4338CA">In progress</span>
                </div>
                <div style="padding:12px;border:1px solid #EEF0F4;border-radius:10px;display:flex;justify-content:space-between;align-items:center">
                    <span><strong>Checkout API review</strong> · Project Atlas</span>
                    <span class="pill" style="background:#FFFBEB;color:#B45309">Due today</span>
                </div>
            </section>
        @endif

        <section class="card" style="padding:20px;display:flex;flex-direction:column;gap:14px">
            <h2 class="h" style="font-size:17px;font-weight:600">Today’s attendance</h2>
            <div style="display:flex;align-items:center;gap:18px">
                <svg width="120" height="120" viewBox="0 0 42 42" role="img" aria-label="Attendance breakdown">
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#EEF0F4" stroke-width="6"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#22C55E" stroke-width="6" stroke-dasharray="70 30" stroke-dashoffset="25"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#F59E0B" stroke-width="6" stroke-dasharray="15 85" stroke-dashoffset="-45"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#818CF8" stroke-width="6" stroke-dasharray="10 90" stroke-dashoffset="-60"></circle>
                    <circle cx="21" cy="21" r="15.9" fill="none" stroke="#EF4444" stroke-width="6" stroke-dasharray="5 95" stroke-dashoffset="-70"></circle>
                </svg>
                <div style="display:flex;flex-direction:column;gap:8px;font-size:13px">
                    <span style="display:flex;gap:8px;align-items:center"><span style="width:10px;height:10px;border-radius:3px;background:#22C55E"></span>Present <strong>{{ $presentCount }}</strong></span>
                    <span style="display:flex;gap:8px;align-items:center"><span style="width:10px;height:10px;border-radius:3px;background:#F59E0B"></span>Late <strong>{{ $lateCount }}</strong></span>
                    <span style="display:flex;gap:8px;align-items:center"><span style="width:10px;height:10px;border-radius:3px;background:#818CF8"></span>On leave <strong>{{ $onLeaveCount }}</strong></span>
                    <span style="display:flex;gap:8px;align-items:center"><span style="width:10px;height:10px;border-radius:3px;background:#EF4444"></span>Absent <strong>{{ $absentCount }}</strong></span>
                </div>
            </div>
            <a href="{{ route('attendance.index') }}" class="btn" style="justify-content:center;color:#0F172A">View attendance</a>
        </section>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px">
        <section class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
            <h2 class="h" style="font-size:17px;font-weight:600">Headcount by department</h2>
            @foreach($departments as $d)
                <div style="display:flex;align-items:center;gap:10px;font-size:13px">
                    <span style="width:92px;font-weight:600">{{ $d['n'] }}</span>
                    <div style="flex:1;height:8px;border-radius:99px;background:#EEF0F4">
                        <div class="anim-bar" style="height:8px;border-radius:99px;background:#4F46E5;width:{{ $d['w'] }}%"></div>
                    </div>
                    <span style="width:28px;text-align:right;font-weight:600">{{ $d['v'] }}</span>
                </div>
            @endforeach
        </section>

        <section class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px">
            <h2 class="h" style="font-size:17px;font-weight:600">People to check in with</h2>
            @foreach($people as $p)
                <div style="display:flex;gap:10px;align-items:flex-start;padding-top:10px;border-top:1px solid #F0F1F5">
                    <span class="pill" style="background:{{ $p['bg'] }};color:{{ $p['fg'] }}">{{ $p['tag'] }}</span>
                    <span style="display:flex;flex-direction:column">
                        <span style="font-size:14px;font-weight:600">{{ $p['n'] }}</span>
                        <span class="muted" style="font-size:12px">{{ $p['d'] }}</span>
                    </span>
                </div>
            @endforeach
        </section>

        <section class="card" style="padding:20px;display:flex;flex-direction:column;gap:12px;background:#F5F5FF;border-color:#DCDDFB">
            <div style="display:flex;align-items:center;gap:8px">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#4F46E5" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"></path></svg>
                <h2 class="h" style="font-size:17px;font-weight:600">{{ $roleMeta['briefing_title'] }}</h2>
            </div>
            <div style="font-size:14px;line-height:1.6">{{ $roleMeta['briefing_text'] }}</div>
            <a href="{{ route('ai.approvals') }}" class="btn btn-p" style="color:#fff;justify-content:center">Review AI proposals</a>
            <span class="muted" style="font-size:11px">Data: attendance, leave, employee records · decision support only</span>
        </section>
    </div>
@endsection
